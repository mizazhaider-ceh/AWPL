<?php
/**
 * Bulk Host Check — POST-based ping tool.
 *
 * This is the lecture's rce-POST.php. Same bug as diagnostics.php, but the
 * injectable parameter now arrives in the POST body instead of the query
 * string — so you can't just paste it in the URL bar; use the form, curl -d,
 * or an intercepting proxy (Burp/ZAP).
 *
 *   $output = shell_exec("ping -c 4 " . $_POST['host']);
 */
$page = 'tools';
require __DIR__.'/includes/header.php';

$host   = isset($_POST['host']) ? $_POST['host'] : '';
$output = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $host !== '') {
    // ── VULNERABLE LINE ──────────────────────────────────────────────────────
    $output = shell_exec("ping -c 4 " . $host);
    // ─────────────────────────────────────────────────────────────────────────
}
?>

<h1 class="page">Bulk Host Check</h1>
<p class="sub">Submit a host to the reachability queue (POST). Results are not cached.</p>

<div class="panel">
  <form method="POST" action="tools.php">
    <label for="host">Host / IP</label>
    <input type="text" id="host" name="host" placeholder="e.g. 10.8.0.254"
           value="<?= htmlspecialchars($host, ENT_QUOTES) ?>">
    <button type="submit">Queue check</button>
  </form>

  <?php if ($output !== null): ?>
    <pre class="out"><?= htmlspecialchars($output, ENT_QUOTES) ?></pre>
  <?php endif; ?>
</div>

<?php require __DIR__.'/includes/footer.php'; ?>
