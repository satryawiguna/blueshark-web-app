---
id: PRD-001
title: BlueShark BERP — product requirements baseline
status: in-review
owner: planner
created: 2026-12-03
updated: 2026-12-03
related:
  - DISC-001
  - ARCH-001
  - API-001
  - UX-001
notion_page_id: 42b0105c-d06a-815c-b38a-d620eb0d362c
notion_url: https://app.notion.com/p/42b0105cd06a815cb38ad620eb0d362c
---

# BlueShark BERP — product requirements baseline

## Basis of this document

This is a **reconstructed baseline** of the product that exists in the repository on **2026-12-03**, not a stakeholder-approved roadmap. Each requirement is marked with its observed status:

- **Implemented** — code path exists and is plausibly usable.
- **Partial** — code exists but a dependency, screen, or control is incomplete.
- **Broken** — code references a missing class or has a known runtime defect.
- **Unknown** — behavior depends on external systems or data not available here.

Business priority must be confirmed by the product owner.

## Summary

BERP supports four commercial motions: retail/POS, the SOLO1 promotion, battery subscriptions, and partner order lookup. The back office and customer portal are Filament panels; public acquisition and subscription flows are Livewire wizards.

## Goals

- Complete an order accurately across POS, promotion, and admin channels.
- Take and reconcile payments reliably.
- Verify identity and MariiCAS eligibility for the SOLO1 promotion.
- Enroll subscribers, collect e-mandate and OTP, and bill recurring cycles.
- Give customers visibility of their own orders and receipts.
- Give finance and operations trustworthy reports.
- Expose a stable partner API.

## Non-goals

- Building a new commerce platform or rewriting the monolith.
- Multi-currency, multi-country, or multi-tenant expansion.
- Replacing IDS, BPG/QBayar, QBill, Gotenberg, or YCloud.
- A native mobile app.
- A full accounting ledger.

## Personas

| Persona | Primary need | Success looks like |
|---|---|---|
| Salesperson | Fast, accurate order capture | Order and receipt created without rework |
| Promo customer | Understand eligibility and complete purchase | Payment succeeds; status is clear |
| Subscriber | Enroll and stay active | E-mandate + OTP complete; billing runs |
| Finance/ops | Reconcile and resolve exceptions | Payment, refund, and report totals match |
| Admin | Manage exceptions and master data | Correct record changed with an audit trail |
| Partner | Look up a customer's purchases | Correct data, stable contract, no cross-customer leakage |

## Capability map

| Capability | Status | Evidence |
|---|---|---|
| Admin authentication | Partial | Filament panel auth; admin panel now restricted to `super_admin`/`sysadmin`; customer panel open to authenticated users |
| Customer authentication | Partial | Filament customer panel; magic token login via `/` and `access_tokens` |
| IDS integration | Implemented | `ids/login`, `PassportCredential`, `SyncIdsId`, `config/ids.php` |
| Roles and permissions | Partial | Spatie Permission; one `super_admin` role with 118 permissions; `Gate::before` sysadmin bypass |
| Product catalog | Implemented | `products`, `product_images`, `accessories`, `accessory_images`, `accessory_product`, `master_options` |
| POS order capture | Partial | `OrderWizard` steps Customer/Item/Payment; `/admin/pos/create` now requires auth + `create_order`; steps are still thin |
| Admin order management | Implemented | `OrderResource` over `v_order_with_payment`; view/print; no edit |
| Order cancellation | Implemented | `orders.status = -1`, `cancelled_*` fields |
| Promo SOLO1 registration | Implemented | `PromoSolo`, `Solo1` Livewire, `promo_solo` table |
| MariiCAS verification | Partial | QR PDF upload/scan, Roach spider, expiry check; no allowlist beyond URL prefix |
| Promo payment | Partial | BPG payment request; callback creates payment; no signature/idempotency guarantee |
| Promo KYC upload | Partial | New uploads use the private `local` disk; legacy migration command provided |
| Promo notifications | Implemented | WhatsApp templates via `PromoSoloBroadcastMessageJob` |
| Subscription catalog | Implemented | `bills` with code/name/amount/frequency/interval |
| Subscription enrollment | Implemented | `SubscribeService`, `enrollments`, e-mandate URL |
| Subscription OTP | Partial | SMS/WhatsApp OTP; 5-minute expiry and 5-attempt lock added; resend cooldown missing |
| Recurring billing | Implemented | Scheduled `app:request-first-payment`, `app:request-payment`; daily |
| Subscription receipts | Implemented | `subscription_receipts`; receipt number `BS-{id}` |
| Retail payments | Implemented | `payment_requests`, `payments`, `payment_modes`, deposits, withdrawals |
| Refunds | Partial | `Payment::refund` calls wallet; logs PII; no transaction |
| Customer order history | Implemented | `CustomerOrderResource` scoped to `auth()->id()` |
| Public receipt | Implemented | `/order-receipt/{id}` requires a signed URL |
| Reports | Implemented | Four MariaDB views + Filament report pages + Excel exports |
| Partner API | Implemented | `/api/dashboard`, `/api/orders`, `/api/user`, payment callback |
| API documentation | Partial | Scramble at `/docs/api`; `viewApiDocs` gate undefined outside local |
| Broadcast settings | Unknown | `BroadcastSetting` page class is commented out; settings table exists |
| Bill management | Broken | `EditBill` calls missing `App\Services\QBillService` |
| Subscription payment callback | Broken | `NotifyController@upg` references missing `Receipt`, `PaymentRequestNotifyLog`, `SendDebitNotify` |
| Domain test coverage | Missing | Only two example tests |

