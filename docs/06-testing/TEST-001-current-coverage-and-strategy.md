---
id: TEST-001
title: Current test coverage and test strategy
status: in-review
owner: tester
created: 2026-12-03
updated: 2026-12-03
related:
  - PRD-001
  - SEC-001
notion_page_id: 42b0105c-d06a-81c6-bc63-c5ef7ae49609
notion_url: https://app.notion.com/p/42b0105cd06a81c6bc63c5ef7ae49609
---

# Current test coverage and test strategy

## Summary

The repository now has **20 tests**. The original two examples remain, and the 2026-12-03 security slices added P0 coverage for POS authorization, panel access, signed receipts, OTP expiry/attempts, payment callback idempotency/amount checks, KYC migration, and rate limits. CI runs Pint, PHPStan/Larastan, and Pest against MariaDB, and it is green. Coverage is still thin for orders, promotions, reports, notifications, and the broader API, but the highest-risk paths now have regression tests. Factories exist for `User`, `Order`, `PaymentRequest`, and `Subscription`.

## What exists

| Area | Status | Evidence |
|---|---|---|
| Test runner | Working | Pest 3, `phpunit.xml`, `tests/Pest.php` |
| Database reset | Working | `RefreshDatabase` on `tests/Feature` |
| Test database | Working | MariaDB `berp_test` via `.env.testing` |
| CI | Working | Pint (changed files), PHPStan, Pest, asset build |
| Factories | Minimal | `database/factories/UserFactory.php` only |
| Domain tests | Partial | P0 security slice added |
| Coverage reporting | Not configured | No coverage driver/threshold |
| Browser/visual tests | Missing | None |
| Security tests | Partial | POS, panel, receipt, OTP, callback tests added |
| Factories | Partial | User, Order, PaymentRequest, Subscription |

## Baseline results

```text
Tests: 20 passed (54 assertions)
Duration: ~25s (includes migrations)
```

The duration is dominated by migrations, not by test logic. The new tests cover the P0 security slice; the gaps below remain for the wider domain.

## Coverage gaps

| Domain | Critical behavior not tested |
|---|---|
| Orders | Create order, order number generation, totals/tax, cancellation, soft delete, payment status |
| POS | Wizard state, customer/item/payment steps (auth now covered) |
| SOLO1 promo | Registration, duplicate NRIC, channel source, terms/counter-offer, KYC upload |
| MariiCAS | QR parsing, expiry rejection, non-MariiCAS URL rejection, SSRF allowlist |
| Payments | Payment request creation, callback success/failure, replay, reference/amount checks (covered); full provider signature path still missing |
| Refunds | Wallet refund success/failure, status transitions, idempotency |
| Subscriptions | Enrollment reuse, e-mandate failure, OTP expiry/attempts (covered), prorate, activation |
| Recurring billing | First/recurring command behavior, duplicate prevention, provider failure |
| API | Dashboard/orders auth, validation, unknown phone, cross-customer access, envelope, no pagination |
| Auth/panels | Panel access, Shield permissions, customer self-scoping, IDOR |
| Reports | View calculations, date filters, cancelled/deleted exclusions, exports |
| Notifications | Template selection, WhatsApp/SMS payload, failure handling |
| Files | PII storage location, MIME/size validation, public/private disk (KYC migration test added) |
| Admin bills | `QBillService` behavior, local/QBill consistency, delete |
| Observability | No PII in logs, Sentry scrubbing |

## Test strategy

### Layers

| Layer | Purpose | Tools |
|---|---|---|
| Unit | Pure calculations (tax, prorate, order numbers, status labels) | Pest |
| Feature | HTTP, DB, auth, callbacks, policies | Pest + `RefreshDatabase` |
| Livewire | Wizard steps and validation | `Livewire::test()` |
| Filament | Resource/page access and actions | Filament test helpers |
| Contract | API request/response shapes | Feature tests with JSON assertions |
| Security | Authz, IDOR, uploads, webhook replay | Feature tests + review |
| Manual / visual | UI states, PDFs, e-mandate | Browser + screenshots |

### Rules

