# NAAS Developers — website handover

**Site:** https://naasdeveloperspk.com  
**Stack:** Laravel · Blade · MySQL · Hostinger · GitHub Actions  
**Admin:** https://naasdeveloperspk.com/admin/login  

---

## What you can do without a developer

| Task | Where |
|------|--------|
| Add / edit / unpublish a project | Admin → Projects (Content, FAQs, SEO, SEO Audit) |
| Add / edit a service | Admin → Services |
| Update any static or resource page | Admin → Pages |
| Add / edit / unpublish an Insight article | Admin → Insights |
| Review contact form submissions | Admin → Inquiries |
| Review tour bookings | Admin → Tour Data |
| Change logo, favicon, phones, address, socials | Admin → Settings |
| Change username, email or password | Admin → Account |

Sign in with username `admin` or email `admin@gmail.com`. Use **Forgot password?** if needed. Admin login values are kept in the server `.env` (`ADMIN_EMAIL` / `ADMIN_PASSWORD`, optional `ADMIN_USERNAME`). **Change the password after first login.**

Every project, service, page, insight and villa uses the same editor: **Content · FAQs · SEO · SEO Audit**. The audit score is an on-page completeness score out of 100. It does not claim a Google ranking.

---

## Projects

1. Open **Projects** → **New project** (or Edit).
2. Fill title, location, size, summary, optional body.
3. Set type: residential or commercial.
4. Scope tags: comma-separated (e.g. `residential, turnkey, finishing`).
5. Check **Published** and optionally **Featured on home**.
6. Upload **cover** + **gallery** images (clears placeholder automatically). See `docs/MEDIA_WAITING_LIST.md`.
7. Save. Public URL: `/projects/{slug}`.

## Villas

1. Admin → **Villas** — create listings as inventory arrives.
2. Leave **Published** off until ready (keeps `/villas` hidden).
3. Follow `docs/VILLAS_LAUNCH_CHECKLIST.md` before going live.

---

## Insights

1. Open **Insights** → **New insight**.
2. Title, category (Planning / Finishing / Process / Renovation), excerpt, body.
3. Body: separate paragraphs with a blank line.
4. Optional related service slug (e.g. `complete-construction`) and project slug (e.g. `bahria-enclave-residence`) for internal links.
5. Check **Published**, set date, Save.
6. Public URLs: `/insights` and `/insights/{slug}`.

Launch set includes 7 articles (quotations, milestones, privacy layout, kitchen, renovation, finish samples, client portal).

---

## Inquiries and tour requests

- Contact form submissions appear under **Inquiries**.
- Tour form submissions appear under **Tour Data**, with intent, slot and party size.
- Open a record to read it, update status, add notes, or export CSV.
- Email notifications go to the notification inbox in **Settings** (confirm that inbox is monitored).
- WhatsApp remains the fast path for many clients — keep the FAB number current in Settings.

---

## Client Portal

The marketing site only **links out** to Remoff:  
https://naas.remoffsystem.com/  

Portal accounts, progress photos and financials are managed in Remoff — not in this admin.

---

## Analytics & Search Console (client actions)

1. Create a **GA4** property for `naasdeveloperspk.com`.
2. Put the measurement ID in **Admin → Settings**, or in production `.env` as `NAAS_GA4_MEASUREMENT_ID`.
3. In **Google Search Console**, add the domain (or URL-prefix) property.
4. Submit sitemap: `https://naasdeveloperspk.com/sitemap.xml`.

Until a GA4 ID is saved, no analytics script is loaded.

Optional Meta Pixel can also be set in Settings.

Tracked clicks (when GA4 is live): `whatsapp_click`, `cta_contact`, `cta_projects`, `select_project`, `portal_login_click`, `generate_lead`.

Content rhythm: `docs/CONTENT_OPS_PLAYBOOK.md`.

---

## Deployments

- Push to `main` runs GitHub Actions: tests → SSH deploy → Vite asset upload.
- Deploy runs migrations and seeds projects, posts, the admin user, and CMS content. CMS seed creates missing records only, so later admin edits are kept.
- Do **not** put secrets in the repo; keep them in Hostinger `.env` and GitHub Actions secrets.

---

## Credentials checklist (client owns)

| Access | Owner | Notes |
|--------|--------|------|
| Hostinger hosting / SSH / MySQL | Client | Keep backup schedule on |
| GitHub repo | Client + developer | Protect `main` if preferred |
| `/admin` login | Client | Change default password |
| Remoff portal | Client | Separate from this site |
| GA4 | Client | Add ID to `.env` |
| Google Search Console | Client | Submit sitemap |
| Domain DNS / SSL | Client (Hostinger) | Confirm HTTPS |

---

## Support boundaries

**In scope for this site:** marketing pages, projects, insights, contact leads, SEO basics.  
**Out of scope here:** Remoff portal features, society approvals paperwork, quotation engineering.

Phase 4 backlog (typical): real project photography, villa inventory pages, conversion tweaks, ongoing Insights cadence.
