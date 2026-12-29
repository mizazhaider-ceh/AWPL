<?php $page='home'; require __DIR__.'/includes/header.php'; ?>

<div class="lab-note">
  ⚠️ <strong>AWPL Lab 02 — Vaultline Integrations Console.</strong> Intentionally
  vulnerable web app for SSRF training. Localhost only. Start with the
  <a href="/fetch.php">Webhook Tester</a>.
</div>

<h1 class="page">Integrations Overview</h1>
<p class="sub">Connect, test and monitor your outbound integrations.</p>

<div class="grid">
  <div class="card"><h3 class="muted">Active integrations</h3><div class="big">7</div><span class="dot ok"></span>All healthy</div>
  <div class="card"><h3 class="muted">Webhooks (24h)</h3><div class="big">1,284</div><span class="dot ok"></span>99.8% delivered</div>
  <div class="card"><h3 class="muted">Monitored endpoints</h3><div class="big">12</div><span class="dot warn"></span>1 degraded</div>
  <div class="card"><h3 class="muted">Region</h3><div class="big" style="font-size:20px">eu-central-1</div><span class="muted">AWS VPC</span></div>
</div>

<div class="panel" style="margin-top:18px">
  <h3 style="margin-top:0">Tools</h3>
  <table>
    <tr><th>Tool</th><th>What it does</th></tr>
    <tr><td><a href="/fetch.php">Webhook Tester</a></td><td>Fetch a URL server-side and show the raw response</td></tr>
    <tr><td><a href="/preview.php">Link Preview</a></td><td>Generate a preview card for a link</td></tr>
    <tr><td><a href="/import.php">Logo Import</a></td><td>Import a partner logo from our CDN</td></tr>
    <tr><td><a href="/monitor.php">Uptime Monitor</a></td><td>Queue a background health check for an endpoint</td></tr>
  </table>
</div>

<?php require __DIR__.'/includes/footer.php'; ?>
