---
id: SEC-001
title: Threat model and security findings
status: in-review
owner: reviewer
created: 2026-12-03
updated: 2026-12-03
related:
  - ARCH-001
  - API-001
  - DB-001
notion_page_id: 42b0105c-d06a-8100-9094-f0e7836276d0
notion_url: https://app.notion.com/p/42b0105cd06a81009094f0e7836276d0
---

# Threat model and security findings

## Summary

The system handles identity documents, selfies, phone numbers, addresses, payment references, and admin access. The threat model is dominated by **public routes that mutate or expose data**, **PII stored on a public disk and written to logs**, **payment callbacks without signatures**, and **secrets that were committed to a public repository**. Several findings are release blockers, not hardening items.

> **Immediate action:** rotate every credential that was ever committed in `config/ids.php` and `config/qbill.php`, then purge the secrets from Git history. The current working tree no longer contains the hardcoded values, but the public repository history still does.

## Assets

| Asset | Sensitivity | Where it lives |
|---|---|---|
| NRIC, selfie, driving licence | Critical | `user_extensions` paths; public disk in current code |
| Phone, address, name | High | `users`, `orders`, `promo_solo`, `user_extensions` |
| MariiCAS QR / rebate eligibility | High | `user_extensions`, `order_extensions`, `promo_solo` |
| Payment records and references | High | `payment_requests`, `payments`, `refund_requests`, `deposits`, `withdrawals` |
| IDS/Passport/Sanctum tokens | Critical | `access_tokens`, `passport_credentials`, `oauth_*`, env |
| Admin/customer sessions | High | `sessions`, cookies |
| API client token | High | Passport client credentials |
| Broadcast configuration | High | `broadcast_settings.configuration` |

## Actors and trust boundaries

```mermaid
flowchart LR
  Anon[Anonymous visitor] -->|HTTPS| Public[Public routes]
  Customer[Customer] -->|session| CustomerPanel[Customer panel]
  Staff[Staff/admin] -->|session| Admin[Admin panel]
  Partner[Partner] -->|Passport client token| API[Partner API]
  BPG[BPG/QBayar] -->|public callback| Webhooks[notify/* and api callback]
  IDS[IDS] -->|OAuth / login| Auth[Auth flow]

  Public --> DB[(MariaDB)]
  CustomerPanel --> DB
  Admin --> DB
  API --> DB
  Webhooks --> DB
```

Trust boundaries:

- **Anonymous → public web:** landing, subscription, receipt, callbacks.
- **Customer → customer panel:** should be self-scoped.
- **Staff → admin panel:** should require permissions.
- **Partner → API:** trusted client token, but not tied to a customer.
- **External provider → webhook:** untrusted input that must be verified.

## Authorization matrix (intended)

| Resource | Guest | Customer | Partner | Staff | Super admin |
|---|---|---|---|---|---|
| Landing / subscription | Read | Read | — | — | — |
| POS order creation | **No** | No | No | Create | Create |
| Own orders | No | Read | No | Read | Read |
| Other customers' orders | No | No | No | Read | Read |
| Public receipt | No | Own only | No | Read | Read |
| Promo registration | Create | Create | No | Read/update | Read/update |
| Payment callback | Provider only | No | No | No | No |
| Admin reports | No | No | No | Read | Read |
| Partner dashboard/orders | No | No | Read (own entitlement) | No | No |

## STRIDE

| Threat | Scenario | Impact | Likelihood | Mitigation |
|---|---|---|---|---|
| Spoofing | Forged BPG callback marks an order paid | High | High | Signature/shared-secret verification; idempotency |
| Spoofing | Magic token guessed/replayed | High | Medium | One-time, short-lived, hashed tokens; rotate on use |
| Tampering | Client changes `payment_amount` or `phone_no` | High | High | Server-side amount lookup; bind partner token to customer |
| Repudiation | No audit trail for refunds/status changes | Medium | High | Audit log with actor and before/after |
| Information disclosure | Public receipt by ID | High | High | Auth + ownership or signed URL |
| Information disclosure | NRIC/selfie on public disk | Critical | High | Private disk + signed URLs |
| Information disclosure | OTP/PII in logs | Critical | High | Remove logs; structured redaction |
| Denial of service | No rate limits on callbacks/API | Medium | Medium | Throttle + queue |
| Elevation of privilege | Any user can access panels | Critical | High | Restrict `canAccessPanel`; enforce policies |
| Elevation of privilege | Public POS | Critical | High | Auth middleware + policy |

## Findings

