# Phase 3 — Authority status

**Date:** 14 December 2026  
**Gate:** G3 engineering complete (GA4 / GSC client activation pending)

## Delivered

| Item | Status |
|------|--------|
| `posts` table + `Post` model | Done |
| Admin Insights CRUD (`/admin/posts`) | Done |
| Public `/insights` + `/insights/{slug}` | Done |
| 7 launch articles seeded (`PostSeeder`) | Done |
| Internal links: article → service / project | Done |
| Home Insights teaser from DB | Done |
| Nav + footer Insights links | Done |
| Sitemap includes insights | Done |
| `Article` + `BreadcrumbList` + `FAQPage` schema | Done |
| OG defaults + article `og:type` | Done |
| GA4 hook via `NAAS_GA4_MEASUREMENT_ID` | Done (ID pending client) |
| `docs/HANDOVER.md` | Done |
| Production already live (cutover earlier) | Done |

## Public URLs

- `/insights`
- `/insights?category=Planning`
- `/insights/five-questions-before-approving-a-construction-quotation` (and 6 more)

## Client follow-ups

1. Create GA4 property → set `NAAS_GA4_MEASUREMENT_ID` on Hostinger `.env` → `config:cache` / redeploy  
2. Google Search Console → submit `https://naasdeveloperspk.com/sitemap.xml`  
3. Change admin password  
4. Soft social announcement linking to 2–3 projects + Insights  

## Next — Phase 4

Real media, villa inventory (optional), conversion improvements, ongoing Insights cadence.
