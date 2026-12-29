<?php
/**
 * NimbusNet NOC Console — shared layout header.
 * (Fictional internal tool. This whole app is an intentionally vulnerable lab.)
 */
if (!isset($page)) { $page = ''; }
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>NimbusNet · NOC Console</title>
  <link rel="stylesheet" href="/assets/style.css">
</head>
<body>
<header class="topbar">
  <div class="brand">
    <span class="logo">N</span>
    <div>NimbusNet <small>NOC CONSOLE · internal</small></div>
  </div>
  <nav class="main">
    <a href="/index.php"        class="<?= $page==='home'?'active':'' ?>">Dashboard</a>
    <a href="/diagnostics.php"  class="<?= $page==='diag'?'active':'' ?>">Network Diagnostics</a>
    <a href="/tools.php"        class="<?= $page==='tools'?'active':'' ?>">Bulk Host Check</a>
    <a href="/healthcheck.php"  class="<?= $page==='health'?'active':'' ?>">Service Monitor</a>
  </nav>
  <div class="user">
    <span class="av">JE</span>
    <div style="font-size:13px">j.engel<br><span class="muted" style="font-size:11px">NOC engineer</span></div>
  </div>
</header>
<main>
