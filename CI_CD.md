# CI/CD Pipeline Documentation

## Overview

Automation uses two separated GitHub Actions workflows:

1. **CI Pipeline (`.github/workflows/ci.yml`)** — Validates every push and pull request across **PHP 8.2, 8.3, and 8.4** backed by a live **MariaDB 11.4** service container.
2. **Production Deployment (`.github/workflows/deploy.yml`)** — Runs on pushes to `main` (or manual `workflow_dispatch`), executes a full pre-deploy verification gate (`ci-gate`), packages `dist/`, and syncs files to InfinityFree via `SamKirkland/FTP-Deploy-Action@v4.4.0`.

## CI Pipeline Steps (`.github/workflows/ci.yml`)

1. Checks out repository (`actions/checkout@v4`).
2. Installs PHP 8.2 / 8.3 / 8.4 with `pdo`, `pdo_mysql`, `fileinfo`, `mbstring`, `gd`, `json` (`shivammathur/setup-php@v2`).
3. Runs `composer validate --strict`.
4. Installs dependencies (`composer install --prefer-dist`).
5. Runs PHP syntax check across all PHP files (`composer lint`).
6. Executes full PHPUnit Unit + Integration + Functional suite against MariaDB 11.4 (`./vendor/bin/phpunit --testdox --fail-on-deprecation`).
7. Verifies `.env` is not tracked in Git and checks for forbidden dangerous functions in `app/`, `public/`, `config/`.
8. Runs `composer install --no-dev --optimize-autoloader` and `php scripts/build.php --strict` to verify InfinityFree size limits (`<= 10 KB` `.htaccess`, `<= 1 MB` scripts, `<= 10 MB` files) and confirms `.env`, `tests/`, and `phpunit` are absent from `dist/`.

## Configuring GitHub Repository Secrets & Variables

In your GitHub repository → **Settings → Secrets and variables → Actions**:

### Required Secrets
| Secret Name | Description | Example |
|---|---|---|
| `FTP_SERVER` | InfinityFree FTP hostname | `ftpupload.net` |
| `FTP_USERNAME` | InfinityFree FTP username | `if0_12345678` |
| `FTP_PASSWORD` | InfinityFree FTP password | `(from InfinityFree Control Panel)` |
| `FTP_SERVER_DIR` | Target remote document root (must end with `/`) | `/htdocs/` (or `/yourdomain.com/htdocs/`) |
| `SITE_URL` | Live HTTPS URL for post-deploy verification | `https://yourdomain.infinityfreeapp.com` |

### Optional Repository Variable
| Variable Name | Default | Description |
|---|---|---|
| `FTP_PROTOCOL` | `ftps` | Set to `ftp` if your account requires plain FTP over port 21 |

## Safe Deployment Guarantees

- `dangerous-clean-slate: false` ensures existing server files matching `exclude` are **never** wiped.
- `exclude` protects:
  - `uploads/profile/*`, `uploads/projects/*`, `uploads/certificates/*`, `uploads/resumes/*` (preserves user-uploaded media and PDF resumes!)
  - `_private/.env` (preserves production database secrets!)
  - `_private/storage/logs/*.log` and `_private/storage/backups/*.sql`
- **Database Safety:** CI/CD never overwrites or runs destructive migrations on the production database automatically.

## Post-Deploy Verification

After FTP upload completes, `deploy.yml` verifies:
- `GET ${SITE_URL}/` returns HTTP `200`
- `GET ${SITE_URL}/_private/.env` returns HTTP `403` or `404`
