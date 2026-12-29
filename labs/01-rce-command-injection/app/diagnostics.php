<?php
/**
 * Network Diagnostics — GET-based "ping a host" tool.
 *
 * This is the lecture's rce-GET.php, dressed up as a real NOC feature.
 * The host value from the query string is concatenated straight into a shell
 * command with NO sanitisation — classic OS command injection.
 *
 *   $output = shell_exec("ping -c 4 " . $_GET['host']);
 *
 * Try (as the lecture does):  host = 8.8.8.8 ; id
 */
$page = 'diag';
require __DIR__.'/includes/header.php';

$host   = isset($_GET['host']) ? $_GET['host'] : '';
$output = null;

if ($host !== '') {
    // ── VULNERABLE LINE ──────────────────────────────────────────────────────
    $output = shell_exec("ping -c 4 " . $host);
    // ─────────────────────────────────────────────────────────────────────────
}
?>

<h1 class="page">Network Diagnostics</h1>
<p class="sub">Send ICMP echo requests to a host to confirm reachability.</p>

<div class="panel">
  <form method="GET" action="diagnostics.php">
    <label for="host">Target host / IP</label>
    <input type="text" id="host" name="host" placeholder="e.g. 10.0.0.1 or router-core-01"
           value="<?= htmlspecialchars($host, ENT_QUOTES) ?>" autofocus>
    <button type="submit">Run ping</button>
  </form>

  <?php if ($output !== null): ?>
    <pre class="out"><?= htmlspecialchars($output, ENT_QUOTES) ?></pre>
  <?php endif; ?>
</div>

<p class="muted" style="font-size:12.5px">
  Tip for engineers: hostnames resolve against the internal resolver
  (db-core.internal.nimbusnet.lan). Use IPs when DNS is flaky.
</p>

<?php require __DIR__.'/includes/footer.php'; ?>
