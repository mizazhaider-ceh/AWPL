<?php
/**
 * Logo Import — SSRF behind a WHITELIST that follows redirects.
 *
 * Only URLs whose host is the trusted CDN (cdn.vaultline.local) are accepted —
 * a sensible-looking allow-list. BUT the fetch follows HTTP redirects, and the
 * CDN host also serves an open-redirect endpoint (/go.php?next=). So you point
 * the import at a trusted-host URL that bounces you anywhere internal.
 *
 * Intended bypass:
 *   url = http://cdn.vaultline.local/go.php?next=http://internal-admin:8080/vault
 *         ^ host passes the whitelist ^          ^ 302 -> fetched server-side ^
 */
require __DIR__.'/config.php';
$page = 'import';
require __DIR__.'/includes/header.php';

$url = isset($_GET['url']) ? trim($_GET['url']) : '';
$error = null; $body = null;

if ($url !== '') {
    $host = parse_url($url, PHP_URL_HOST);
    if ($host !== TRUSTED_LOGO_HOST) {
        $error = "Only logos from " . TRUSTED_LOGO_HOST . " may be imported (got: " . htmlspecialchars((string)$host, ENT_QUOTES) . ").";
    } else {
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => 5,
            CURLOPT_FOLLOWLOCATION => true,      // <-- follows the open redirect off-whitelist
            CURLOPT_MAXREDIRS => 6, CURLOPT_CONNECTTIMEOUT => 3,
        ]);
        $body = curl_exec($ch);
        $final = curl_getinfo($ch, CURLINFO_EFFECTIVE_URL);
        if ($body === false) { $body = "(import failed: " . htmlspecialchars(curl_error($ch), ENT_QUOTES) . ")"; }
        else { $body = "[fetched: $final]\n\n" . $body; }
        curl_close($ch);
    }
}
?>

<h1 class="page">Logo Import</h1>
<p class="sub">Import a partner logo. For security, only assets on <code><?= TRUSTED_LOGO_HOST ?></code> are allowed.</p>

<div class="panel">
  <form method="GET" action="import.php">
    <label for="url">Logo URL (must be on <?= TRUSTED_LOGO_HOST ?>)</label>
    <input type="text" id="url" name="url" placeholder="http://cdn.vaultline.local/logos/partner.png"
           value="<?= htmlspecialchars($url, ENT_QUOTES) ?>">
    <button type="submit">Import logo</button>
  </form>

  <?php if ($error): ?>
    <div class="err"><?= htmlspecialchars($error, ENT_QUOTES) ?></div>
  <?php elseif ($body !== null): ?>
    <pre class="out"><?= htmlspecialchars($body, ENT_QUOTES) ?></pre>
  <?php endif; ?>
</div>

<?php require __DIR__.'/includes/footer.php'; ?>
