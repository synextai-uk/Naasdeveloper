# NAAS Developers — Phase-by-Phase Development Roadmap

| Field | Value |
|-------|--------|
| Project | naasdeveloperspk.com marketing website |
| Duration | 12 weeks · 4 phases |
| Stack | Laravel 13 · MySQL · Blade + Vite · Filament · Hostinger · GitHub Actions |
| Based on | [`DETAILED_PROJECT_PLAN.md`](./DETAILED_PROJECT_PLAN.md) · [`PORTFOLIO.md`](./PORTFOLIO.md) · [`WEBSITE_PROJECT_PLAN.md`](./WEBSITE_PROJECT_PLAN.md) |
| Version | 1.0 |
| Date | 14 December 2026 |

---

## Roadmap at a glance

```
Week  1    2    3    4    5    6    7    8    9   10   11   12
      |---- PHASE 1 ----|---- PHASE 2 ----|---- PHASE 3 ----|-- PHASE 4 --|
      Foundation        Proof             Authority         Growth
      Design + core     Portfolio +       Insights +        Optimize +
      pages             portal + UAT      GO LIVE           enrich
```

| Phase | Weeks | Theme | Outcome |
|-------|-------|--------|---------|
| **1 — Foundation** | 1–3 | Design system + core marketing pages | Staging site with Home, About, Services, Process, Contact |
| **2 — Proof** | 4–6 | Portfolio CMS + portal + hardening | 12 projects live; leads E2E; UAT sign-off |
| **3 — Authority** | 7–9 | Content authority + production cutover | Live site replaces under-construction |
| **4 — Growth** | 10–12 | Optimize, real media, optional villas | Stable ops + conversion improvements |

**Parallel tracks (every phase):** Design · Engineering · Content · QA/Client review  

**Under-construction page stays on production until Phase 3, Week 8.**

---

## Roles (used below)

| Code | Role |
|------|------|
| CL | Client (NAAS) |
| PM | Project lead |
| DE | Designer |
| EN | Laravel engineer |
| CO | Content |
| QA | QA |

---

## Phase 0 — Pre-kickoff (before Week 1)

Optional 2–3 days to unblock Week 1.  
**Working checklist:** [`PHASE_0_CHECKLIST.md`](./PHASE_0_CHECKLIST.md) · **Staging:** [`STAGING.md`](./STAGING.md) · **Copy sheet:** [`CONTENT_SHEET.md`](./CONTENT_SHEET.md)

| # | Task | Owner | Output | Status |
|---|------|-------|--------|--------|
| 0.1 | Approve detailed plan + this roadmap | CL, PM | Written go-ahead | Pending client |
| 0.2 | Confirm enquiry email inbox for form notifications | CL | e.g. `info@…` or ops inbox | Pending — default `info@naasdeveloperspk.com` in `.env.example` |
| 0.3 | Provide logo (SVG/PNG) if available | CL | Brand file | Pending — drop in `resources/brand/` |
| 0.4 | Confirm staging subdomain or Hostinger preview URL | EN | Staging target | Done — local = staging until subdomain (`STAGING.md`) |
| 0.5 | Repo access, `.env.example`, local Laravel boots | EN | Dev ready | Done / in progress — see Phase 0 checklist |
| 0.6 | Share any early project photos (optional) | CL | Media folder | Optional — `storage/app/phase0-media/` |

**Gate G0:** Plan approved · email confirmed · repo runnable locally (PHP **8.4** required — matches CI / Symfony 8).

---

## Phase 1 — Foundation (Weeks 1–3)

> **Implementation status:** Core pages built locally — see [`PHASE_1_STATUS.md`](./PHASE_1_STATUS.md). Awaiting client visual review for Gate G1.

### Phase goal

Lock visual direction and ship the non-portfolio core of the site on **staging**, using company-profile copy.

### Phase success metrics

- [ ] Design tokens match under-construction brand (Syne / DM Sans / ink–teal)
- [ ] Home first viewport passes brand test (name + one headline + one CTA group + full-bleed visual)
- [ ] Contact form stores lead + sends email
- [ ] WhatsApp deep links work with prefills
- [ ] Client approves visual direction on staging

---

### Week 1 — Discovery, IA lock & wireframes

