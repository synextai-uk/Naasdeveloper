# Phase 2 — Proof status

**Date:** 14 December 2026  
**Gate:** G2 engineering complete locally (UAT pending client)

## Delivered

| Item | Status |
|------|--------|
| `projects` + `project_images` + `villas` tables | Done |
| Seed 12 selected works from company profile | Done (`ProjectSeeder`) |
| Public `/projects` + type filters | Done |
| Case study pages `/projects/{slug}` | Done |
| Home featured projects from DB | Done |
| Related projects on service pages | Done |
| Sitemap includes all project URLs | Done |
| Admin `/admin` (login, projects CRUD, leads inbox) | Done (lightweight Blade admin; Filament deferred due to advisory block) |
| Villas shell routes (404 / nav hidden when empty) | Done |
| Placeholder media flag | Done |

## Admin access

1. Seed: `php artisan db:seed` (or migrate:fresh --seed)
2. Login: `/admin/login`
3. Default (change immediately): `admin@naasdeveloperspk.com` / `ChangeMeNow!2026`  
   Override via `ADMIN_EMAIL` / `ADMIN_PASSWORD` in `.env`

## Public URLs

- `/projects`
- `/projects?type=residential|commercial`
- `/projects/bahria-enclave-residence` … (12 slugs)
- `/villas` — only when published villas exist

## Next — Phase 3

See [`PHASE_3_STATUS.md`](./PHASE_3_STATUS.md) — Insights CMS, SEO schema, GA4 hooks, handover.
