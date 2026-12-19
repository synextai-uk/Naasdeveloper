# NAAS Developers — Advanced Admin Panel Plan

**Goal:** One modern admin where the NAAS team can update the entire public website without a developer: content, FAQs, SEO, media, settings, enquiries, and tour bookings.

**Site:** https://naasdeveloperspk.com  
**Admin URL:** https://naasdeveloperspk.com/admin  
**Stack (keep):** Laravel 13 · Blade · Vite · Tailwind 4 · MySQL / SQLite · Hostinger  
**Plan date:** 19 December 2026  
**Status:** Approved and implemented. See the live `/admin` for the working CMS.

---

## 0. How to read this document

This is the build plan for a **full website CMS**, not a restyle of the current lightweight admin.

- **Part 1** — what exists today, and what the new admin must replace.
- **Part 2** — product principles and visual system.
- **Part 3** — information architecture (sidebar, routes, dashboard).
- **Part 4** — login, forgot password, account, logout, branded emails.
- **Part 5** — the shared 4-tab editor (Content · FAQs · SEO · SEO Audit).
- **Part 6** — Projects CRUD.
- **Part 7** — Services CRUD.
- **Part 8** — Pages (every static / resource URL).
- **Part 9** — Insights and Villas (already on the site; upgrade to the same editor).
- **Part 10** — Inquiries.
- **Part 11** — Tour Data.
- **Part 12** — Settings.
- **Part 13** — data model, public-site wiring, SEO audit engine.
- **Part 14** — implementation phases, tests, deploy, and handover.

The 4-tab pattern requested for every editor:

```
[ Content ]  [ FAQs ]  [ SEO ]  [ SEO Audit ]
```

---

## 1. Current state (what we are replacing)

The public site is a full marketing + SEO property. The admin is a starter CMS.

| Area | Today | Gap |
|------|--------|-----|
| Login | Email + password + remember me, plain card | No password reveal, no forgot password, no branded emails, no username, no account page |
| Layout | Top nav: Projects, Insights, Villas, Leads | No sidebar, no search, no settings, no pages, no services |
| Projects | CRUD + cover/gallery + basic SEO title/description | No FAQs in DB, no tabbed editor, no SEO audit, no H1 / OG / schema / focus keyword |
| Services | Hard-coded in `config/naas.php` + `naas_content.php` | No admin CRUD at all |
| Static pages | Copy, titles, FAQs live in Blade + `config/naas.php`, `naas_content.php`, `naas_seo.php` | Admin cannot change Home, About, Process, Contact, cost guides, locations, etc. |
| FAQs | Config arrays + FAQ schema partial | Cannot add/reorder/edit FAQs per URL |
| SEO | Hard-coded `@section('title')` and `@section('meta_description')` | Only projects / posts / villas have two SEO fields |
| Leads | Contact + tour dumped into one `leads` table; tour fields stuffed into `message` | No dedicated Tour Data, incomplete structured tour fields |
| Settings | NAP, logo, social, analytics live in `.env` / config | Client must ask a developer to change phone, logo, social links |
| Mail | Plain-text lead email; `MAIL_MAILER=log` locally | No HTML templates, no password-reset mail |
| Insights / Villas | Working CRUD | Same missing 4-tab editor |

**Source of truth today**

- Database: `projects`, `project_images`, `posts`, `villas`, `leads`, `users`
- Files: `config/naas.php`, `config/naas_content.php`, `config/naas_seo.php`, Blade views, `public/images/logo-naas.png`

**Decision:** Keep a **custom Blade admin** (Filament was deferred in Phase 2). The 4-tab editor, SEO audit UI, and brand-matched design need a purpose-built interface. Stay on Laravel + Blade + a small amount of progressive JavaScript (tabs, repeaters, live SEO score, password toggle). No SPA rewrite.

---

## 2. Product principles