| ID | Severity | Finding | Evidence | Status |
|---|---|---|---|---|
| SEC-001 | Critical | Hardcoded IDS/QBill secrets committed to a public repository | `config/ids.php`, `config/qbill.php` before remediation; `git log` baseline | Current code fixed; **rotation and history purge pending** |
| SEC-002 | Critical | `/admin/pos/create` is public and renders the order wizard | Route has only `web` middleware; `MainPosPage` renders `OrderWizard` | Fixed (auth + order policy, tested) |
| SEC-003 | Critical | `/order-receipt/{id}` is public and enumerable | Route has only `web`; `OrderReceipt` loads by ID; displays customer/order | Fixed (signed URL, tested) |
| SEC-004 | Critical | NRIC/selfie/MariiCAS files stored on the public disk | `Solo1::uploadDetails`, `uploadMariiCas`: `store(..., 'public')`; public URL | Mitigated (new uploads private; legacy migration command) |
| SEC-005 | High | OTP logged in plaintext and no attempt limit | `SubsDetailPage::sendOtp` logs OTP; `verifyEnrollment` has no counter | Mitigated (logs removed, 5-min expiry, 5-attempt lock, tested) |
| SEC-006 | High | Payment callbacks have no signature verification | `PaymentCallback`, `NotifyController` trust request data | Open |
| SEC-007 | High | Callback state changes are not transactional/idempotent | `PaymentCallback` creates payment and updates request without `DB::transaction`/unique constraint | Mitigated (transaction + row lock + amount check; unique index pending) |
| SEC-008 | High | Any authenticated user can access both panels | `User::canAccessPanel()` returns `true` | Fixed (admin restricted to super_admin/sysadmin, tested) |
| SEC-009 | High | Partner API trusts arbitrary `phone_no` | `DashboardController`, `OrderController` query by request phone | Open |
| SEC-010 | High | PII and payloads written to logs | `NotifyController`, `PaymentCallback`, `SubscribeService`, `Payment::refund`, `ApiRequest` | Partial (callback/OTP/subscription logs removed; other logs remain) |
| SEC-011 | High | Mass assignment on sensitive models | `$guarded = []` on `Order`, `PromoSolo`, `Payment`, `RefundRequest` | Open |
| SEC-012 | High | SVG accepted for KYC uploads on public disk | `Solo1::uploadDetails` `mimes:jpeg,png,jpg,gif,svg` | Fixed (SVG removed) |
| SEC-013 | High | Dependency advisories | `composer audit --no-dev` | Open |
| SEC-014 | High | Missing classes on callback/admin paths | `Receipt`, `PaymentRequestNotifyLog`, `SendDebitNotify`, `QBillService` | Open |
| SEC-015 | Medium | Magic tokens in URL and WhatsApp messages | `AccessToken`, `PromoSolo::dataNotif*` button parameters | Open |
| SEC-016 | Medium | API docs gate `viewApiDocs` is undefined | `RestrictedApiDocsAccess`; no `Gate::define` | Open (availability) |
| SEC-017 | Medium | `Gate::before` grants all abilities to `sysadmin` | `AuthServiceProvider`; current role is `super_admin` | Verify |
| SEC-018 | Medium | No audit trail for refunds/status changes | No audit table/package | Open |
| SEC-019 | Medium | Broadcast configuration may store secrets in plaintext | `broadcast_settings.configuration` longtext | Open |
| SEC-020 | Medium | No rate limiting on API/callbacks | No `throttle` middleware | Fixed (API 60/min, callbacks 120/min) |
| SEC-021 | Medium | MariiCAS fetch relies on URL prefix only | `Solo1::scanQrCode`, `uploadMariiCas` | Partial |
| SEC-022 | Medium | Duplicate customer order resource with `$shouldSkipAuthorization` | `app/Filament/Customer/Resources/OrderResource.php`; namespace/path mismatch | Fixed (duplicate resource removed) |
| SEC-023 | Low | Public `dev-login` is local-only | Guarded by `APP_ENV=local` | Mitigated |
| SEC-024 | Low | Full request/response logging in `ApiRequest` | `callApi` logs `$data` | Open |

## Remediation status (2026-12-03)

Implemented in the first security slice:

- **POS:** `/admin/pos/create` now requires `auth` and `can:create,App\Models\Order`; guest and unauthorized tests added.
- **Receipts:** `/order-receipt/{id}` now requires a signed URL; unsigned requests return 403. WhatsApp and Filament print links generate 7-day signed URLs.
- **Panel access:** only `super_admin`/`sysadmin` can enter the admin panel; the customer panel remains available to authenticated users.
- **OTP:** plaintext OTP logging removed; OTPs expire after 5 minutes, lock after 5 failed attempts, and are cleared on success.
- **Payment callback:** transaction + row lock + amount/reference checks; full payload logging removed. A provider signature is still required.
- **Uploads:** SVG removed from KYC image validation.
- **Dead code:** duplicate customer `OrderResource` deleted.

- **Private KYC storage:** new NRIC/selfie/MariiCAS uploads use the private `local` disk; `/kyc/{userExtension}/{document}` serves them with auth + ownership/admin checks; `app:migrate-kyc-to-private` moves legacy files.
- **Rate limiting:** partner API 60/min, payment callback 120/min, `notify/*` 120/min.

Still open from the table: secret rotation/history purge (SEC-001), legacy PII migration (SEC-004), provider signature verification (SEC-006), API IDOR (SEC-009), mass assignment (SEC-011), dependency advisories (SEC-013), missing classes (SEC-014), audit trail (SEC-018), and remaining PII logs (SEC-010/024).


