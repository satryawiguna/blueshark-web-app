---
id: BIZ-015
title: Executive business context summary
status: in-review
owner: planner
created: 2026-12-03
updated: 2026-12-04
related:
  - BIZ-000
  - BIZ-009
  - BIZ-011
  - BIZ-013
notion_page_id: 42b0105c-d06a-81c4-a136-c6d5538b3c1a
notion_url: https://app.notion.com/p/42b0105cd06a81c4a136c6d5538b3c1a
---

# Executive business context summary

## What BlueShark BERP does

BlueShark BERP runs four commercial motions on one Laravel platform:

1. **Retail / POS** — in-store bike and accessory sales, payment, receipt.
2. **SOLO1 promotion** — public acquisition, MariiCAS eligibility, rebate/counter offer, payment, KYC/delivery.
3. **Battery subscription** — e-mandate, OTP, first payment, recurring debit, receipts.
4. **Partner lookup** — a small API for a partner to read a customer's dashboard/orders.

Around them sit the Filament admin panel, the customer portal, reporting views, and WhatsApp/SMS/FCM notifications.

## How money flows

```text
Customer/staff → payment request → BPG/QBayar → callback → payment record
                                             → order/subscription update
                                             → receipt/WhatsApp/magic token
```

- Promo/retail payments use `payment_requests` → `payments`.
- Subscriptions use e-mandate + scheduled debit requests → `subscription_receipts`.
- Refunds go to the customer's wallet through the wallet API.
- Finance reconciles through reports; there is no automated reconciliation ledger.

## Who does what

| Role | Owns |
|---|---|
| Customer | Registration, eligibility, payment, KYC, self-service |
| Salesperson | POS customer/items/payment |
| Admin | Orders, promos, customers, users, bills, exceptions |
| Finance | Reconciliation, refunds, reporting |
| Super admin | Access, roles, high-risk actions |
| Partner | Customer lookup via API |
| Providers | IDS, BPG/QBayar, QBill, MariiCAS, YCloud/SMS/FCM |

## Current strengths

- One deployable platform and one database for all commercial motions.
- Filament gives fast back-office CRUD, filters, and exports.
- Payments, subscriptions, receipts, and reports already exist.
- Security fixes now protect POS, receipts, OTP, KYC storage, and payment callbacks.
- CI runs Pint, PHPStan, and Pest on every push.

## Critical risks

| Risk | Why it matters | Status |
|---|---|---|
| Leaked credentials in public Git history | Account/provider takeover | **Rotate + purge history** |
| Legacy PII files on public disk | Privacy breach | New uploads private; run migration command |
| Missing classes on admin/callback paths | Runtime failures | QBillService, PaymentRequestNotifyLog, Receipt, SendDebitNotify |
| Partner API trusts arbitrary phone number | Cross-customer data exposure | Entitlement model undefined |
| Thin domain test coverage | Regressions ship silently | 2 example tests; P1/P2 still missing |
| No audit trail | Weak accountability | Open |
| Dependency advisories | Known vulnerabilities | Open |

## What we know vs what we need to validate

**Known from code:** flows, statuses, data model, integrations, reports, current controls.

**Needs business validation:** prices/rebates, approval SLAs, refund limits, prorate/OTP adjustment, stock/partial payment policy, dunning, deposit/withdrawal, partner entitlement, KYC retention, notification consent, KPI targets.

## Confirmed decisions (2026-12-03)

- SOLO1 price **RM278**; counter offer **RM2,999**; tax **0%**.
- MariiCAS approval: **Admin ops, 1 business day**.
- Refund: **wallet only**; **finance lead** approves without a limit; super admin for exceptions.
- Subscription prorate: current formula; **subtract RM1** when OTP has not been set.
- Dunning: **retry 3x in 7 days**, then pause + notify.
- Stock decrements at **successful payment**; partial payment and cash are allowed.
- Deposit/withdrawal: **active**, requiring UI and a runbook.
- Partner API: **token per partner + customer verification**.
- KYC retention: **7 years**; notification consent: **opt-in per channel + opt-out**.
- Audit: **refund, price, status, access**; on-call: **business hours + escalation**.
- Magic token: **24 hours, one-time**; receipt link: **7 days**.
- Bill source of truth: **QBill**; POS discount: **salesperson up to 10%**, above that admin.
- Priority KPIs: **8 selected** (see `BIZ-011`).

Still open: provider signature scheme, duplicate payment-reference cleanup, delivery ETA/status, counter-offer eligibility, KYC verification SLA, pause/cancel policy, billing calendar/timezone, KPI targets, QBill implementation, payment mode minimums.

## Recommended next 90 days

| Horizon | Focus | Outcome |
|---|---|---|
| 0–30 days | Rotate secrets, run KYC migration, validate top business rules | Risk reduced; decisions documented |
| 31–60 days | Restore missing classes, partner entitlement, P1 tests | Stable operations; safer API |
| 61–90 days | KPI instrumentation, reconciliation, audit trail | Measurable, auditable business |

## Proposed KPI scorecard

| KPI | Why | Target |
|---|---|---|
| Landing → registration | Acquisition health | TBD |
| MariiCAS upload/approval rate | Promo health | TBD |
| Promo payment success | Revenue | TBD |
| Subscription activation | Recurring revenue | TBD |
| Recurring debit success | Revenue retention | TBD |
| KYC completion | Fulfilment | TBD |
| Refund turnaround | Customer trust | TBD |
| Unreconciled amount | Finance risk | TBD |

Targets require owner validation in `BIZ-013`.

## One-line status

The business runs on a capable but fragile monolith: the core flows exist and are now safer, but commercial rules, partner trust, PII migration, and domain tests still need owner decisions and follow-through.

## Handoff

- **Inputs used:** `BIZ-000`–`BIZ-014`, `SEC-001`, `PLAN-001`, `TEST-001`.
- **Decisions:** none; this is a summary for stakeholders.
- **Next:** validation pack `BIZ-016`; then owner sign-off.
