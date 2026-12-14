# Phase 0 — Pre-kickoff checklist (Gate G0)

**Goal:** Unblock Week 1 (Foundation).  
**Status report:** [`PHASE_0_STATUS.md`](./PHASE_0_STATUS.md)  
**Date:** 14 December 2026  

---

## Engineering

| ID | Task | Status | Notes |
|----|------|--------|-------|
| 0.4 | Staging target documented | [x] | Local = staging; prod = naasdeveloperspk.com — [`STAGING.md`](./STAGING.md) |
| 0.5a | PHP 8.4 installed + extensions | [x] | winget `PHP.PHP.8.4` — [`LOCAL_PHP.md`](./LOCAL_PHP.md) |
| 0.5b | `composer install` + autoload | [x] | Laravel 13.46.0 |
| 0.5c | `.env` / `.env.example` for NAAS | [x] | SQLite local; lead + WhatsApp + portal keys |
| 0.5d | `php artisan migrate` | [x] | SQLite OK |
| 0.5e | `php artisan test` | [x] | 2 passed |
| 0.5f | `config/naas.php` | [x] | Public NAP/portal defaults |
| 0.5g | CI/CD workflow present | [x] | `.github/workflows/ci.yml` |
| 0.5h | README + content sheet + brand folder | [x] | Ready for Week 1 |

## Client / PM

| ID | Task | Status | Notes |
|----|------|--------|-------|
| 0.1 | Approve detailed plan + roadmap | [ ] | Written go-ahead |
| 0.2 | Confirm enquiry notification email | [ ] | Default in env: `info@naasdeveloperspk.com` |
| 0.3 | Logo SVG/PNG | [ ] | Drop into `resources/brand/` |
| 0.6 | Early project photos (optional) | [ ] | `storage/app/phase0-media/` |

---

## Gate G0

| Criterion | Met? |
|-----------|------|
| Engineering: Laravel boots locally on PHP 8.4 | [x] |
| Staging approach agreed | [x] |
| Plan/roadmap acknowledged | [ ] Client |
| Enquiry email confirmed | [ ] Client (or accept default) |

**Partial G0 (engineering-ready):** **YES** — Phase 1 Week 1 can start.  
**Full G0:** after client checks 0.1–0.2 (0.3/0.6 can trail).

---

## Local commands

```powershell
.\scripts\php84.ps1 artisan serve
npm install
npm run dev
```

Open http://127.0.0.1:8000

---

## Next: Phase 1 Week 1

Kickoff → IA lock → wireframes (Home, About, Services, Contact, Process, Portal) → UI kit from Syne / DM Sans / ink–teal.