## User stories

### US-001 — Create a POS order

**As a** salesperson **I want** to capture a customer, bike/accessories, and payment **so that** the order is complete and printable.

- Given a customer and an available product, when I complete the POS wizard, then an `orders` record, bike/accessory details, and payment record exist.
- Given a fully paid order, when I print, then the receipt shows the order number, customer, items, and totals.
- Given an unauthenticated visitor, when they open `/admin/pos/create`, then access is denied. **Currently not satisfied.**

### US-002 — Register for the SOLO1 promotion

**As a** promo customer **I want** to register and submit my NRIC/channel **so that** I can proceed to eligibility and payment.

- Given a new phone and valid NRIC, when I register, then a user, `user_extensions` row, and `promo_solo` row are created.
- Given a duplicate NRIC, when I register, then the request is rejected with a clear message.
- Given an existing user, when I log in, then I see my existing promo state.

### US-003 — Prove MariiCAS eligibility

**As a** promo customer **I want** to scan or upload my MariiCAS QR **so that** my rebate eligibility is recorded.

- Given a valid MariiCAS QR, when I scan/upload it, then the QR data is stored and the promo is marked as uploaded.
- Given an expired QR, when I submit it, then the system rejects it.
- Given a non-MariiCAS or malformed URL, when I submit it, then the system rejects it before fetching.

### US-004 — Pay the promotion amount

**As a** promo customer **I want** to choose a payment mode and pay **so that** my order is confirmed.

- Given an accepted offer, when I choose a payment mode, then a payment request is created and I am redirected to BPG.
- Given a successful callback, when BPG returns status 1, then a payment is recorded, the request is marked paid, and a access token is created for the customer.
- Given a replayed callback, when it arrives again, then it does not create a second payment. **Partially satisfied; no transaction/unique constraint.**

### US-005 — Enroll in a battery subscription

**As a** subscriber **I want** to set up an e-mandate and verify OTP **so that** my subscription becomes active.

- Given a bill and bank, when I submit my document and bank, then an enrollment and subscription are created.
- Given an existing active enrollment, when I subscribe again, then the existing enrollment is reused.
- Given a successful e-mandate, when I verify the OTP, then the subscription becomes active and I reach the completion page.

### US-006 — Recurring subscription billing

**As** finance **I want** the system to request recurring debits **so that** active subscriptions are billed.

- Given an active subscription with a current cycle, when the scheduled command runs, then a pending payment request is created and BPG is called.
- Given an existing pending request, when the command runs again, then it does not create a duplicate.
- Given a failed debit, when the callback arrives, then the request is marked failed.

### US-007 — View my orders

**As a** customer **I want** to see only my orders **so that** I can review or print them.

