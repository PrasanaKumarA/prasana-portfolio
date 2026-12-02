# Database Backup, Restoration & Rollback Guide

## 1. Automated CLI Backup (Local / SSH)

Create a timestamped SQL backup stored in `storage/backups/`:

```bash
php scripts/backup.php
```

Or specify a custom output path:

```bash
php scripts/backup.php --output=storage/backups/pre_release.sql
```

`scripts/backup.php` uses PDO (`SHOW CREATE TABLE` + quoted `INSERT` rows) so backups work consistently with zero dependency on external shell utilities or exposing database passwords in process lists.

## 2. Automated CLI Restore (Local / SSH)

```bash
php scripts/restore.php --file=storage/backups/prasana_portfolio_YYYYMMDD_HHMMSS.sql --confirm
```

To restore safely into the separate test database first for verification:

```bash
DB_DATABASE=prasana_portfolio_test php scripts/restore.php --file=storage/backups/pre_release.sql --confirm
```

## 3. Shared Hosting Backup & Restore (InfinityFree phpMyAdmin)

Because InfinityFree does not provide SSH access:

### Backup via phpMyAdmin
1. Open **InfinityFree Control Panel → phpMyAdmin**.
2. Select your production database.
3. Click **Export → Quick → Format: SQL → Go** and save the `.sql` file securely offline.
4. Also download `/htdocs/uploads/` via FTP periodically so uploaded images and PDF resumes are backed up alongside database rows.

### Restore via phpMyAdmin
1. Open **phpMyAdmin → Select database**.
2. If performing a full rollback, select existing tables → **Drop** (only after confirming you have a valid backup!).
3. Click **Import**, choose your `.sql` backup file, and click **Go**.

## 4. Application Code Rollback Procedure

If a production deployment introduces a regression:

1. **Git Revert:**
   ```bash
   git checkout main
   git revert <bad_commit_sha>
   git push origin main
   ```
   GitHub Actions (`deploy.yml`) will re-run CI verification and redeploy the previous working code via FTP without touching `_private/.env`, `uploads/`, or the MySQL database.
2. **Database Rollback (only if a schema change was applied):**
   Restore the pre-change `.sql` dump created before applying the migration via phpMyAdmin or `scripts/restore.php --confirm`.
3. **Post-Rollback Verification:**
   Verify `/`, `/admin/login`, `/projects/...`, and `/_private/.env` (403/404) via browser or `php scripts/health-check.php --http=https://yourdomain.com`.