**Theme:** Align and design before heavy code.

| Day | Workstream | Tasks | Owner | Deliverable |
|-----|------------|-------|-------|-------------|
| 1 | Kickoff | Scope review, sitemap walkthrough, NAP/contact confirm, feedback SLA (2 business days) | PM, CL | Kickoff notes |
| 1–2 | Content | Paste About, CEO, services bullets, process steps from `PORTFOLIO.md` into content sheet | CO | Content sheet v1 |
| 2 | IA | Final nav labels; confirm `/villas` hidden until inventory | PM, CL | IA signed |
| 2–3 | Design | Wireframes: Home (9 sections), About, Contact | DE | Wireframes set A |
| 3–4 | Design | Wireframes: Services hub + detail, Process, Client Portal, Projects index | DE | Wireframes set B |
| 4–5 | Design | UI kit: buttons, type scale, colors, header/footer; request logo SVG | DE, CL | UI kit draft |
| 5 | Eng prep | Layout Blade stubs, Vite theme tokens CSS variables, staging deploy smoke | EN | Theme scaffold |

**Week 1 milestone M1:** Client approves Home wireframe + IA.

**Dependencies:** G0 complete.  
**Risk:** Slow design feedback → start Week 2 engineering on approved Home only.

---

### Week 2 — Core pages & lead capture

**Theme:** Implement shell + Home / About / Contact.

| # | Task | Owner | Deliverable | Done when |
|---|------|-------|-------------|-----------|
| 2.1 | Global layout: header, mobile drawer, footer, WhatsApp FAB | EN, DE | Layout on staging | Nav links resolve |
| 2.2 | Design tokens in CSS; fonts Syne + DM Sans | EN | Theme applied | Matches tokens doc |
| 2.3 | Home page — all 9 sections (placeholder project cards OK) | EN, CO | `/` | Brand rules met |
| 2.4 | About page — intro, CEO quote, commitment, team (4), office | EN, CO | `/about` | Profile copy live |
| 2.5 | Contact page + map embed + NAP | EN | `/contact` | Form UI complete |
| 2.6 | Migration `leads` + POST handler + validation + honeypot + rate limit | EN | Working POST | Invalid payloads rejected |
| 2.7 | Mail notification on new lead | EN, CL | Email received | Test lead in inbox |
| 2.8 | Settings seeder: phone, WhatsApp, address, portal URL, social | EN | Seeder | Matches NAP |
| 2.9 | WhatsApp prefills (home/contact) | EN | `wa.me` links | Correct number + text |
| 2.10 | Privacy + Terms stub pages | EN, CO | `/privacy`, `/terms` | Linked in footer |

**Week 2 milestone M2:** Staging demo — Home, About, Contact + real test lead email.

**Client checkpoint:** Review visual tone; confirm form email arrives.

---

### Week 3 — Services, process & SEO base

**Theme:** Complete Phase 1 page set + technical SEO foundation.

| # | Task | Owner | Deliverable | Done when |
|---|------|-------|-------------|-----------|
| 3.1 | Services hub `/services` | EN, CO | Hub page | 4 tiles link correctly |
| 3.2 | Service details × 4 (architecture, construction, finishing, renovation) | EN, CO | 4 URLs | Inclusions from profile |
| 3.3 | Process page — 8 steps “From Vision to Home” | EN, CO | `/process` | Full step copy |
| 3.4 | FAQ accordions on service pages (draft FAQs OK) | EN, CO | FAQs | Expand/collapse a11y |
| 3.5 | Meta title/description helpers per page | EN | SEO fields | Unique titles |
| 3.6 | `Organization` + `LocalBusiness` JSON-LD | EN | Schema | Validates |
| 3.7 | `robots.txt` + `/sitemap.xml` stub (core URLs) | EN | SEO files | Reachable |
| 3.8 | Mobile pass + basic a11y (focus, labels) | QA, EN | QA notes | P0 bugs logged |
| 3.9 | **Staging review meeting** | PM, CL, DE, EN | Feedback list | Prioritized punch list |

**Week 3 milestone M3 / Gate G1 — Phase 1 exit**

