# E-billing security remediation

This branch is a **security remediation in progress**. It is not yet a production release and must not be used with real customer data.

## Changes made on this branch

- Added environment-based database and business configuration; no DB credentials are committed.
- Added hardened PHP session cookies, authentication checks, CSRF token validation, HTML output escaping helper, and administrator authorization.
- Added CSRF token propagation for jQuery AJAX calls in authenticated page headers.
- Replaced the legacy login handler with prepared statements, modern password verification, and automatic upgrade of legacy MD5 hashes after a successful login.
- Changed newly created/updated user passwords to `password_hash()` and added a minimum password length.
- Restricted user-management API actions to administrator sessions.
- Removed the predictable seeded administrator account from the fresh-install SQL.
- Converted the fresh-install schema to InnoDB/utf8mb4 and monetary columns to DECIMAL.
- Added a CLI-only first-administrator bootstrap script.
- Disabled legacy invoice create/edit/delete, PDF email and CSV export API actions because their old implementations contain SQL injection, unsafe file handling and client-trusted totals. They must be replaced before business use.
- Blocked direct public access to generated invoice and export directories, SQL dumps and ZIP archives.
- Added a GitHub Actions PHP syntax-check workflow.

## Required configuration

Set these environment variables in the hosting control panel:

- `EBILLING_DB_HOST`
- `EBILLING_DB_USER`
- `EBILLING_DB_PASS`
- `EBILLING_DB_NAME`

Business settings can be supplied with `EBILLING_COMPANY_*`, `EBILLING_CURRENCY`, `EBILLING_TIMEZONE`, `EBILLING_ENABLE_VAT`, `EBILLING_VAT_RATE`, `EBILLING_PAYMENT_DETAILS`, `EBILLING_FOOTER_NOTE`, and `EBILLING_EMAIL_*`.

After importing the updated `setup.sql`, run `php scripts/bootstrap-admin.php` from a trusted terminal to create the first administrator. The script must be removed from the deployed application after provisioning. Do not use the old `admin/admin` account.

## Blocking production gaps

1. The original repository is missing referenced frontend assets (`js/`, `css/`), language resources, and a number of runtime dependencies. The UI cannot be proven to run from the current repository snapshot.
2. Invoice workflows are intentionally disabled. A replacement must use prepared statements and transactions, validate all input, calculate totals on the server, enforce invoice ownership/permissions, and store PDFs privately.
3. Email needs a maintained PHPMailer release, authenticated SMTP configuration, attachment authorization, and tests.
4. All templates and remaining output paths need a complete context-aware XSS review.
5. Existing databases need a tested, non-destructive migration. Do not import the new schema over an existing production database.
6. Automated functional tests, dependency vulnerability scanning, backup/restore verification, and independent security testing are still required.
7. Confirm the hosting platform supports the required PHP version, MySQL features, environment variables, HTTPS, and private file storage.

## Release gates

- Restore and pin all missing frontend and backend dependencies.
- Test on a disposable staging database using synthetic records.
- Implement and test secure invoice/PDF/CSV/email flows.
- Verify role separation, CSRF, XSS, SQL injection resistance, file access controls, login throttling and password reset.
- Run the CI lint workflow and add unit/integration/security tests.
- Verify backup restoration and operational logging.
- Have an independent reviewer assess the application before enabling real business data.

**Do not merge or deploy this branch as production-ready yet.**
