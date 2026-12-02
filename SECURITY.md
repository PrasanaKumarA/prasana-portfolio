# Security Architecture & Hardening Guide

## Authentication & Session Security

- **No Public Registration:** Only CLI `scripts/bootstrap-admin.php` or a one-time `ADMIN_SETUP_TOKEN` (strictly disabled once `COUNT(*) > 0` in `admins`) can create the initial administrator account.
- **Password Hashing:** `password_hash($password, PASSWORD_DEFAULT)` and `password_verify()`, with automatic `password_needs_rehash()` upgrades upon login.
- **Session Fixation Mitigation:** `Session::regenerate()` is called immediately upon successful login and password change, alongside `CsrfService::rotate()`.
- **Cookie Security:** `HttpOnly=true`, `SameSite=Lax`, `use_strict_mode=1`, `use_only_cookies=1`, and `Secure=true` when HTTPS or `SESSION_SECURE=true` is enabled.
- **Brute-Force Throttling:** `RateLimiterService` tracks failed logins in `rate_limits` across both IP and IP+identity scopes (`LOGIN_MAX_ATTEMPTS=5`, `LOGIN_LOCKOUT_SECONDS=900`).
- **Generic Login Errors:** Failed logins always emit the same generic credential error without revealing whether an account exists.

## Injection, XSS, CSRF & Access Control

- **SQL Injection Prevention:** Every query uses `PDO` prepared statements with `PDO::ATTR_EMULATE_PREPARES => false`. Dynamic table sorting in `BaseModel::runPaginatedQuery()` uses strictly whitelisted `ORDER BY` column maps.
- **Cross-Site Scripting (XSS):** Every dynamic template value is encoded via `e()` (`htmlspecialchars(..., ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8')`). `ValidationService::safeUrl()` blocks `javascript:` and `data:` schemes.
- **CSRF Protection:** `CsrfMiddleware` validates `_csrf_token` (or `X-CSRF-Token`) using `hash_equals()` on all state-changing `POST` routes (public contact form, admin login, logout, and all admin CRUD actions).
- **Authorization Middleware:** Every `/admin/*` route (except `/admin/login` and locked `/admin/setup`) runs `AuthMiddleware` which verifies both session validity and active `admins.is_active = 1` status in MySQL.

## File Upload & Path Security

- **Whitelist Only:**
  - Images: `.jpg`, `.jpeg`, `.png`, `.webp` validated via extension, `finfo` (`FILEINFO_MIME_TYPE`), and `getimagesize()`.
  - Resumes: `.pdf` validated via extension, `finfo` (`application/pdf`), and `%PDF-` magic header bytes.
  - Certificates: `.jpg`, `.jpeg`, `.png`, `.webp`, `.pdf`.
- **Forbidden Uploads:** `.php`, `.phtml`, `.phar`, `.html`, `.svg`, and executables are strictly rejected in PHP AND blocked from direct execution/access inside `public/uploads/.htaccess`.
- **Path Traversal Protection:** Null bytes and `..` are rejected on upload; stored files receive cryptographically random names (`bin2hex(random_bytes(16))`); file deletion resolves `realpath()` and verifies containment within `uploads/`.

## Production Error Handling & Headers

- When `APP_ENV=production` or `APP_DEBUG=false`, uncaught errors never expose SQL messages or stack traces to visitors—details are written to `storage/logs/app.log` (HTTP-blocked).
- `SecurityHeadersMiddleware` emits `X-Content-Type-Options: nosniff`, `X-Frame-Options: SAMEORIGIN`, `Referrer-Policy: strict-origin-when-cross-origin`, `Permissions-Policy`, and a strict `Content-Security-Policy` (`script-src 'self'`, `object-src 'none'`).

## Audit Trail

`AuditLogService` logs `login_success`, `login_failed`, `logout`, `admin_bootstrap`, `password_changed`, `create`, `update`, `delete`, `resume_upload`, `message_delete`, and `settings_update` with IP address and timestamp into `audit_logs`.
