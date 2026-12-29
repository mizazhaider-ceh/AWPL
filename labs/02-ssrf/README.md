# Lab 02 — SSRF (Server-Side Request Forgery)

> **Course mapping:** *Web Pentesting Advanced — "Fundamentals: Continued — SSRF"* (Johan Caluwé).
> This lab reproduces the four exercises Johan assigns **and** adds the extra
> techniques he demonstrates in the slides: cloud metadata (IMDS), `file://` and
> non-HTTP schemes, localhost-bypass encodings, and blind / out-of-band SSRF.

| Lecture item | Mission here |
|---|---|
| Lab: Basic SSRF against the local server | **M1** |
| Lab: Basic SSRF against another back-end system | **M2** |
| Lab: SSRF with blacklist-based input filter | **M3** |
| Lab: SSRF with filter bypass via open redirection | **M4** |
| *(extra)* Cloud metadata — AWS `169.254.169.254` | **M5** |
| *(extra)* "Not limited to HTTP" — `file://` | **M6** |
| *(extra)* Blind SSRF + OOB services (interactsh/collaborator) | **M7** |

---

## 🎬 Scenario

**Vaultline** is a payments SaaS. Engineers use its **Integrations Console** to
test webhooks, preview links, import partner logos and monitor endpoints — all
of which make the **server fetch a URL you supply**. The console runs inside
Vaultline's cloud VPC and is trusted to reach internal-only services. That trust
is what you'll abuse.

```
        you ──HTTP──▶  web (Integrations Console)  ──┐  can reach, you can't:
   127.0.0.1:8088                                    ├─▶ internal-admin   (10.31.0.10)
                                                      ├─▶ metadata.internal (10.31.0.20, fake IMDS)
                                                      ├─▶ its own loopback  (127.0.0.1 admin/metrics)
                                                      └─▶ collaborator      (OOB listener)
```

Only `web` is published to your machine. **Everything else is reachable only by
making `web` request it for you** — that is the whole lab.

---

## 🚀 Start

```bash
cd labs/02-ssrf
docker compose up --build
```
Open <http://127.0.0.1:8088>. (Host port defaults to **8088** to dodge Burp's
8080; change `WEB_PORT` in [`.env`](.env) if needed.) For the blind mission,
watch callbacks with:
```bash
docker compose logs -f collaborator
```
Stop: `docker compose down`. Reset: `docker compose down && docker compose up --build --force-recreate`.

**Without Docker:** `sudo ./run-without-docker.sh` (reproduces the same hostnames on loopback; see the script header).

---

## 🛡️ Safety

Every port is bound to **`127.0.0.1` only**; the vulnerable code and the mock
internal services run **inside disposable containers**; the "cloud credentials"
in the metadata service are **fake**. Still — this app fetches arbitrary URLs by
design. Keep it **local and disposable**; never expose it to a network.

---

## 🎯 Missions

Flags look like `AWPL{...}`. Hints are collapsed; full solutions in
[`solution/WALKTHROUGH.md`](solution/WALKTHROUGH.md).

### M1 — Basic SSRF against the local server → `flag1`
The **Webhook Tester** (`/fetch.php`) fetches any URL you give it. There's an
admin page bound to loopback (`/admin.php`, 403 from your browser). Reach it
*through the server*.
<details><summary>Hint</summary>Point the tester at <code>http://127.0.0.1/admin.php</code>. The request now comes from the server, so the loopback check passes.</details>

### M2 — Basic SSRF against another back-end → `flag2`
There's an internal ops backend at `internal-admin:8080` that isn't published.
Read its dashboard.
<details><summary>Hint</summary><code>http://internal-admin:8080/</code> in the Webhook Tester. (You can also scan the <code>10.31.0.0/24</code> range.)</details>

### M3 — Blacklist filter bypass → `flag3`
**Link Preview** (`/preview.php`) blocks `localhost`/`127.0.0.1`. Reach the
loopback-only `/metrics.php` anyway.
<details><summary>Hint</summary>127.0.0.1 has many spellings the blacklist misses: <code>127.1</code>, <code>0.0.0.0</code>, <code>2130706433</code> (decimal), <code>0x7f.0.0.1</code>, <code>[::]</code>.</details>

### M4 — Whitelist bypass via open redirect → `flag4`
**Logo Import** (`/import.php`) only accepts URLs on `cdn.vaultline.local` — but
it follows redirects, and that host has an open redirect (`/go.php?next=`).
Reach `internal-admin:8080/vault`.
<details><summary>Hint</summary><code>http://cdn.vaultline.local/go.php?next=http://internal-admin:8080/vault</code> — the host passes the whitelist, the 302 takes you internal.</details>

### M5 — Cloud metadata / IMDS → `flag5`
The box is a cloud instance. Steal the instance's IAM credentials from the
metadata service.
<details><summary>Hint</summary>In real AWS it's <code>http://169.254.169.254/latest/meta-data/…</code>; here the same tree is at <code>http://metadata.internal/latest/meta-data/iam/security-credentials/vaultline-role</code>. Use the Webhook Tester.</details>

### M6 — Non-HTTP scheme (`file://`) → `flag6`
"SSRF is not limited to HTTP." Read a local secret off the server's disk.
<details><summary>Hint</summary><code>file:///opt/vaultline/secret.key</code> in the Webhook Tester. Try <code>file:///etc/passwd</code> too.</details>

### M7 — Blind SSRF, out-of-band → `flag7`
**Uptime Monitor** (`/monitor.php`) fetches your URL but shows **no output**.
Prove execution out-of-band — and notice what the server reveals about itself.
<details><summary>Hint</summary>Point it at <code>http://collaborator:9001/anything</code> and read <code>docker compose logs collaborator</code>. Look closely at the monitor's <b>User-Agent</b>.</details>

---

## 🔎 Extra techniques to try (from the slides)

- **Scan the internal network:** sweep `http://10.31.0.1..30/` through the Webhook Tester and compare responses/timing.
- **IMDSv2 contrast:** M5 works because this mock is IMDSv1-style (plain GET). Real AWS IMDSv2 needs a `X-aws-ec2-metadata-token` header first — SSRF usually can't set headers, which is the point of the mitigation.
- **URL-parser tricks:** try `http://cdn.vaultline.local@internal-admin:8080/` and `#` fragments against Logo Import — see why `parse_url`-based whitelists react differently than substring checks.

---

## 🟢 Remediation

Hardened reference fetcher: [`fixed/fetch.php`](fixed/fetch.php). It layers
(1) a scheme allow-list (kills `file://`), (2) a **post-DNS** private/loopback/
link-local IP block (kills `127.1`, decimal IPs, `metadata.internal`, and DNS
rebinding), (3) **no redirect following** (kills the open-redirect pivot), and
(4) ideally a host allow-list. Blocking the *string* `127.0.0.1` is never enough.

---

## ✅ Flag checklist

- [ ] `flag1` — SSRF to the local server (loopback admin)
- [ ] `flag2` — SSRF to another internal back-end
- [ ] `flag3` — blacklist filter bypass (encoded localhost)
- [ ] `flag4` — whitelist bypass via open redirect
- [ ] `flag5` — cloud metadata / IMDS credential theft
- [ ] `flag6` — `file://` local file read
- [ ] `flag7` — blind SSRF confirmed out-of-band
