# Phase 1 — Foundation status

**Date:** 14 December 2026  
**Gate:** G1 (engineering complete on local; client staging review pending)

## Delivered

| Area | Status |
|------|--------|
| Design tokens (Syne / DM Sans / ink–teal) | Done — `resources/css/app.css` |
| Layout, header, footer, WhatsApp FAB | Done |
| Home (9 sections) | Done |
| About (CEO, team, commitment, office) | Done |
| Services hub + 4 detail pages + FAQs | Done |
| Process (8 steps) | Done |
| Client Portal landing → Remoff | Done |
| Contact form → `leads` + mail + honeypot + throttle | Done |
| Privacy / Terms | Done |
| SEO: titles, meta, Organization schema, robots.txt, sitemap.xml | Done |
| Featured project teasers (config until Phase 2 CMS) | Done |

## Routes

`/` · `/about` · `/services` · `/services/{slug}` · `/process` · `/client-portal` · `/contact` · `/privacy` · `/terms` · `/sitemap.xml`

## Verify locally

```powershell
.\scripts\php84.ps1 artisan migrate
.\scripts\php84.ps1 artisan test
npm run build
.\scripts\php84.ps1 artisan serve
```

## Client review (G1)

Review on local/staging: Home hero, services, process, submit a test enquiry, WhatsApp link.

## Next — Phase 2

Projects CMS, seed 12 selected works, filters, case study pages, leads admin.
