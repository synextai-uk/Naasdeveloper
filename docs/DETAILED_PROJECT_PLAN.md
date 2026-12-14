# NAAS Developers — Detailed Website Project Plan

| Field | Value |
|-------|--------|
| Client | NAAS Developers (Pvt) Ltd |
| Domain | https://naasdeveloperspk.com |
| Version | 2.1 (detailed + full sitemap) |
| Date | 14 December 2026 |
| Companion docs | [`WEBSITE_PROJECT_PLAN.md`](./WEBSITE_PROJECT_PLAN.md) (overview) · [`PORTFOLIO.md`](./PORTFOLIO.md) (content seed) · [`DEVELOPMENT_ROADMAP.md`](./DEVELOPMENT_ROADMAP.md) (phase-by-phase roadmap) |
| Stack | Laravel 13 · PHP 8.4+/8.5 · MySQL · Blade + Vite · Filament admin · Hostinger · GitHub Actions |
| Brand | Luxury. Precision. Permanence. · Where architecture meets legacy |
| Hero line | Building More Than Residencies — We Build Legacies |

---

## Table of contents

1. [Project brief](#1-project-brief)
2. [Goals, KPIs & audiences](#2-goals-kpis--audiences)
3. [Brand system](#3-brand-system)
4. [Information architecture & sitemap](#4-information-architecture--sitemap)
5. [Detailed page specs](#5-detailed-page-specs)
6. [User flows & conversion](#6-user-flows--conversion)
7. [Features & CMS](#7-features--cms)
8. [Data model](#8-data-model)
9. [UI/UX & component specs](#9-uiux--component-specs)
10. [Content production plan](#10-content-production-plan)
11. [Technical architecture](#11-technical-architecture)
12. [SEO plan (page-level)](#12-seo-plan-page-level)
13. [Week-by-week delivery plan](#13-week-by-week-delivery-plan)
14. [Testing, launch, handover](#14-testing-launch-handover)
15. [Risks, RACI, effort](#15-risks-raci-effort)

---

## 1. Project brief

### 1.1 Problem

NAAS has brand presence on Facebook (~4.7K), LinkedIn, and a company profile PDF, but the public website is under construction. Prospects cannot browse selected works, understand the 8-step process, or enquire digitally with clear context.

### 1.2 Solution

A premium marketing website that:

- Presents **12 selected works** (6 commercial + 6 residential) from the company profile
- Explains **4 service pillars** and the **From Vision to Home** process
- Introduces leadership and the Client Portal (Remoff)
- Converts via WhatsApp (+92 345 2207866) and structured enquiry forms
- Is editable via admin CMS without developer intervention for projects, posts, and leads

### 1.3 Constraints

- Build on existing Laravel 13 + Hostinger CI/CD (do not rewrite stack)
- Extend existing visual tokens (Syne / DM Sans / ink–teal)
- Remoff stays external (login link only in Phases 1–3)
- Project **names/locations are confirmed**; photography may be placeholder until photo pack arrives
- Ready-made villa **inventory not in profile** — `/villas` can soft-launch later or as enquire-only

---

## 2. Goals, KPIs & audiences

### 2.1 Primary goals

1. Generate qualified residential and commercial enquiries  
2. Establish trust equal to “international standards” positioning  
3. Rank for Islamabad construction / turnkey / finishing intent  
4. Give marketing a durable content hub (Insights + Projects)

### 2.2 KPIs (first 90 days)

| KPI | Measurement | Target |
|-----|-------------|--------|
| Qualified leads | Form + WhatsApp clicks with UTM | Week-over-week growth from week 2 |
| Project engagement | GA4 avg. engagement time on `/projects/*` | ≥ 60 seconds |
| Service → Contact | Funnel: service page → contact start | Track conversion rate |
| Organic visibility | GSC impressions for primary clusters | Clear upward trend by day 60 |
| Performance | CWV on Home + Project detail | LCP < 2.5s, CLS < 0.1 |
| Portal interest | Clicks to Remoff from `/client-portal` | Baseline + report monthly |

### 2.3 Audiences & jobs-to-be-done

| Audience | Job | Primary pages |
|----------|-----|---------------|
| Plot owner (custom home) | Find a turnkey / design-build partner | Home, Process, Services, Contact |
| Villa buyer | Evaluate ready-made options | Home dual-path, Villas, Contact |
| Commercial client | See relevant commercial proof | Projects (Commercial), Hadi Tower / Arcades, Contact |
| Renovation client | Understand remodel capability | Renovation service, Contact |
| Existing NAAS client | Access progress portal | Client Portal → Remoff |
| Researcher / SEO visitor | Learn before calling | Insights, FAQs |

---

## 3. Brand system

### 3.1 Messaging hierarchy

| Level | Copy |
|-------|------|
| Brand | NAAS Developers |
| Tagline | Luxury. Precision. Permanence. |
| Subtitle | Where architecture meets legacy |
| Primary H1 (Home option A) | Building More Than Residencies — We Build Legacies |
| Support | Residential · Commercial · Turnkey construction in Islamabad |
| Commitment | Professional Planning · Dedicated Supervision · Transparent Communication · Quality-Focused Execution |

### 3.2 Visual tokens (extend under-construction)

| Token | Value | Use |
|-------|--------|-----|
| `--ink` | `#07131f` | Dark surfaces, hero |
| `--ink-soft` | `#0f2436` | Secondary dark |
| `--paper` | `#f3f7fa` | Light sections |
| `--mist` | `#d7e6ef` | Borders, subtle UI |
| `--accent` | `#2ec4b6` | CTAs, links, focus |
| `--accent-deep` | `#1a9e93` | Hover |
| Display | Syne 600–800 | Headings, brand |
| Body | DM Sans 400–600 | Body, UI |

### 3.3 Voice rules

- Prefer concrete process language over adjectives  
- Mirror LinkedIn education (scope, milestones, layout) in Insights  
- Profile tone for About/CEO (luxury living, precision, legacy)  
- Never invent awards, years-in-business, or client names not provided  

---

## 4. Information architecture & sitemap

### 4.1 Full website sitemap (tree)

```
naasdeveloperspk.com
│
├── /                                    Home
│
├── /about                               About (intro, CEO, team, office)
│
├── /services                            Services hub
│   ├── /services/architecture-planning  Architecture & Planning
│   ├── /services/complete-construction  Complete Construction
│   ├── /services/interior-finishing     Interior & Finishing
│   └── /services/renovation-remodeling  Renovation & Remodeling
│
├── /projects                            Selected Works (filter: All | Residential | Commercial)
│   │
│   ├── Commercial
│   │   ├── /projects/casablanca-murree
│   │   ├── /projects/hadi-arcade-2
│   │   ├── /projects/hadi-tower
│   │   ├── /projects/business-district-arcade
│   │   ├── /projects/skyline-corporate-hub
│   │   └── /projects/airport-business-centre
│   │
│   └── Residential
│       ├── /projects/bahria-enclave-residence
│       ├── /projects/faisal-town-villa
│       ├── /projects/topcity-custom-villa
│       ├── /projects/eighteen-estate-residence
│       ├── /projects/dha-custom-villa
│       └── /projects/bahria-town-residence
│
├── /process                             From Vision to Home (8 steps)
│
├── /client-portal                       Client Portal explainer → Remoff login
│
├── /villas                              Designer Villas index (P1 — hide if empty)
│   └── /villas/{slug}                   Villa detail
│
├── /insights                            Insights / journal index
│   └── /insights/{slug}                 Article
│
├── /contact                             Contact & enquiry form
│
├── /privacy                             Privacy policy
├── /terms                               Terms of use
│
├── /sitemap.xml                         XML sitemap (SEO)
└── /robots.txt                          Crawler rules
```

### 4.2 Sitemap — complete URL inventory

| Priority | URL | Page name | In main nav? |
|----------|-----|-----------|--------------|
| P0 | `/` | Home | Logo |
| P0 | `/about` | About | Yes |
| P0 | `/services` | Services | Yes |
| P0 | `/services/architecture-planning` | Architecture & Planning | Via Services |
| P0 | `/services/complete-construction` | Complete Construction | Via Services |
| P0 | `/services/interior-finishing` | Interior & Finishing | Via Services |
| P0 | `/services/renovation-remodeling` | Renovation & Remodeling | Via Services |
| P0 | `/projects` | Selected Works | Yes |
| P0 | `/projects/casablanca-murree` | Casablanca Murree | Via Projects |
| P0 | `/projects/hadi-arcade-2` | Hadi Arcade-2 | Via Projects |
| P0 | `/projects/hadi-tower` | Hadi Tower | Via Projects |
| P0 | `/projects/business-district-arcade` | Business District Arcade | Via Projects |
| P0 | `/projects/skyline-corporate-hub` | Skyline Corporate Hub | Via Projects |
| P0 | `/projects/airport-business-centre` | Airport Business Centre | Via Projects |
| P0 | `/projects/bahria-enclave-residence` | Bahria Enclave Residence | Via Projects |
| P0 | `/projects/faisal-town-villa` | Faisal Town Villa | Via Projects |
| P0 | `/projects/topcity-custom-villa` | TopCity Custom Villa | Via Projects |
| P0 | `/projects/eighteen-estate-residence` | Eighteen Estate Residence | Via Projects |
| P0 | `/projects/dha-custom-villa` | DHA Custom Villa | Via Projects |
| P0 | `/projects/bahria-town-residence` | Bahria Town Residence | Via Projects |
| P0 | `/process` | Our Process | Yes |
| P0 | `/client-portal` | Client Portal | Utility nav |
| P0 | `/contact` | Contact | Yes |
| P1 | `/villas` | Designer Villas | Yes (if inventory) |
| P1 | `/villas/{slug}` | Villa detail | Via Villas |
| P1 | `/insights` | Insights | Yes |
| P1 | `/insights/{slug}` | Article | Via Insights |
| P1 | `/privacy` | Privacy | Footer |
| P1 | `/terms` | Terms | Footer |
| SEO | `/sitemap.xml` | XML Sitemap | — |
| SEO | `/robots.txt` | Robots | — |

**Page count at launch (P0):** 1 Home + 1 About + 1 Services hub + 4 service details + 1 Projects index + 12 case studies + 1 Process + 1 Portal + 1 Contact = **23 public pages** (+ legal + insights as they ship).

### 4.3 Navigation map

| Location | Links |
|----------|--------|
| **Desktop primary** | Projects · Services · Process · About · Insights · Contact |
| **Utility (header)** | Client Portal · WhatsApp |
| **Mobile** | Hamburger drawer (same links) + sticky WhatsApp FAB |
| **Footer — Services** | Architecture & Planning · Complete Construction · Interior & Finishing · Renovation & Remodeling |
| **Footer — Works** | Projects · Residential · Commercial (filter deep-links) |
| **Footer — Company** | About · Process · Client Portal · Privacy · Terms |
| **Footer — Contact** | Phone · WhatsApp · Address · Facebook · LinkedIn |

### 4.4 XML sitemap (`/sitemap.xml`) — include rules

| Include | Change frequency (hint) | Priority hint |
|---------|-------------------------|---------------|
| `/` | weekly | 1.0 |
| `/projects`, `/services`, `/contact`, `/process` | weekly | 0.9 |
| Each `/projects/{slug}` | monthly | 0.8 |
| Each `/services/{slug}` | monthly | 0.8 |
| `/about`, `/client-portal` | monthly | 0.7 |
| `/insights`, each article | weekly | 0.6 |
| `/villas`, villa details | weekly | 0.7 (when published) |
| `/privacy`, `/terms` | yearly | 0.3 |

Exclude: admin routes, thank-you-only states, draft posts, unpublished projects.

### 4.5 Project URL slugs (fixed)

**Commercial**

| Slug | Title | Full path |
|------|-------|-----------|
| `casablanca-murree` | Casablanca Murree | `/projects/casablanca-murree` |
| `hadi-arcade-2` | Hadi Arcade-2 | `/projects/hadi-arcade-2` |
| `hadi-tower` | Hadi Tower | `/projects/hadi-tower` |
| `business-district-arcade` | Business District Arcade | `/projects/business-district-arcade` |
| `skyline-corporate-hub` | Skyline Corporate Hub | `/projects/skyline-corporate-hub` |
| `airport-business-centre` | Airport Business Centre | `/projects/airport-business-centre` |

**Residential**

| Slug | Title | Full path |
|------|-------|-----------|
| `bahria-enclave-residence` | Bahria Enclave Residence | `/projects/bahria-enclave-residence` |
| `faisal-town-villa` | Faisal Town Villa | `/projects/faisal-town-villa` |
| `topcity-custom-villa` | TopCity Custom Villa | `/projects/topcity-custom-villa` |
| `eighteen-estate-residence` | Eighteen Estate Residence | `/projects/eighteen-estate-residence` |
| `dha-custom-villa` | DHA Custom Villa | `/projects/dha-custom-villa` |
| `bahria-town-residence` | Bahria Town Residence | `/projects/bahria-town-residence` |

---

## 5. Detailed page specs

### 5.1 Home `/`

| Item | Spec |
|------|------|
| Goal | Brand recognition + choose path + enquire |
| SEO title | NAAS Developers \| Luxury Construction in Islamabad |
| H1 | Building More Than Residencies — We Build Legacies |
| Meta | Islamabad residential & commercial construction — architecture, turnkey build, premium finishing. Luxury. Precision. Permanence. |

**Section map**

| # | Section | Content | CTA |
|---|---------|---------|-----|
| 1 | Hero (full-bleed) | Brand, H1, one support line, Residential · Commercial · Turnkey | Discuss your project → `/contact` · View projects → `/projects` · WhatsApp |
| 2 | Dual path | A: Ready-made designer villas · B: Custom / turnkey from plot to keys | `/villas` or `/contact?type=custom` |
| 3 | Selected works | 3 featured (e.g. Bahria Enclave, Hadi Tower, Eighteen Estate) | See all projects |
| 4 | Under one roof | 4 service pillars teaser | `/services` |
| 5 | Proof / commitment | Planning, Supervision, Communication, Quality + Client Portal callout | `/client-portal` |
| 6 | Process strip | Steps 01–08 condensed | `/process` |
| 7 | CEO pull-quote | Short excerpt + name/title | `/about` |
| 8 | Insights | 2–3 latest | `/insights` |
| 9 | Contact band | NAP + map teaser + form mini or WhatsApp | `/contact` |

**First viewport rules:** brand-level name, one headline, one sentence, one CTA group, one dominant image — no stats strip, no card grid in hero.

---

### 5.2 About `/about`

| Block | Content source |
|-------|----------------|
| Intro | Company introduction paragraphs from profile |
| CEO message | Full quote + Ali Hamza Gondal, CEO |
| Commitment | 4 pillars |
| Team | 4 people with roles (photos placeholder until provided) |
| Office | Full address + map link |
| Closing | “We build with integrity…” |

**SEO title:** About NAAS Developers \| Islamabad Construction Company  

---

### 5.3 Services hub `/services`

- Headline: Complete construction solutions. Under one roof.  
- Intro paragraph from profile  
- 4 large tiles linking to detail pages  
- Bottom CTA: Discuss your project  

### 5.4 Service detail pages

Shared template fields: hero title, intro, inclusions list, who it’s for, related projects (3), FAQ (4–6), enquiry CTA (`service` query param).

#### `/services/architecture-planning`

- Inclusions: architectural planning, house design, space planning, 3D visualization, pre-construction planning, approvals and documentation  
- Related: residential projects + TopCity Custom Villa  

#### `/services/complete-construction`

- Inclusions: grey structure, civil, structural, electrical, plumbing, HVAC/MEP, exterior development  
- Related: mix of residential + commercial  

#### `/services/interior-finishing`

- Inclusions: flooring, kitchens, bathrooms, woodwork, false ceilings, paint, lighting, customized finishing  
- Related: residential featured works  

#### `/services/renovation-remodeling`

- Body: transform existing properties through planned renovation, remodeling, modernization  
- FAQ: when to renovate vs rebuild; scope definition  

---

### 5.5 Projects index `/projects`

| Control | Behavior |
|---------|----------|
| Filter chips | All · Residential · Commercial |
| Secondary | Location tags (optional): Bahria, TopCity, DHA, Blue Area, Murree, Eighteen, Faisal Town |
| Sort | Featured first, then alpha or custom `sort_order` |
| Card | Image, title, type badge, location, size (if residential) |
| Empty state | Unlikely (12 seeds) |

**SEO title:** Projects \| NAAS Developers Selected Works  

### 5.6 Project case study `/projects/{slug}`

**Layout**

1. Hero image + title + type badge + location (+ size for residential)  
2. Short summary (2–4 sentences — expand from seed when photos arrive)  
3. Fact row: Type · Location · Size · Scope tags  
4. Gallery (lightbox)  
5. “How we can help” → related services  
6. CTA band: Start a similar project · WhatsApp  

**Initial summaries:** use seed blurbs in `PORTFOLIO.md`; enrich when media/details arrive. Do not invent floor counts or budgets.

**Featured-on-home suggestion:** `bahria-enclave-residence`, `hadi-tower`, `eighteen-estate-residence`

---

### 5.7 Process `/process`

| Item | Spec |
|------|------|
| Title | From Vision to Home |
| Intro | Building a home should not feel complicated… (profile) |
| Steps | 01–08 full copy from profile |
| Mid-page callout | Client Portal — milestones visible during construction |
| End CTA | Book a consultation → Contact |

**SEO title:** Our Process \| From Vision to Home — NAAS Developers  

---

### 5.8 Client Portal `/client-portal`

| Block | Content |
|-------|---------|
| Hero | Track milestones with transparency |
| Benefits | Progress photos, stage updates, payment visibility, single source of truth |
| Visual | Remoff screenshots (placeholder UI until provided) |
| Primary CTA | Login to Client Portal → `https://naas.remoffsystem.com/` (new tab, `rel=noopener`) |
| Secondary | Not a client yet? Discuss your project |

---

### 5.9 Insights `/insights` + article

- Categories optional: Planning, Construction, Finishing, Renovation  
- Launch set: 5–8 articles adapted from LinkedIn/Facebook themes  
- Each article: 600–1200 words, internal links to services/projects, CTA  

**Example launch titles**

1. Five questions to ask before you approve a construction quotation  
2. What “payment due at the next stage” should mean in your agreement  
3. Designing privacy: guest areas vs family living  
4. Kitchen planning around how you actually cook  
5. Renovation: fix how the space works before how it looks  
6. Why finish samples should be reviewed in the room  
7. How a client portal supports transparent builds  

---

### 5.10 Contact `/contact`

**Form fields**

| Field | Type | Required | Notes |
|-------|------|----------|-------|
| name | text | yes | |
| phone | tel | yes | Pakistan format hint |
| email | email | yes | |
| project_type | select | yes | Custom home, Villa interest, Commercial, Renovation, Architecture only, Other |
| location | text | no | Society / area |
| plot_size | text | no | e.g. 1 Kanal |
| service | select | no | Prefill from query |
| message | textarea | yes | |
| preferred_contact | radio | yes | WhatsApp / Call / Email |
| website | honeypot | hidden | Spam |
| consent | checkbox | yes | Agree to be contacted |

**Aside:** WhatsApp button, click-to-call, address, map embed, office hours (if provided — else omit).

**Success:** Thank-you state + “Message us on WhatsApp” secondary.

---

### 5.11 Legal

- Privacy: data collected via forms, cookies/analytics, retention, contact for deletion  
- Terms: website use disclaimer (not a construction contract)  

---

## 6. User flows & conversion

### 6.1 Flow diagrams (textual)

**A. Custom residential**  
Home → Dual path “Custom” → Process (skim) → Projects (residential) → Contact (`project_type=custom`) → Email + WhatsApp follow-up  

**B. Commercial**  
Home → Projects filter Commercial → Case study (e.g. Hadi Tower) → Contact (`project_type=commercial`)  

**C. Renovation**  
Services → Renovation → Contact (`service=renovation-remodeling`)  

**D. Portal**  
Any page utility nav → Client Portal → Remoff  

**E. WhatsApp shortcut**  
Sticky FAB / header → `https://wa.me/923452207866?text=` + encoded prefills  

### 6.2 WhatsApp prefill templates

| Context | Prefill text |
|---------|----------------|
| Home | Hi NAAS Developers, I’d like to discuss a project in Islamabad. |
| Project | Hi NAAS, I’m interested in a project similar to {Project Name}. |
| Service | Hi NAAS, I’d like to know more about {Service Name}. |
| Contact | Hi NAAS, I just submitted an enquiry on your website. |

### 6.3 Analytics events

| Event | Trigger |
|-------|---------|
| `generate_lead` | Form success |
| `whatsapp_click` | Any WA link |
| `portal_login_click` | Remoff CTA |
| `project_filter` | Filter chip |
| `cta_discuss_project` | Primary CTAs |

---

## 7. Features & CMS

### 7.1 Priority matrix

| ID | Feature | Priority | Phase |
|----|---------|----------|-------|
| F01 | Responsive marketing pages | P0 | 1 |
| F02 | Enquiry form + DB + email | P0 | 1 |
| F03 | WhatsApp deep links + FAB | P0 | 1 |
| F04 | Services + Process static/CMS | P0 | 1 |
| F05 | Projects CMS + filters + case study | P0 | 2 |
| F06 | Seed 12 projects | P0 | 2 |
| F07 | Client Portal landing | P0 | 2 |
| F08 | Image upload + WebP + placeholder flag | P0 | 2 |
| F09 | SEO meta + sitemap + schema | P0 | 1–2 |
| F10 | Insights CMS + articles | P1 | 3 |
| F11 | Villas module | P1 | 2–4 (if inventory) |
| F12 | Lead inbox statuses | P1 | 2 |
| F13 | Cookie consent | P1 | 3 |
| F14 | Urdu | P2 | Backlog |

### 7.2 Filament admin modules

| Resource | Fields (core) |
|----------|----------------|
| Project | title, slug, type (residential/commercial), location, size, summary, body, gallery, featured, sort_order, seo_*, published_at, is_placeholder_media |
| Service | title, slug, excerpt, body, inclusions (JSON/repeater), faqs, seo_* |
| Post | title, slug, excerpt, body, cover, category, published_at, seo_* |
| Villa | title, slug, location, plot_size, beds, baths, status, price_note, gallery, plans, seo_* |
| Lead | form payload, status, notes, source_url, created_at |
| Setting | whatsapp, phone, email, address, portal_url, social links, office_hours |
| TeamMember | name, role, bio, photo, sort_order |

### 7.3 Permissions

- **Admin:** all  
- **Editor:** projects, posts, media, villas — no settings/users  

---

## 8. Data model

### 8.1 Tables (proposed)

```
users
team_members
services
service_faqs
projects
project_images
villas
villa_images
posts
leads
settings
media (or Spatie)
```

### 8.2 `projects` columns

| Column | Type | Notes |
|--------|------|-------|
| id | bigint | |
| title | string | |
| slug | string unique | |
| type | enum | residential, commercial |
| location | string | |
| size | string nullable | e.g. `2 Kanal` |
| summary | text | |
| body | longtext nullable | |
| scope_tags | json nullable | |
| is_featured | boolean | |
| sort_order | int | |
| seo_title | string nullable | |
| seo_description | string nullable | |
| is_published | boolean | |
| published_at | timestamp nullable | |
| timestamps | | |

### 8.3 `leads` columns

| Column | Type |
|--------|------|
| name, phone, email | string |
| project_type, location, plot_size, service | string nullable |
| message | text |
| preferred_contact | string |
| source_url | string nullable |
| status | enum: new, contacted, qualified, won, lost |
| notes | text nullable |
| timestamps | |

---

## 9. UI/UX & component specs

### 9.1 Global chrome

- Sticky header on scroll (subtle border, no heavy shadow)  
- Logo wordmark / SVG  
- Mobile drawer: full nav + WhatsApp + Portal  
- Footer: 4 columns, mist borders on paper background  

### 9.2 Components (build order)

1. Button (primary / secondary / ghost)  
2. Link text  
3. Section heading + support  
4. ProjectCard  
5. ServiceTile  
6. ProcessStep (number + title + body)  
7. QuoteBlock  
8. Gallery + Lightbox  
9. FilterChips  
10. FaqAccordion  
11. EnquiryForm  
12. PortalPanel  
13. ContactBand  
14. WhatsAppFab  

### 9.3 Motion (only these)

1. Hero content fade-up on load (respect `prefers-reduced-motion`)  
2. Gallery crossfade / lightbox open  
3. Button/link accent underline or color transition  

### 9.4 Breakpoints & spacing

- Mobile-first; container max ~1200–1280px  
- Section vertical rhythm: `clamp(3rem, 8vw, 6rem)`  
- Touch targets ≥ 44px  

---

## 10. Content production plan

### 10.1 Ready now (from profile)

| Asset | Status |
|-------|--------|
| About + CEO copy | Ready |
| 4 services + bullets | Ready |
| 8 process steps | Ready |
| 12 project titles/locations/sizes | Ready |
| Team names/roles | Ready |
| NAP + WhatsApp | Ready |

### 10.2 Produce during Phase 1–2

| Asset | Owner | Notes |
|-------|-------|-------|
| Home support microcopy | Content | Keep short |
| Project summaries (12 × 40–80 words) | Content | No invented specs |
| Service FAQs (4 × 5) | Content | Align with social education |
| Portal page body | Content | |
| Privacy / Terms | Template + client review | |
| Placeholder images | Design/Dev | Mark replaceable |

### 10.3 Client-provided (async)

| Asset | Blocks? |
|-------|---------|
| Project photo pack | No — placeholders OK |
| Team headshots | No |
| Logo SVG | Prefer week 1 |
| Remoff screenshots | Portal page polish |
| Villa inventory | Can hide `/villas` |
| Enquiry inbox email | Yes for form go-live |

### 10.4 Insights calendar (weeks 7–12)

Week 7: publish 5 cornerstone articles  
Weeks 8–12: 1 article/week + social cross-post  

---

## 11. Technical architecture

### 11.1 Request path

```
User → HTTPS (Hostinger)
    → Laravel routes (web.php)
    → Controllers / Blade views
    → Eloquent (MySQL)
    → Vite-built CSS/JS
```

### 11.2 Route list (public)

| Method | URI | Name |
|--------|-----|------|
| GET | `/` | home |
| GET | `/about` | about |
| GET | `/services` | services.index |
| GET | `/services/{slug}` | services.show |
| GET | `/projects` | projects.index |
| GET | `/projects/{slug}` | projects.show |
| GET | `/process` | process |
| GET | `/client-portal` | portal |
| GET | `/villas` | villas.index |
| GET | `/villas/{slug}` | villas.show |
| GET | `/insights` | insights.index |
| GET | `/insights/{slug}` | insights.show |
| GET | `/contact` | contact.show |
| POST | `/contact` | contact.store |
| GET | `/privacy` | privacy |
| GET | `/terms` | terms |
| GET | `/sitemap.xml` | sitemap |

### 11.3 Environments & deploy

| Env | URL pattern | Branch |
|-----|-------------|--------|
| Local | localhost | feature/* |
| Staging | staging.naasdeveloperspk.com (or Hostinger temp) | main / staging |
| Production | naasdeveloperspk.com | main (tagged release) |

Keep existing GitHub Actions: PHP 8.4 test · SSH deploy · `composer --no-scripts` · artisan with `disable_functions` override.

### 11.4 Security checklist

- CSRF on POST  
- Validation + rate limit (e.g. 5/min/IP on contact)  
- Honeypot field  
- Upload: images only, max size, strip EXIF optional  
- Admin behind auth + HTTPS  
- `.env` never committed  

### 11.5 Performance budget

| Asset | Budget |
|-------|--------|
| Hero image | ≤ 200 KB WebP (responsive srcset) |
| JS | Minimal; defer non-critical |
| Fonts | Syne + DM Sans via Bunny/Google with `display=swap` |
| Caching | `Cache-Control` for static; optional full-page cache for public GETs |

---

## 12. SEO plan (page-level)

### 12.1 Title & H1 map (launch)

| Page | Title tag | H1 |
|------|-----------|-----|
| Home | NAAS Developers \| Luxury Construction in Islamabad | Building More Than Residencies — We Build Legacies |
| About | About NAAS Developers \| Islamabad | About NAAS Developers |
| Services | Construction Services \| NAAS Developers | Complete construction solutions. Under one roof. |
| Architecture | Architecture & Planning \| NAAS Developers | Architecture & Planning |
| Construction | Complete Construction \| NAAS Developers | Complete Construction |
| Finishing | Interior & Finishing \| NAAS Developers | Interior & Finishing |
| Renovation | Renovation & Remodeling \| NAAS Developers | Renovation & Remodeling |
| Projects | Selected Works \| NAAS Developers | Selected Works |
| Process | Our Process \| From Vision to Home | From Vision to Home |
| Portal | Client Portal \| NAAS Developers | Client Portal |
| Contact | Contact \| NAAS Developers | Contact |

Project pages: `{Project} \| {Location} — NAAS Developers`

### 12.2 Schema

- Sitewide: `Organization` + `LocalBusiness` (NAP, phone, URL)  
- Services: `Service`  
- FAQs: `FAQPage`  
- Insights: `Article`  
- Breadcrumbs on nested pages  

### 12.3 Internal linking rules

- Every service page links to ≥ 2 projects  
- Every project links to ≥ 1 service + Contact  
- Insights link to 1 service + 1 project where relevant  
- Footer mirrors NAP identically  

### 12.4 Local entities to reinforce

TopCity-1, Bahria Enclave, Bahria Town Phase 8, DHA Phase II, Blue Area, Eighteen, Faisal Town, Murree Expressway — via real project pages (not doorway spam pages in Phase 1).

---

## 13. Week-by-week delivery plan

> **Canonical phase-by-phase roadmap (tasks, gates, UAT, go-live runbook):**  
> [`DEVELOPMENT_ROADMAP.md`](./DEVELOPMENT_ROADMAP.md)

### Phase 1 — Foundation (Weeks 1–3)

#### Week 1 — Discovery & design

| Day focus | Tasks | Output |
|-----------|-------|--------|
| Mon–Tue | Kickoff, confirm NAP/email, IA sign-off | Signed scope |
| Wed | Wireframes: Home, About, Services, Contact | Figma/HTML wires |
| Thu | Wireframes: Projects, Process, Portal | |
| Fri | Design tokens + UI kit start; logo SVG request | Token doc |

**Exit:** Client approves IA + Home wireframe.

#### Week 2 — Core build

| Tasks | Output |
|-------|--------|
| Laravel layouts, header/footer, design tokens in CSS | Base theme |
| Home + About + Contact pages | Staging URLs |
| Contact form → `leads` + mail notification | Working form |
| WhatsApp links + FAB | |
| Settings seeder (NAP, portal URL) | |

#### Week 3 — Services & process

| Tasks | Output |
|-------|--------|
| Services hub + 4 detail pages | |
| Process page (8 steps) | |
| SEO meta helpers, Organization schema, robots, sitemap stub | |
| Staging review meeting | Client feedback list |

**Phase 1 exit criteria:** Visual direction approved; Home/About/Services/Process/Contact usable on staging.

---

### Phase 2 — Proof (Weeks 4–6)

#### Week 4 — Portfolio engine

| Tasks | Output |
|-------|--------|
| `projects` migration + Filament resource | |
| Index filters + case study template | |
| Seeder: 12 works from PORTFOLIO.md | |
| Featured flags for Home | |

#### Week 5 — Portal + villas shell

| Tasks | Output |
|-------|--------|
| Client Portal page + Remoff CTA | |
| Villas routes/templates (hide from nav if zero published) | |
| Lead admin inbox | |
| Image upload pipeline + placeholder flag | |

#### Week 6 — Harden

| Tasks | Output |
|-------|--------|
| Content polish pass on all P0 pages | |
| Mobile QA + a11y pass | |
| Performance: hero images, lazy load | |
| Client UAT round 1 | Sign-off or punch list |

**Phase 2 exit criteria:** All 12 projects live; portal page live; lead E2E verified.

---

### Phase 3 — Authority (Weeks 7–9)

#### Week 7 — Insights

| Tasks | Output |
|-------|--------|
| Posts CMS | |
| 5–8 launch articles | |
| FAQ schema on services | |
| Internal linking pass | |

#### Week 8 — Production cutover

| Tasks | Output |
|-------|--------|
| Content freeze 48h | |
| Backup DB/media | |
| Deploy to production (replace under-construction) | Live site |
| GA4 + GSC sitemap submit | |
| Smoke test P0 flows | |

#### Week 9 — Stabilize

| Tasks | Output |
|-------|--------|
| Bug bash + CWV fixes | |
| Handover doc (how to edit projects/posts/leads) | |
| Training call (30–45 min) | |
| Post-launch monitoring | |

**Phase 3 exit criteria:** Production live; analytics live; client can edit projects.

---

### Phase 4 — Growth (Weeks 10–12)

| Week | Focus |
|------|-------|
| 10 | Event tuning, directory NAP cleanup, Meta Pixel optional |
| 11 | Replace placeholders with real photos as they arrive; deepen case studies |
| 12 | Content ops playbook; backlog prioritization; villa launch if inventory ready |

---

## 14. Testing, launch, handover

### 14.1 Test plan

| Type | Cases |
|------|-------|
| Functional | All routes 200; filters; forms; validation errors; honeypot |
| Integration | Mail received; Remoff opens; WA prefills |
| CMS | Create/edit/unpublish project; upload image |
| Responsive | 375 / 768 / 1280 / 1440 |
| A11y | Keyboard nav, focus, contrast sample, alt text |
| SEO | Titles unique; sitemap; schema validates |
| Perf | Lighthouse Home + Project |
| Browser | Latest Chrome, Safari iOS, Samsung Internet |

### 14.2 Launch runbook

1. Confirm DNS/SSL  
2. `php artisan migrate --force` on server  
3. Seed/settings verify  
4. Deploy via Actions  
5. Clear caches  
6. Smoke: Home, Project, Contact submit, Portal link  
7. Submit sitemap  
8. Post social announcement (2–3 projects)  
9. Watch leads + error logs 72h  

### 14.3 Handover package

- Admin URL + roles  
- How to add a project (checklist)  
- How to replace placeholder images  
- How to export/respond to leads  
- Brand token reference  
- Rollback note (previous release tag)

---

## 15. Risks, RACI, effort

### 15.1 Risks

| Risk | Likelihood | Impact | Mitigation |
|------|------------|--------|------------|
| Photos late | High | Medium | Placeholders + `is_placeholder_media` |
| Villa inventory missing | High | Low | Hide nav item |
| Scope creep (Remoff rebuild) | Medium | High | Out of scope written |
| Hostinger PHP limits | Medium | High | Known CI override |
| Slow client feedback | Medium | Medium | 2-business-day feedback SLA |
| Thin project copy | Medium | Medium | Short factual summaries only |

### 15.2 RACI (simplified)

| Work | Client | PM | Design | Eng | Content |
|------|--------|-----|--------|-----|---------|
| Scope approval | A | R | C | C | C |
| Visual design | A | C | R | C | I |
| Implementation | I | C | C | R | I |
| Portfolio copy | A | C | I | I | R |
| Photo assets | R/A | C | C | I | I |
| UAT sign-off | A | R | I | C | I |
| Launch | A | R | I | R | C |

*(R = Responsible, A = Accountable, C = Consulted, I = Informed)*

### 15.3 Effort (indicative)

| Stream | Person-days |
|--------|-------------|
| Discovery & detailed IA | 4–6 |
| UI design | 10–14 |
| Laravel public site | 18–24 |
| Filament CMS + seeders | 10–14 |
| Content (summaries, FAQs, insights) | 10–16 |
| SEO / analytics | 3–5 |
| QA / launch / docs | 6–8 |
| **Total** | **~61–87 person-days** |

---

## 16. Immediate next actions

1. Approve this detailed plan (v2.0)  
2. Confirm enquiry notification email  
3. Provide logo SVG + any photo pack available  
4. Start Week 1 wireframes on Laravel repo  
5. Keep under-construction until Week 8 cutover  

---

## Appendix — Portfolio quick reference

**Commercial:** Casablanca Murree · Hadi Arcade-2 · Hadi Tower · Business District Arcade · Skyline Corporate Hub · Airport Business Centre  

**Residential:** Bahria Enclave Residence (2 Kanal) · Faisal Town Villa (1 Kanal) · TopCity Custom Villa (1 Kanal) · Eighteen Estate Residence (4 Kanal) · DHA Custom Villa (2 Kanal) · Bahria Town Residence (1 Kanal)  

**Team:** Ali Hamza Gondal (CEO) · Shahzaib Gondal (COO) · Muhammad Kashi Afzal (Chief Engineer) · Zahid Iqbal Gondal (Marketing Manager)  

**Contact:** +92 345 2207866 · Office No. 12, 6th Floor, Airport Business Centre, Kunwar Block, Top City-1, Islamabad  

---

*End of detailed project plan v2.0*