| Criterion | Status needed |
|-----------|----------------|
| Visual direction approved | Client yes |
| Pages live on staging: Home, About, Services (+4), Process, Contact, legal | Yes |
| Lead form E2E | Yes |
| Punch list for Phase 2 classified (must-fix vs later) | Yes |

**Phase 1 demo agenda (60 min):** Home hero → dual path → services → process → submit contact form → WhatsApp click.

---

## Phase 2 — Proof (Weeks 4–6)

> **Implementation status:** Portfolio + admin built locally — see [`PHASE_2_STATUS.md`](./PHASE_2_STATUS.md). Client UAT = Gate G2.

### Phase goal

Make the site credible: **12 selected works**, CMS, Client Portal landing, image pipeline, UAT.

### Phase success metrics

- [ ] All 12 project URLs from sitemap return 200 with correct titles/locations
- [ ] Filters: All / Residential / Commercial
- [ ] Admin can create/edit/unpublish a project without deploy
- [ ] Portal CTA opens `https://naas.remoffsystem.com/`
- [ ] UAT sign-off (or written conditional approval)

---

### Week 4 — Portfolio engine & seed

**Theme:** Projects CMS + public portfolio.

| # | Task | Owner | Deliverable | Done when |
|---|------|-------|-------------|-----------|
| 4.1 | Migrations: `projects`, `project_images` | EN | Schema | Migrates clean |
| 4.2 | Filament (or admin) Project resource + media upload | EN | Admin CRUD | Editor can publish |
| 4.3 | Public `/projects` index + filter chips | EN, DE | Index UI | Filters work |
| 4.4 | Case study template `/projects/{slug}` | EN, DE | Detail UI | Gallery + facts row |
| 4.5 | Seeder: 12 works from `PORTFOLIO.md` (slugs fixed) | EN, CO | Seeded DB | All URLs listed in sitemap plan |
| 4.6 | Short summaries (40–80 words) per project | CO | Copy in CMS | No invented specs |
| 4.7 | Placeholder images + `is_placeholder_media` flag | EN, DE | Media | Flag queryable |
| 4.8 | Home “Selected works” pulls 3 featured projects | EN | Dynamic Home | Featured flags work |
| 4.9 | Related projects on service pages | EN | Links | ≥ 2 per service |
| 4.10 | Update XML sitemap to include 12 projects | EN | sitemap.xml | All project URLs present |

**Week 4 milestone M4:** Portfolio browsable on staging with all 12 case studies.

**Commercial slugs:** casablanca-murree, hadi-arcade-2, hadi-tower, business-district-arcade, skyline-corporate-hub, airport-business-centre  

**Residential slugs:** bahria-enclave-residence, faisal-town-villa, topcity-custom-villa, eighteen-estate-residence, dha-custom-villa, bahria-town-residence  

---

### Week 5 — Portal, leads admin, villas shell

**Theme:** Trust pages + ops tools.

| # | Task | Owner | Deliverable | Done when |
|---|------|-------|-------------|-----------|
| 5.1 | Client Portal page `/client-portal` | EN, CO | Page | Benefits + Remoff CTA |
| 5.2 | Remoff screenshots or UI placeholders | CL, DE | Visuals | Marked replaceable |
| 5.3 | Analytics events: portal_login_click, whatsapp_click, generate_lead | EN | GA4 events | DebugView sees hits |
| 5.4 | Filament Leads inbox (status: new/contacted/…) | EN | Admin leads | Status editable |
| 5.5 | Villas module shell (migration + templates) | EN | `/villas` | Nav hidden if 0 published |
| 5.6 | Image optimization pipeline (WebP/responsive) | EN | Perf | Hero budget path ready |
| 5.7 | Breadcrumb component on nested pages | EN | UI | Projects/services |
| 5.8 | Phase 1 punch-list must-fixes | EN, DE | Fixes | Must-fix closed |

**Week 5 milestone M5:** Portal live; leads manageable in admin; villas ready but optional.

---

### Week 6 — Harden, UAT, Phase 2 gate

**Theme:** Quality bar before content/authority phase.

