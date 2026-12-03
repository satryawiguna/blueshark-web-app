---
id: BIZ-000
title: Business context, actors, systems, and glossary
status: in-review
owner: planner
created: 2026-12-03
updated: 2026-12-03
related:
  - DISC-001
  - PRD-001
  - ARCH-001
notion_page_id: 42b0105c-d06a-8121-a20a-c0fa0acf8f3c
notion_url: https://app.notion.com/p/42b0105cd06a8121a20ac0fa0acf8f3c
---

# Business context, actors, systems, and glossary

## Summary

BlueShark BERP supports four commercial motions — retail/POS, the SOLO1 promotion, battery subscriptions, and partner order lookup — plus the back-office and customer self-service around them. The business is money- and PII-sensitive: every flow touches orders, payments, identity documents, or customer contact data.

## Actors

| Actor | Description | Main goals |
|---|---|---|
| **Prospect** | Visitor on the SOLO1 landing page | Understand the offer, register, check eligibility |
| **Promo customer** | Registered SOLO1 buyer | Complete MariiCAS/offer, pay, submit KYC/delivery, receive receipt |
| **Subscriber** | Battery subscription customer | Set up e-mandate, verify OTP, stay active, pay recurring cycles |
| **Retail customer** | In-store buyer | Buy a bike/accessory, pay, receive receipt |
| **Salesperson / cashier** | Store staff | Capture customer/items/payment, print receipt |
| **Admin / back office** | Operations staff | Manage orders, promos, customers, users, bills, reports |
| **Finance / ops** | Reconciliation and exception team | Match payments, refunds, deposits, receipts, exports |
| **Partner** | External API consumer | Look up a customer's dashboard/purchases |
| **MariiCAS** | External rebate eligibility source | Provide QR application data and validity |
| **IDS** | Identity provider | Authenticate and identify users |
| **BPG / QBayar** | Payment and e-mandate provider | Collect payments, create mandates, send callbacks |
| **QBill** | Billing provider | Bill catalog and updates (integration currently broken) |
| **YCloud / SMS / FCM** | Communication providers | Send WhatsApp, SMS, push notifications |

## Systems and boundaries

```mermaid
flowchart LR
  Prospect --> Landing[SOLO1 landing]
  Promo[Promo customer] --> Landing
  Subscriber --> Sub[Subscription wizard]
  Retail[Retail customer] --> POS
  Salesperson --> POS
  Admin --> Filament[Admin panel]
  Finance --> Filament
  Customer --> Portal[Customer portal]
  Partner --> API[Partner API]

  Landing --> BERP[BERP Laravel]
  Sub --> BERP
  POS --> BERP
  Filament --> BERP
  Portal --> BERP
  API --> BERP
  BERP --> DB[(MariaDB)]
  BERP --> IDS
  BERP --> BPG
  BERP --> QBill
  BERP --> MariiCAS
  BERP --> Notify[YCloud/SMS/FCM]
  BERP --> Gotenberg
```

## Domain glossary

| Term | Meaning |
|---|---|
| **SOLO1** | The pre-launch e-bike promotion and its landing page |
| **Promo Solo** | The `promo_solo` record representing a customer's promotion participation |
| **MariiCAS** | Rebate/eligibility program; QR proves the customer's application |
| **Counter offer** | Alternative offer when the customer is not eligible for the MariiCAS rebate |
| **Order** | A retail/promo purchase header with customer snapshot and totals |
| **Bike detail** | A bike line in an order |
| **Accessory detail** | An accessory line in an order |
| **Payment request** | An intent to collect a specific amount through a provider |
| **Payment** | A recorded successful/failed/refunded payment |
| **Deposit** | Money held and later applied/returned |
| **Withdrawal** | Money paid out to a customer/user |
| **Refund request** | A request to return money, including provider refund references |
| **Enrollment** | A bank e-mandate enrollment for a subscription |
| **Bill** | A subscription plan (amount, frequency, interval, start delay) |
| **Subscription** | An enrolled customer's active/paused/cancelled plan |
| **Subscription payment request** | A recurring debit attempt for a subscription cycle |
| **Subscription receipt** | Receipt for a subscription payment |
| **Magic token** | Short-lived login token delivered after payment/notification |
| **Channel source** | Acquisition source for SOLO1 (MyMesra website, Setel app) |
| **FPX / DuitNow / e-wallet** | Payment modes exposed by the provider |

