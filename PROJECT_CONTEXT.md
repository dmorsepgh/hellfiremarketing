# Hellfire Marketing — Software Readiness Quiz Page
## Full Project Context for Any LLM

Drop this file into any LLM session to resume work on this project with full context.

---

## What This Is

A lead generation funnel built in ~90 minutes while watching another developer spend 12 hours building the same thing live on stream. The contrast became the content.

**Live URL:** https://hellfire.dmpgh.com/hellfire/software-ready.html  
**YouTube:** https://www.youtube.com/watch?v=WdAjj-5qvyw  
**Main site:** https://hellfire.dmpgh.com/ (proxies to NAS at dmpgh.synology.me/hellfire/)

---

## What Was Built

### The Page (`software-ready.html`)
- **Landing page** — dark purple hero, copy left, interactive robot iframe right
- **11-question scored quiz** — one question at a time, progress bar, back/next, answer state preserved
- **Results page** — animated score ring 0-100, 3 tiers with personalized copy and next steps
- **Lead capture** — contact step before showing results, bot protection, Pushover alert on submit
- **Below-fold sections** — Sound Familiar cards, What You Get cards, How It Works steps
- **Video pop-out modal** — triggered by text link, pauses on close
- **Fun hover buttons** — spring physics, shimmer sweep, retake + home
- **Deployed** via Cloudflare tunnel to hellfire.dmpgh.com

### The Robot (`robot.html`)
- Full 3D SVG robot with gradient shading (light source top-left)
- **Inverse kinematics** — arms track mouse cursor using 2-joint IK (law of cosines)
- Elbow bends naturally as arm raises
- Fingers curl when arm is reaching, splay when resting
- Arms fall back to sides with gravity-like lerp when cursor leaves range
- Wave animation triggered by "Say hi to the robot" button
- Embed mode: `?embed=1` hides copy/nav for iframe use
- **Deployed** to NAS, embedded in software-ready.html via iframe

### Lead Capture System
- Python server on M4 Pro port 8096
- Receives POSTs from public pages via Cloudflare tunnel at `hellfire.dmpgh.com/lead`
- Validates: honeypot field empty + minimum 4 seconds on page
- Fires Pushover notification on every real lead
- Logs all leads to `~/Documents/hellfire_leads.jsonl`
- Admin view: `dmpgh.synology.me/hellfire/leads_admin.php?key=hellfire2026`

---

## Technical Architecture

```
User → hellfire.dmpgh.com (Cloudflare tunnel)
         ├── /hellfire/* → hellfire_proxy.py (port 9080) → NAS:80 → /var/services/web/hellfire/
         └── /lead       → hellfire_proxy.py (port 9080) → lead_server.py (port 8096)

M4 Pro services:
  - lead_server.py     :8096  — lead capture + Pushover
  - hellfire_proxy.py  :9080  — proxies hellfire.dmpgh.com to NAS with correct Host header
  - score_proxy.py     :9081  — ready for score.hellfiremarketing.com (needs DNS CNAME)
  - cloudflared        — Cloudflare tunnel, config at ~/.cloudflared/config.yml

NAS web root: /var/services/web/hellfire/ (= /volume3/web/hellfire/)
```

### Key Files
| File | Location | Purpose |
|------|----------|---------|
| `software-ready.html` | NAS hellfire/ | Main quiz page |
| `robot.html` | NAS hellfire/ | Interactive robot (also standalone) |
| `chat.php` | NAS hellfire/ | AI Foundations chat (passcode: AIF2026) |
| `aif-chat.html` | NAS hellfire/ | Chat UI |
| `leads_admin.php` | NAS hellfire/ | Lead admin view |
| `lead_server.py` | /tmp/ on M4 Pro | Lead POST receiver |
| `hellfire_proxy.py` | /tmp/ on M4 Pro | Cloudflare → NAS proxy |
| `BUILD_PROMPTS.md` | NAS hellfire/ | 6-prompt rebuild chain |

---

## Security Model

| Layer | Status | Notes |
|-------|--------|-------|
| Anthropic API key | ✅ Secured | `/volume1/docker/.env.anthropic` on NAS — not in code |
| XSS | ✅ Fixed | HTML escaped before innerHTML in all chat/quiz output |
| Server-side auth | ✅ Added | chat.php validates passcode server-side |
| LAN IPs | ✅ Fixed | All public pages POST to `hellfire.dmpgh.com/lead` |
| Honeypot | ✅ Active | Hidden field, bots fill it, submission dropped |
| Time check | ✅ Active | Min 4 seconds on page |
| Double-submit | ✅ Fixed | `_submitting` flag + button disabled on first click |
| Score deflation | ✅ Fixed | Denominator uses only answered questions |

**Known gaps (pre-production):**
- No rate limiting on lead endpoint (5/IP/hour recommended)
- `$VALID_CODE` hardcoded in chat.php (move to env var)
- Missing assets: `agent_to_empire_360p.mp4`, `aif-promo-360p.mp4`, `prompt-injection.html`
- Proxy scripts don't survive reboot — add to `~/start_all.sh`

---

## The Prompt Chain (6 prompts to rebuild from scratch)

