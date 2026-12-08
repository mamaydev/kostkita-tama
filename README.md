# KostKita

KostKita is a Laravel and Inertia application for kost owners. Phase 1 establishes owner and Super Admin accounts, tenant isolation, audit records, and property management. Tenant and staff application access is not part of the product. The public catalog at `/` lets prospective renters browse available rooms, including property and room photo galleries; the owner marketing page is at `/homepage`.

## Documentation

- [AGENTS.md](AGENTS.md) — entry point for agents working in this repository.
- [docs/README.md](docs/README.md) — SSOT index for product, architecture, data, security, UX, business rules, quality, plans, audits, and reports.
- [LOG.md](LOG.md) — chronological change log.

## Local setup

Requirements: PHP 8.3+, Composer, Node.js, and npm.

```sh
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
npm install
npm run dev
```

In another terminal, run `php artisan serve` to serve the application locally. Local development uses SQLite. Verification email is written to the local log mailer unless mail is configured.

## Authentication

Web login uses an 8-hour JWT access token and a 12-hour sliding refresh token stored in HttpOnly cookies. After a valid password (and 2FA when enabled), KostKita sends a single-use login link bound to the originating browser; the link opens a confirmation page before the session is issued. An active browser refreshes silently, while a login without a valid refresh token requires a new email challenge. Logout, password reset, password change, and owner suspension revoke all sessions.

"Ingat saya di perangkat ini" stores only the email in a cookie; the password remains with the browser or password manager. The full policy is in [docs/security/access-control.md](docs/security/access-control.md).

## Email verification

Registration requires a verified email. The default `MAIL_MAILER=log` does not deliver mail; it writes the message, including the signed verification link, to `storage/logs/laravel.log`.

For real delivery, set SMTP credentials in `.env` or in the deployment environment file. Example:

```dotenv
MAIL_MAILER=smtp
MAIL_SCHEME=tls
MAIL_HOST=smtp.example.com
MAIL_PORT=587
MAIL_USERNAME=your-smtp-username
MAIL_PASSWORD=your-smtp-password
MAIL_FROM_ADDRESS=no-reply@your-domain.test
MAIL_FROM_NAME="KostKita"
```

The mail provider must allow the configured sender address. Verification links are signed with `APP_URL`, so `APP_URL` must match the public origin used by owners (for staging, `https://kostkita.sequein.my.id`). After changing the environment file on the server, recreate the `app` and `scheduler` containers so the new configuration is loaded.

TLS terminates at Cloudflare, and the internal Traefik hop can reach the application over HTTP. The `ForceHttpsScheme` middleware and the nginx configuration always present the request as HTTPS, because a verification link signed for `https://` is rejected as an invalid signature when Laravel sees `http://`. Keep `APP_URL` on `https://` and preserve those settings if the proxy chain changes.

Resend is supported natively: set `MAIL_MAILER=resend`, fill `RESEND_API_KEY`, verify the sending domain in Resend, and use that domain in `MAIL_FROM_ADDRESS`. A local SMTP catcher such as Mailpit also works during development with `MAIL_MAILER=smtp`, `MAIL_HOST=127.0.0.1`, and port `1025`.

After configuring mail, verify delivery from the server shell:

```sh
php artisan app:mail-test owner@example.com
```

The command prints the active mailer and sender, sends a test message, and reports the transport error if delivery fails. When `MAIL_MAILER=log`, it warns that the message only goes to `storage/logs/laravel.log`.

If mail delivery is unavailable, an operator with shell access can print a fresh, one-hour verification link:

```sh
php artisan app:verification-link owner@example.com
```

After registration the owner is signed out and returned to the login page. Signing in before verification sends a verification email and opens the verification notice. Clicking the signed link verifies the email and signs the owner in to the dashboard; the notice offers a resend action.

Owners can register through the public registration page. Create the initial Super Admin from a trusted shell with:

```sh
php artisan app:create-super-admin
```

The command asks for the account name, email, and password interactively. Do not place the password in command arguments or source files.

## Production data store

Production uses PostgreSQL. Configure its connection through deployment secrets; do not put credentials in `.env.example` or commit a real `.env` file. The Proxmox and Docker deployment source of truth is [docs/deployment/HOMELAB-SSOT.md](docs/deployment/HOMELAB-SSOT.md), with application decisions indexed in [docs/README.md](docs/README.md).