1. **One editor language everywhere.** Projects, Services, Pages, Insights, and Villas all use Content · FAQs · SEO · SEO Audit.
2. **Plain-language forms.** Labels a non-technical editor understands. Helper text under every non-obvious field. Character counters on SEO title and meta description.
3. **Save is safe.** Draft vs published, unsaved-change warning, success toasts, validation next to the field, confirm on delete.
4. **Preview before going live.** “View page” opens the public URL in a new tab. Unpublished items stay off the live site.
5. **Brand-matched, admin-dense.** Same NAAS palette (ink `#1c2b24`, accent gold `#c9b37a`, paper, cream) with a professional CMS layout: dark sidebar, sticky header, cards, tables, empty states.
6. **Mobile usable.** Sidebar collapses. Tables scroll. Editors stack. Login works on a phone.
7. **Everything public is configurable.** Logo, favicon, phones, address, socials, hours, WhatsApp message, analytics IDs, default SEO, notification inbox.
8. **Honest SEO score.** The audit is an **on-page completeness score out of 100**, with pass / warn / fail checks and fix suggestions. It is an editorial tool. It does not claim a Google ranking of 100.

---

## 3. Information architecture

### 3.1 Sidebar

```
NAAS Admin
────────────────
Overview
  Dashboard

Website
  Pages
  Projects
  Services
  Insights
  Villas
  Media

Inbox
  Inquiries          (badge: new)
  Tour Data          (badge: new)

System
  SEO Overview
  Settings
  Account

View website ↗
Log out
```

### 3.2 Admin routes (target)

| Method | Path | Purpose |
|--------|------|---------|
| GET/POST | `/admin/login` | Login |
| POST | `/admin/logout` | Logout |
| GET/POST | `/admin/forgot-password` | Request reset |
| GET/POST | `/admin/reset-password/{token}` | Set new password |
| GET | `/admin` | Dashboard |
| CRUD | `/admin/pages` | Static + resource pages (edit-only for system pages; create for nested collections) |
| CRUD | `/admin/projects` | Projects |
| CRUD | `/admin/services` | Services |
| CRUD | `/admin/posts` | Insights |
| CRUD | `/admin/villas` | Villas |
| GET | `/admin/media` | Media library |
| GET/PATCH | `/admin/inquiries` | Contact / site form submissions |
| GET/PATCH | `/admin/tours` | Tour bookings |
| GET | `/admin/seo` | Site-wide SEO overview |
| GET/PUT | `/admin/settings` | Brand, contact, social, SEO defaults, analytics, mail |
| GET/PUT | `/admin/account` | Username, email, password |

Existing `/admin/leads` becomes **Inquiries**. Tour submissions move to **Tour Data**. Old lead URLs redirect.

### 3.3 Dashboard (command centre)

Top row cards:

- New inquiries
- New tour requests
- Published projects / services / pages
- Average SEO score (and count of pages under 80)
- Media still on placeholders

Then:

- **Needs attention:** unpublished drafts, SEO score &lt; 70, missing cover images, missing FAQs, missing meta description
- **Recent inquiries** and **recent tours**
- **Quick actions:** New project, New service, Edit homepage, Open inquiries, Settings
- Last login time for the current admin

### 3.4 Shared list UI

Every index page:

- Search
- Filters (status, type, SEO score band)
- Sort
- Thumbnail, title, slug, status pill, SEO score pill, updated date
- Row actions: Edit · View · Duplicate (where it makes sense) · Delete
- Empty state with a primary “Create” button
- Pagination

---

## 4. Authentication, account, and emails

### 4.1 Login page (new, standalone — not the inner admin chrome)

Split layout on desktop:

- Left: brand panel (logo, tagline *Luxury. Precision. Permanence.*, short line “Website control centre”)
- Right: sign-in card

Fields and behaviour:

