<?php
/**
 * NimbusNet NOC Console — application configuration.
 *
 * NOTE (in-story): engineers kept hard-coding credentials straight into source
 * instead of using the secrets vault. This file lives inside the web root, so if
 * an attacker can read arbitrary files on the box (e.g. via command injection),
 * these secrets are game over.
 *
 * ── AWPL FLAG 2 (read application source via RCE) ─────────────────────────────
 *   AWPL{n3v3r_h4rdc0d3_cr3ds_1n_s0urc3}
 * ─────────────────────────────────────────────────────────────────────────────
 */

$CONFIG = [
    'app_name'   => 'NimbusNet NOC Console',
    'env'        => 'production',
    'db' => [
        'host' => 'db-core.internal.nimbusnet.lan',
        'name' => 'noc_core',
        'user' => 'noc_app',
        'pass' => 'Sup3rS3cr3t-DB-P@ss-2024',   // TODO: move to vault (ticket NOC-1182)
    ],
    'snmp_community' => 'n1mbus-r0-community',
    'api_token'      => 'nnx_live_7f3a9c21d84b4e0fa6c15e9b2d770a44',
];

// Legacy allow-list of networks engineers are "supposed" to diagnose.
// (Not actually enforced in diagnostics.php — that's the bug.)
$ALLOWED_NETWORKS = ['10.0.0.0/8', '172.16.0.0/12', '192.168.0.0/16'];