### Prompt 1 — PRD
```
Build a lead generation funnel for [COMPANY] in [INDUSTRY].
Three sections in one HTML page (show/hide with JS):
1. Landing — hero copy left, visual right, trust signals, CTA
2. Quiz — 11 scored questions, one at a time, progress bar, back/next
3. Results — animated score ring, 3 tiers, personalized next steps

Design: dark (#08040f), purple (#7c3aed), blue highlight (#60a5fa)
Stack: single HTML file, vanilla JS, no frameworks, no build step
Value prop: [ONE-LINE PITCH]
Quiz qualifies on: [3-5 KEY DIMENSIONS]
```

### Prompt 2 — Quiz Questions
```
Write 11 scored questions for [INDUSTRY] lead qualification.
Each: question, 4 options with label/desc, scores 0-3 (0=no pain, 3=max pain)
Cover: errors/rework cost, manual task volume, tool sprawl, integration gaps,
client impact, growth barrier, scale ceiling, software failures, revenue range,
urgency, department bottleneck
Return as JS array: { text, sub, opts: [{letter, label, desc, score}] }
```

### Prompt 3 — Results Tiers
```
Write 3 result tiers: 0-34 low, 35-64 mid, 65-100 high
Each needs: badge+emoji, headline with [name], 2-sentence paragraph, 4 next steps
Tone: direct. High = "leaving money on the table". Mid = "tipping point". 
Low = "not ready yet, that's fine"
Industry: [CONTEXT]
```

### Prompt 4 — Lead Capture + Security
```
Add lead capture before results: name, email, company, pain point
Security: honeypot (hidden, off-screen), 4-second minimum time check,
double-submit prevention flag
POST to [ENDPOINT]: name, email, biz, pain, score, answers_summary,
referrer, utm_source, utm_campaign, time_on_page_sec, submitted_at
Confirmation message 4 seconds then hide
```

### Prompt 5 — Polish
```
Add:
1. Fun hover buttons (retake + home) — spring physics, shimmer sweep
2. Video pop-out modal — text link trigger, dark overlay, pauses on close
3. Below-fold: Sound Familiar 2x2 grid, What You Get cards, How It Works steps
```

### Prompt 6 — Deploy Checklist
```
Verify: all JS IDs match DOM, no raw innerHTML with user input,
no LAN IPs in public pages, honeypot validated server-side.
Add nav bar with logo + main site link.
Test full form submit flow.
```

---

## Videos Produced

| Filename | Title | Duration |
|----------|-------|---------|
| `hellfire_coding_extinct_20260529_2118.mp4` | Traditional Coding Is Extinct | 99s |
| `hellfire_how_we_built_it_20260530_1120.mp4` | How We Built This in 12 Minutes | 114s |
| `hellfire_how_it_happened_20260530_1147.mp4` | How It Happened: AI Built This in 90 Min | 157s |

All rendered via `~/KnockOff/fundraiser_generator.py`, $0.00 each.  
Location: `~/Documents/Fundraiser Videos/`

---

## The AI Adoption Lexicon

Terms coined during this session — use them in content:

| Term | Form | Meaning |
|------|------|---------|
| **PALOISTIC** | Adjective | Calm, methodical, first-grade patient — no one left behind |
| **QUIRKISTIC** | Adjective | Building live, teaching while building — the stream IS the course |
| **BARTONYISM** | Doctrine | Stay one day ahead of your client using AI — you already solved it |
| **DOUGISM** | Doctrine | Describe it, AI builds it, done — no explanation, no stream |
| **KRKICISM** | Doctrine | Skilled, competent, hasn't made the AI pivot — still coding like 2019 |
| **SURRACHIAN** | Adjective | Embodies all doctrines, deploys the right one — the ceiling |

---

## Infrastructure Notes

**M4 Pro (192.168.4.41)** — primary dev machine  
**NAS (192.168.4.47)** — web server, n8n, storage  
**Cloudflare tunnel ID:** `6dfdf7b3-72d3-4ae2-aa10-523b7fd0f37e`  
**Tunnel config:** `~/.cloudflared/config.yml`  
**Pushover:** credentials at `~/.env.pushover`  
**Google Sheets SA:** `~/.gcp-sheets-sa.json` (sheet not yet wired for leads)  

**To restart proxies after reboot:**
```bash
python3 /tmp/hellfire_proxy.py &
python3 /tmp/score_proxy.py &
python3 /tmp/lead_server.py &
cloudflared --config ~/.cloudflared/config.yml tunnel run &
```

---

## What's Still Open

- [ ] Wire Google Sheets to leads (Sheet ID: `1b2Huia7Yp-pxxtBYJGYRBHa6L8Zc-hypMAHWhal3eyk`)
- [ ] Add proxy scripts to `~/start_all.sh` for reboot survival
- [ ] Add DNS CNAME for `score.hellfiremarketing.com` → `6dfdf7b3-72d3-4ae2-aa10-523b7fd0f37e.cfargotunnel.com`
- [ ] Rate limit lead endpoint (5/IP/hour)
- [ ] Build `prompt-injection.html` (linked in nav)
- [ ] Deploy missing video assets to NAS

---

*Hellfire Marketing · hellfiremarketing.com · Built by Doug Morse · Brought to you by Drake & Carter*
