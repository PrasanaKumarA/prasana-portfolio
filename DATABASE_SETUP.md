# Database Architecture & Setup Guide

## Engine & Character Set

- **Engine:** InnoDB (transactional integrity + foreign key enforcement)
- **Charset / Collation:** `utf8mb4` / `utf8mb4_unicode_ci`
- **Compatibility:** MySQL 8.0+ and MariaDB 11.4+ (InfinityFree compatible)

## Schema Tables

1. `admins` — Administrator accounts with `password_hash` (`PASSWORD_DEFAULT`), active status, and login tracking.
2. `profiles` — Owner profile bio, About sections, availability badge, profile photo path, and PDF resume metadata.
3. `skill_categories` — Skill domains (`DevOps`, `Testing and QA`, `Development`, `Monitoring`).
4. `skills` — Individual skills linked via `category_id` (`ON DELETE RESTRICT`).
5. `experiences` — Chronological professional/fellowship timeline entries.
6. `project_categories` — Project groupings.
7. `projects` — Portfolio projects linked to `project_categories` (`ON DELETE RESTRICT`), unique `slug`, tech stack, links, status, featured/visibility flags.
8. `project_images` — Additional project gallery images (`ON DELETE CASCADE` when parent project is deleted).
9. `education` — Academic qualifications.
10. `certifications` — Optional verified credentials (zero fabricated records seeded).
11. `social_links` — Ordered public links (GitHub, LinkedIn, YouTube, Email).
12. `messages` — Contact form submissions with read/unread timestamps and client metadata.
13. `site_settings` — Dynamic SEO, general branding, default theme, and contact settings.
14. `audit_logs` — Security and administrative action audit trail (`ON DELETE SET NULL` if admin removed).
15. `rate_limits` — Database-backed brute-force & spam throttling state.
16. `schema_migrations` — Applied SQL migration tracking.

## Manual SQL Import (Local or phpMyAdmin)

```bash
mysql -h 127.0.0.1 -u portfolio_user -p prasana_portfolio < database/schema.sql
mysql -h 127.0.0.1 -u portfolio_user -p prasana_portfolio < database/seed.sql
```

On InfinityFree shared hosting (without CLI/SSH), open **phpMyAdmin** from the hosting control panel, select your allocated database (`epiz_XXXXXXXX_portfolio` or `if0_XXXXXXXX_portfolio`), and import:
1. `database/schema.sql`
2. `database/seed.sql`

## Migration Strategy

Incremental schema changes belong in `database/migrations/` prefixed sequentially (`003_add_feature.sql`, etc.).

- Locally / SSH: run `php scripts/migrate.php` (skips already-applied migrations recorded in `schema_migrations`).
- Shared hosting (InfinityFree): back up the database first via phpMyAdmin Export, then execute the new migration `.sql` file manually in phpMyAdmin and record its filename in `schema_migrations`. Production deployments never run destructive migrations automatically.

## Initial Admin Bootstrap (Zero Hardcoded Passwords)

`database/seed.sql` intentionally inserts **zero rows** into `admins`. Create the first admin using one of:

1. **Local / SSH CLI:**
   ```bash
   php scripts/bootstrap-admin.php
   ```
2. **One-Time Web Setup (for Shared Hosting without SSH):**
   - Generate a random token locally: `php -r "echo bin2hex(random_bytes(24)) . PHP_EOL;"`
   - Set `ADMIN_SETUP_TOKEN=<generated_token>` in production `_private/.env`.
   - Visit `https://yourdomain.com/admin/setup` and create the administrator account.
   - Remove `ADMIN_SETUP_TOKEN` from `_private/.env` immediately afterward (the route also locks permanently once `COUNT(*) > 0` in `admins`).
3. **Offline SQL Generation:**
   ```bash
   php scripts/bootstrap-admin.php --sql-only
   ```
   Paste the generated `INSERT INTO admins ...` statement into phpMyAdmin SQL tab.