- **Username or email** (one field; match either)
- **Password** with **eye icon** to show / hide (accessible button, `aria-pressed`, keyboard)
- **Remember me** (maps to Laravel `remember` + existing `remember_token`)
- **Forgot password?** link
- Submit: “Sign in”
- Inline errors, no account enumeration on failed login (“These credentials do not match our records.”)
- Rate limit: 5 failed attempts / minute per IP + email
- Already-authenticated users hitting login go to dashboard
- `noindex, nofollow` on all admin pages

### 4.2 Forgot password (fully working)

Flow:

1. Admin enters email.
2. If the email exists, send a branded reset mail. Always show the same success message: “If that email is registered, we sent a reset link.”
3. Link expires in 60 minutes, single use, uses existing `password_reset_tokens` table.
4. Reset page: new password + confirm, eye icons on both, strength hint (min 10 chars, mixed case, number).
5. On success: invalidate other sessions, send “password changed” mail, redirect to login.

Requires production SMTP (Hostinger). Local can keep `log` mailer; tests use `array` mailer.

SMTP **credentials stay in `.env`**. Settings only store from-name, from-address, and the inbox that receives inquiries.

### 4.3 Account page

- Change **display name**
- Change **username** (unique, used at login)
- Change **email** (unique; confirmation mail to the new address before it becomes the login email)
- Change **password** (current password required)
- Last login time / IP
- Log out of other devices

### 4.4 Logout

- Header + sidebar
- POST + CSRF
- Session invalidate + token regenerate (already in place; keep)

### 4.5 Users table changes

Add: `username` (unique), `last_login_at`, `last_login_ip`.  
Keep: `name`, `email`, `password`, `remember_token`.

Seed: migrate current `ADMIN_EMAIL` user; default username `admin` until changed.

**Scope for v1:** one admin account (current model). Multi-user roles are a later phase.

### 4.6 Branded HTML email templates

Shared layout:

- NAAS logo, ink header, gold accent line
- White card, readable 16px body, footer with office address + phone from Settings
- Plain-text alternative for every mail
- Mobile-safe tables, no reliance on web fonts

Templates to build:

| Mail | When | To |
|------|------|----|
| Password reset | Forgot password | Admin |
| Password changed | After reset or account password change | Admin |
| Email change confirm | Account email change | New email |
| Email changed notice | After confirm | Old email |
| New inquiry | Contact / footer / any site form | Notification inbox from Settings |
| New tour request | Schedule-a-tour form | Notification inbox |
| Test email | Settings → “Send test email” | Admin |

Upgrade the current plain-text `emails.lead-submitted` to the new inquiry + tour HTML templates.

---

## 5. Shared editor: Content · FAQs · SEO · SEO Audit

Every editable URL (project, service, page, insight, villa) opens the same shell:

- Sticky top: title, status pill, SEO score, **Save**, **Save & preview**, **View live**
- Tabs as in the reference UI
- Unsaved-change guard
- Right rail (desktop): publish toggle, slug, featured, sort order, last saved

### 5.1 Content tab

User-friendly form, grouped into cards:

- Identity (title, slug auto from title, editable)
- Hero / summary / body
- Structured repeaters where the page needs them (steps, stats, inclusions, gallery)
- Media: drag-drop upload, alt text required, reorder, replace, remove
- Rich text: headings, bold, lists, links. Sanitize on save. No raw HTML required from the editor.

Page-specific fields live **only** on the Content tab of that record type (see Parts 6–9).

### 5.2 FAQs tab

Repeater:

- Question
- Answer
- Drag to reorder
- Add / remove
- Optional “Show on public FAQ hub” where relevant

Stored in a shared `faqs` table (`faqable_type`, `faqable_id`). Public pages render FAQs + existing FAQ JSON-LD from this table.

Minimum recommendation in the audit: **5 FAQs** on money pages (already the site’s AEO pattern).

### 5.3 SEO tab

