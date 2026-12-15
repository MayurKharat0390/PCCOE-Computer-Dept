# UHV Website PHP Converted

A PHP and MySQL draft of the UHV Django site. The Django source folder was not modified. Review this copy on a staging host before handing it to the college.

## Requirements

- PHP 8.2 or newer with `pdo_mysql`, `pdo_sqlite` (only needed for import), `fileinfo`, `mbstring`, and OpenSSL enabled
- MySQL 8 or MariaDB with permission to create/alter the database tables
- Apache with `mod_rewrite` and `AllowOverride All`, or equivalent routing rules

## Setup

1. Copy this folder to a PHP hosting account and point the site document root at this folder.
2. Create a MySQL database and a dedicated database user.
3. Copy `.env.example` to `.env` and set the database values. Configure the hosting environment to load `.env` values; PHP does not load it automatically. Keep `.env` private and never commit it.
4. Import `database/schema.mysql.sql` into the empty database.
5. Copy the existing Django SQLite database to a private machine or staging environment. Set `DJANGO_SQLITE_PATH` in the PHP process environment to its path. Run `php tools/import_django_sqlite.php --confirm` once to migrate the existing records. The importer opens SQLite read-only and prints table names/counts, not record values. Review the resulting counts before opening the site to users.
6. Ensure `uploads/` is writable by PHP and is backed up. Set `UPLOAD_MAX_BYTES` to a limit appropriate for the host.
7. Set `APP_BASE_URL` to the final HTTPS site URL. Set `SESSION_SECURE_COOKIE=1` after HTTPS is active.
8. Configure SMTP (`EMAIL_HOST`, `EMAIL_PORT`, `EMAIL_USER`, `EMAIL_PASSWORD`, `EMAIL_FROM`, `CONTACT_RECIPIENT_EMAIL`) if contact messages should be emailed. Messages are stored in the database even when SMTP is not configured.
9. Visit the site and review login, registration, password handling, journal/reflection/progress workflows, uploads, staff/admin access, and all public pages on staging.

## Import notes

The importer uses primary-key upserts. Run it against an empty target database for a clean migration. If run again, rows with matching IDs are updated; rows absent from the source are not deleted. Take a database backup before any repeat import. User password hashes are retained in Django format and upgraded to PHP's password hash after successful login.

The importer migrates database records only. Static media has been copied into `assets/` and `uploads/`; compare those files with the Django deployment before launch. The source project may have content or configuration outside the database and copied media that needs a separate review.

## Security and release checklist

- Use HTTPS and secure session cookies.
- Set strong database and SMTP credentials outside source control.
- Keep `.env`, `database/`, `includes/`, `templates/`, and `tools/` inaccessible over HTTP; `.htaccess` blocks direct access on Apache.
- Review staff accounts and permissions before launch.
- Configure backups for MySQL and user uploads.
- Run through the full site on the college's actual PHP/MySQL hosting. This draft has not been tested against a live MySQL service or the college hosting configuration.
