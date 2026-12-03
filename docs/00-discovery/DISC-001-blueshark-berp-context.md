---
id: DISC-001
title: BlueShark BERP — as-is discovery
status: in-review
owner: planner
created: 2026-12-03
updated: 2026-12-03
related:
  - PRD-001
  - ARCH-001
  - SEC-001
notion_page_id: 42b0105c-d06a-8108-a7bc-fc6e08f4e1c6
notion_url: https://app.notion.com/p/42b0105cd06a8108a7bcfc6e08f4e1c6
---

# BlueShark BERP — as-is discovery

## Basis of this document

This brief was reconstructed from the repository, routes, migrations, the live local schema, and the running test suite on **2026-12-03**. It describes the system as built, not a new product idea. Business intent and priorities marked **Inferred** must be validated with the product owner. No customer records or secrets are reproduced here.

## Summary

BlueShark BERP is a Laravel monolith for an e-bike retailer. It combines a back-office admin panel, a customer self-service panel, a physical POS flow, a public SOLO1 promotion funnel, a battery-subscription flow, a partner API, reporting views, and WhatsApp/SMS/FCM notifications.

The system is functional but concentrated: most business logic sits in a few large Livewire components, controllers, and models; payment and identity integrations are tightly coupled; test coverage is effectively zero for the domain; and several security controls are missing or inconsistent.

## Context

| Dimension | Observed |
|---|---|
| Business | E-bike retail, pre-launch promotion (SOLO1), battery subscription, accessories, POS |
| Channels | Public landing page, MyMesra website, Setel app, physical POS, customer portal, partner API |
| Geography / currency | Malaysia, MYR (`RM`), tax rate configured by environment |
| Identity | IDS login, magic login tokens, Laravel Passport, Sanctum, Filament Shield |
| Payments | BPG / QBayar payment requests, QBill, wallet refunds, FPX/e-mandate |
| Notifications | YCloud WhatsApp, SMS, FCM, Filament broadcast settings |
| Data | MariaDB 11.3.2, 54 tables, 4 reporting views, 532 columns, 11 enforced foreign keys |
| Scale in snapshot | 39 orders, 25 promo records, 8 subscriptions, 26 users (development snapshot, not production) |

## Problem statement

The business can sell, promote, subscribe, and report, but the operating model is fragile:

- Critical flows depend on large components with duplicated logic and missing classes.
- Payment and identity callbacks are public and not consistently verified or idempotent.
- PII (NRIC, selfie, phone, address, MariiCAS documents) is stored and sometimes logged or served publicly.
- The admin and customer panels do not have a consistently enforced access model.
- The database has almost no referential integrity, and reporting logic lives in MySQL views.
- There is no meaningful automated test safety net.

The cost is operational risk: payment reconciliation errors, privacy exposure, regressions during small changes, and slow onboarding of new engineers.

## Users and personas

| Persona | Role | Goals | Pain points (observed / inferred) |
|---|---|---|---|
| Salesperson / cashier | Uses POS and order screens | Create an order quickly, take payment, print receipt | POS route is not protected; the wizard is thin; no clear offline/failure handling |
| Promo customer | Buys SOLO1 via public landing page | Register, prove MariiCAS eligibility, pay, submit delivery/KYC | Multiple steps, file uploads, OTP/counter-offer branches, unclear status |
| Subscriber | Enrolls in battery subscription | Set up e-mandate, pay first cycle, keep subscription active | OTP flow, bank/e-mandate dependency, no self-service lifecycle visibility |
| Finance / operations | Reconciles payments and refunds | Match payments, deposits, refunds, receipts | Callbacks, manual status changes, reports based on views |
| Admin / back office | Manages orders, promos, customers, users, reports | See the truth, act on exceptions, export data | Broken bill edit path, duplicate resources, unclear permissions |
| Partner / API consumer | Looks up customer purchases | Retrieve dashboard/order data by phone | Unversioned API, shared client token, no pagination/rate limit |
| Developer / maintainer | Changes the system safely | Understand flows, test, deploy | No tests, missing classes, secrets in config, `env()` spread across code |

## Jobs to be done

- When a customer arrives at a salesperson, I want to capture the customer, bike, accessories, and payment so the order is complete and printable.
- When a customer joins the SOLO1 promotion, I want to verify identity and MariiCAS eligibility, take payment, and collect delivery/KYC details without re-entering data.
- When a subscriber enrolls, I want to authorize an e-mandate, verify OTP, and activate the subscription so recurring billing can run.
- When a payment succeeds or fails, I want the system to update the order/subscription and notify the customer reliably.
- When finance opens a report, I want numbers that match payments and orders, with a date filter and export.
- When a partner calls the API, I want a stable contract that returns the right customer's purchases.

## Current state by surface