| Field | Notes |
|-------|--------|
| Focus keyword | Used by the audit |
| Secondary keywords | Comma-separated, optional |
| SEO title | Live Google-style preview, 50–60 char target |
| Meta description | 140–160 char target |
| H1 | If empty, falls back to title |
| Canonical URL | Default = public URL |
| Robots | index/follow (default), noindex, nofollow |
| OG title / OG description | Default to SEO title / description |
| OG image | Upload or pick from media |
| Schema type | WebPage, Service, Article, FAQPage, LocalBusiness extras as needed |
| Breadcrumb label | Optional |

Saving SEO writes the public `<title>`, meta description, canonical, OG tags, and robots. Layout `resources/views/layouts/app.blade.php` must read these from the CMS, not hard-coded Blade sections.

### 5.4 SEO Audit tab

Live score **0–100** with a ring, grade, and checklist. Recalculates from the **current form values** (including unsaved) plus saved media.

Each check: Pass / Improve / Fail · points · **what to do**.

**Scoring model (100 points)**

| Check | Points | Pass rule |
|-------|--------|-----------|
| Focus keyword set | 6 | Non-empty |
| SEO title length | 8 | 50–60 characters |
| SEO title contains focus keyword | 8 | Case-insensitive |
| Meta description length | 8 | 140–160 characters |
| Meta description contains focus keyword | 6 | Case-insensitive |
| H1 present | 5 | Non-empty |
| H1 contains focus keyword | 5 | Case-insensitive |
| Slug is readable | 4 | Lowercase, hyphens, no stop-word soup, keyword present when sensible |
| Intro / first 100 words contain keyword | 6 | Content body or hero support |
| Body length | 6 | ≥ 300 words on content pages; ≥ 150 on short utility pages (contact, legal) with a lower bar |
| Heading structure | 5 | At least one H2 on content pages |
| Image alt text | 6 | Cover + content images have alt |
| OG image set | 4 | OG or cover exists |
| Canonical set | 3 | Absolute URL |
| Indexable | 3 | robots index,follow on public pages |
| At least 3 FAQs (5 on money pages) | 6 | FAQ count |
| Internal links | 4 | At least 2 internal links in body or related modules |
| Unique title vs other URLs | 4 | No duplicate SEO title |
| Unique meta vs other URLs | 3 | No duplicate description |
| Last updated present | 2 | `updated_at` shown or stored |
| Schema eligible | 2 | Schema type chosen |

**Recommendations panel** (always visible):

- Ordered by points lost
- One-click focus: jump to the field on Content / FAQs / SEO
- Example rewrite for title and description using the focus keyword
- “How to reach 100” remaining checklist

**SEO Overview page** (`/admin/seo`): table of every public URL, score, missing items, last audit time. Filter: under 70, missing keyword, missing FAQs.

Audit results cache on `seo_audits` after each save, and recompute on demand.

---

## 6. Projects CRUD

Admin can create as many projects as needed. Public URLs stay `/projects` and `/projects/{slug}`.

### 6.1 Index

Search, filter by type (residential / commercial), published, featured, SEO score. Cover thumbnail. Drag-sort optional in v1.1; v1 uses sort order number.

### 6.2 Content tab

- Title, slug, type, location, size
- Summary, body
- Scope tags (chip input, not a raw comma string)
- Cover + gallery with alt, caption, reorder
- Featured on home, published, sort order
- Related service (optional)
- Placeholder-media flag clears automatically when a real cover is uploaded (keep current behaviour)

### 6.3 FAQs / SEO / SEO Audit

Same shared tabs. Seed existing project FAQs from `config/naas_content.php` (`project_faqs` + type defaults).

### 6.4 Public wiring

`ProjectController` reads DB only. Listing and detail pages use CMS SEO, FAQs, and schema. Sitemap already includes published projects.

---

## 7. Services CRUD

Same pattern as Projects. Admin can add services beyond the current four.

### 7.1 Current services to seed

