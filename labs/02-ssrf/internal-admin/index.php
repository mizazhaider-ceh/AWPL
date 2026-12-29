<?php
/**
 * Vaultline Internal Ops Backend  (service: internal-admin, port 8080)
 *
 * This host is NOT published to your machine — it only lives on the internal
 * Docker network (the "VPC"). You can only reach it by making the front-end
 * server request it for you (SSRF against another back-end system).
 *
 * Routes:
 *   /         -> ops dashboard  (flag 2)
 *   /vault    -> secrets vault  (flag 4, reached via the open-redirect bypass)
 */
$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
header('Content-Type: text/plain');

if (rtrim($path, '/') === '/vault') {
    echo "Vaultline Secrets Vault (internal-admin:8080/vault)\n";
    echo "==================================================\n";
    echo "stripe_restricted_key: rk_live_51Hc...REDACTED\n";
    echo "signing_hmac: 9f2c4e...REDACTED\n\n";
    echo "flag: AWPL{wh1t3l1st_byp4ss_v14_0p3n_r3d1r3ct}\n";
    exit;
}

echo "Vaultline Internal Ops Backend\n";
echo "==============================\n";
echo "host: internal-admin  (10.31.0.10, not internet-facing)\n";
echo "role: internal operations API\n\n";
echo "flag: AWPL{ssrf_r34ch3d_1nt3rn4l_b4ck3nd}\n\n";
echo "endpoints:\n  /        this page\n  /vault   secrets vault (operators only)\n";