## Status model (observed)

### Orders

| Value | Meaning | Source |
|---|---|---|
| `-1` | Cancelled | `Order::orderStatus` accessor |
| `0` | Pending | `Order::orderStatus` accessor |
| `1` | Completed | `Order::orderStatus` accessor |

Payment status is derived from the sum of non-refunded payments versus `total_w_tax`: `Not Paid`, `Partially Paid`, `Fully Paid`, `Overpaid`.

### Promo Solo flags

| Field | Values | Meaning |
|---|---|---|
| `has_marii_cas_rebate` | `1` / `0` / `-1` | Has / unknown / does not have MariiCAS rebate |
| `marii_cas_approved` | `1` / `0` / `-1` | Approved / pending / rejected |
| `has_upload_marii_cas` | `0` / `1` | QR uploaded or not |
| `customer_agreement` | `0` / `1` | Standard terms accepted |
| `accept_counter_offer` | `0` / `1` | Counter offer accepted |
| `send_counter_offer` | `0` / `1` | Admin sent the counter offer |
| `status` | string | Promo lifecycle; set to `1` after KYC/delivery upload |

### Enrollment

| Value | Meaning |
|---|---|
| `0` | Pending |
| `1` | Processing |
| `2` | Active |
| `-1` | Rejected |

### Subscription

| Value | Meaning |
|---|---|
| `0` | Pending |
| `1` | Active |
| `2` | Pause |
| `-1` | Cancel |

Enrollment status on the subscription: `0` pending, `1` active.

### Subscription payment request

| Value | Meaning |
|---|---|
| `0` | Pending |
| `1` | Paid |
| `-1` | Failed |

### Payments

| Value | Meaning |
|---|---|
| `1` | Successful/active |
| `-1` | Refunded |

Payment request status is `0` pending, `1` paid, `-1` failed in the callback path.

## Money and tax

- Currency: MYR (`RM`).
- Amounts are generally `decimal(10,2)`.
- `promo_solo.total_payable` is a `double`; this is a precision risk.
- Tax rate comes from environment configuration (`TAX_RATE`, default `0` in code).
- Tax is calculated as `amount * tax_rate / 100`; `total_wo_tax = amount - tax`; `total_w_tax = amount`.
- The SOLO1 standard amount defaults to `278.00` and the counter-offer amount to `2999.00`, both environment-driven. Confirm with the business.

## Business calendar and automation

- `app:request-first-payment` runs daily at **14:10**.
- `app:request-payment` runs daily at **14:20**.
- A test command runs every minute (`app:test-command-running`); it only writes a log line and should be reviewed for production.
- Queue, cache, and session use database drivers.

## Channels and acquisition

- SOLO1 channel sources: **MyMesra website** and **Setel app**.
- Promo tracking report counts MyMesra/Setel registrations per day.
- Customer self-service is the Filament `customer` panel.
- Partner access is the unversioned `/api` surface.

## Open questions

- [ ] What are the approved prices, rebate rules, and counter-offer eligibility criteria?
- [ ] Which flow is the source of truth for MariiCAS approval: admin action, provider data, or both?
- [ ] Who owns reconciliation, and what is the month-end close process?
- [ ] What are the retention and consent rules for NRIC, selfie, and MariiCAS documents?
- [ ] Is the test command scheduled every minute intentionally?

## Handoff

- **Inputs used:** routes, models, migrations, Filament resources/pages, Livewire components, seeders, reports.
- **Decisions:** document observed behavior; mark inferred rules for validation.
- **Next:** read the flow that matches the business question.
