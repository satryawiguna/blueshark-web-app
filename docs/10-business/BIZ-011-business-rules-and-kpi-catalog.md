---
id: BIZ-011
title: Business rules and KPI catalog
status: in-review
owner: planner
created: 2026-12-03
updated: 2026-12-04
related:
  - BIZ-000
  - BIZ-001
  - BIZ-002
  - BIZ-003
  - BIZ-004
notion_page_id: 42b0105c-d06a-81c3-9bd8-c1dbb379339a
notion_url: https://app.notion.com/p/42b0105cd06a81c39bd8c1dbb379339a
---

# Business rules and KPI catalog

## Summary

This is a single index of the rules the system enforces or implies, plus the metrics the business should track. Each rule is marked **Observed** (code/schema), **Inferred** (implied), or **Unknown** (not enough evidence). Owners and thresholds need business validation.

## Validation decisions (2026-12-03)

These decisions were confirmed in the business validation session. Where a decision differs from the baseline tables below, the decision wins.

| Area | Decision | Status |
|---|---|---|
| SOLO1 standard price | RM278 | CONFIRMED |
| Counter-offer price | RM2,999 | CONFIRMED |
| MariiCAS rebate | Standard amount on approval; 0 on rejection | CONFIRMED |
| MariiCAS approval | Admin ops, 1 business day | CHANGE |
| Tax rate | 0% | CONFIRMED |
| POS discount | Salesperson up to 10%; above that admin | CHANGE |
| Refund destination | Wallet only | CONFIRMED |
| Refund approval | Finance lead, no limit; super admin exceptions | CHANGE |
| Deposit/withdrawal | Active; UI + runbook required | CHANGE |
| Subscription prorate | Current formula confirmed | CONFIRMED |
| OTP RM1 adjustment | Subtract RM1 when OTP not set | CONFIRMED |
| Stock decrement | At successful payment | CHANGE |
| Partial payment/cash | Both allowed | CHANGE |
| Subscription dunning | Retry 3x in 7 days, then pause + notify | CHANGE |
| Notification consent | Opt-in per channel + opt-out | CHANGE |
| Magic token | 24 hours, one-time | CHANGE |
| Receipt link | 7 days | CONFIRMED |
| Partner entitlement | Token per partner + customer verification | CHANGE |
| KYC retention | 7 years | CHANGE |
| Audit trail | Refund, price, status, access | CHANGE |
| Incident on-call | Business hours + escalation | CHANGE |
| Bill source of truth | QBill | CHANGE |
| Priority KPIs | 8 selected (see KPI catalog) | CONFIRMED |

**Still open:** provider signature scheme, duplicate payment-reference cleanup, delivery ETA/status, counter-offer eligibility, KYC verification SLA, pause/cancel policy, billing calendar/timezone, KPI targets, QBill implementation, payment mode minimums.

## Business rules

### Identity and registration

| ID | Rule | Status | Evidence |
|---|---|---|---|
| BR-001 | NRIC must be unique across `user_extensions` | Observed | `Solo1::saveAndLoginUser`, `createSoloOrder` |
| BR-002 | Users are looked up by phone number; duplicate phone reuses the user | Observed | `Solo1::saveAndLoginUser` |
| BR-003 | SOLO1 channel source is required (`MyMesra website`/`Setel app`) | Observed | `Solo1` validation |
| BR-004 | Magic login tokens default to 7 days | Observed | `AccessToken::createUserLoginAccessToken` |
| BR-005 | OTP has no expiry and no attempt limit, and the payload is logged | Observed / open (SEC-005) | `SubsDetailPage::sendOtp`, `verifyEnrollment` |
| BR-006 | Partner API identifies customers by `phone_no` | Observed | `DashboardController`, `OrderController` |

### SOLO1 promotion

