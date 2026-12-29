# VCCHub

A PHP 8.4 / MySQL 8 starter application for a compliant virtual-card management platform.

## Current status

This repository starts in **sandbox/demo mode**. It does not issue real cards, accept deposits, custody cryptocurrency, or move money. Card and funding workflows must remain disabled until an issuing programme, settlement partner, legal structure, and country eligibility are approved in writing.

## Stack

- PHP 8.4+
- MySQL 8+
- Bootstrap 5 (CDN in the initial UI)
- PDO with prepared statements
- Provider adapter pattern for future issuer integrations

## Local setup (Windows/XAMPP)

1. Clone the repository into `C:\xampp\htdocs\vcchub`.
2. Copy `.env.example` to `.env` and set a unique `APP_KEY`.
3. Create a MySQL database named `vcchub`.
4. Import `database/schema.sql` using phpMyAdmin.
5. Configure the database values in `.env`.
6. For local testing, point Apache's document root to the `public` directory. Do not expose the project root, `config`, `storage`, or `.env` to the web.
7. Open the local site.

## Security notes

- Never commit `.env`, API secrets, private keys, seed phrases, or card security data.
- Store only issuer references and permitted masked card metadata. Never store full PAN, CVV, PIN, or track data.
- Verify webhook signatures and enforce idempotency before processing any provider event.
- Use an immutable, balanced ledger for money movement.
- Keep real deposits, conversion, card issuance, and withdrawals disabled until the relevant partners and compliance arrangements are approved.

## Planned modules

1. Foundation and configuration
2. Customer authentication and account security
3. KYC integration (provider adapter)
4. Deposit and settlement integration (sandbox first)
5. Card issuer integration (sandbox first)
6. Ledger, card funding and transactions
7. Administration, reconciliation and risk controls
8. Production hardening and deployment

## Development

Run PHP syntax checks with:

```powershell
C:\tools\php84\php.exe -l public\index.php
```

See `docs/ARCHITECTURE.md` for the integration boundaries.