- Architecture & Planning
- Complete Construction
- Interior & Finishing
- Renovation & Remodeling

### 7.2 Content tab

- Title, nav label, slug, excerpt
- Who it is for
- Inclusions (repeater)
- Outcomes (repeater)
- Process fit line
- Body / extra sections
- Cover / icon image
- Related projects (multi-select)
- Published, sort order

### 7.3 Public wiring

- `/services` lists published services from DB
- `/services/{slug}` 404s if unpublished
- Header/footer/home service cards read published services
- Contact and tour service dropdowns read published services
- `Naas::services()` becomes a DB-backed helper with cache

Deleting a service that is referenced by inquiries is blocked; unpublish instead.

---

## 8. Pages

**Pages** lists every updateable public URL that is not a Project, Service, Insight, or Villa record.

Each row: page name, path, SEO score, last updated, Edit.

System pages cannot be deleted (they map to routes). Nested collections **can** add new items (new location, new guide, new cost page, etc.).

Every page editor uses the 4 tabs. Content fields match that page’s real sections so the editor is not a single giant HTML box.

### 8.1 Core marketing pages

| Page | Path | Content groups to expose |
|------|------|---------------------------|
| Home | `/` | Hero headline/support, CTAs, stats, plot-to-keys story, places, room tabs copy, materials, service cards intro, featured intro, amenities, location band, process intro, closing CTA, hero/section images |
| About | `/about` | Hero, story paragraphs, CEO name/title/message/photo, team repeater, values, milestones, commitments, stats |
| Services index | `/services` | Intro, hero, CTA |
| Projects index | `/projects` | Intro, filters helper copy |
| Process | `/process` | Intro, 8 steps, highlights, portal teaser |
| Why NAAS | `/why-naas` | Pillars, proof points |
| FAQs hub | `/faqs` | Intro + global FAQs (page FAQs tab) |
| Client portal | `/client-portal` | Features, FAQs, portal URL (URL also in Settings) |
| Schedule a tour | `/schedule-a-tour` | Hero, benefits, intents list, form helper copy |
| Contact | `/contact` | Hero, hours, coverage blurb (NAP itself lives in Settings) |
| Testimonials | `/testimonials` | Intro + testimonial repeater |
| Insights index | `/insights` | Intro |
| Villas index | `/villas` | Intro (nav still auto-hides when none published) |
| Privacy | `/privacy` | Rich text legal body |
| Terms | `/terms` | Rich text legal body |

### 8.2 Resource / SEO pages (full inventory from current routes)

**Hubs**

- Resources `/resources`
- Locations index `/locations`
- Guides index `/guides`
- Tools index `/tools`
- Cost calculator `/tools/construction-cost-calculator`
- Timeline estimator `/tools/timeline-estimator`
- Plot converter `/tools/plot-size-converter`
- Construction cost hub `/construction-cost-islamabad`
- Compare index `/compare`
- Checklists index `/checklists`
- Glossary `/glossary`
- Quality standards `/quality-standards`
- Payment milestones `/payment-milestones`

**Nested collections (CRUD inside Pages)**

| Collection | Current source | Public pattern |
|------------|----------------|----------------|
| Locations | `naas_content.coverage_areas` + `naas_seo.location_extras` | `/locations/{slug}` |
| Guides | `naas_content.guides` | `/guides/{slug}` |
| Cost / plot-size guides | `naas_seo.plot_sizes` | `/construction-cost-islamabad/{slug}` |
| Comparisons | `naas_seo.comparisons` | `/compare/{slug}` |
| Checklists | `naas_seo.checklists` | `/checklists/{slug}` |

Each nested item: Content (structured sections, tables, direct answer), FAQs, SEO, SEO Audit. Sitemap reads published items from DB.

Cost **rate numbers** (PKR bands, disclaimer, “not a NAAS quote” policy) live in Settings → **Cost & legal figures**, because calculators, cost pages, and disclaimers must stay in sync. Editors can change the numbers; the disclaimer text is required and shown wherever rates appear.

