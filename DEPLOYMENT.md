# InfinityFree Production Deployment Guide

## InfinityFree Environment Specifications & Compatibility

| Constraint | InfinityFree Specification | Application Compatibility |
|---|---|---|
| PHP Version | PHP 8.4 | Code targets PHP 8.2+ (tested on 8.2, 8.3, 8.4, 8.5) |
| Database | MySQL 8.0 / MariaDB 11.4 | InnoDB `utf8mb4` PDO prepared statements |
| Extensions | `pdo`, `pdo_mysql`, `fileinfo`, `mbstring`, `gd`, `json` | Standard PHP extensions only; zero Node/Redis/SSH required |
| Document Root | `/htdocs/` (or `<domain>/htdocs/`) | `scripts/build.php` maps `public/` to `dist/` |
| `open_basedir` | Restricts PHP to `/htdocs/` | Private code (`app/`, `config/`, `includes/`, `vendor/`, `.env`) packaged inside `dist/_private/` |
| File Size Limits | `.htaccess` ≤ 10 KB; `.php`/`.html`/`.js` ≤ 1 MB; other files ≤ 10 MB | Verified automatically by `scripts/build.php` |
| URL Rewriting & HTTPS | `.htaccess` `mod_rewrite` + SSL supported | Clean URLs routed via `dist/.htaccess` |

## Security Architecture on InfinityFree

Because InfinityFree's `open_basedir` prevents PHP scripts inside `/htdocs/` from including files above `/htdocs/`, `scripts/build.php` places private code inside `/htdocs/_private/` and locks it down with three layers:

1. Root `.htaccess`: `RewriteRule ^_private(/|$) - [F,L,NC]` and `<FilesMatch "\.(env|sql|log|...)$"> Require all denied`.
2. `_private/.htaccess`: `Require all denied` (plus Apache 2.2 fallback `Deny from all`).
3. `_private/index.php`: Returns HTTP `403 Forbidden` directly.

In addition, `uploads/.htaccess` disables PHP execution and blocks `.php`, `.phtml`, `.phar`, `.svg`, and executable extensions inside `/uploads/`.

## First-Time Production Setup

### Step 1: Provision Database in InfinityFree Control Panel
1. Log into your InfinityFree Client Area → Control Panel → **MySQL Databases**.
2. Create a database (e.g. `if0_XXXXXXX_portfolio`).
3. Note:
   - **MySQL Hostname** (e.g. `sqlXXX.infinityfree.com` — never `localhost`!)
   - **MySQL Username**
   - **MySQL Password**
   - **MySQL Database Name**
4. Open **phpMyAdmin** for that database and import in order:
   1. `database/schema.sql`
   2. `database/seed.sql`

### Step 2: Build Production Package (`dist/`)
Run locally (or let GitHub Actions `.github/workflows/deploy.yml` run automatically):

```bash
composer install --no-dev --optimize-autoloader
php scripts/build.php --strict
```

### Step 3: Upload Files & Create Production `_private/.env`
1. Upload the contents of `dist/` to `/htdocs/` (via FTP or GitHub Actions).
2. Generate a one-time setup token locally:
   ```bash
   php -r "echo bin2hex(random_bytes(24)) . PHP_EOL;"
   ```
3. Via InfinityFree File Manager or FTP, create `/htdocs/_private/.env` (never commit this file to Git):

```ini
APP_NAME="Prasana Kumar A — Portfolio"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://yourdomain.infinityfreeapp.com
APP_TIMEZONE=Asia/Kolkata

DB_HOST=sqlXXX.infinityfree.com
DB_PORT=3306
DB_DATABASE=if0_XXXXXXX_portfolio
DB_USERNAME=if0_XXXXXXX
DB_PASSWORD=your_infinityfree_mysql_password
DB_CHARSET=utf8mb4

SESSION_NAME=PKA_PORTFOLIO_SID
SESSION_LIFETIME=3600
SESSION_SECURE=true
SESSION_HTTPONLY=true
SESSION_SAMESITE=Lax
FORCE_HTTPS=true

ADMIN_SETUP_TOKEN=paste_your_generated_48_char_token_here
```

### Step 4: Bootstrap Initial Admin Account
1. Navigate to `https://yourdomain.infinityfreeapp.com/admin/setup`.
2. Enter your `ADMIN_SETUP_TOKEN`, Full Name, Username, Email, and Strong Password.
3. Submit the form. `/admin/setup` automatically locks permanently once created.
4. Edit `/htdocs/_private/.env` and set `ADMIN_SETUP_TOKEN=` (blank) as extra hygiene.

### Step 5: Verify Production Deployment
- Open `https://yourdomain.infinityfreeapp.com/` and verify all sections render from DB.
- Verify Light/Dark theme toggle persists across reloads.
- Verify `https://yourdomain.infinityfreeapp.com/_private/.env` returns `403` or `404`.
- Sign into `https://yourdomain.infinityfreeapp.com/admin`, upload your PDF resume, and test downloading it.
- Submit a test contact form message and verify it appears in `/admin/messages`.

## Permissions Checklist

- Directories (`_private/storage/logs`, `uploads/*`): `0755`
- PHP / asset files: `0644`
- `_private/.env`: `0600` (or `0640` if required by web server UID)