| ID | Rule | Status | Evidence |
|---|---|---|---|
| BR-010 | MariiCAS QR must point to `https://insentif.marii.my` | Observed | `Solo1::uploadMariiCas/scanQrCode` |
| BR-011 | Expired MariiCAS QR is rejected | Observed | `Solo1` expiry check |
| BR-012 | Standard SOLO1 amount defaults to `278.00` | Observed | `env('PROMO_PAYABLE_AMOUNT', 278)` |
| BR-013 | Counter-offer amount defaults to `2999.00` | Observed | `env('PROMO_PAYABLE_COUNTER_OFFER_AMOUNT', 2999)` |
| BR-014 | Admin approval sets rebate to the standard amount; rejection sets 0 | Observed | `PromoSoloResource` actions |
| BR-015 | `send_counter_offer` gates the counter-offer path | Observed | `PromoSoloResource` action + `Solo1` |
| BR-016 | KYC/delivery upload sets promo status `1` and order status `1` | Observed | `Solo1::uploadDetails` |
| BR-017 | Payment success creates a magic token and WhatsApp notification | Observed | `PaymentCallback` |
| BR-018 | Receipt links are signed for 7 days | Observed | `URL::temporarySignedRoute` |

### Orders and POS

| ID | Rule | Status | Evidence |
|---|---|---|---|
| BR-020 | Order number format is `BERP-<sequence>` | Observed | `generateOrderNumber()` |
| BR-021 | Order status: `-1` cancelled, `0` pending, `1` completed | Observed | `Order::orderStatus` |
| BR-022 | Payment status is derived from non-refunded payments vs `total_w_tax` | Observed | `Order::paymentStatus` |
| BR-023 | Orders support soft delete and cancellation metadata | Observed | `orders` schema |
| BR-024 | POS requires auth + `create_order` | Observed | `routes/web.php` |
| BR-025 | Stock decrement/reservation rule | Unknown | Not visible in order flow |
| BR-026 | Partial payment/cash policy | Unknown | Multiple payment rows possible; no explicit policy |

### Payments and refunds

| ID | Rule | Status | Evidence |
|---|---|---|---|
| BR-030 | Payment request status: `0` pending, `1` paid, `-1` failed | Observed | `PaymentCallback`, `NotifyController` |
| BR-031 | Payment status: `1` success, `-1` refunded | Observed | `Payment::refund` |
| BR-032 | Callback reference and amount must match the request | Observed | `PaymentCallback` |
| BR-033 | Callback is transactional and row-locked | Observed | `PaymentCallback` |
| BR-034 | Provider signature verification | Unknown / missing | No signature check observed |
| BR-035 | Refund goes to the customer wallet and requires an IDS wallet user | Observed | `Payment::refund` |
| BR-036 | Refund requires a reason | Observed | Filament refund form |
| BR-037 | Payment reference uniqueness | Inferred / not enforced | Duplicate groups exist in dev data |
| BR-038 | Deposit/withdrawal lifecycle | Unknown | Tables exist; no UI/flow observed |

### Subscriptions

| ID | Rule | Status | Evidence |
|---|---|---|---|
| BR-040 | Enrollment status: `0` pending, `1` processing, `2` active, `-1` rejected | Observed | `Enrollment` |
| BR-041 | Subscription status: `0` pending, `1` active, `2` pause, `-1` cancel | Observed | `Subscription` |
| BR-042 | Active enrollment for the same user + bank is reused | Observed | `SubscribeService` |
| BR-043 | First-payment prorate is `bill / days_in_month * remaining_days` | Observed | `RequestFirstPayment` |
| BR-044 | RM 1.00 OTP adjustment direction | Unknown / likely bug | Code subtracts; comment says add |
| BR-045 | Recurring job skips a subscription with a pending request | Observed | `RequestPayment` |
| BR-046 | Expiry extends to end of month/year based on frequency | Observed | `NotifyController@debit` |
| BR-047 | Receipt number is `BS-{id}` | Observed | `NotifyController@debit` |
| BR-048 | Recurring jobs run at 14:10 and 14:20 daily | Observed | `routes/console.php` |