### 8.3 What Pages does not own

- Individual project / service / insight / villa URLs (those CRUDs)
- Global chrome: logo, phones, socials (Settings)
- Form submissions (Inquiries / Tour Data)
- Remoff portal internals

### 8.4 Seeding

A one-time `CmsContentSeeder` copies current Blade + config copy into `pages`, `page_sections`, `faqs`, and `seo_meta`. After seed, public controllers read DB. Config files remain as fallback only until cutover is verified, then public code stops reading marketing copy from config.

---

## 9. Insights and Villas

Both already have CRUD. Upgrade them to the same 4-tab editor, media alt text, and SEO fields. Insights keep category, excerpt, related service/project. Villas keep beds/baths/status/price note. Insights cover upload (backlog item) ships with this work.

---

## 10. Inquiries

Rename **Leads → Inquiries**. This is the inbox for **contact and other site forms**, excluding dedicated tour bookings.

### 10.1 Capture (complete data)

Store every field currently collected:

- Name, phone, email
- Project type, location, plot size, service
- Message
- Preferred contact (WhatsApp / call / email)
- Consent
- Source URL / referrer
- Form origin (`contact`, `footer`, other)
- IP (hashed or truncated), user agent
- Status: new · contacted · qualified · won · lost
- Internal notes
- Read / unread

Honeypot stays. Throttle stays.

### 10.2 Admin UI

- Inbox table with unread styling
- Filters: status, date, service, project type
- Search name / phone / email
- Detail drawer or page with one-click `tel:`, `mailto:`, WhatsApp
- Status + notes
- Export CSV
- Delete with confirm
- Badge count in sidebar

Notification email uses the new HTML template and the Settings inbox.

---

## 11. Tour Data

Tour bookings currently share the contact endpoint and bury `tour_intent`, `preferred_slot`, and `attendees` inside `message`. That is not usable for operations.

### 11.1 Capture as first-class records

New `tour_requests` table:

- Name, phone, email
- Tour intent
- Preferred date / time
- Attendees
- Project type, location, plot size, service
- Message
- Preferred contact
- Source URL
- Status: new · confirmed · completed · cancelled
- Internal notes
- Confirmed slot (admin can set the agreed time)

Public `/schedule-a-tour` posts to a dedicated store action (or the same controller writing a tour record). Contact form stays on Inquiries.

### 11.2 Admin UI

- Calendar-friendly list (date requested, preferred slot, intent)
- Filters by status and intent
- Detail with WhatsApp / call shortcuts
- Mark confirmed and record the agreed slot
- CSV export
- Sidebar badge

Existing historical tour leads: migration script detects `Tour intent:` in old messages and copies them into `tour_requests` where possible.

---

## 12. Settings

One Settings area, tabbed, so the client never edits `.env` for public content.

### 12.1 Brand

- Site name, legal name, tagline, subtitle
- Logo (header / footer)
- Logo dark / light variants if needed
- Favicon (`.ico` + PNG; layout currently has **no favicon link** — add it)
- Default OG image
- Apple touch icon

### 12.2 Contact & NAP

- Primary phone display + E.164
- Office / secondary phone display + E.164
- WhatsApp number + default prefilled message
- Public email
- Inquiry / tour notification email
- Address (single line + line-by-line for footer/contact)
- City, postal code, country
- Latitude / longitude
- Google Maps URL
- Office hours
- Client portal URL

These values feed footer, contact, WhatsApp FAB, schema LocalBusiness, and emails.

### 12.3 Social media (unlimited)

Repeater: label, URL, optional icon key, show in footer, sort order. Seed: LinkedIn, Facebook, WhatsApp, Google Maps, YellPK, Website. Schema `sameAs` reads the same list.

### 12.4 SEO defaults