| # | Task | Owner | Deliverable | Done when |
|---|------|-------|-------------|-----------|
| 6.1 | Content polish pass (typos, NAP consistency, CTAs) | CO, QA | Edited pages | Checklist signed |
| 6.2 | Mobile QA (375px) + tablet | QA | Bug list | Critical = 0 |
| 6.3 | Accessibility: keyboard lightbox, form labels, contrast sample | QA, EN | A11y notes | Blockers fixed |
| 6.4 | Performance pass on Home + project detail | EN | Lighthouse notes | LCP path improved |
| 6.5 | Security review: CSRF, rate limit, upload rules | EN | Checklist | Pass |
| 6.6 | **Client UAT script** (see below) | CL, PM | UAT results | Pass / conditional |
| 6.7 | Freeze P0 scope for go-live (change control) | PM | Scope freeze note | Agreed |

**UAT script (client — ~30 min)**

1. Open Home — does brand feel right?  
2. Open Projects — filter Residential / Commercial  
3. Open Bahria Enclave + Hadi Tower — details correct?  
4. Open each of 4 services — inclusions OK?  
5. Walk Process 01–08  
6. Open Client Portal — Remoff opens  
7. Submit Contact test enquiry — receive email  
8. Tap WhatsApp — correct chat opens  

**Week 6 milestone M6 / Gate G2 — Phase 2 exit**

| Criterion | Required |
|-----------|----------|
| 12 projects published | Yes |
| Filters + case studies | Yes |
| Portal CTA | Yes |
| Lead E2E + admin inbox | Yes |
| UAT signed (or conditional with dated fixes) | Yes |

---

## Phase 3 — Authority (Weeks 7–9)

### Phase goal

Add Insights authority, finish SEO depth, **cut over production**, hand over.

### Phase success metrics

- [ ] 5–8 Insights articles published
- [ ] Under-construction replaced on naasdeveloperspk.com
- [ ] GA4 + Search Console active; sitemap submitted
- [ ] Client can add/edit a project in admin without developer

---

### Week 7 — Insights & SEO depth

| # | Task | Owner | Deliverable | Done when |
|---|------|-------|-------------|-----------|
| 7.1 | `posts` migration + Filament Post resource | EN | CMS blog | CRUD works |
| 7.2 | Insights index + article template | EN, DE | `/insights` | Readable typography |
| 7.3 | Write/publish 5–8 launch articles (from social themes) | CO | Articles | Live on staging |
| 7.4 | Internal linking: article → service → project | CO, EN | Links | Per SEO rules |
| 7.5 | `FAQPage` + `Article` + `BreadcrumbList` schema | EN | JSON-LD | Validates |
| 7.6 | Open Graph images for Home + key projects | DE, EN | OG tags | Share preview OK |
| 7.7 | Conditional UAT fixes from Week 6 | EN | Fixes | Closed |

**Suggested launch articles**

1. Five questions before approving a construction quotation  
2. What payment milestones should mean  
3. Guest privacy vs family living in house design  
4. Kitchen planning around real cooking habits  
5. Renovation: function before finishes  
6. Reviewing finish samples in the actual room  
7. How the client portal supports transparent builds  

**Week 7 milestone M7:** Insights live on staging; SEO schema expanded.

---

### Week 8 — Production go-live

**Theme:** Cutover. Highest-risk week — follow runbook strictly.

| Day | Task | Owner | Deliverable |
|-----|------|-------|-------------|
| Mon | Content freeze (no copy changes except critical) | PM, CO | Freeze notice |
| Mon | Final staging smoke (P0 flows) | QA | Smoke report |
| Tue | DB + media backup; tag release `v1.0.0` | EN | Backup + tag |
| Tue | Production migrate + deploy via GitHub Actions | EN | Live deploy |
| Tue | Replace under-construction with full site | EN | Public homepage |
| Tue | Smoke on production: Home, project, contact, portal, WA | QA, EN | Prod smoke pass |
| Wed | GA4 production property + key events verify | EN | Analytics live |
| Wed | Google Search Console property + sitemap submit | EN, CL | Sitemap pending/success |
| Wed–Thu | Monitor logs, form inbox, 404s | EN, CL | Issue log |
| Fri | Soft social announcement (2–3 projects) | CL, CO | FB/LinkedIn posts |

**Go-live runbook (ordered)**