## Critical findings in detail

### SEC-001 — Secrets in a public repository

- `config/ids.php` contained default client secrets and a JWT.
- `config/qbill.php` contained a default API key.
- The repository is public. The baseline commit and subsequent history contain the values.

**Required actions:**

1. Rotate the IDS client secrets, central IDS secrets, the `CENTRAL_CC` token, and the QBill API key at the providers.
2. Remove the values from current config (done) and add env placeholders to `.env.example` (done).
3. Purge the secrets from Git history (force-push) after rotation, or treat the repository as compromised and recreate it.
4. Audit provider logs for use of the old credentials.

### SEC-002 — Public POS

`routes/web.php` registers `admin/pos/create` outside the Filament panel middleware. `MainPosPage` renders `OrderWizard`, which can create customers, orders, and payments. An unauthenticated visitor can reach the full POS UI.

**Fix:** add `auth` + an explicit policy/middleware, or move the route under the Filament panel; add a feature test that guests are redirected.

### SEC-003 — Public receipt

`/order-receipt/{id}` is public and loads any order by ID. The receipt includes customer name, phone, delivery address, items, and totals. IDs are sequential.

**Fix:** require auth and ownership, or issue a signed/expiring URL for WhatsApp. Add an IDOR test.

### SEC-004 / SEC-012 — PII on public disk + SVG

NRIC front/back, selfie, and MariiCAS PDFs were stored on the `public` disk. The NRIC/selfie validation allowed `svg`, which can carry script and be served from the app origin. This is a stored-XSS and privacy risk.

**Implemented 2026-12-03:** new KYC uploads use the private `local` disk; `/kyc/{userExtension}/{document}` requires auth and owner/admin access; SVG was removed from validation; `app:migrate-kyc-to-private` moves legacy files. Legacy files still need to be migrated in each environment.

### SEC-005 — OTP logging and brute force

`sendOtp` logs the OTP and the full broadcast payload. `verifyEnrollment` checks the hash but has no attempt limit, expiry check, or resend throttle. An attacker with log access or an unlocked session can enumerate OTPs.

**Fix:** never log OTP; add `otp_expires_at`, attempt counter, lockout, resend cooldown, and audit events.

### SEC-006 / SEC-007 — Callback integrity

`PaymentCallback` and `NotifyController` trust the request body. There is no signature/shared-secret check, no amount verification against the payment request, no transaction, and no unique constraint on the payment reference. The only replay guard is `payment_request.status == 1`, which is racy.

**Fix:** verify a provider signature/secret; use `DB::transaction`; add a unique index on `(payment_request_id, payment_reference)`; verify amount/currency; return a signed acknowledgement; test replay and concurrency.

### SEC-008 — Panel access

`User::canAccessPanel(Panel $panel): bool { return true; }` means any authenticated user can open both panels. Resource policies may still deny actions, but the panel itself and pages without policies are exposed.

**Fix:** return `true` only for the intended roles/panel; verify every page/resource has a policy; add panel-access tests.

### SEC-009 — Partner API IDOR

`POST /api/dashboard` and `POST /api/orders` accept `phone_no` and return that customer's data. A valid client token is not bound to a customer or partner entitlement. If one token is shared or leaked, any customer's data is queryable.

**Fix:** define the trust model; bind tokens to a partner/tenant; require a signed customer identifier; add rate limits and audit logs.

### SEC-010 — PII in logs

Examples:

- `NotifyController` logs the full request.
- `PaymentCallback` logs the full callback payload.
- `SubscribeService` logs the e-mandate payload (name, ID number, phone, email).
- `Payment::refund` logs customer name, phone, amount, and refund payload.
- `ApiRequest::callApi` logs request data, which may include bearer tokens.
- `SubsDetailPage` logs the OTP and broadcast payload.

**Fix:** remove payload logging; log IDs/references only; add a redaction layer; configure Sentry `before_send` scrubbing.

## Mitigations already present

- `dev-login` is guarded by `APP_ENV=local`.
- Public callbacks are excluded from CSRF intentionally.
- `RestrictedApiDocsAccess` is wired to Scramble.
- MariiCAS URLs are checked against `https://insentif.marii.my` before fetching.
- Filament resources use Shield permissions (with gaps noted above).
- CI runs PHPStan and Pest; the baseline is committed.

## Residual risk

Even after the fixes above, the following remain:

- No audit trail for sensitive admin actions.
- No encryption at rest for PII columns.
- No WAF/rate limiting at the edge.
- Dependency upgrades require a dedicated regression pass.
- The public Git history may retain secrets until purged and rotated.

## Handoff

- **Inputs used:** routes/middleware, controllers, Livewire, models, config, logs, `composer audit`, policies.
- **Findings:** 24, with 4 critical and 10 high.
- **Next agent:** implementer for the P0 security slice; reviewer to verify.
