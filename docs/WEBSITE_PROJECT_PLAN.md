# NAAS Developers — Complete Website Development Project Plan

**Client:** NAAS Developers (Pvt) Ltd  
**Domain:** https://naasdeveloperspk.com  
**Document version:** 1.3  
**Date:** 14 December 2026  
**Stack baseline:** Laravel 13 · PHP 8.4+/8.5 · MySQL · Hostinger · GitHub Actions CI/CD  
**Portfolio source:** Official Company Profile PDF → canonical seed in [`docs/PORTFOLIO.md`](./PORTFOLIO.md) (12 selected works). Photography still TBD.

---

## 1. Executive summary

NAAS Developers builds thoughtfully designed residential and commercial spaces in Islamabad, with turnkey design-build, grey structure, premium finishing, renovation, and ready-made designer villas. Brand promise: **Luxury. Precision. Permanence.** · *Where architecture meets legacy.*

This plan defines a full marketing website that:

- Reflects the real business model (villas + custom + commercial + renovation)
- Showcases **12 selected works** from the company profile (6 commercial + 6 residential)
- Highlights the Remoff client portal as the transparency differentiator
- Converts visitors via WhatsApp, enquiry forms, and clear dual journeys
- Ranks for Islamabad construction / turnkey / villa intent
- Ships on the existing Laravel + Hostinger pipeline already live with an under-construction page

**Recommended delivery:** 12 weeks in four phases (Foundation → Proof → Authority → Growth).

---

## 2. Objectives & success metrics

### 2.1 Business objectives

| Objective | How the website supports it |
|-----------|----------------------------|
| Generate qualified residential leads | Dual CTAs: custom build enquiry + villa interest |
| Generate commercial / renovation leads | Dedicated service pages + scoped enquiry form |
| Build trust before sales calls | Case studies, process, educational Insights, portal story |
| Reduce repetitive “what do you do?” questions | Clear services IA and FAQ content |
| Own the brand online | Replace under-construction with a premium, SEO-ready presence |

### 2.2 Success metrics (first 90 days post-launch)

| Metric | Target (indicative) |
|--------|---------------------|
| Qualified enquiries (form + WhatsApp attributed) | Baseline + growth week-over-week |
| WhatsApp click-through rate from site | Track via UTM / click events |
| Project / villa detail engagement | Avg. time on page ≥ 60s |
| Organic impressions (Search Console) for primary clusters | Measurable upward trend by day 60 |
| Core Web Vitals | LCP < 2.5s, CLS < 0.1, INP good on mobile |
| Client Portal CTA clicks | Tracked; indicates trust messaging works |

---

## 3. Brand & market inputs (research summary)

### 3.1 Positioning

- **Who:** Islamabad-based construction & development company; leadership named in profile (CEO, COO, Chief Engineer, Marketing Manager)
- **What:** Residential · Commercial · Turnkey — architecture & planning, complete construction, interior & finishing, renovation & remodeling; ready-made designer villas to custom homes
- **How they sell trust:** Professional planning, dedicated supervision, transparent communication, quality-focused execution; **exclusive online Client Portal**; 8-step process from consultation to handover
- **Voice:** Luxury living through innovation, technology, and precision; social channels stay educational and practical
- **Primary headline (profile):** Building More Than Residencies — We Build Legacies

### 3.2 Contact & NAP (use consistently everywhere)

| Field | Value |
|-------|--------|
| Brand | NAAS Developers / NAAS Developers (Pvt) Ltd |
| Tagline | Luxury. Precision. Permanence. |
| Office | Office No. 12, 6th Floor, Airport Business Centre, Kunwar Block, Top City-1, Islamabad |
| Phone / WhatsApp | +92 345 2207866 |
| Website | https://naasdeveloperspk.com |
| Client portal | https://naas.remoffsystem.com/ |
| Facebook | https://www.facebook.com/NaasDevelopers/ (~4.7K followers) |
| LinkedIn | https://www.linkedin.com/company/naasdeveloperspk/ |

