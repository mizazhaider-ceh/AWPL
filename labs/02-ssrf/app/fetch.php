<?php
/**
 * Webhook Tester — the primary SSRF sink.
 *
 * Takes a user-supplied URL and fetches it SERVER-SIDE, then shows the raw
 * response. No validation of scheme or host at all, so it will happily request:
 *   - http://127.0.0.1/...        (the server itself / loopback-only admin)
 *   - http://internal-admin:8080  (other back-end hosts on the VPC)
 *   - http://metadata.internal/.. (cloud metadata / IMDS)
 *   - file:///etc/passwd          (non-HTTP schemes)
 *
 *   $body = file_get_contents($_GET['url']);   // <-- the bug
 */
$page = 'fetch';
require __DIR__.'/includes/header.php';

$url  = isset($_GET['url']) ? trim($_GET['url']) : '';
$body = null; $meta = null;

if ($url !== '') {
    $ctx = stream_context_create(['http' => [
        'timeout' => 4, 'ignore_errors' => true, 'follow_location' => 1, 'max_redirects' => 5,
    ]]);
    // ── VULNERABLE: fetch ANY user-controlled URL (http/https/file/...) ───────
    $body = @file_get_contents($url, false, $ctx);
    // ─────────────────────────────────────────────────────────────────────────
    $meta = isset($http_response_header) ? implode("\n", $http_response_header) : '';
    if ($body === false) { $body = "(request failed — host unreachable, timed out, or scheme not supported)"; }
}
?>

<h1 class="page">Webhook Tester</h1>
<p class="sub">Send a GET to your endpoint and inspect exactly what our servers receive back.</p>

<div class="panel">
  <form method="GET" action="fetch.php">
    <label for="url">Endpoint URL</label>
    <input type="text" id="url" name="url" placeholder="https://example.com/webhook"
           value="<?= htmlspecialchars($url, ENT_QUOTES) ?>" autofocus>
    <button type="submit">Send test request</button>
  </form>

  <?php if ($body !== null): ?>
    <?php if ($meta): ?><pre class="out" style="max-height:120px;border-left-color:#2dd4a7"><?= htmlspecialchars($meta, ENT_QUOTES) ?></pre><?php endif; ?>
    <pre class="out"><?= htmlspecialchars($body, ENT_QUOTES) ?></pre>
  <?php endif; ?>
  <p class="hint">Our delivery nodes run inside the Vaultline VPC (eu-central-1). Endpoints must be reachable from there.</p>
</div>

<?php require __DIR__.'/includes/footer.php'; ?>
