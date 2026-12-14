# Content ops playbook — NAAS Developers

Cadence for keeping the marketing site authoritative after launch.

---

## Weekly — Insights

1. Pick one planning theme (quotations, milestones, layouts, finishing, renovation, portal).
2. Draft in Admin → **Insights** → New insight (or edit a draft).
3. Fill: title, category, excerpt, body (blank line between paragraphs).
4. Link related service slug + project slug when relevant.
5. Publish; share on Facebook/LinkedIn with the article URL.

Target: **1 Insight / week**.

---

## Biweekly — Portfolio touch

1. Review one project case study for accuracy (location, size, summary).
2. If new photos arrived: Admin → Projects → upload cover + gallery → uncheck placeholder if needed.
3. Optional: short LinkedIn post linking to `/projects/{slug}`.

Target: **≥ 50% of projects with real photos** (track on Admin dashboard “Real media”).

---

## Monthly — Conversion check

1. GA4: Home → Project → Contact funnel (once `NAAS_GA4_MEASUREMENT_ID` is set).
2. Events to review: `whatsapp_click`, `cta_contact`, `select_project`, `portal_login_click`, `generate_lead`.
3. Ship at most 1–2 CTA copy/placement tweaks per month.

---

## Villas

Keep villas **unpublished** until inventory is confirmed. Follow `docs/VILLAS_LAUNCH_CHECKLIST.md`.

---

## Deploy note

Production deploy re-runs `ProjectSeeder` / `PostSeeder` (updateOrCreate).  
**Project media** (`cover_path`, gallery, `is_placeholder_media`) is preserved on re-seed.  
Do not store secrets in the repo; keep GA4 / Meta Pixel IDs in Hostinger `.env`.