### 3.3 Portfolio — from Company Profile (canonical)

Full seed: [`docs/PORTFOLIO.md`](./PORTFOLIO.md).

#### Commercial (6)

| Project | Location |
|---------|----------|
| Casablanca Murree | Musyari, Murree Expressway |
| Hadi Arcade-2 | Plot 168, BD North, Phase 8, Bahria Town, Rawalpindi |
| Hadi Tower | TopCity-1, Islamabad (near IIAP) |
| Business District Arcade | Central Business District, Bahria Town Phase 8 |
| Skyline Corporate Hub | Blue Area, Islamabad |
| Airport Business Centre | Top City-1, Kunwar Block, Islamabad |

#### Residential (6)

| Project | Size | Location |
|---------|------|----------|
| Bahria Enclave Residence | 2 Kanal | Bahria Enclave, Islamabad |
| Faisal Town Villa | 1 Kanal | Faisal Town, Islamabad |
| TopCity Custom Villa | 1 Kanal | I-Block, TopCity-1, Islamabad |
| Eighteen Estate Residence | 4 Kanal | Eighteen, Islamabad |
| DHA Custom Villa | 2 Kanal | DHA Phase II, Islamabad |
| Bahria Town Residence | 1 Kanal | Bahria Town, Rawalpindi |

**Media note:** Profile provides names/locations (and residential sizes). Use project titles on site immediately; swap in real photography when the photo pack arrives (CMS `is_placeholder` until then).

#### Team (About page)

| Name | Role |
|------|------|
| Ali Hamza Gondal | CEO |
| Shahzaib Gondal | COO |
| Muhammad Kashi Afzal | Chief Engineer |
| Zahid Iqbal Gondal | Marketing Manager |

### 3.4 Visual system already started (under-construction page)

| Token | Value |
|-------|--------|
| Display font | Syne |
| Body font | DM Sans |
| Ink | `#07131f` / `#0f2436` |
| Paper / mist | `#f3f7fa` / `#d7e6ef` |
| Accent | `#2ec4b6` / `#1a9e93` |

Extend this system — do not invent a second brand look.

---

## 4. Scope

### 4.1 In scope

- Public marketing website (all pages in §5)
- Admin CMS for projects, villas, services, insights, leads, FAQs, media
- Lead capture (forms + WhatsApp deep links + email notifications)
- SEO foundation (meta, sitemap, schema, analytics)
- Client Portal **landing page** with outbound login to Remoff
- Responsive UI, accessibility baseline (WCAG 2.1 AA targets)
- Deploy via existing GitHub Actions → Hostinger
- Content templates and launch content checklist
- Documentation & handover

### 4.2 Out of scope (explicit)

- Rebuilding Remoff / client project management inside this site (Phases 1–3)
- Native mobile apps
- Online payment gateway for construction milestones (portal owns that)
- Full Urdu localization (optional Phase 4+)
- Paid media creative production (ads can reuse site assets later)
- 3D configurator / VR walkthroughs (future enhancement)

### 4.3 Dependencies

**Ready from company profile (not blocking):**
- Project names, locations, residential sizes → `docs/PORTFOLIO.md`
- Services (4 pillars), 8-step process, team, CEO message, NAP

**Still needed from client when available:**
- High-res photography / video per selected work
- Floor plans and ready-made villa inventory + pricing policy
- Approved logo pack (SVG)
- Testimonials with permission
- Remoff UI screenshots for portal page
- Confirmed enquiry email inbox
- Access to Google Business Profile, Search Console, Analytics (or create new)

---

## 5. Complete site structure (sitemap)

