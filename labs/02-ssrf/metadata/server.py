#!/usr/bin/env python3
"""
AWPL Lab 02 — fake cloud instance-metadata service (IMDS).

Mimics the AWS metadata endpoint that Johan shows on the "Cloud based systems"
slide. In a real AWS box this lives at http://169.254.169.254/ (link-local). We
serve the same tree under the DNS name `metadata.internal` on the lab network so
it works cross-platform and offline. The credentials are FAKE.

Exploit target (IMDSv1 style — a plain GET, no token header required):
    /latest/meta-data/iam/security-credentials/vaultline-role
"""
from http.server import BaseHTTPRequestHandler, ThreadingHTTPServer
import json

PORT = 80
ROLE = "vaultline-role"

TREE = {
    "/latest/meta-data/": "ami-id\nhostname\niam/\ninstance-id\nlocal-ipv4\nmac\nplacement/\n",
    "/latest/meta-data/instance-id": "i-0a1b2c3d4e5f67890",
    "/latest/meta-data/local-ipv4": "10.31.0.20",
    "/latest/meta-data/iam/": "security-credentials/\n",
    "/latest/meta-data/iam/security-credentials/": ROLE + "\n",
}

CREDS = {
    "Code": "Success",
    "Type": "AWS-HMAC",
    "AccessKeyId": "ASIAV4ULTL1NEF4KE99",
    "SecretAccessKey": "wJalrXUtnFEMI/K7MDENG/bPxRfiCYFAKEKEY42",
    "Token": "IQoJb3JpZ2luX2VjE…FAKE…SESSION…TOKEN…",
    "Expiration": "2030-01-01T00:00:00Z",
    "_note": "AWPL{cl0ud_m3t4d4t4_1md5_cr3ds_st0l3n}",
}


class H(BaseHTTPRequestHandler):
    def _send(self, body, ctype="text/plain", code=200):
        data = body.encode()
        self.send_response(code)
        self.send_header("Content-Type", ctype)
        self.send_header("Content-Length", str(len(data)))
        self.send_header("Server", "EC2ws")
        self.end_headers()
        self.wfile.write(data)

    def do_GET(self):
        p = self.path.split("?")[0]
        if p in ("/", "/latest/", "/latest/meta-data"):
            self._send(TREE["/latest/meta-data/"])
        elif p == "/latest/meta-data/iam/security-credentials/" + ROLE:
            self._send(json.dumps(CREDS, indent=2), "application/json")
        elif p in TREE:
            self._send(TREE[p])
        else:
            self._send("Not found\n", code=404)

    def log_message(self, *a):
        print(f"[metadata] {self.command} {self.path}", flush=True)


if __name__ == "__main__":
    print(f"[metadata] fake IMDS on 0.0.0.0:{PORT}", flush=True)
    ThreadingHTTPServer(("0.0.0.0", PORT), H).serve_forever()
