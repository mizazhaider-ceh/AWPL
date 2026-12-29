<?php
/**
 * Marketing redirector on the trusted CDN host (cdn.vaultline.local).
 *
 * A classic OPEN REDIRECT: it 302-redirects to whatever ?next= says, with no
 * validation. Harmless-looking on its own, but combined with the Logo Import
 * whitelist (which trusts this host and follows redirects) it becomes an SSRF
 * filter bypass.
 *
 *   /go.php?next=http://internal-admin:8080/vault   ->   302 to an internal host
 */
$next = isset($_GET['next']) ? $_GET['next'] : '/';
header('Location: ' . $next, true, 302);
echo "Redirecting to " . htmlspecialchars($next, ENT_QUOTES) . " ...";