- Given I am logged in, when I open `/customer/my-orders`, then I see only orders where `customer_id = auth()->id()`.
- Given another customer's order ID, when I try to view it, then I cannot access it.
- Given an order, when I print, then a PDF/HTML receipt is generated.

### US-008 — Partner order lookup

**As a** partner **I want** to look up purchases by phone **so that** I can serve the customer.

- Given a valid client token and phone, when I call `POST /api/orders`, then I receive the customer's purchases.
- Given an invalid token, when I call the endpoint, then I receive an auth error.
- Given a phone for another customer, when I call the endpoint, then I must not receive data I am not entitled to. **Trust model currently undefined.**

### US-009 — Finance reporting

**As** finance **I want** dated sales, promotion, completed-order, and subscription reports **so that** I can reconcile and export.

- Given a date range, when I open a report, then rows are filtered to that range.
- Given a report, when I export, then the Excel contains the same rows and headings.
- Given a cancelled or deleted order, when I run a report, then it is excluded according to the view's filter.

### US-010 — Manage bills

**As an** admin **I want** to create and edit subscription bills **so that** pricing stays current.

- Given a bill, when I create it, then a local `bills` row is created with a generated code.
- Given a bill, when I edit it, then QBill and the local record are updated consistently. **Currently broken: `QBillService` is missing.**

## Functional requirements

| ID | Requirement | Status | Evidence / gap |
|---|---|---|---|
| FR-001 | Create and store orders with customer, bike, accessory, tax, discount, surcharge, and totals | Implemented | `orders`, `order_bike_details`, `order_accecories_details` |
| FR-002 | Generate unique order numbers | Implemented | `generateOrderNumber()` in `app/helpers.php`; uses a query + max suffix |
| FR-003 | Support order cancellation with actor, reason, timestamp | Implemented | `orders.cancelled_*` |
| FR-004 | Support soft deletion | Implemented | `Order`, `PromoSolo`, `Bill`, `Enrollment` |
| FR-005 | Protect POS with authentication and authorization | Implemented | `auth` + `can:create,App\Models\Order`; test added |
| FR-006 | Register promo customers and capture channel source | Implemented | `Solo1::saveAndLoginUser`, `promo_solo.channel_source` |
| FR-007 | Validate NRIC with a custom rule | Implemented | `App\Rules\Nric` |
| FR-008 | Store NRIC, selfie, and MariiCAS documents privately | Partial | New uploads use the private `local` disk; legacy files require `app:migrate-kyc-to-private` |
| FR-009 | Verify MariiCAS QR and expiry | Partial | QR read + spider; prefix check only |
| FR-010 | Capture promo agreement or counter-offer | Implemented | `customer_agreement`, `accept_counter_offer` |
| FR-011 | Create BPG payment request and redirect | Implemented | `Solo1::createPaymentRequest`, `Bpg` |
| FR-012 | Process promo payment callback | Partial | `PaymentCallback`; transaction + amount/reference checks; provider signature missing |
| FR-013 | Create a customer magic login token after payment | Implemented | `AccessToken::createUserLoginAccessToken` |
| FR-014 | Enroll subscriber and create e-mandate | Implemented | `SubscribeService` |
| FR-015 | Send and verify OTP | Partial | Hash check + 5-minute expiry + 5-attempt lock; resend cooldown missing |
| FR-016 | Prorate the first subscription payment | Partial | `RequestFirstPayment`; subtracts RM 1.00 for OTP even though the comment says add |
| FR-017 | Request recurring debits | Implemented | `app:request-payment` scheduled daily |
| FR-018 | Record subscription receipts | Implemented | `subscription_receipts` |
| FR-019 | Refund a payment to the customer wallet | Partial | `Payment::refund`; no transaction, PII logs |
| FR-020 | Show customers only their own orders | Implemented | `CustomerOrderResource` query scope |
| FR-021 | Print receipts | Implemented | `/order-receipt/{id}`, `/print-order/{id}`, Gotenberg |
| FR-022 | Protect order receipts | Implemented | Signed URL; unsigned requests return 403 |
| FR-023 | Provide daily sales, bike sales, promotion, completed order, subscription reports | Implemented | Four views + Filament pages |
| FR-024 | Export reports to Excel | Implemented | `app/Exports` |
| FR-025 | Provide partner dashboard/order endpoints | Implemented | `DashboardController`, `OrderController` |
| FR-026 | Version or deprecate the partner API | Missing | Unversioned `/api` |
| FR-027 | Document API with Scramble | Partial | Docs gated by an undefined `viewApiDocs` gate |
| FR-028 | Send WhatsApp/SMS/FCM notifications | Partial | Providers exist; some imports/classes missing |
| FR-029 | Manage bills through QBill | Broken | `QBillService` missing |
| FR-030 | Maintain audit trails for sensitive changes | Missing | No audit log package or table observed |