> Full tree + URL inventory also in [`DETAILED_PROJECT_PLAN.md` §4](./DETAILED_PROJECT_PLAN.md#4-information-architecture--sitemap).

### 5.0 Sitemap tree

```
naasdeveloperspk.com
│
├── /                                         Home
├── /about                                    About (CEO + team)
│
├── /services                                 Services hub
│   ├── /services/architecture-planning
│   ├── /services/complete-construction
│   ├── /services/interior-finishing
│   └── /services/renovation-remodeling
│
├── /projects                                 Selected Works (Residential | Commercial)
│   ├── /projects/casablanca-murree
│   ├── /projects/hadi-arcade-2
│   ├── /projects/hadi-tower
│   ├── /projects/business-district-arcade
│   ├── /projects/skyline-corporate-hub
│   ├── /projects/airport-business-centre
│   ├── /projects/bahria-enclave-residence
│   ├── /projects/faisal-town-villa
│   ├── /projects/topcity-custom-villa
│   ├── /projects/eighteen-estate-residence
│   ├── /projects/dha-custom-villa
│   └── /projects/bahria-town-residence
│
├── /process                                  From Vision to Home (8 steps)
├── /client-portal                            Remoff explainer + login
│
├── /villas                                   Designer villas (P1 — if inventory)
│   └── /villas/{slug}
│
├── /insights                                 Journal
│   └── /insights/{slug}
│
├── /contact                                  Enquiry
├── /privacy
├── /terms
├── /sitemap.xml                              XML sitemap for Google
└── /robots.txt
```

### 5.0.1 Launch page count

**23 P0 public pages:** Home · About · Services hub · 4 service details · Projects index · 12 case studies · Process · Client Portal · Contact  
(+ Privacy/Terms · Insights when ready · Villas when inventory exists)

### 5.0.2 Navigation

**Primary:** Projects · Services · Process · About · Insights · Contact  
**Utility:** Client Portal · WhatsApp  
**Footer:** 4 services · Projects · About/Process/Portal · NAP · Social · Legal  

### 5.0.3 XML sitemap notes

Include all published public URLs. Priority hints: Home `1.0` · hub pages `0.9` · project/service details `0.8` · About/Portal `0.7` · Insights `0.6` · legal `0.3`. Exclude admin, drafts, unpublished entries.

---

## 6. Page specifications

### 6.1 Home `/`

**Goal:** Brand + dual conversion paths in one composition.

**First viewport (only):**
1. Brand name (hero-level)
2. One headline (permanence / thoughtful living — not a feature list)
3. One short supporting sentence (Islamabad residential & commercial)
4. CTA group: *Discuss your project* · *View projects* · WhatsApp
5. Full-bleed hero photography (real build)

**Below fold (ordered):**
- Dual path: Ready-made designer villas | Custom / turnkey build
- Featured projects (3)
- Proof strip: portal, dedicated team, QC, on-time, aftercare
- Short process strip (5–6 steps) → link to `/process`
- Insights teaser (2–3)
- Contact / map band

### 6.2 About `/about`

- Company story and values aligned to tagline
- What “transparency” means in practice (portal, specs, supervision)
- Office location and team intro (photos when available)
- Soft CTA to Contact

### 6.3 Services hub + detail pages

**Hub:** Grid of **four** service pillars from the company profile.  
**Detail slugs:** architecture-planning · complete-construction · interior-finishing · renovation-remodeling  

**Each detail page:**
- Who it’s for
- What’s included (bullets from profile)
- Process snippet
- Related projects (filter by residential/commercial)
- FAQ (schema-ready)
- Enquiry CTA with `service` prefills

### 6.4 Projects `/projects` + case study

**Index:** Filter by type (Residential / Commercial / Renovation) and location.  
**Case study fields:** title, location, typology, plot/size, scope tags, summary, gallery, timeline/progress optional, materials highlights, outcome, related services, CTA.

**Seed content:** All 12 selected works from `docs/PORTFOLIO.md` (6 commercial + 6 residential).

### 6.5 Designer villas `/villas`

Product catalogue feel — not a construction blog.

**Detail:** hero gallery, key specs, floor plans, finishes overview, location, availability status, enquiry form (villa slug prefilled), WhatsApp.

### 6.6 Process `/process`

Narrative of: Consultation → Design & planning → Approvals → Construction → Finishing → Handover → Aftercare.  
Emphasize coordination and the portal at the “during build” stage.

### 6.7 Client Portal `/client-portal`

- Benefits: photos, progress, payment visibility
- Screenshots
- Primary button: Login to Remoff (external)
- Secondary: Become a client → Contact

### 6.8 Insights `/insights`

Repurpose social education into SEO articles (quotations, payment stages, layout privacy, renovation briefs, finish sampling).

### 6.9 Contact `/contact`

- Form fields: name, phone, email, project type, location/society, plot size (optional), message, preferred contact (call/WhatsApp)
- Click-to-call, WhatsApp, map embed, office address
- Confirmation state + spam protection

---

## 7. Features & functionality

### 7.1 Public features

| Feature | Priority | Notes |
|---------|----------|--------|
| Responsive layouts | P0 | Mobile-first |
| Project filters + lightbox gallery | P0 | Keyboard accessible |
| Villa listing + detail | P0 | CMS-driven |
| Enquiry forms | P0 | Email notify + DB store |
| WhatsApp deep links | P0 | Prefill templates per page type |
| Sticky mobile WhatsApp | P0 | Does not block content |
| FAQ accordions | P0 | On services + contact |
| Insights blog | P1 | Markdown or rich editor |
| Social proof quotes | P1 | Moderated |
| Cookie consent | P1 | If non-essential cookies |
| Multi-language (Urdu) | P2 | After English launch |

### 7.2 Admin / CMS (Filament recommended)

| Module | Capabilities |
|--------|----------------|
| Projects | CRUD, media, tags, publish state, SEO fields |
| Villas | CRUD, specs, plans, status (available/sold/reserved) |
| Services | Editable body + FAQ JSON |
| Insights | Posts, categories, draft/publish, scheduled optional |
| Leads | Inbox view, status (new/contacted/won/lost), notes |
| Media library | Upload, alt text, focal point |
| Settings | NAP, social URLs, portal URL, WhatsApp number |
| Users | Admin roles (editor / admin) |

### 7.3 Key user flows

1. **Custom build:** Home → Services/Process → Contact form (type=custom) → WhatsApp follow-up  
2. **Buy villa:** Home → Villas → Villa detail → Enquire / WhatsApp  
3. **Commercial:** Services/Commercial → Project (Hadi Tower) → Contact  
4. **Existing client:** Any page → Client Portal → Remoff login  
5. **Learn then convert:** Insights article → related service → Contact  

### 7.4 Integrations

| System | Integration |
|--------|-------------|
| Remoff | Outbound link only (Phases 1–3) |
| SMTP / Hostinger mail | Lead notifications |
| GA4 | Pageviews + conversion events |
| Google Search Console | Sitemap submit |
| Meta Pixel | Optional for Facebook ads |
| Google Maps | Contact embed |

---

## 8. UI / UX design plan

### 8.1 Design principles

1. **One composition** on first viewport — not a dashboard of widgets  
2. **Brand first** — NAAS name reads as hero signal  
3. **Photography as proof** — real projects over stock  
4. **Minimal cards** — cards only where interaction needs a container (villa/project tiles)  
5. **One job per section**  
6. **Motion with purpose** — hero entrance, gallery transition, CTA hover (2–3 total intentional motions)  
7. **Continue ink + teal + Syne/DM Sans** — avoid generic purple/cream real-estate tropes  

### 8.2 Component inventory

- Site header / mobile drawer  
- Footer  
- Hero  
- Dual-path panel  
- Project card · Villa card · Insight card · Service tile  
- Process stepper  
- Proof / value strip  
- Quote block  
- Gallery + lightbox  
- FAQ accordion  
- Enquiry form  
- Portal CTA panel  
- Map band  
- WhatsApp FAB (mobile)  

### 8.3 Breakpoints

| Name | Width |
|------|-------|
| Mobile | < 768px |
| Tablet | 768–1023px |
| Desktop | ≥ 1024px |
| Wide | ≥ 1440px (max content ~1200–1280) |

### 8.4 Accessibility

- Contrast AA for text on ink/paper  
- Focus states on all interactive elements  
- Alt text required in CMS  
- Form labels (not placeholder-only)  
- Reduced-motion respect for decorative animation  

---

## 9. Content strategy

### 9.1 Messaging pillars

1. **Thoughtful living** — design around how families actually use space  
2. **Transparent building** — scope, specs, milestones, portal  
3. **Enduring craft** — finishing quality and permanence  

### 9.2 Tone

Professional, clear, specific. Prefer concrete questions and process language over hype. Match LinkedIn/Facebook educational voice.

### 9.3 Launch content inventory

| Item | Owner | Status needed for launch |
|------|-------|--------------------------|
| Home copy | Content + brand | Required |
| About copy | Content | Required |
| 4 service pages + FAQs (profile pillars) | Content from PORTFOLIO.md | Required |
| Process page (8 steps) | Content from PORTFOLIO.md | Required |
| Portal explainer | Content + Remoff screenshots | Required |
| 12 case studies (selected works) | PORTFOLIO.md | Required |
| Team block (4 people) | PORTFOLIO.md | Required |
| CEO message | PORTFOLIO.md | Required |
| Villa listings | Sales inventory when available | Optional at launch |
| Project photos | Client photo pack | Placeholder OK until pack arrives |
| 5–8 Insights articles | Content (repurpose social) | Strongly recommended |
| Privacy / Terms | Legal / template review | Required |
| Image alt texts | Content | Required |

### 9.4 Ongoing cadence (post-launch)

- Weekly: 1 Insight (or social-to-site adaptation)  
- Biweekly: project progress update with photos  
- Monthly: 1 deeper case study or villa feature  
- Always: cross-link new posts to Facebook + LinkedIn  

---

## 10. Technical requirements

### 10.1 Architecture

```
Browser
  → Cloudflare/Hostinger DNS (HTTPS)
  → Laravel 13 (Blade + Vite assets)
  → MySQL (content + leads)
  → Storage (public disk or S3-compatible)
  → SMTP (lead mail)
  → External: Remoff, GA4, Maps
```

### 10.2 Recommended packages / modules

- Filament (admin) or equivalent Laravel admin  
- Spatie Media Library or native storage with image conversion  
- Laravel Rate Limiter on forms  
- Sitemap generator  
- SEO meta helpers (custom or package)  

### 10.3 Environments

| Env | Purpose |
|-----|---------|
| Local | Dev |
| Staging | Client review (subdomain) |
| Production | naasdeveloperspk.com |

### 10.4 CI/CD (existing)

- GitHub Actions: tests on PHP 8.4 · SSH deploy to Hostinger  
- Deploy notes: `composer install --no-scripts` + artisan with `php -d disable_functions=` override where Hostinger blocks `proc_open`  
- Extend CI with Pint/lint + feature tests for forms and critical routes  

### 10.5 Non-functional requirements

| Area | Requirement |
|------|-------------|
| Performance | Optimize images (WebP), lazy load, critical CSS, cache headers |
| Security | CSRF, validation, upload MIME/size limits, honeypot, rate limit |
| Privacy | Privacy policy; consent if cookies beyond essential |
| Backups | Hostinger backups + documented DB restore |
| Uptime | Monitor via Hostinger / uptime robot optional |

### 10.6 Data model (core entities)

- `users` (admin)  
- `projects` (+ `project_images`, tags)  
- `villas` (+ images, plans)  
- `services` (+ faqs)  
- `posts` (insights)  
- `leads`  
- `settings` (key/value or single row)  
- `media`  

---

## 11. SEO strategy

### 11.1 Keyword clusters

| Cluster | Example queries |
|---------|-----------------|
| Primary | Islamabad construction company, turnkey home builder Islamabad, custom home construction Islamabad |
| Product | designer villas Islamabad, ready-made villa TopCity, Bahria Enclave house construction |
| Services | grey structure Islamabad, premium house finishing, home renovation Islamabad, design-build Pakistan |
| Trust | construction client portal, transparent builder Islamabad |

### 11.2 On-page

- Unique title (≤60 chars) + meta description per page  
- Single H1; logical H2/H3  
- Internal linking: Services ↔ Projects ↔ Insights  
- Image filenames + alt with location/project names  
- FAQ blocks on service pages  

### 11.3 Technical SEO

- `sitemap.xml`, `robots.txt`  
- Canonical URLs  
- 301 plan if any old URLs exist  
- Schema: `Organization`, `LocalBusiness`, `Service`, `Article`, `FAQPage`, `BreadcrumbList`  
- Open Graph / Twitter cards for share previews  

### 11.4 Local SEO

- NAP consistency across site, Facebook, LinkedIn, YellPK, Google Business Profile  
- Embed map; encourage reviews only via legitimate client requests  

---

## 12. Delivery roadmap (12 weeks)

> **Full phase-by-phase development roadmap:** [`DEVELOPMENT_ROADMAP.md`](./DEVELOPMENT_ROADMAP.md)  
> (Phase 0–4, weekly task tables, gates G0–G5, UAT script, go-live runbook, dependency map.)

### Phase 1 — Foundation (Weeks 1–3)

**Goals:** Design system + core pages live on staging.

| Week | Deliverables |
|------|----------------|
| 1 | Kickoff, content audit, final IA, wireframes (Home, Services, Projects, Contact), design tokens locked |
| 2 | UI kit + Home + About + Contact implemented; form → email/DB; WhatsApp links |
| 3 | Services hub + 4 service templates (profile); Process (8 steps); SEO base; staging review |

**Exit criteria:** Client approves visual direction and Home/Services/Contact on staging.

### Phase 2 — Proof (Weeks 4–6)

| Week | Deliverables |
|------|----------------|
| 4 | CMS projects module; portfolio index + case study template; seed all 12 selected works |
| 5 | Villas module + index/detail; Client Portal landing |
| 6 | Content polish, image optimization, mobile QA, accessibility pass |

**Exit criteria:** Portfolio + villas + portal page approved; lead flow tested end-to-end.

### Phase 3 — Authority (Weeks 7–9)

| Week | Deliverables |
|------|----------------|
| 7 | Insights CMS + 5–8 launch articles; FAQ schema |
| 8 | Soft launch / production cutover from under-construction; Search Console + GA4 |
| 9 | Bug bash, Core Web Vitals fixes, redirect checks, handover docs |

**Exit criteria:** Production live; analytics verifying; handover complete.

### Phase 4 — Growth (Weeks 10–12)

| Week | Deliverables |
|------|----------------|
| 10 | Conversion event tuning; CTA A/B ideas; directory NAP cleanup |
| 11 | Additional case studies / villa entries as assets arrive |
| 12 | Content ops playbook; optional Pixel; backlog prioritization |

---

## 13. Roles & responsibilities

| Role | Responsibilities |
|------|------------------|
| Product / client owner (NAAS) | Approvals, assets, pricing policy, final copy sign-off |
| Project lead / PM | Timeline, scope control, reviews |
| Designer | UI kit, page designs, motion |
| Frontend / Laravel engineer | Implementation, CMS, deploy |
| Content | Copy, SEO drafts, alt text |
| QA | Cross-browser/device, forms, SEO smoke tests |

**Review cadence:** Weekly staging demo; async feedback within 2 business days to hold schedule.

---

## 14. Risks & mitigations

| Risk | Impact | Mitigation |
|------|--------|------------|
| Project photos missing | Weaker visual proof | Ship with titles/locations from profile; placeholder images + CMS replace flag |
| Villa inventory unclear | Empty product section | Soft-launch villas as enquire-only or hide until sales list ready |
| Scope creep (rebuild Remoff) | Delay | Keep portal outbound; document Phase 5+ integration if needed |
| Hostinger PHP constraints | Deploy breaks | Keep known `disable_functions` artisan override in CI |
| Inconsistent NAP across web | SEO / trust | Single settings source + directory update checklist |
| Thin content | Poor SEO | Repurpose existing LinkedIn/Facebook education posts |

---

## 15. Testing & acceptance

### 15.1 QA checklist

- [ ] All P0 routes render 200 on mobile & desktop  
- [ ] Forms validate, store leads, send email  
- [ ] WhatsApp links open with correct prefill  
- [ ] Images lazy-load; no layout shift on hero  
- [ ] Lightbox keyboard + Escape  
- [ ] Admin CRUD for projects/villas/posts  
- [ ] SEO meta present; sitemap reachable  
- [ ] Portal button opens Remoff  
- [ ] Privacy/Terms linked in footer  
- [ ] Lighthouse / CWV acceptable on Home + Project detail  

### 15.2 Acceptance (definition of done)

Production replaces under-construction page; P0 pages live with real NAAS content and NAP; lead email received in test; GA4 recording; client sign-off recorded.

---

## 16. Launch plan

1. Content freeze 48 hours before cutover  
2. Final DB + media backup  
3. Deploy via GitHub Actions  
4. Smoke test P0 flows  
5. Submit sitemap in Search Console  
6. Update Facebook / LinkedIn website link if needed  
7. Monitor errors / form inbox for 72 hours  
8. Announce soft launch on social with 2–3 project highlights  

---

## 17. Maintenance (post-launch)

| Cadence | Work |
|---------|------|
| Weekly | Publish Insight or project update; review new leads |
| Monthly | Dependency updates; CWV check; add new portfolio items |
| Quarterly | SEO keyword review; content refresh on top landing pages |

---

## 18. Effort estimate (indicative)

| Workstream | Person-days (indicative) |
|------------|--------------------------|
| Discovery & IA | 3–5 |
| UI design | 8–12 |
| Laravel public site | 15–22 |
| CMS / admin | 8–12 |
| Content production support | 8–15 (depends on assets) |
| SEO / analytics | 3–5 |
| QA / launch / docs | 5–7 |
| **Total** | **~50–78 person-days** |

Exact commercial quote depends on villa count, media readiness, and whether Filament vs custom admin is chosen.

---

## 19. Backlog (future enhancements)

- Deeper Remoff SSO / embedded status widgets  
- Urdu language toggle  
- Virtual tours / 3D  
- Online brochure PDF generator per villa  
- Careers page  
- Location landing pages (Bahria Enclave, TopCity-1, DHA, etc.)  
- Client review aggregation  

---

## 20. Immediate next steps

1. Approve this project plan (scope, phases, out-of-scope)  
2. Share project photo pack + villa inventory + Remoff screenshots  
3. Confirm enquiry inbox + Analytics/Search Console access  
4. Kick off Phase 1 using `docs/PORTFOLIO.md` as content seed  
5. Keep under-construction live until Phase 3 cutover  

---

## Appendix A — Service lines (canonical — company profile)

1. Architecture & Planning  
2. Complete Construction  
3. Interior & Finishing  
4. Renovation & Remodeling  

## Appendix B — Sources reviewed

- **Naas Developers Company Profile PDF** (primary portfolio + team + process)  
- LinkedIn: https://www.linkedin.com/company/naasdeveloperspk/  
- Facebook: https://www.facebook.com/NaasDevelopers/  
- Live / indexed site copy: https://naasdeveloperspk.com/  
- YellPK listing  
- Remoff portal URL  
- Existing repo under-construction brand system (Syne / DM Sans / ink–teal)  
- Canonical content seed: `docs/PORTFOLIO.md`  

---

*End of project plan v1.2*
