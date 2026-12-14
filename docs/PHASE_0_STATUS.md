# Phase 0 — Status report

**Date:** 14 December 2026  
**Gate:** G0 (partial — engineering ready; client items pending)

---

## Completed (engineering)

| Item | Result |
|------|--------|
| 0.4 Staging strategy | Documented in `docs/STAGING.md` — local = staging until subdomain |
| 0.5 Composer vendor | Installed; Laravel Framework 13.46.0 |
| 0.5 PHP runtime | Installed **PHP 8.4.28** via winget (required for Symfony 8) |
| 0.5 Extensions | mbstring, pdo_sqlite, openssl, curl, etc. enabled |
| 0.5 SQLite local DB | Migrated (`users`, `cache`, `jobs`) |
| 0.5 Tests | `php artisan test` — **2 passed** |
| 0.5 Config | `config/naas.php` + `.env.example` NAAS keys |
| Docs | `PHASE_0_CHECKLIST`, `CONTENT_SHEET`, `STAGING`, `LOCAL_PHP`, README |
| Brand drop folder | `resources/brand/` |
| Optional media folder | `storage/app/phase0-media/` |
| CI/CD | `.github/workflows/ci.yml` verified present (Hostinger SSH) |

## Pending (client / PM) — needed for full G0

| Item | Action |
|------|--------|
| 0.1 Plan approval | Confirm go-ahead on plan + roadmap |
| 0.2 Enquiry email | Confirm or change `LEAD_NOTIFICATION_EMAIL` (default `info@naasdeveloperspk.com`) |
| 0.3 Logo | Add SVG/PNG under `resources/brand/` |
| 0.6 Photos | Optional — add to `storage/app/phase0-media/` |

## How to run locally

```powershell
# Prefer PHP 8.4 (new terminal after winget, or):
.\scripts\php84.ps1 artisan serve

# In another terminal:
npm run dev
```

Open http://127.0.0.1:8000 — currently under-construction welcome page (Phase 1 replaces structure).

## Next

**Phase 1 Week 1** — kickoff, IA lock, wireframes (Home / About / Services / Contact), UI kit from ink–teal tokens.