- One behavior per test; test names describe behavior.
- Factories over manual inserts. Add factories for every domain model used in tests.
- Fake external systems: `Http::fake()`, `Http::preventStrayRequests()`, `Queue::fake()`, `Storage::fake()`, `Notification::fake()`, `Event::fake()`.
- Freeze time with `Carbon::setTestNow()` for billing/prorate tests.
- Never use production data or real PII.
- No sleeps; no real network calls.
- Every bug fix ships with a regression test that fails before the fix.

## Priority test plan

### P0 — security and money

| ID | Test | Why |
|---|---|---|
| T-001 | `/admin/pos/create` redirects guests to login | Public POS is a critical gap |
| T-002 | `/order-receipt/{id}` denies another customer's order | PII/IDOR |
| T-003 | Payment callback success creates exactly one payment and marks the request paid | Money integrity |
| T-004 | Replaying the same callback does not create a second payment | Idempotency |
| T-005 | Callback with a mismatched reference is rejected and does not mutate | Integrity |
| T-006 | Callback with a missing/invalid payload does not 500 | Robustness |
| T-007 | Refund success/failure updates payment and refund request correctly | Money integrity |
| T-008 | OTP verification rejects wrong code and enforces an attempt limit | Account takeover |
| T-009 | PII uploads are stored on a private disk and are not publicly retrievable | Privacy |
| T-010 | Logs do not contain OTP, NRIC, phone, or full callback payloads | Privacy |

### P1 — core flows

| ID | Test | Why |
|---|---|---|
| T-101 | Order creation with bike + accessory + tax totals | Core commerce |
| T-102 | Duplicate NRIC registration is rejected | Data quality |
| T-103 | Expired/non-MariiCAS QR is rejected before any fetch | Security/UX |
| T-104 | Promo terms/counter-offer updates totals correctly | Money |
| T-105 | Subscription enrollment reuses an active enrollment | Correctness |
| T-106 | E-mandate failure rolls back and surfaces an error | Reliability |
| T-107 | First-payment prorate matches the agreed formula | Money |
| T-108 | Recurring command does not duplicate a pending request | Correctness |
| T-109 | Customer sees only their own orders | Authz |
| T-110 | Admin bill edit works with QBill (or fails gracefully if unconfigured) | Broken path |

### P2 — API, reports, UI

| ID | Test | Why |
|---|---|---|
| T-201 | Dashboard/orders validation errors use the documented envelope | Contract |
| T-202 | Unknown phone returns an empty list, not a 500 | Robustness |
| T-203 | API rejects missing/invalid client tokens | Auth |
| T-204 | Reports exclude cancelled/deleted orders and respect date filters | Finance |
| T-205 | Excel export matches report rows | Finance |
| T-206 | POS/subscription/promo empty/loading/error states render | UX |
| T-207 | Filament resource access follows Shield permissions | Authz |

## Factories to add

`ProductFactory`, `AccessoryFactory`, `OrderFactory`, `OrderBikeDetailsFactory`, `OrderAccessoriesDetailsFactory`, `PaymentFactory`, `PaymentRequestFactory`, `PromoSoloFactory`, `BillFactory`, `EnrollmentFactory`, `SubscriptionFactory`, `SubscriptionPaymentRequestFactory`, `SubscriptionReceiptFactory`, `UserExtensionFactory`.

## Environment

- Database: MariaDB 11.3, `berp_test`.
- Config: `.env.testing` (not committed); `.env.testing.example` committed.
- External services: faked; never call IDS/BPG/QBill/Gotenberg/YCloud in tests.
- Queue: fake or sync; assert dispatched jobs.
- Storage: `Storage::fake('private')` / `Storage::fake('public')` to assert disk choice.

## Exit criteria

- [ ] Every P0 test exists and passes.
- [ ] Every P1 flow has at least one feature test.
- [ ] New factories cover the models used by tests.
- [ ] No test touches the development database or a real external API.
- [ ] No PII in fixtures, logs, or snapshots.
- [ ] CI fails on a deliberately broken auth/payment assertion (mutation spot-check).

## Handoff

- **Inputs used:** `tests/`, `phpunit.xml`, CI workflow, routes/controllers, test run output.
- **Decisions:** prioritize security and money over vanity coverage.
- **Gaps:** domain coverage is effectively zero.
- **Next agent:** implementer/tester for the P0 suite.
