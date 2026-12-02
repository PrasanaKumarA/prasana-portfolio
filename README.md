# Prasana Kumar A — Dynamic Portfolio CMS

A production-quality, database-driven personal developer portfolio and administrative Content Management System (CMS) built with object-oriented PHP 8.2+, PDO, MySQL/MariaDB, Bootstrap 5, and Bootstrap Icons. Designed for clean local development and InfinityFree shared hosting deployment via GitHub Actions.

## Key Features

- **100% Database-Driven Public Portfolio:** Hero/Profile, About Me, Technical Skills (grouped by category without fabricated percentages), Experience Timeline, Filterable Projects Showcase with Detail Pages, Education, Certifications, Contact Form, and Resume PDF Download.
- **Light & Dark Themes:** Deep Navy + Electric Blue + Purple dark mode and crisp White/Blue light mode, persisted in `localStorage` with zero-FOUC theme boot and admin-configurable default theme.
- **Full Administrative CMS (`/admin`):** Dashboard metrics, recent messages, audit log activity, and complete CRUD with search, filtering, sorting, pagination, confirmation dialogs, and validation for all 16 modules.
- **Hardened Security:** `password_hash(PASSWORD_DEFAULT)` authentication, session ID regeneration, login & contact rate limiting, CSRF protection on all state-changing forms, prepared PDO statements, `htmlspecialchars()` escaping, strict file upload validation (extension + `finfo` MIME + magic-bytes/image verification), and zero hardcoded admin credentials.
- **InfinityFree Hosting Ready:** Dual-path bootstrap supporting `public/` document root locally and `dist/` (`_private/` protected by multi-layer `.htaccess` + `403` guard) for InfinityFree `/htdocs/` `open_basedir` constraints.
- **SEO & Performance:** Dynamic `<title>`, meta descriptions, Open Graph metadata, canonical URLs, dynamic `/sitemap.xml` and `/robots.txt`, lazy-loaded images, browser caching, and vendored local frontend assets.
- **Automated Testing & CI/CD:** 24 PHPUnit tests (204 assertions) across Unit, Integration, and Functional suites, PHP syntax checks, and GitHub Actions CI + FTP deployment workflows.

## Architecture Overview

```text
prasana-portfolio/
├── app/
│   ├── Controllers/        # PublicController & Admin/* controllers
│   ├── Core/               # Application, Router, Request, Response, Session, Database, View, Env, Config
│   ├── Helpers/            # functions.php, Pagination, SqlSplitter
│   ├── Middleware/         # AuthMiddleware, CsrfMiddleware, SecurityHeadersMiddleware
│   ├── Models/             # PDO models for all 14+ tables
│   ├── Services/           # AuthService, CsrfService, UploadService, RateLimiterService, AuditLogService, etc.
│   └── Views/              # Layouts, partials, public & admin templates
├── config/                 # app.php, database.php, security.php
├── database/               # schema.sql, seed.sql, migrations/
├── includes/               # Dual-layout bootstrap.php & functions.php
├── public/                 # Local document root (index.php, admin/index.php, assets/, uploads/, .htaccess)
├── scripts/                # bootstrap-admin.php, migrate.php, backup.php, restore.php, build.php, health-check.php
├── storage/                # logs/ and backups/ (HTTP access denied)
├── tests/                  # PHPUnit Unit, Integration, and Functional suites
└── .github/workflows/      # ci.yml and deploy.yml
```

## Documentation Index

- [LOCAL_SETUP.md](LOCAL_SETUP.md) — Prerequisites, installation, local database, and dev server startup.
- [DATABASE_SETUP.md](DATABASE_SETUP.md) — Schema design, migrations, seeding, and admin bootstrapping.
- [ADMIN_GUIDE.md](ADMIN_GUIDE.md) — Managing content, uploads, resume, messages, SEO, and account security.
- [DEPLOYMENT.md](DEPLOYMENT.md) — InfinityFree hosting compatibility, `dist/` packaging, and first-time production setup.
- [SECURITY.md](SECURITY.md) — Threat mitigations, upload restrictions, session/CSRF rules, and security checklist.
- [CI_CD.md](CI_CD.md) — GitHub Actions CI matrix, deployment pipeline, and required repository secrets.
- [DATABASE_BACKUP_RESTORE.md](DATABASE_BACKUP_RESTORE.md) — Backup creation, restoration, and rollback procedures.

## Quick Start

```bash
composer install
cp .env.example .env
# Edit .env with your MariaDB/MySQL credentials
php scripts/migrate.php
php scripts/bootstrap-admin.php
composer test
php -S 127.0.0.1:8000 -t public
```
