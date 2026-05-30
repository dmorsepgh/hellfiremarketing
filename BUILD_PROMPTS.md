# Lead Gen Quiz Page — Prompt Chain

Reverse-engineered from the Hellfire Marketing software readiness page.
Built in ~90 minutes. Reusable for any industry.

**Live example:** https://hellfire.dmpgh.com/hellfire/software-ready.html  
**YouTube:** https://www.youtube.com/watch?v=WdAjj-5qvyw

---

## Prompt 1 — PRD (Run first. Get alignment before building.)

```
Build a lead generation funnel for [COMPANY NAME] in the [INDUSTRY] space.

The site has three sections on one HTML page managed with JS show/hide:
1. Landing page — hero copy left, visual right, trust signals, CTA button
2. Quiz — 11 scored questions, one at a time, progress bar, back/next navigation
3. Results — animated score ring 0-100, three tiers (Strong Fit / High Opportunity /
   Building the Foundation), personalized next steps per tier, retake and home buttons

Design: dark background (#08040f), purple accent (#7c3aed), blue highlight (#60a5fa).
Stack: single HTML file, vanilla JS, no frameworks, no build step.
Mobile responsive. Deploy to any static host.

The core value proposition: [YOUR ONE-LINE PITCH]
The quiz filters leads by asking about: [LIST YOUR 3-5 KEY QUALIFYING DIMENSIONS]
```

---

## Prompt 2 — Quiz Questions

```
Write 11 scored quiz questions for a [INDUSTRY] lead qualification funnel.

Each question needs:
- A direct question about operational pain
- 4 answer options (A/B/C/D) with labels and brief descriptions
- Score values: 0 (no pain) to 3 (maximum pain) per option

Cover these dimensions:
1. Cost of errors/rework
2. Manual task volume
3. Tool sprawl
4. Integration gaps
5. Client impact
6. Growth barrier
7. Scale ceiling
8. Previous software failures
9. Revenue range (for ROI calibration)
10. Urgency/timeline
11. Department bottleneck

Return as a JavaScript array matching this exact shape:
{ text, sub, opts: [{letter, label, desc, score}] }
```

---

## Prompt 3 — Results Tiers

```
Write three result tiers for the quiz. Each tier needs:
- Score range (0-34 = low, 35-64 = mid, 65-100 = high)
- Badge label with emoji
- H2 headline personalized with [name]
- 2-sentence paragraph explaining what the score means
- 4 concrete next steps with title and body

Tone: direct, no fluff. The high tier should make it clear they're leaving money
on the table. The mid tier: "you're at the tipping point." The low tier: honest —
"you're not ready yet and that's fine."

Industry context: [YOUR CONTEXT]
```

---

## Prompt 4 — Lead Capture + Security

```
Add lead capture to the quiz results page with:

1. Contact step before showing results (name, email, company, pain point)
2. Honeypot field (hidden, position absolute, off-screen) — bots fill it, humans don't
3. Time-on-page minimum check — reject submissions under 4 seconds
4. Double-submit prevention — disable button and set flag on first click
5. POST to [YOUR ENDPOINT] with: name, email, biz, pain, score, answers_summary,
   referrer, utm_source, utm_campaign, time_on_page_sec, submitted_at

After submit: show a confirmation message for 4 seconds, then hide.
```

---

## Prompt 5 — Polish Pass

```
Polish the page with:

1. Fun hover buttons — "Retake Assessment" and "Back to Home" with:
   - Spring physics transform (translateY + scale on hover)
   - Shimmer sweep effect using ::before pseudo-element
   - Different personality: retake = purple glow, home = frosted glass

2. Video pop-out modal triggered by a text link below the main CTA:
   - "▶ [VIDEO TITLE] — 90 sec" styled with a small circle play button
   - Dark overlay modal, video pauses when closed, closes on backdrop click

3. Below-fold sections after the hero:
   - "Sound Familiar?" — 4 pain point cards in a 2x2 grid with ✗ icons
   - "What You Get" — 4 feature cards with emoji icons
   - "How It Works" — 3-step horizontal layout
   - Each section separated by a divider, secondary CTA at bottom
```

---

## Prompt 6 — Deploy Checklist

```
The page is complete. Now:
1. Confirm all IDs used in JS match the DOM
2. Confirm no innerHTML with unsanitized user input (escape before render)
3. Replace any localhost/LAN IP endpoints with production URLs
4. Add honeypot field validation server-side (not just client-side)
5. Add a nav bar with logo and a link to [YOUR MAIN SITE]
6. Test: submit the form, confirm lead fires to your endpoint
7. Test: fill the honeypot field, confirm submission is silently dropped
```

---

## Notes

- **Scoring:** denominator uses only answered questions — skipped questions don't deflate the score
- **Bot protection:** honeypot + 4-second minimum time on page + server-side validation
- **Double-submit:** `_submitting` flag blocks rapid clicks from firing duplicate POSTs
- **The visual:** replaced with an interactive robot (see robot.html) via iframe — swap for any visual
- **Lead server:** Python script at port 8096, fires Pushover on every real submission, logs to JSONL

---

*Built by Hellfire Marketing · hellfiremarketing.com · Brought to you by Drake & Carter*
