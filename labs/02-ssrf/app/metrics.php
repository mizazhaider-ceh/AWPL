<?php
/**
 * Internal metrics endpoint — loopback only (same protection as admin.php).
 * Target for the blacklist-bypass mission: reach 127.0.0.1 without typing
 * "127.0.0.1" or "localhost".
 */
$ip = $_SERVER['REMOTE_ADDR'] ?? '';
if (!in_array($ip, ['127.0.0.1', '::1'], true)) {
    http_response_code(403);
    header('Content-Type: text/plain');
    echo "403 Forbidden — metrics are restricted to localhost.\n";
    exit;
}
header('Content-Type: text/plain');
echo "# Vaultline node metrics (loopback only)\n";
echo "node_up 1\n";
echo "webhook_queue_depth 42\n";
echo "flag AWPL{bl4ckl1st_byp4ss3d_w1th_d3c1m4l_1p}\n";
