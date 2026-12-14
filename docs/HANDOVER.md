# NAAS Developers — website handover

**Site:** https://naasdeveloperspk.com  
**Stack:** Laravel · Blade · MySQL · Hostinger · GitHub Actions  
**Admin:** https://naasdeveloperspk.com/admin/login  

---

## What you can do without a developer

| Task | Where |
|------|--------|
| Add / edit / unpublish a project | Admin → Projects |
| Add / edit / unpublish an Insight article | Admin → Insights |
| Review and update enquiry status | Admin → Leads |
| Change WhatsApp / NAP / portal URL | Hosting `.env` (ask developer) or request a change |

Default admin credentials are in the server `.env` (`ADMIN_EMAIL` / `ADMIN_PASSWORD`). **Change the password after first login.**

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

## Leads (contact form)

- New enquiries appear under **Leads** with status `new`.
- Open a lead to read the message, mark contacted / closed.
- Email notifications go to `LEAD_NOTIFICATION_EMAIL` (confirm inbox is monitored).
- WhatsApp remains the fast path for many clients — keep the FAB number current.

---

## Client Portal

The marketing site only **links out** to Remoff:  
https://naas.remoffsystem.com/  

Portal accounts, progress photos and financials are managed in Remoff — not in this admin.

---

## Analytics & Search Console (client actions)

1. Create a **GA4** property for `naasdeveloperspk.com`.
2. Put the measurement ID in production `.env`:
   ```
   NAAS_GA4_MEASUREMENT_ID=G-XXXXXXXXXX
   ```
3. Clear config cache on the server (`php artisan config:cache`) or redeploy.
4. In **Google Search Console**, add the domain (or URL-prefix) property.
5. Submit sitemap: `https://naasdeveloperspk.com/sitemap.xml`.

Until `NAAS_GA4_MEASUREMENT_ID` is set, no analytics script is loaded.

Optional Meta Pixel: `NAAS_META_PIXEL_ID=…` (fires PageView + Lead on form success).

Tracked clicks (when GA4 is live): `whatsapp_click`, `cta_contact`, `cta_projects`, `select_project`, `portal_login_click`, `generate_lead`.

Content rhythm: `docs/CONTENT_OPS_PLAYBOOK.md`.

---

## Deployments

- Push to `main` runs GitHub Actions: tests → SSH deploy → Vite asset upload.
- Deploy runs migrations and re-seeds projects, posts, and admin user (idempotent updateOrCreate).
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
