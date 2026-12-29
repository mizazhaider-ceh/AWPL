<?php $page='home'; require __DIR__.'/includes/header.php'; ?>

<div class="lab-note">
  ⚠️ <strong>AWPL Lab 01 — NimbusNet NOC Console.</strong> This is an intentionally
  vulnerable web application for security training. Run it only on your own machine.
  Start here: open <a href="/diagnostics.php">Network Diagnostics</a>.
</div>

<h1 class="page">Operations Dashboard</h1>
<p class="sub">Regional network health — EU-West · last refresh just now</p>

<div class="grid">
  <div class="card kpi"><h3 class="muted">Core routers</h3><div class="big">18<span style="font-size:15px" class="muted">/18</span></div><span class="dot ok"></span>All reachable</div>
  <div class="card kpi"><h3 class="muted">Edge POPs</h3><div class="big">6<span style="font-size:15px" class="muted">/6</span></div><span class="dot ok"></span>Nominal</div>
  <div class="card kpi"><h3 class="muted">Open tickets</h3><div class="big">3</div><span class="dot warn"></span>1 high priority</div>
  <div class="card kpi"><h3 class="muted">Packet loss (avg)</h3><div class="big">0.2%</div><span class="dot ok"></span>Within SLA</div>
</div>

<div class="panel" style="margin-top:18px">
  <h3 style="margin-top:0">Recent diagnostics</h3>
  <table>
    <tr><th>Time</th><th>Engineer</th><th>Tool</th><th>Target</th><th>Result</th></tr>
    <tr><td>09:14</td><td>j.engel</td><td>ping</td><td>10.4.1.1</td><td><span class="dot ok"></span>4/4</td></tr>
    <tr><td>09:02</td><td>a.moreau</td><td>ping</td><td>10.8.0.254</td><td><span class="dot ok"></span>4/4</td></tr>
    <tr><td>08:47</td><td>j.engel</td><td>bulk</td><td>12 hosts</td><td><span class="dot warn"></span>1 timeout</td></tr>
  </table>
</div>

<?php require __DIR__.'/includes/footer.php'; ?>
