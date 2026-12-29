# Module 3 — Customer Dashboard

## Features
- Authenticated customer overview.
- Database-backed wallet balances grouped by asset.
- Card totals and active/frozen counts.
- Pending deposit count.
- Recent card transactions scoped to the signed-in customer.
- Notifications inbox and mark-all-read action.
- Basic profile settings (name and optional two-letter country code).

## Apply the migration
Import `database/module3_dashboard.sql` after the base schema and Module 2 migration. Run it once.

## Safety
- Dashboard queries are scoped to the authenticated user ID.
- Balances are read-only; this module does not alter wallet balances or create ledger entries.
- Only card last-four digits may appear. Full card credentials are never stored or displayed.
- Deposits, card creation and spending remain disabled pending approved programme partners.
- Notification actions are shown only for local root-relative paths.