1. Confirm SSL on production  
2. Backup current public files + DB  
3. `php artisan migrate --force`  
4. Seed/settings verify (NAP, WhatsApp, portal URL)  
5. Deploy release  
6. `config:cache` / `route:cache` / `view:cache` as appropriate  
7. Smoke P0  
8. Submit `/sitemap.xml` in GSC  
9. Update Facebook/LinkedIn website link if needed  
10. Watch 72 hours  

**Week 8 milestone M8 / Gate G3 — Site is live**

| Criterion | Required |
|-----------|----------|
| Production ≠ under-construction | Yes |
| P0 smoke pass | Yes |
| Test lead on production email | Yes |
| Analytics receiving hits | Yes |

**Rollback plan:** Redeploy previous release tag + restore DB backup if critical failure within 24h.

---

### Week 9 — Stabilize & handover

| # | Task | Owner | Deliverable | Done when |
|---|------|-------|-------------|-----------|
| 9.1 | Bug bash (48h of real traffic issues) | EN, QA | Fix list | Sev-1/2 = 0 |
| 9.2 | Core Web Vitals fixes (hero, fonts, CLS) | EN | Perf patch | Improved field data path |
| 9.3 | Admin training (30–45 min): projects, posts, leads, media | PM, EN, CL | Training done | Client can publish |
| 9.4 | Handover doc: how to edit, replace photos, respond to leads | EN, PM | `docs/HANDOVER.md` | Delivered |
| 9.5 | Credentials checklist (hosting, admin, GA, GSC) secured with client | CL, EN | Access list | Client owns access |
| 9.6 | Post-launch retrospective (what slipped / backlog) | PM | Retro notes | Phase 4 backlog ranked |

**Week 9 milestone M9 / Gate G4 — Phase 3 exit:** Handover complete; client operating CMS.

---

## Phase 4 — Growth (Weeks 10–12)

### Phase goal

Improve conversion, replace placeholders with real media, optional villas launch, content ops rhythm.

### Phase success metrics

- [ ] ≥ 50% of project pages use real photos (or documented waiting list)
- [ ] Weekly Insight or project update cadence started
- [ ] Conversion events reviewed; 1–2 CTA improvements shipped
- [ ] Backlog prioritized for post-week-12

---

### Week 10 — Measure & tune

| # | Task | Owner | Deliverable |
|---|------|-------|-------------|
| 10.1 | GA4 funnel review: Home → Project → Contact | EN, PM | Report |
| 10.2 | Tune primary CTAs / WhatsApp placement if data warrants | DE, EN | Small UX patch |
| 10.3 | Directory NAP cleanup (YellPK, FB, LinkedIn vs site) | CO, CL | Consistency |
| 10.4 | Optional Meta Pixel for FB ads | EN, CL | Pixel live or deferred |
| 10.5 | Fix any soft-404 / redirect issues from GSC | EN | Clean indexation |

**Milestone M10:** Analytics-informed iteration #1 shipped.

---

### Week 11 — Media enrichment

| # | Task | Owner | Deliverable |
|---|------|-------|-------------|
| 11.1 | Ingest client photo pack; map to 12 projects | CL, CO, EN | Media mapped |
| 11.2 | Replace placeholders; clear `is_placeholder_media` | EN | Real galleries |
| 11.3 | Deepen 3 priority case studies (Enclave, Hadi Tower, Eighteen) | CO | Richer copy |
| 11.4 | Team headshots on About if provided | EN, CL | Team photos |
| 11.5 | Remoff real screenshots on Portal page | CL, EN | Portal visuals |

**Milestone M11:** Visual proof upgraded on top projects.

---

### Week 12 — Ops, villas option, close

| # | Task | Owner | Deliverable |
|---|------|-------|-------------|
| 12.1 | Content ops playbook (weekly Insight, biweekly progress post) | CO, PM | Playbook doc |
| 12.2 | If villa inventory ready: publish `/villas` + nav item | EN, CL | Villas live |
| 12.3 | Else: keep villas hidden; document launch checklist | PM | Deferred note |
| 12.4 | Final backlog: Remoff embed, Urdu, location pages, VR | PM, CL | Ranked backlog |
| 12.5 | Project close meeting + success metrics baseline | PM, CL | Close report |