### Access and operations

| ID | Rule | Status | Evidence |
|---|---|---|---|
| BR-050 | Any authenticated user can access the admin panel | Observed / open (SEC-008) | `User::canAccessPanel` returns `true` |
| BR-051 | Customer panel requires authentication; orders scoped to self | Observed | `CustomerOrderResource`, panel auth |
| BR-052 | Partner API and callbacks have no rate limit | Observed / open (SEC-020) | `routes/api.php`, `routes/web.php` |
| BR-053 | KYC files are stored on the public disk and are directly retrievable | Observed / open (SEC-004) | `Solo1::uploadDetails`, `uploadMariiCas` |
| BR-054 | Active `broadcast_settings` drive notification channels | Observed | `BroadcastService` |
| BR-055 | Filament resources/pages should follow Shield permissions | Inferred | Policies + Shield; some gaps |
| BR-056 | Sensitive admin actions should be audited | Unknown / missing | No audit table observed |

## KPI catalog

| KPI | Definition | Source | Instrumented today? |
|---|---|---|---|
| Landing conversion | Registrations / landing visitors | No analytics; `promo_solo` only | No |
| Channel mix | Promo registrations by channel | `v_promotion_tracking_report` | Yes (daily) |
| MariiCAS upload rate | Promo records with upload / registrations | `promo_solo.has_upload_marii_cas` | Partial |
| MariiCAS approval time | Approval timestamp - upload timestamp | No explicit approval timestamp | No |
| Promo payment success | Paid requests / created requests | `payment_requests` | Partial |
| Checkout drop-off | Paid / checkout starts | No funnel events | No |
| KYC completion | Promo status 1 / paid | `promo_solo.status` | Partial |
| Order completion | Orders status 1 / created | `orders` | Partial |
| POS payment success | Paid orders / POS orders | `payments`, `orders` | Partial |
| Subscription activation | Active subscriptions / enrollments | `subscriptions`, `enrollments` | Partial |
| First payment success | Paid first requests / created | `subscription_payment_requests` | Partial |
| Recurring debit success | Paid cycle requests / attempted | `subscription_payment_requests` | Partial |
| Failed debit recovery | Recovered / failed | No recovery workflow | No |
| Refund turnaround | Refund success time - request time | `refund_requests` | Partial |
| Unreconciled amount | Provider settlement - BERP payments | No reconciliation job | No |
| Report accuracy | Report total vs settlement | Views | Manual |
| Customer portal adoption | Monthly active customers | No analytics | No |
| Receipt delivery | Signed receipt views / issued | No tracking | No |
| Notification delivery | Delivered / sent | No tracking | No |
| Partner API error rate | Non-2xx / total | No metrics | No |
| Security incidents | Confirmed incidents / month | Manual | No |

## Metric quality notes

- The current system has **no product analytics event stream**.
- Report views are the closest thing to business metrics, but they are daily aggregates.
- Payment/notification/API metrics require instrumentation (logs, counters, or an events table).
- Avoid measuring personally identifiable data; aggregate by status/channel/day.

## Open questions

- [ ] Which 5 KPIs matter most to the business this quarter?
- [ ] What are the targets for conversion, activation, and recurring success?
- [ ] Who reviews the KPIs, and how often?
- [ ] Which source is authoritative for payment/refund reconciliation?
- [ ] What is the approved MariiCAS approval SLA?

## Evidence

- `BIZ-001` through `BIZ-010`
- `docs/05-database/DB-001-schema-baseline.md`
- `docs/06-testing/TEST-001-current-coverage-and-strategy.md`

## Handoff

- **Inputs used:** all business flows, status constants, reports, code paths.
- **Decisions:** catalog observed rules; flag inferred/unknown rules for validation.
- **Next:** business owner review; then a KPI dashboard backlog.
