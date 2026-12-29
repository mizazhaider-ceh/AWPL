<?php
/**
 * Network Diagnostics — HARDENED version (how diagnostics.php should have been).
 *
 * Drop this in place of app/diagnostics.php to see every payload from the lab
 * stop working. It layers three independent defenses:
 *
 *   1. Strict input validation — only a valid IPv4/IPv6 address or a RFC-1123
 *      hostname is accepted; everything else is rejected before touching a shell.
 *   2. No shell interpolation — the argument is escaped with escapeshellarg()
 *      so shell metacharacters (; | & $() ` newline) are treated as literal text.
 *   3. Least surprise — a fixed, non-user-controlled command template.
 *
 * Belt-and-braces: even if validation were bypassed, escapeshellarg() alone
 * neutralises the injection; even if escaping were wrong, validation already
 * rejected the input. Defense in depth.
 */
$page = 'diag';
require __DIR__.'/../app/includes/header.php';

$host   = isset($_GET['host']) ? trim($_GET['host']) : '';
$output = null;
$error  = null;

function is_valid_target(string $h): bool {
    if ($h === '' || strlen($h) > 253) return false;
    // Accept literal IPv4 / IPv6
    if (filter_var($h, FILTER_VALIDATE_IP)) return true;
    // Accept a sane hostname (letters, digits, hyphen, dots; labels 1-63 chars)
    return (bool) preg_match('/^(?=.{1,253}$)([a-zA-Z0-9]([a-zA-Z0-9-]{0,61}[a-zA-Z0-9])?)(\.[a-zA-Z0-9]([a-zA-Z0-9-]{0,61}[a-zA-Z0-9])?)*$/', $h);
}

if ($host !== '') {
    if (!is_valid_target($host)) {
        $error = 'Rejected: not a valid IP address or hostname.';
    } else {
        // Safe: fixed template + escaped, validated argument. No user-controlled shell syntax.
        $output = shell_exec('ping -c 4 -- ' . escapeshellarg($host) . ' 2>&1');
    }
}
?>

<h1 class="page">Network Diagnostics <span class="badge">hardened</span></h1>
<p class="sub">Validated input + escapeshellarg(). Injection payloads are rejected or neutralised.</p>

<div class="panel">
  <form method="GET" action="">
    <label for="host">Target host / IP</label>
    <input type="text" id="host" name="host" placeholder="e.g. 10.0.0.1"
           value="<?= htmlspecialchars($host, ENT_QUOTES) ?>">
    <button type="submit">Run ping</button>
  </form>

  <?php if ($error !== null): ?>
    <div class="status down">● <?= htmlspecialchars($error, ENT_QUOTES) ?></div>
  <?php elseif ($output !== null): ?>
    <pre class="out"><?= htmlspecialchars($output, ENT_QUOTES) ?></pre>
  <?php endif; ?>
</div>

<?php require __DIR__.'/../app/includes/footer.php'; ?>