- Title suffix (` | NAAS Developers`)
- Default meta description
- Default robots
- Google Search Console verification meta
- Organization schema description

### 12.5 Analytics

- GA4 measurement ID
- Meta Pixel ID  
Empty = scripts stay off (current behaviour).

### 12.6 Cost & legal figures

- Rate bands, disclaimer, last-updated date for cost content
- Currency note / portfolio price policy

### 12.7 Mail

- From name, from address
- Send test email
- Note: SMTP host/user/password remain in server `.env`

### 12.8 Account

Shortcut to Account (username, email, password). Logout remains in the chrome.

Technical storage: `settings` key/value table + file paths for uploads. `config/naas.php` public keys become defaults; runtime reads a `SiteSettings` service (cached, cache cleared on save).

---

## 13. Technical architecture

### 13.1 New / changed tables

| Table | Role |
|-------|------|
| `users` | Add username, last login |
| `settings` | Key / value site configuration |
| `pages` | System pages + nested collection items (`type`, `slug`, `path`, `is_system`, `is_published`, `sort_order`) |
| `page_sections` | Structured JSON or typed rows per page (`key`, `payload`) |
| `services` | Service CRUD |
| `faqs` | Polymorphic FAQs |
| `seo_meta` | Polymorphic SEO fields |
| `seo_audits` | Last score + JSON checklist per URL |
| `media` | Library: path, alt, mime, size, uploaded_by |
| `tour_requests` | Tour inbox |
| `leads` | Becomes inquiries; add `form_origin`, `is_read`, `ip`, `user_agent` |

Projects / posts / villas gain relations to `faqs` and `seo_meta`. Existing `seo_title` / `seo_description` columns migrate into `seo_meta` then can remain as deprecated copies until cutover.

### 13.2 Public read path

```
Request → Controller → Cms (pages/services/projects) + SiteSettings + SeoMeta
                     → Blade layout reads SEO from the record
                     → FAQ partial reads faqs relation
                     → Schema partials read settings + record
```

Cache published page payloads. Clear cache on admin save.

### 13.3 Media

- Disk: `public` (`storage/app/public` + `php artisan storage:link`) — already used for project galleries
- Validate mime/size; generate sensible filenames
- Media library picker reused by every editor
- Favicon/logo stored under `storage` and referenced from Settings

### 13.4 Security

- Auth middleware on all `/admin/*` except login / forgot / reset
- CSRF, throttling, password hashing (already bcrypt)
- Upload allow-list
- HTML sanitizer on rich text
- Admin `noindex`
- Password reset tokens hashed, expiring
- Session fixation protection on login (already regenerates)

### 13.5 Design system (admin)

- Dedicated `resources/css/admin.css` + `resources/js/admin.js` (keep public CSS untouched)
- Dark ink sidebar, cream/paper content, gold active states
- Components: button, input, select, toggle, tabs, repeater, score ring, toast, modal, empty state, data table
- Login is a separate layout

---

## 14. Implementation phases

Work in this order so the client can log in and operate early, then content modules land on a stable shell.

### Phase A — Shell, auth, emails, settings (foundation)

- Admin layout, sidebar, dashboard skeleton
- Login redesign, eye icon, remember me, username-or-email
- Forgot / reset password + HTML mails
- Account + logout
- Settings: brand, NAP, social repeater, favicon, analytics, notification email
- Public header/footer/schema/FAB read Settings
- Test email

**Done when:** client can sign in, reset password, change logo/phone/socials, and see them on the live site.

### Phase B — CMS core + 4-tab engine

- Migrations: pages, sections, services, faqs, seo_meta, seo_audits, media
- Shared editor chrome + FAQ repeater + SEO form + audit engine
- Media library
- Seed current FAQs and SEO titles/descriptions

**Done when:** audit scores a sample record and FAQs save/load.

### Phase C — Projects + Services

