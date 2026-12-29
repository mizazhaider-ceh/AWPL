<?php
/**
 * Vaultline Integrations Console — configuration & internal topology.
 *
 * (In-story) The console lives inside Vaultline's cloud VPC and is allowed to
 * reach a handful of internal-only services that are NOT exposed to the
 * internet. That trust is exactly what SSRF abuses.
 */

// Internal services the server can reach but you (the browser) cannot:
const INTERNAL = [
    'admin_backend' => 'http://internal-admin:8080',   // internal ops backend
    'metadata'      => 'http://metadata.internal',      // cloud instance metadata (IMDS)
    'cdn'           => 'http://cdn.vaultline.local',     // trusted asset host (same box)
];

// Trusted CDN host the Logo Import feature will accept (see import.php).
const TRUSTED_LOGO_HOST = 'cdn.vaultline.local';

// Fake app secrets (realism only).
const DB_DSN = 'pgsql:host=db.internal;dbname=vaultline';
const DB_PASS = 'vl_Pr0d_9c1f!a22';
