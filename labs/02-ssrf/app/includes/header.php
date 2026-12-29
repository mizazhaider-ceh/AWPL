<?php
/** Vaultline Integrations Console — shared header. (Intentionally vulnerable lab.) */
if (!isset($page)) { $page = ''; }
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Vaultline · Integrations Console</title>
  <link rel="stylesheet" href="/assets/style.css">
</head>
<body>
<header class="topbar">
  <div class="brand">
    <span class="logo">V</span>
    <div>Vaultline <small>INTEGRATIONS CONSOLE</small></div>
  </div>
  <nav class="main">
    <a href="/index.php"    class="<?= $page==='home'?'active':'' ?>">Dashboard</a>
    <a href="/fetch.php"    class="<?= $page==='fetch'?'active':'' ?>">Webhook Tester</a>
    <a href="/preview.php"  class="<?= $page==='preview'?'active':'' ?>">Link Preview</a>
    <a href="/import.php"   class="<?= $page==='import'?'active':'' ?>">Logo Import</a>
    <a href="/monitor.php"  class="<?= $page==='monitor'?'active':'' ?>">Uptime Monitor</a>
  </nav>
  <div class="user">
    <span class="av">RK</span>
    <div style="font-size:13px">r.kemp<br><span class="muted" style="font-size:11px">integrations</span></div>
  </div>
</header>
<main>
