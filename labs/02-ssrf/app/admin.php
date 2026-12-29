<?php
/**
 * Internal Ops Admin — bound to loopback only.
 *
 * Access is "protected" by checking that the request comes from 127.0.0.1, so
 * it's assumed unreachable from the outside. SSRF breaks that assumption: when
 * the Webhook Tester fetches http://127.0.0.1/admin.php, the request originates
 * from the server itself, so REMOTE_ADDR is 127.0.0.1 and this check passes.
 */
$ip = $_SERVER['REMOTE_ADDR'] ?? '';
if (!in_array($ip, ['127.0.0.1', '::1'], true)) {
    http_response_code(403);
    header('Content-Type: text/plain');
    echo "403 Forbidden — internal admin console is restricted to localhost.\n";
    exit;
}
header('Content-Type: text/plain');
echo "Vaultline Internal Ops — localhost admin\n";
echo "========================================\n";
echo "status: operator access granted (REMOTE_ADDR=$ip)\n\n";
echo "flag: AWPL{ssrf_l00pb4ck_t0_l0c4l_4dm1n}\n\n";
echo "Hint: this host also exposes /metrics.php (loopback-only).\n";
