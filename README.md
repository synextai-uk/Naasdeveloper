# NAAS Developers — Website

Marketing site for **NAAS Developers (Pvt) Ltd** · Islamabad  
**Domain:** https://naasdeveloperspk.com  
**Stack:** Laravel 13 · PHP 8.4 (CI) / 8.3+ · MySQL · Hostinger · GitHub Actions  

**Brand:** Luxury. Precision. Permanence.

---

## Documentation

| Doc | Purpose |
|-----|---------|
| [docs/PHASE_0_CHECKLIST.md](docs/PHASE_0_CHECKLIST.md) | Pre-kickoff gate G0 |
| [docs/DEVELOPMENT_ROADMAP.md](docs/DEVELOPMENT_ROADMAP.md) | Phase-by-phase roadmap |
| [docs/DETAILED_PROJECT_PLAN.md](docs/DETAILED_PROJECT_PLAN.md) | Full project plan |
| [docs/WEBSITE_PROJECT_PLAN.md](docs/WEBSITE_PROJECT_PLAN.md) | Plan overview + sitemap |
| [docs/PORTFOLIO.md](docs/PORTFOLIO.md) | 12 selected works + team |
| [docs/CONTENT_SHEET.md](docs/CONTENT_SHEET.md) | Paste-ready copy for Week 1 |
| [docs/STAGING.md](docs/STAGING.md) | Local / production / staging |
| [resources/brand/README.md](resources/brand/README.md) | Logo drop folder |

---

## Local setup (Phase 0)

Requirements: **PHP 8.3+** (CI uses 8.4), Composer, Node 20+.

```bash
composer install
cp .env.example .env          # Windows: copy .env.example .env
php artisan key:generate

# SQLite (default in .env.example)
# Ensure database/database.sqlite exists, then:
php artisan migrate

npm install
npm run build

php artisan serve
```

If local PHP is 8.2 only:

```bash
composer install --ignore-platform-reqs
```

Run tests:

```bash
php artisan test
```

Dev with Vite:

```bash
composer run dev
```

---

## Deploy

Push to `main` runs `.github/workflows/ci.yml` (tests on PHP 8.4, then SSH deploy to Hostinger).

**Until Phase 3 Week 8:** keep production on the under-construction page; develop locally (see `docs/STAGING.md`).

---

## Contact defaults (confirm in Phase 0)

- WhatsApp: +92 345 2207866  
- Portal: https://naas.remoffsystem.com/  
- Lead email: set `LEAD_NOTIFICATION_EMAIL` in `.env` after client confirms  
