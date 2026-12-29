# Module 2 — Authentication

## Features
- Customer registration with email verification.
- Password hashing using PHP's password API.
- Login with session ID rotation and throttling.
- One-time, expiring email-verification and password-reset tokens (only SHA-256 token hashes are stored).
- CSRF checks on state-changing forms.
- Customer/admin roles and a CLI-only administrator bootstrap command.
- Protected dashboard and POST-only logout.

## Apply the migration
Import `database/module2_auth.sql` after the original `database/schema.sql` has been imported. The migration adds the role field and token/rate-limit tables. Do not import it twice.

## Local email testing
The default `MAIL_TRANSPORT=log` writes verification and password-reset links to `storage/logs/mail.log` only when `APP_ENV=local`. This directory is excluded from Git. For production, configure a real transactional email provider; do not use the local log transport.

## Create the first administrator
Run from the repository root:
```cmd
C:\tools\php84\php.exe bin\create-admin.php
```
The command is CLI-only and prompts for the administrator email, name and password. No default credentials are created.

## Security notes
- New accounts remain pending until email verification.
- The public registration endpoint cannot create administrator accounts.
- Passwords require at least 12 characters.
- Card PAN, CVV and PIN are not collected or stored.
- This module does not enable real card issuance, deposits or USDT processing.
- Configure HTTPS, a transactional email provider, log rotation and additional production controls before launch.
