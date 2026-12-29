<?php
/**
 * Link Preview — SSRF behind a naive BLACKLIST filter.
 *
 * Someone "fixed" SSRF by string-matching a few bad words. But a blacklist of
 * textual forms of localhost is trivially bypassed, because 127.0.0.1 has many
 * alternate encodings that curl / the OS resolver accept:
 *   127.1            2130706433 (decimal)   0x7f.0.0.1 (hex)
 *   0177.0.0.1 (oct) 0.0.0.0                [::]  [0:0:0:0:0:ffff:127.0.0.1]
 *
 *   if (stripos($url,'127.0.0.1')!==false || stripos($url,'localhost')!==false) deny;  // <-- weak
 */
$page = 'preview';
require __DIR__.'/includes/header.php';

$url = isset($_GET['url']) ? trim($_GET['url']) : '';
$error = null; $body = null;

$blacklist = ['localhost', '127.0.0.1', '::1', '0:0:0:0'];
if ($url !== '') {
    foreach ($blacklist as $bad) {
        if (stripos($url, $bad) !== false) { $error = "Blocked: internal/loopback addresses are not allowed."; break; }
    }
    if (!$error) {
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => 4,
            CURLOPT_FOLLOWLOCATION => false, CURLOPT_CONNECTTIMEOUT => 3,
        ]);
        $body = curl_exec($ch);
        if ($body === false) { $body = "(preview unavailable: " . htmlspecialchars(curl_error($ch), ENT_QUOTES) . ")"; }
        curl_close($ch);
    }
}
?>

<h1 class="page">Link Preview</h1>
<p class="sub">Paste a link to generate a shareable preview card. Internal addresses are blocked.</p>

<div class="panel">
  <form method="GET" action="preview.php">
    <label for="url">Link URL</label>
    <input type="text" id="url" name="url" placeholder="https://partner.example.com/page"
           value="<?= htmlspecialchars($url, ENT_QUOTES) ?>">
    <button type="submit">Generate preview</button>
  </form>

  <?php if ($error): ?>
    <div class="err"><?= htmlspecialchars($error, ENT_QUOTES) ?></div>
  <?php elseif ($body !== null): ?>
    <pre class="out"><?= htmlspecialchars($body, ENT_QUOTES) ?></pre>
  <?php endif; ?>
</div>

<?php require __DIR__.'/includes/footer.php'; ?>
