# KostKita

KostKita is a Laravel and Inertia application for kost owners. Phase 1 establishes owner and Super Admin accounts, tenant isolation, audit records, and property management. Tenant and staff application access is not part of the product.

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

Resend is supported natively: set `MAIL_MAILER=resend`, fill `RESEND_API_KEY`, verify the sending domain in Resend, and use that domain in `MAIL_FROM_ADDRESS`. A local SMTP catcher such as Mailpit also works during development with `MAIL_MAILER=smtp`, `MAIL_HOST=127.0.0.1`, and port `1025`.

After configuring mail, verify delivery from the server shell:

```sh
php artisan app:mail-test owner@example.com
```

The command prints the active mailer and sender, sends a test message, and reports the transport error if delivery fails. When `MAIL_MAILER=log`, it warns that the message only goes to `storage/logs/laravel.log`.

To diagnose the real verification notification for a specific account:

```sh
php artisan app:verification-mail owner@example.com
```

This sends the same notification used by registration and the resend button, bypasses the user-facing failure message, and prints the transport error. Common Resend causes are an unverified sender domain, an API key without permission, or the `onboarding@resend.dev` sender, which only delivers to the email address that owns the Resend account. Verification recipients on addresses such as `owner@kostkita.test` are also rejected by real mail providers. Delivery failures are logged in `storage/logs/laravel.log`.

If mail delivery is unavailable, an operator with shell access can print a fresh, one-hour verification link:

```sh
php artisan app:verification-link owner@example.com
```

After registration the owner is signed out and returned to the login page. They can sign in immediately, but owner areas remain locked until the email is verified. The verification page offers a resend action and a logout link back to the login page.

Owners can register through the public registration page. Create the initial Super Admin from a trusted shell with:

```sh
php artisan app:create-super-admin
```

The command asks for the account name, email, and password interactively. Do not place the password in command arguments or source files.

## Production data store

Production uses PostgreSQL. Configure its connection through deployment secrets; do not put credentials in `.env.example` or commit a real `.env` file. The Proxmox and Docker deployment source of truth is [docs/deployment/HOMELAB-SSOT.md](docs/deployment/HOMELAB-SSOT.md), with application decisions indexed in [docs/README.md](docs/README.md).
