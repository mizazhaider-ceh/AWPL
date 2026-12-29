<?php
/**
 * Uptime Monitor — BLIND / out-of-band SSRF.
 *
 * This queues a background health check: the server fetches the URL but the
 * response is NEVER shown to you ("fire and forget"). That's blind SSRF — you
 * can't read the reply in the HTTP response. To prove it runs, make the server
 * call back to a host you control (the lab's collaborator) and watch the logs.
 *
 * Note: the monitor identifies itself in its outbound User-Agent header. What a
 * server reveals about itself out-of-band is often the whole point.
 *
 *   $ua = 'Vaultline-Monitor/1.0 (health-token: '.FLAG.')';   // leaks in the callback
 */
$page = 'monitor';
require __DIR__.'/includes/header.php';

// Flag 7 is carried in the monitor's own User-Agent and leaks to any host it calls.
const MONITOR_TOKEN = 'AWPL{bl1nd_ssrf_00b_c4llb4ck_c0nf1rm3d}';

$url = isset($_REQUEST['url']) ? trim($_REQUEST['url']) : '';
$queued = false;

if ($url !== '') {
    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => 4, CURLOPT_CONNECTTIMEOUT => 3,
        CURLOPT_FOLLOWLOCATION => true, CURLOPT_MAXREDIRS => 4,
        CURLOPT_USERAGENT => 'Vaultline-Monitor/1.0 (health-token: ' . MONITOR_TOKEN . ')',
    ]);
    curl_exec($ch);          // response intentionally discarded -> blind
    curl_close($ch);
    $queued = true;
}
?>

<h1 class="page">Uptime Monitor</h1>
<p class="sub">Queue a one-off health check. Results are written to the monitoring backend, not shown here.</p>

<div class="panel">
  <form method="POST" action="monitor.php">
    <label for="url">Endpoint to probe</label>
    <input type="text" id="url" name="url" placeholder="https://status.partner.example.com"
           value="<?= htmlspecialchars($url, ENT_QUOTES) ?>">
    <button type="submit">Queue health check</button>
  </form>

  <?php if ($queued): ?>
    <div class="status info">● Health check queued — the monitoring worker will probe it shortly. (No output is returned here.)</div>
  <?php endif; ?>
</div>

<?php require __DIR__.'/includes/footer.php'; ?>