| Surface | Route / entry | What exists |
|---|---|---|
| Admin panel | `/admin` | Filament resources: Orders, Customers, Users, Products, Accessories, Bills, Master Options, Promo Solo (two variants); report pages: Daily Sales, Bike Daily Sales, Promotion Tracking, Completed Orders, Subscription |
| Customer panel | `/customer` | My Orders list and view; scoped to `auth()->id()`; print receipt |
| POS | `/admin/pos/create` (public), `/admin/orders/pos` (Filament) | Customer → Item → Payment wizard; currently only the wrapper is populated |
| SOLO1 landing | `/lp/solo1` | Registration/login, NRIC, channel source, MariiCAS QR scan/upload, terms/counter-offer, payment mode, KYC uploads, delivery, receipt |
| Subscription | `/subscribe/battery` | Customer → bank/document → e-mandate → OTP → complete |
| Partner API | `/api` | Dashboard, order list, payment callback, Sanctum user endpoint |
| Receipts | `/order-receipt/{id}` (public), `/print-order/{id}` (auth) | PDF/HTML invoice and receipt |
| Reporting | Filament report pages | MariaDB views: `v_daily_sales_report`, `v_promotion_tracking_report`, `v_completed_order_report`, `v_order_with_payment` |

## Constraints

- **Technical:** Laravel 12, PHP 8.3, Filament 3, Livewire 3, MariaDB 11.3.2, Vite 6, Pest 3. Existing schema and legacy naming must be preserved unless a migration is approved.
- **Integrations:** IDS (identity), BPG/QBayar (payments/e-mandate), QBill (billing), Gotenberg (PDF), YCloud (WhatsApp), Pusher (broadcast), Sentry.
- **Operational:** database queue/cache/session drivers; daily scheduled payment requests; no dedicated worker infrastructure documented.
- **Security / privacy:** NRIC, selfie, phone, address, MariiCAS documents, payment references. Malaysia PDPA expectations apply.
- **Delivery:** no Git history before 2026-12-03 in this workspace; CI exists but the test suite is minimal.

## Success metrics (proposed)

| Metric | Why | Current baseline |
|---|---|---|
| Order completion rate | POS and promo funnel health | Not instrumented |
| Payment reconciliation rate | Finance accuracy | Not instrumented; reports exist |
| Subscription activation rate | E-mandate + OTP completion | Not instrumented |
| Promo conversion by channel | MyMesra vs Setel effectiveness | View exists, no funnel instrumentation |
| Mean time to resolve a payment exception | Ops efficiency | Unknown |
| Change failure rate | Engineering safety | No domain tests; unknown |
| Security findings open | Risk | Multiple critical findings in `SEC-001` |

These metrics are proposals, not approved KPIs. The current system does not emit product analytics events.

## Risks and assumptions

| Risk / assumption | Evidence | Impact |
|---|---|---|
| Hardcoded secrets in config | `config/ids.php`, `config/qbill.php` before remediation; public repository | Critical; rotate and purge history |
| Public POS route | `/admin/pos/create` uses only `web` middleware | **Mitigated 2026-12-03:** auth + `create_order` |
| Public receipt | `/order-receipt/{id}` uses only `web` middleware | **Mitigated 2026-12-03:** signed 7-day URL |
| Public PII uploads | NRIC/selfie/MariiCAS stored on `public` disk | **Mitigated 2026-12-03:** new uploads private; legacy migration command |
| OTP logging and no lockout | `SubsDetailPage::sendOtp` logs OTP; no attempt counter | **Mitigated 2026-12-03:** logs removed, 5-min expiry, 5-attempt lock |
| Missing classes on active paths | `QBillService`, `PaymentRequestNotifyLog`, `Receipt`, `SendDebitNotify` | Runtime errors in admin/callback flows |
| Almost no foreign keys | 11 FKs for 54 tables | Orphaned data, inconsistent reports |
| No domain tests | Only two example tests | Regressions ship silently |
| Dependency advisories | `composer audit` reports multiple | Known vulnerabilities |

## Alternatives considered

| Option | Pros | Cons | Recommendation |
|---|---|---|---|
| Stabilize the monolith | Lowest risk, preserves business logic, fastest | Legacy debt remains | **Recommended** |
| Modularize within Laravel | Better boundaries, testability | Requires discipline and refactoring | Start with the highest-risk modules |
| Rewrite | Clean slate | High cost, high risk, loses undocumented behavior | Not now |

## Recommendation

Do not rewrite. Stabilize and instrument the existing system in this order:

1. **Security stop-the-line:** rotate leaked secrets, protect POS and receipt routes, move PII to private storage, stop logging OTP/PII, add webhook verification and idempotency.
2. **Correctness:** restore or remove missing classes (`QBillService`, `PaymentRequestNotifyLog`, `Receipt`, notification jobs), fix Bill edit, add regression tests.
3. **Data integrity:** add foreign keys and indexes in additive migrations; document the reporting views.
4. **Test safety net:** factories and feature tests for payments, promo, subscription, auth, and API.
5. **Product instrumentation:** events for funnel and payment outcomes.

## Open questions

- [ ] Who owns the BPG/QBayar and QBill contracts, and are the current credentials still valid?
- [ ] Is the shared partner API token per-partner or global? What is the intended trust boundary?
- [ ] Should the public receipt remain public for WhatsApp links, or move behind a signed URL?
- [ ] Is the SOLO1 counter-offer price still active? It is currently environment-driven.
- [ ] What is the approved retention policy for NRIC, selfie, and MariiCAS documents?
- [ ] Which of the two PromoSolo resources is canonical?

## Handoff

- **Inputs used:** routes, controllers, Livewire components, models, migrations, live schema, policies, config, tests.
- **Decisions:** describe as-is; mark inferred business intent for validation.
- **Open questions:** above.
- **Next agent:** architect for `ARCH-001` and `SEC-001`.
