# Hellfire Marketing — AI-Built Lead Gen Funnel

> Built in ~90 minutes using Claude Code while watching another developer spend 12 hours building the same thing live on stream.

**Live demo:** https://hellfire.dmpgh.com/hellfire/software-ready.html  
**YouTube:** https://www.youtube.com/watch?v=WdAjj-5qvyw  
**Built by:** [Hellfire Marketing](https://hellfiremarketing.com) · Doug Morse

---

## What's In Here

| File | What it does |
|------|-------------|
| `software-ready.html` | Full lead gen funnel — landing page, 11-question scored quiz, results |
| `robot.html` | Interactive 3D robot with inverse kinematics mouse tracking |
| `index.html` | Main Hellfire Marketing site |
| `PROJECT_CONTEXT.md` | Full project context — drop into any LLM to resume or extend |
| `BUILD_PROMPTS.md` | 6-prompt chain to rebuild this for any industry |
| `SECURITY.md` | Security model, known gaps, pre-production checklist |

---

## The Quiz Page

A complete lead generation funnel in a single HTML file:

- **Landing page** with hero copy, interactive robot on the right, video pop-out modal
- **11-question scored quiz** — one question at a time, progress bar, answer state preserved
- **3-tier scored results** — Strong Fit / High Opportunity / Building the Foundation
- **Lead capture** with bot protection (honeypot + time check + double-submit prevention)
- **Below-fold sections** — Sound Familiar, What You Get, How It Works

No frameworks. No build step. Single HTML file with vanilla JS.

---

## The Robot

`robot.html` is a standalone interactive robot with:

- **Inverse kinematics** — arms track your mouse cursor using law of cosines (2-joint IK)
- Elbow bends naturally as arm raises, fingers curl when reaching, splay at rest
- Arms fall back to sides with gravity-like lerp when cursor leaves range
- Wave animation via "Say hi to the robot" button
- Full 3D SVG with gradient shading (light source top-left)
- Embed mode: add `?embed=1` to hide copy/nav for iframe use

---

## Rebuild It For Your Industry

See [`BUILD_PROMPTS.md`](BUILD_PROMPTS.md) for the 6-prompt chain.

The short version:
1. Define your industry and qualifying dimensions
2. Generate 11 scored quiz questions
3. Write 3 result tiers with personalized copy
4. Add lead capture + bot protection
5. Polish (hover buttons, video modal, below-fold sections)
6. Deploy checklist

---

## Deploy It

The page is static HTML — deploy anywhere:

```bash
# Netlify drag and drop
# Vercel: vercel deploy
# GitHub Pages: push to gh-pages branch
# Any web server: just copy the HTML file
```

For lead capture, update the POST endpoint in `submitContact()`:
```javascript
fetch('https://YOUR-ENDPOINT', { ... })
```

For the robot to work in the quiz page, both files need to be in the same directory.

---

## What It Cost

| Item | Cost |
|------|------|
| Quiz page | $0.00 |
| Robot with IK | $0.00 |
| 3 explainer videos | $0.00 |
| Security review (Claude + Codex) | $0.00 |
| Total | $0.00 |

Built with [Claude Code](https://claude.ai/code) by Anthropic.

---

## Context File

[`PROJECT_CONTEXT.md`](PROJECT_CONTEXT.md) is a complete handoff document. Drop it into any LLM — ChatGPT, Gemini, Claude, anything — and it can pick up the project, extend it, or rebuild it from scratch.

---

## Learn to Build Like This

AI Foundations — the community where this kind of work gets built every week:  
https://www.skool.com/ai-foundations/about?ref=a9a787bcc7f846e5a81ba41e85a9b7ab

---

*Hellfire Marketing · hellfiremarketing.com · Brought to you by Drake & Carter*
