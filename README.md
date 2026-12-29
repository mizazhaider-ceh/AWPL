# AWPL — Advanced Web Pentesting Labs

Hands-on, self-contained, intentionally-vulnerable labs built from the
**Web Pentesting Advanced** course. Each lecture becomes a lab: a realistic
target you attack locally, a mission with flags, a full walkthrough, and the
fixed/secure version so you learn the defense too.

Built and maintained by **[@mizazhaider-ceh](https://github.com/mizazhaider-ceh)** · PenTrix.

> ⚠️ **Every lab here is deliberately insecure.** Run them **only** on your own
> machine, bound to `localhost`, ideally inside Docker or a disposable VM. Never
> deploy a lab to a server, VPS, or anything reachable from a network you don't
> fully control.

---

## 📚 Labs

| # | Lab | Topic | Based on | Status |
|---|-----|-------|----------|--------|
| 01 | [RCE / Command Injection](labs/01-rce-command-injection/) | OS command injection → GET/POST RCE, reverse shell, socket shell (no `nc -e`), blind/OOB exfil, detection, remediation | *Shells / Exploiting RCE* | ✅ Ready |
| 02 | [SSRF](labs/02-ssrf/) | Server-Side Request Forgery → local & back-end SSRF, blacklist & open-redirect filter bypass, cloud metadata (IMDS), `file://`, blind/OOB | *Fundamentals: SSRF* | ✅ Ready |

*(More labs land here as the course continues — one folder per lecture.)*

**🌐 Landing page:** a front-door website for the whole collection lives in
[`docs/`](docs/). Publish it with **Settings → Pages → Deploy from branch →
`main` / `/docs`**. Every lab's host port defaults to **8088** (not 8080), so the
labs start even while Burp Suite is running — override `WEB_PORT` in a lab's `.env`.

---

## 🧰 Prerequisites

- **Docker + Docker Compose** (recommended) — or PHP 7.4+ for the no-Docker fallback.
- A terminal with `curl`, `nc` (netcat), and optionally `dig`, plus an intercepting
  proxy (Burp Suite / OWASP ZAP) for the POST exercises.
- Works from your host, a Linux VM, or **WSL** — whatever you prefer as the
  "attacker" box.

## ▶️ Quick start

```bash
git clone https://github.com/mizazhaider-ceh/AWPL.git
cd AWPL/labs/01-rce-command-injection
docker compose up --build
# open http://127.0.0.1:8088  and follow that lab's README
```

Each lab's own `README.md` has the scenario, how to run it, and the missions.

---

## 🗂️ How labs are structured

Every lab is a standalone folder under `labs/`, so you can run, reset, or delete
one without touching the others:

```
labs/NN-short-name/
├── README.md              # scenario, how to run, missions + flags, safety
├── docker-compose.yml     # one command to launch; everything bound to 127.0.0.1
├── *.Dockerfile           # the target (and any helper services)
├── app/                   # the intentionally vulnerable application
├── fixed/                 # the hardened/patched version (learn the defense)
├── solution/WALKTHROUGH.md# full step-by-step answer key (spoilers)
├── flags/                 # the AWPL{...} flags, planted at build time
└── run-without-docker.sh  # host / WSL fallback
```

**Design principles**
- 🏢 *Realistic, not a checklist* — bugs live inside believable apps, the way they
  do in real engagements.
- 🎯 *Faithful to the lecture* — every technique the lecturer teaches is reproducible
  here, with a mapping table in the lab README.
- 🧪 *Attack **and** defend* — each lab ships the fix, so you can write better reports.
- 🔒 *Safe by construction* — localhost-only, containerised, disposable, offline.

---

## ⚖️ Legal / ethics

These labs exist for **authorised, educational security testing on systems you own**.
Command injection, reverse shells, and exfiltration against systems you don't have
explicit written permission to test are illegal. Keep it in the lab.
