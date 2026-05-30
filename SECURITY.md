# Hellfire Marketing — Security & Production Readiness Notes

## Current Status: Demo / Evaluation

This site is intentionally in demo mode. Not yet a production deployment.

---

## What's Protected Now

| Layer | Status | Notes |
|-------|--------|-------|
| Anthropic API key | ✅ Secured | Stored at `/volume1/docker/.env.anthropic` on NAS — not in code, not in git |
| XSS in chat output | ✅ Fixed | HTML escaped before render in aif-chat.html |
| Server-side auth on chat.php | ✅ Added | Passcode validated server-side, not just client-side |
| LAN IPs in public pages | ✅ Fixed | All lead endpoints now route through `hellfire.dmpgh.com/lead` |
| Honeypot field | ✅ Active | Hidden field on all lead forms — bots fill it, submission dropped |
| Time-on-page check | ✅ Active | Min 4 seconds on page before submission accepted |
| live_transcribe.py crash | ✅ Fixed | `summary_file` initialized when `--output` flag used |

---

## Known Gaps — Do Before Going Production

### High
- [ ] **Rate limiting** — add max 5 submissions per IP per hour to the Python lead server (port 8096). 10-minute fix when ready.
- [ ] **CAPTCHA** — for sophisticated bots that wait and fill forms slowly. hCaptcha free tier is the easiest drop-in.
- [ ] **IP blocking** — repeat offenders not currently banned. Can be added to lead server.

### Medium
- [ ] **Missing video assets** — `agent_to_empire_360p.mp4`, `aif-promo-360p.mp4`, `aif-youtube-funnel-360p.mp4` referenced in index.html but not deployed to NAS
- [ ] **Missing image assets** — `hellfire_logo_v3.png`, `hellfire_logo_v9.png`, `hellfire_apache.png` referenced but missing
- [ ] **Missing page** — `prompt-injection.html` linked in nav but doesn't exist
- [ ] **Google Sheets** — lead submissions not yet flowing to Sheets (waiting on service account share + Sheet ID wired up)
- [ ] **Cloudflare tunnel auto-restart** — hellfire proxy scripts (`hellfire_proxy.py`, `score_proxy.py`, `lead_server.py`) start manually and don't survive reboot. Add to `~/start_all.sh`.

### Low
- [ ] **passcode in JS** — `aif-chat.html` still exposes passcode client-side (`const PASSCODE = "AIF2026"`). Server now validates it too, so burning API credits is blocked. But the passcode itself is visible to anyone who views source. Acceptable for a community demo.
- [ ] **`golem.html` / `ai-audit.html`** — demo pages, LAN IPs fixed, but these have no bot protection on their forms.

---

## Architecture Notes

- Lead server: `python3 /tmp/lead_server.py` — port 8096 on M4 Pro
- Hellfire proxy: `python3 /tmp/hellfire_proxy.py` — port 9080, routes `hellfire.dmpgh.com` → NAS + `/lead` → lead server
- Score proxy: `python3 /tmp/score_proxy.py` — port 9081, ready for `score.hellfiremarketing.com` once DNS is added
- Cloudflare tunnel: `cloudflared --config ~/.cloudflared/config.yml tunnel run`
- Leads logged to: `~/Documents/hellfire_leads.jsonl`
- Pushover fires on every real lead submission
