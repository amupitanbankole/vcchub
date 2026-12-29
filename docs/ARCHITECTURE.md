# VCCHub architecture

## Provider boundaries

The application uses provider interfaces so the customer application is not coupled to one issuing or settlement vendor.

- Card issuer: `CardIssuerInterface`
- Settlement/deposit provider: to be added after partner selection and onboarding.
- KYC provider: to be added after the issuer confirms accepted countries and identity requirements.

## Proposed production flow

1. Customer completes VCCHub account registration.
2. An approved KYC provider and issuing programme perform required identity and eligibility checks.
3. An approved settlement provider receives and screens deposits.
4. Settlement is reconciled before any customer ledger credit.
5. An issuer-approved funding operation funds a card or programme balance.
6. Issuer webhooks update card and transaction states after signature verification and idempotency checks.

## Important constraints

- No direct customer custody of private keys by this application.
- No deposit address generation or blockchain payment acceptance in the demo.
- No live card creation until an issuing agreement and approved programme are in place.
- Never persist full card numbers, CVVs, PINs, or authentication secrets.
- Use a double-entry ledger; do not treat a displayed balance as proof of settled funds.
- Country eligibility, permitted card use, recurring payments, 3-D Secure and merchant category restrictions must be confirmed by the issuer.
