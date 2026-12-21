# E-billing — security remediation branch

This branch is a **security-hardening work in progress**, not a certified production release.

## Important repository gaps

The original repository references `includes/config.php`, frontend files under `js/` and `css/`, and invoice/download directories, but these dependencies are not present in the tracked repository tree. The application cannot be deployed reproducibly until the missing files and dependencies are restored and reviewed. Do not upload a production database or customer records to a free host.

## Configuration

Set the following environment variables in the hosting control panel:

- `EBILLING_DB_HOST`
- `EBILLING_DB_USER`
- `EBILLING_DB_PASS`
- `EBILLING_DB_NAME`

The committed `includes/config.php` deliberately contains no credentials. Existing application constants for company identity, currency, VAT, invoice branding, timezone, and email must be migrated to environment-backed configuration before the application can run.

## Security work still required before production

- Add CSRF tokens to every state-changing form and AJAX request, then call `require_csrf()` in the corresponding endpoint.
- Replace all SQL string concatenation in `response.php` and page handlers with prepared statements.
- Recalculate invoice totals on the server; never trust browser-supplied totals.
- Escape every untrusted value at its HTML output context using `e()`.
- Convert business tables to InnoDB, use decimal monetary columns, and add unique/foreign-key constraints after a verified data migration.
- Store generated PDFs and exports outside the public web root and serve them through authenticated download handlers.
- Replace legacy PHPMailer with a supported maintained release and authenticated SMTP.
- Add role-based authorization, login throttling, audit logs, secure password reset, and automated backup/restore.
- Restore and pin frontend/PDF dependencies; run PHP lint, dependency audits, and functional/security tests.

## Safe deployment sequence

1. Restore missing assets and establish the supported PHP version.
2. Create a disposable staging database and run migration tests against a copy.
3. Complete the remaining security work above.
4. Run automated tests and an independent security review.
5. Deploy staging with synthetic data only.
6. Verify backups, restore, email, PDF, invoice numbering, and access control.
7. Use managed production hosting with private backups and monitoring for real business data.

Never use the seeded `admin/admin` credentials from the original SQL dump. Create a unique administrator password using a one-time setup procedure and remove the setup route after provisioning.