## Non-functional requirements

| Area | Requirement | Current state |
|---|---|---|
| Security | Every state-changing route authenticated/authorized | Partial (POS/receipt protected; callbacks public by design) |
| Security | No secrets in source control | Not met historically; current config fixed, history still exposed |
| Privacy | PII encrypted at rest and private by default | Partial (new KYC uploads private; encryption at rest and some logs remain open) |
| Reliability | Payment callbacks are idempotent and transactional | Partial |
| Reliability | External calls have timeouts/retries | Partial; most Guzzle/Http calls have no explicit timeout |
| Performance | Reports stay under an acceptable latency | Small dataset; no production benchmark |
| Scalability | Queue/cache/session can scale horizontally | Database drivers; no worker topology documented |
| Accessibility | WCAG 2.2 AA for customer flows | Not assessed; custom Blade/SweetAlert UI |
| Observability | Structured logs, metrics, alerts | Sentry + logs; PII in logs; no product metrics |
| Maintainability | Domain tests and static analysis | PHPStan baseline; two example tests |
| Compliance | PDPA retention and consent | Not documented; consent checkbox exists |

## Data and analytics

No product analytics events were found. Proposed events:

- `promo_registered`, `mariicas_uploaded`, `promo_agreement_accepted`, `promo_payment_started`, `promo_payment_succeeded`, `promo_payment_failed`.
- `subscription_enrollment_started`, `emandate_created`, `otp_sent`, `otp_verified`, `subscription_activated`, `recurring_debit_succeeded`, `recurring_debit_failed`.
- `order_created`, `order_paid`, `order_cancelled`, `receipt_printed`.
- `partner_api_request` with endpoint, status, and latency (no PII).

## Rollout and rollback

- **Rollout:** additive migrations only; feature flags for new payment/subscription behavior; deploy during low-traffic windows for schema changes.
- **Rollback:** keep migrations reversible; avoid destructive column changes; retain old code paths until data is backfilled.
- **Data:** no destructive backfills without a verified snapshot.

## Dependencies

- IDS identity provider and OAuth clients.
- BPG/QBayar payment and e-mandate APIs.
- QBill billing API.
- Gotenberg for PDF generation.
- YCloud/SMS/FCM for notifications.
- Pusher for broadcasting.
- Sentry for error reporting.

## Risks

| Risk | Impact | Mitigation |
|---|---|---|
| Missing classes on payment/admin paths | Runtime failure | Restore or remove; add tests |
| Public POS/receipt | Data breach / fraud | Add auth and ownership checks |
| Leaked secrets | Account takeover | Rotate, purge history, audit access |
| PII on public disk | Privacy breach | Move to private disk, signed URLs |
| No domain tests | Regressions | Factories + feature tests |
| Unversioned API | Breaking changes | `/api/v2` + deprecation policy |

## Open questions

- [ ] Which promo resource is canonical: `PromoSoloResource` or `PromoSoloOldResource`?
- [ ] Is the partner API token per partner or global?
- [ ] Should receipts be public for WhatsApp, or signed/expiring?
- [ ] What is the approved KYC document retention period?
- [ ] Is `RequestFirstPayment`'s RM 1.00 OTP adjustment intentional?
- [ ] Which notification providers are active in production?

## Handoff

- **Inputs used:** `DISC-001`, routes, controllers, Livewire components, models, migrations, schema, policies, configs.
- **Decisions:** baseline only; status labels reflect code evidence.
- **Open questions:** above.
- **Next agent:** architect for `ARCH-001`, `API-001`, `DB-001`; reviewer for `SEC-001`.