**Milestone M12 / Gate G5 — Roadmap complete:** Growth phase delivered; ongoing ops owned by client + retainer if any.

---

## Cross-phase workstreams

### A. Design track

| Phase | Focus |
|-------|--------|
| 1 | Wireframes, UI kit, Home composition |
| 2 | Project cards, case study layout, lightbox, portal visuals |
| 3 | Article typography, OG images |
| 4 | CTA experiments, photo art direction |

### B. Engineering track

| Phase | Focus |
|-------|--------|
| 1 | Layout, pages, leads, mail, SEO stub, staging CI |
| 2 | Projects CMS, filters, media, portal, leads admin |
| 3 | Posts CMS, schema, production deploy, monitoring |
| 4 | Perf/SEO fixes, villas publish, pixel |

### C. Content track

| Phase | Focus |
|-------|--------|
| 1 | Profile copy → pages |
| 2 | Project summaries, FAQs |
| 3 | 5–8 Insights articles |
| 4 | Photo captions, deeper case studies, social cadence |

### D. QA / client track

| Phase | Checkpoint |
|-------|------------|
| End W1 | Wireframe approval |
| End W3 | Staging visual approval (G1) |
| End W6 | UAT (G2) |
| W8 | Go-live (G3) |
| End W9 | Handover (G4) |
| End W12 | Close (G5) |

---

## Milestone & gate calendar

| ID | When | Name | Blocks |
|----|------|------|--------|
| G0 | Pre-W1 | Kickoff ready | Phase 1 start |
| M1 | End W1 | IA + Home wireframe approved | Heavy Home build |
| M2 | End W2 | Core pages + lead email | — |
| M3 / G1 | End W3 | Phase 1 exit | Phase 2 start |
| M4 | End W4 | 12 projects on staging | — |
| M5 | End W5 | Portal + admin leads | — |
| M6 / G2 | End W6 | UAT pass | Phase 3 content freeze path |
| M7 | End W7 | Insights ready | — |
| M8 / G3 | W8 | **Production live** | Public marketing |
| M9 / G4 | End W9 | Handover done | Client self-serve |
| M10–M12 / G5 | W10–12 | Growth + close | Retainer / backlog |

---

## Dependency map (critical path)

```
Plan approval (G0)
    → Wireframes (W1)
        → Theme + Home/About/Contact (W2)
            → Services + Process + SEO base (W3 / G1)
                → Projects CMS + seed 12 (W4)
                    → Portal + leads admin (W5)
                        → UAT (W6 / G2)
                            → Insights (W7)
                                → Production cutover (W8 / G3)
                                    → Handover (W9 / G4)
                                        → Growth (W10–12 / G5)
```

**Can run in parallel:** Content writing ‖ Design polish ‖ Photo collection (client) ‖ Directory NAP cleanup.

---

## Risk register (roadmap-specific)

| Risk | Phase most affected | Mitigation |
|------|---------------------|------------|
| Design approval delay | 1 | Timebox feedback 2 days; proceed on Home-first |
| Photos missing at go-live | 2–3 | Placeholders + flag; enrich in Week 11 |
| Hostinger deploy/PHP issue | 3 | Keep known CI `disable_functions` override; staging deploy rehearsal in W3 & W6 |
| Scope creep (Remoff rebuild) | Any | Out of scope; log to backlog only |
| Villa inventory absent | 2, 4 | Keep `/villas` out of nav |
| Content freeze broken in W8 | 3 | PM owns freeze; emergency-only edits |
| Client unavailable for UAT | 2 | Written async UAT checklist with deadline |

---

## Definition of done (per phase)

### Phase 1 DoD
Staging URL shared; P0 non-portfolio pages live; form email works; client visual OK.

### Phase 2 DoD
12 projects + filters + CMS + portal + UAT signed.

### Phase 3 DoD
Production live; GSC/GA4 on; handover + training done.

### Phase 4 DoD
Ops playbook delivered; metrics baseline; backlog ranked; close meeting held.

---

## Immediate next step

**Start Phase 0 → Gate G0**, then **Week 1 Day 1 kickoff** (sitemap + wireframes).

Keep production on under-construction until **Week 8**.

---

*End of development roadmap v1.0*