- Rebuild Projects index/form on the 4-tab editor
- Services CRUD + public listing/detail from DB
- Home/contact/tour consume published services

**Done when:** admin can create a project and a service, publish, and see both live with FAQs and SEO.

### Phase D — Pages

- Pages index + core page editors
- Nested collections: locations, guides, costs, compare, checklists
- Legal pages rich text
- Sitemap from DB
- Cost figures in Settings

**Done when:** every URL in the current sitemap is editable from Pages or its parent CRUD, and public HTML matches seeded content.

### Phase E — Inquiries + Tour Data

- Split tour submissions
- Inquiry inbox upgrade (read state, export, complete fields)
- Tour Data inbox
- HTML notification mails

**Done when:** a contact submit appears only in Inquiries and a tour submit appears only in Tour Data, both with full field data.

### Phase F — Insights, Villas, SEO Overview, polish

- Same editor on Insights and Villas
- Insight cover upload
- `/admin/seo` overview
- Empty states, mobile nav, unsaved guard, toasts
- Feature tests for auth, CRUD, forms, settings, audit
- Update `docs/HANDOVER.md`

**Done when:** `php artisan test` passes and a non-developer can update homepage copy, add a project, edit a FAQ, fix an SEO fail, and change the logo.

### Suggested build estimate

| Phase | Effort |
|-------|--------|
| A | 2–3 days |
| B | 3–4 days |
| C | 3–4 days |
| D | 5–7 days |
| E | 2 days |
| F | 2–3 days |
| **Total** | **about 3–4 weeks** |

---

## 15. Tests and acceptance

### Automated

- Login success / fail / throttle / remember me
- Password reset mail + token expiry + login with new password
- Guest cannot open `/admin`
- Project / service / page CRUD + publish rules
- FAQ + SEO persist and render on public pages
- Audit score changes when title/keyword/FAQ rules change
- Contact → Inquiries; tour → Tour Data
- Settings change updates footer phone and logo
- Sitemap includes a newly published service/page item

### Client acceptance checklist

- [ ] Login looks professional; password eye works; remember me works
- [ ] Forgot password email arrives and reset works
- [ ] Change username, email, password; logout works
- [ ] Create a project with gallery, FAQs, SEO; see SEO Audit suggestions
- [ ] Create a service the same way
- [ ] Edit Home, About, Contact, a cost guide, a location — Content, FAQs, SEO
- [ ] Inquiry shows every submitted field
- [ ] Tour Data shows intent, slot, attendees separately
- [ ] Change logo, favicon, address, phones, add a social link
- [ ] Public site reflects saves without a developer

---

## 16. Deploy notes

- Run migrations + CMS seed on deploy (idempotent).
- `php artisan storage:link` on Hostinger if not already.
- Set real `MAIL_*` on production before relying on forgot-password.
- After first login: change password, set notification inbox, send test email.
- Keep `.env` SMTP and DB secrets off the Settings screen.
- `AdminUserSeeder` must **not** overwrite a password the client already changed (today it `updateOrCreate`s the password from env — fix that in Phase A).

---

## 17. Out of scope for this admin

- Remoff client portal (accounts, progress photos, financials)
- Multi-admin roles / permissions (v2)
- Urdu locale
- Rebuilding public visual design
- Paid SEO APIs (Ahrefs / Semrush). Audit is on-page only.

---

## 18. Decisions locked for implementation

1. Custom Blade admin, NAAS brand, 4 tabs on every content URL.  
2. Database becomes the source of truth; config is seed + fallback during cutover.  
3. Services and nested resource pages are full CRUD.  
4. Tours are a separate inbox from Inquiries.  
5. Public NAP / logo / socials / analytics move to Settings.  
6. SEO score is an on-page 100-point editorial audit with fix guidance.  
7. One admin user in v1, with username, email, password, remember me, and reset.

**Next step:** approve this plan (or mark changes), then implement Phase A.
