<?php
/**
 * Service Monitor — BLIND reachability check.
 *
 * Same command-injection bug, but this endpoint only tells you "Online" or
 * "Offline" — it NEVER shows command output. This models blind / out-of-band
 * RCE: your injected command runs, but you can't see the result in the HTTP
 * response. To prove execution and exfiltrate data you must make the target
 * call back to a server you control (the lab ships a "collaborator" for this).
 *
 *   exec("ping -c 1 " . $target, $out, $rc);   // $out is captured but never shown
 */
$page = 'health';
require __DIR__.'/includes/header.php';

$target = isset($_REQUEST['target']) ? $_REQUEST['target'] : '';
$rc = null;

if ($target !== '') {
    $out = [];
    // ── VULNERABLE LINE (output deliberately discarded) ──────────────────────
    exec("ping -c 1 " . $target, $out, $rc);
    // ─────────────────────────────────────────────────────────────────────────
}
?>

<h1 class="page">Service Monitor</h1>
<p class="sub">Lightweight up/down probe. Returns status only — no raw output.</p>

<div class="panel">
  <form method="POST" action="healthcheck.php">
    <label for="target">Service endpoint</label>
    <input type="text" id="target" name="target" placeholder="e.g. 10.0.0.1"
           value="<?= htmlspecialchars($target, ENT_QUOTES) ?>">
    <button type="submit">Probe</button>
  </form>

  <?php if ($rc !== null): ?>
    <?php if ($rc === 0): ?>
      <div class="status up">● Online — endpoint is responding</div>
    <?php else: ?>
      <div class="status down">● Offline — no response</div>
    <?php endif; ?>
  <?php endif; ?>
</div>

<p class="muted" style="font-size:12.5px">
  Probe worker runs as the web service account. Out-of-band egress to the
  internet is <em>not</em> blocked on this host (ticket NOC-1190, won't fix).
</p>

<?php require __DIR__.'/includes/footer.php'; ?>
