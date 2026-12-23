# Passport Application System

An internal administrative web system that simulates the passport application workflow. Authenticated staff enter and process application data; applicants do not use this system directly. All data is dummy data for learning and portfolio purposes.

## Features

- Admin login, logout, and account update (`auth/`)
- Application registration and queue handling (`application.php`, `processing.php`)
- Re-registration and document status validation (`re_registration.php`, `pending_re_registration.php`, `edit_document.php`, `rejected_documents.php`)
- Reports with PDF export (`reports.php`, `export_report_pdf.php`)
- Shared layout and helpers (`layouts/`, `base/`, `helpers/`)

## Security notes

- Passwords are verified with `password_verify` against `password_hash` values.
- Login regenerates the session id and rotates the CSRF token.
- Login and account update forms require a CSRF token.
- Sessions use HttpOnly and SameSite=Lax cookies, with Secure on HTTPS.
- `helpers/security.php` also provides tested PDF, JPG, and PNG upload validation and random stored names for future upload handlers. The current document pages record document status and do not accept file uploads.
- Never commit `config/database.php`, real credentials, or applicant documents.

## Quick start

1. Install PHP and MySQL, for example with XAMPP.
2. Run `composer install`.
3. Create the MySQL database `uas_paspor`.
4. Create local `config/database.php` with your own connection settings. It is ignored by Git.
5. Serve the project with Apache (for example XAMPP, at `http://localhost/passport-application-system`) or run `php -S localhost:8000`.

## Tests

```bash
php tests/security_helpers_test.php
```

CI lints every PHP file and runs the security helper tests.

## License

MIT. See [LICENSE](LICENSE).

## Author

Mirangga Jakti

- GitHub: https://github.com/rangga-jakti
- LinkedIn: https://www.linkedin.com/in/mirangga-jakti/
