# Environments & staging — NAAS Developers

| Environment | Purpose | URL | How it updates |
|-------------|---------|-----|----------------|
| Local | Day-to-day build / Phase 0–2 “staging” | `http://127.0.0.1:8000` | `php artisan serve` + Vite |
| Production | Public site | `https://naasdeveloperspk.com` | Push to `main` → GitHub Actions SSH → Hostinger |
| Staging subdomain | Optional client preview | TBD e.g. `staging.naasdeveloperspk.com` | Add Hostinger subdomain + optional workflow later |

## Production deploy (existing)

- Workflow: `.github/workflows/ci.yml`
- Path on server: `~/domains/naasdeveloperspk.com/public_html`
- Secrets: `HOSTINGER_SSH_HOST`, `HOSTINGER_SSH_USER`, `HOSTINGER_SSH_KEY`, `HOSTINGER_SSH_PORT`
- PHP override: `php -d disable_functions=` (Hostinger `proc_open` restriction)

## Phase 0–2 policy

1. Keep **production** on the under-construction page until Phase 3 Week 8.
2. Develop on **feature branches**; merge to `main` only when intentionally deploying (or after go-live).
3. For client review before Week 8, prefer **screen share / local demo / temporary Hostinger preview**, not unfinished pages on the live domain.

## Creating a staging subdomain later (optional)

1. In Hostinger hPanel → Domains → create `staging.naasdeveloperspk.com` pointing at a separate directory (or subdomain folder).
2. Clone repo there; set `.env` with `APP_ENV=staging`, `APP_DEBUG=true`, separate DB recommended.
3. Add a GitHub Actions job on branch `staging` mirroring production deploy with different path/secrets.
4. Protect with HTTP basic auth if publicly reachable.

Until then, **local = staging** for Gate G0 / Phase 1.
