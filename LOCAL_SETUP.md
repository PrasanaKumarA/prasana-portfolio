# Local Setup Guide

## Prerequisites

- **PHP 8.2+** (tested on PHP 8.2, 8.3, 8.4, and 8.5) with extensions:
  - `pdo`, `pdo_mysql`, `fileinfo`, `mbstring`, `gd`, `json`
- **Composer 2.x**
- **MariaDB 11.4+** or **MySQL 8.0+**
- **Git**

Verify installed versions on Ubuntu Linux:

```bash
php -v
php -m | grep -E "pdo_mysql|fileinfo|mbstring|gd|json"
composer --version
mysql --version
```

## 1. Install PHP Dependencies

```bash
cd ~/Projects/prasana-portfolio
composer install
```

Bootstrap 5.3.3 and Bootstrap Icons 1.11.3 are already vendored locally under `public/assets/vendor/`, so no Node.js installation is required.

## 2. Configure Environment

```bash
cp .env.example .env
chmod 600 .env
```

Update `.env` with your local MariaDB/MySQL database and separate test database credentials:

```ini
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000

DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=prasana_portfolio
DB_USERNAME=portfolio_user
DB_PASSWORD=your_strong_local_password

TEST_DB_HOST=127.0.0.1
TEST_DB_PORT=3306
TEST_DB_DATABASE=prasana_portfolio_test
TEST_DB_USERNAME=portfolio_user
TEST_DB_PASSWORD=your_strong_local_password
```

## 3. Create Local Databases & Run Migrations

```bash
sudo mysql <<'SQL'
CREATE DATABASE IF NOT EXISTS prasana_portfolio CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE DATABASE IF NOT EXISTS prasana_portfolio_test CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER IF NOT EXISTS 'portfolio_user'@'127.0.0.1' IDENTIFIED BY 'your_strong_local_password';
GRANT ALL PRIVILEGES ON prasana_portfolio.* TO 'portfolio_user'@'127.0.0.1';
GRANT ALL PRIVILEGES ON prasana_portfolio_test.* TO 'portfolio_user'@'127.0.0.1';
FLUSH PRIVILEGES;
SQL

php scripts/migrate.php
```

## 4. Create the Local Administrator Account

```bash
php scripts/bootstrap-admin.php
```

Follow the prompts for Full Name, Username, Email, and Strong Password (minimum 10 characters with uppercase, lowercase, and numeric characters).

## 5. Run Verification & Start Dev Server

```bash
composer lint
composer test
php scripts/health-check.php
php -S 127.0.0.1:8000 -t public
```

Open:
- Public Portfolio: `http://127.0.0.1:8000`
- Admin Dashboard: `http://127.0.0.1:8000/admin`

## Troubleshooting

- **Access denied on MariaDB:** Verify `DB_HOST=127.0.0.1` (TCP) matches the host grant (`'portfolio_user'@'127.0.0.1'`).
- **Upload permission errors:** Ensure `public/uploads/*` and `storage/*` are writable by the PHP process.
- **PHPUnit database errors:** Ensure `prasana_portfolio_test` exists and `TEST_DB_*` variables in `.env` are valid.
