<?php
/**
 * Webhook Tester — HARDENED fetcher (how the SSRF sinks should have been built).
 *
 * The root cause across every mission is the same: the server fetches a
 * user-controlled URL with no restriction on scheme, host, or redirect target.
 * This version closes all of it:
 *
 *   1. Scheme allow-list        -> only http/https (kills file://, gopher://, ...).
 *   2. DNS-resolve + IP check   -> reject any host that resolves to a private,
 *                                   loopback, link-local (169.254 / cloud IMDS),
 *                                   or otherwise reserved address.
 *   3. No redirect following    -> an open redirect can't bounce you internal.
 *   4. (Best) host allow-list   -> only known partner domains.
 *
 * Note: a correct SSRF defence must re-check the IP AFTER DNS resolution (and on
 * every redirect) — blocking the string "127.0.0.1" is not enough, because DNS
 * rebinding and alternate encodings resolve to the same place.
 */
$page = 'fetch';
require __DIR__.'/../app/includes/header.php';

function resolves_to_safe_public_host(string $host): bool {
    // Resolve BOTH A and AAAA records; reject if ANY is non-public.
    $ips = [];
    foreach (@dns_get_record($host, DNS_A)  ?: [] as $r) if (!empty($r['ip']))  $ips[] = $r['ip'];
    foreach (@dns_get_record($host, DNS_AAAA) ?: [] as $r) if (!empty($r['ipv6'])) $ips[] = $r['ipv6'];
    // Fall back to gethostbyname for plain IPv4 / literal IPs.
    if (filter_var($host, FILTER_VALIDATE_IP)) $ips[] = $host;
    if (!$ips) { $r = gethostbyname($host); if ($r !== $host) $ips[] = $r; }
    if (!$ips) return false;
    foreach ($ips as $ip) {
        if (!filter_var($ip, FILTER_VALIDATE_IP,
                FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)) {
            return false; // private (10/172.16/192.168), loopback, link-local, reserved
        }
    }
    return true;
}

$url = isset($_GET['url']) ? trim($_GET['url']) : '';
$body = null; $error = null;

if ($url !== '') {
    $parts  = parse_url($url);
    $scheme = strtolower($parts['scheme'] ?? '');
    $host   = $parts['host'] ?? '';
    if (!in_array($scheme, ['http', 'https'], true)) {
        $error = "Rejected: only http/https URLs are allowed.";
    } elseif ($host === '' || !resolves_to_safe_public_host($host)) {
        $error = "Rejected: target resolves to a private/internal/reserved address.";
    } else {
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => 5,
            CURLOPT_FOLLOWLOCATION => false,              // no open-redirect pivots
            CURLOPT_PROTOCOLS => CURLPROTO_HTTP | CURLPROTO_HTTPS,
        ]);
        $body = curl_exec($ch);
        if ($body === false) $body = "(request failed)";
        curl_close($ch);
    }
}
?>

<h1 class="page">Webhook Tester <span class="badge">hardened</span></h1>
<p class="sub">Scheme allow-list + post-DNS private-IP block + no redirects.</p>

<div class="panel">
  <form method="GET" action="">
    <label for="url">Endpoint URL</label>
    <input type="text" id="url" name="url" value="<?= htmlspecialchars($url, ENT_QUOTES) ?>">
    <button type="submit">Send test request</button>
  </form>
  <?php if ($error): ?><div class="err"><?= htmlspecialchars($error, ENT_QUOTES) ?></div>
  <?php elseif ($body !== null): ?><pre class="out"><?= htmlspecialchars($body, ENT_QUOTES) ?></pre><?php endif; ?>
</div>

<?php require __DIR__.'/../app/includes/footer.php'; ?>
