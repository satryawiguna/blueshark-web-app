---
id: BIZ-004
title: Payments, refunds, deposits, and reconciliation flow
status: in-review
owner: planner
created: 2026-12-03
updated: 2026-12-03
related:
  - BIZ-001
  - BIZ-002
  - BIZ-003
  - API-001
notion_page_id: 42b0105c-d06a-81c3-87ec-eb9d9b1959bc
notion_url: https://app.notion.com/p/42b0105cd06a81c387eceb9d9b1959bc
---

# Payments, refunds, deposits, and reconciliation flow

## Summary

BERP records payment intents, provider callbacks, successful payments, refunds, deposits, withdrawals, and subscription receipts. The provider integration is BPG/QBayar; refunds go to the customer's wallet through the wallet API. The flow is money-critical and has several manual/exception paths.

## Payment types

| Type | Entry | Amount source | Main record |
|---|---|---|---|
| SOLO1 promo payment | Landing page payment mode | Promo/order total | `payment_requests` → `payments` |
| Retail/POS payment | POS wizard | Order total or partial | `payment_requests` → `payments` |
| Subscription first payment | Scheduled 14:10 | Prorated bill amount | `subscription_payment_requests` |
| Subscription recurring debit | Scheduled 14:20 | Bill amount | `subscription_payment_requests` |
| Deposit | Back-office/legacy | Manual | `deposits` |
| Withdrawal | Back-office/legacy | Manual | `withdrawals` |
| Refund | Admin order view | Payment amount | `refund_requests` + wallet API |

## Actors

| Actor | Responsibility |
|---|---|
| Customer | Pays, receives receipts/refunds |
| Salesperson | Takes POS payment |
| Finance/ops | Reconciles, refunds, resolves exceptions |
| BPG/QBayar | Payment, e-mandate, callbacks |
| Wallet provider | Receives refund/top-up requests |
| Bank | FPX/DuitNow/e-wallet rails |
| Admin | Approves refunds/status changes |

## Main payment flow

```mermaid
sequenceDiagram
  participant C as Customer/Staff
  participant B as BERP
  participant P as BPG/QBayar
  participant D as Database
  C->>B: Choose payment mode
  B->>D: Create payment request
  B->>P: Create payment/e-mandate request
  P-->>C: Hosted payment page
  P->>B: Callback (status, reference, amount)
  B->>B: Validate reference + amount
  B->>D: Record payment + update request (transaction)
  B->>C: Receipt / WhatsApp / magic token
```

### Payment request

- Reference format observed: `BPG_PREFIX-<timestamp><random>` for promo, `BS-<timestamp><id>` for subscriptions.
- Amount is stored on the request.
- Status: `0` pending, `1` paid, `-1` failed.
- Payment mode codes: `fpx`, `duitnow`, `revenue_monster`; minimum amounts are stored per mode.

### Callback

Current promo callback behavior:

1. Validate `data.status`, `payment_reference`, `payment_amount`.
2. Start a transaction and lock the request row.
3. Ignore not-found/already-paid/reference-mismatch cases.
4. Reject amount mismatch (`422`).
5. On success: create `payments` (status `1`), update request, create magic token, queue WhatsApp after commit.
6. On non-success: mark request failed.

Remaining gap: provider signature/shared-secret verification.

### Subscription debit callback

- Requires matching FPX payment reference.
- Success (`00`/`R00`): mark paid, advance cycle, extend expiry, create `subscription_receipts` (`BS-{id}`).
- Failure: mark failed with FPX status.

## Refund flow

```mermaid
flowchart TD
  A[Admin opens order] --> B[Payment tab]
  B --> C[Refund action + reason]
  C --> D[Payment::refund]
  D --> E[Get IDS token]
  E --> F[Check phone is a wallet user]
  F --> G[Create refund_request]
  G --> H[Call wallet refund_to_wallet]
  H --> I{Provider result}
  I -->|Success| J[Payment status -1, refunded_at/by/reason]
  I -->|Failure| K[Refund request failed; error shown]
```

Observed rules:

- Refund requires a refund reason.
- Refund is initiated from the order's payment tab.
- Customer must be an IDS wallet user.
- Refund amount includes tax split (`refund_amount_wo_tax`, `refund_tax_amount`, `refund_amount_w_tax`).
- Provider reference is stored on `refund_requests`.
- A successful refund sets the payment status to `-1` and records who/when/why.
- Current code logs customer name, phone, amount, and provider payload; this is a PII risk.

## Deposits and withdrawals

Tables exist:

- `deposits`: payment request, order, amount, applied payment, status, withdrawal link, return fields.
- `withdrawals`: user, customer, bank, amount, reference, status.

No Filament resource or Livewire flow for deposits/withdrawals was found. They may be legacy, seeded, or managed outside the current UI. Treat the operational policy as **Unknown**.

## Reconciliation and reporting

- `v_order_with_payment` derives `Not Paid` / `Partially Paid` / `Fully Paid` / `Over Paid`.
- `v_completed_order_report` combines order, customer, delivery, payment mode, and reference.
- `v_daily_sales_report` and `v_promotion_tracking_report` aggregate promo/sales data.
- Subscription report lists subscriptions with user/bill; Excel export available.
- No automatic reconciliation job, ledger, or exception queue was found.
- Finance likely reconciles by comparing provider settlement reports with `payments` and `payment_requests`; the exact process is undocumented.

## Status model

| Record | Values |
|---|---|
| Payment request | `0` pending, `1` paid, `-1` failed |
| Payment | `1` successful, `-1` refunded |
| Refund request | `0` pending, `1` success, `-1` failure (observed in code) |
| Deposit | Integer status; semantics not documented |
| Withdrawal | Integer status; semantics not documented |
| Subscription payment request | `0` pending, `1` paid, `-1` failed |

## Business rules (observed / inferred)

- **Observed:** Callback amount must match the payment request (within 0.01).
- **Observed:** Callback reference must match.
- **Observed:** Refund goes to the customer's wallet, not back to the original card/bank.
- **Observed:** Payment status is derived from sums for orders.
- **Inferred:** A payment should be unique per request/reference; the dev database contains duplicate groups, so cleanup is required before enforcing a unique index.
- **Unknown:** Who approves refunds, refund limits, and SLA.
- **Unknown:** Deposit/withdrawal lifecycle and ownership.

## Exception and alternate flows

| Exception | Current behavior | Business impact |
|---|---|---|
| Provider timeout | Request remains pending | Manual reconciliation |
| Duplicate callback | Status check + transaction; no unique index | Residual duplicate risk |
| Amount mismatch | `422`, no payment | Customer may have paid but order not updated |
| Reference mismatch | Ignored/`200` | Silent mismatch |
| Refund provider failure | Error shown; refund request failed | Manual retry |
| Refund to non-wallet user | Exception “Phone number not a wallet user” | Refund blocked |
| Missing provider signature | Callback can be forged | Fraud risk |
| PII in logs | Customer name/phone/payload | Privacy risk |

## KPIs

- Payment success rate by mode.
- Callback success/failure/replay count.
- Unreconciled payments per day.
- Refund turnaround time and failure rate.
- Deposit/withdrawal aging.
- Report-to-settlement variance.

## Pain points and risks

- No provider signature verification.
- No unique constraint on payment reference; duplicates exist.
- No reconciliation queue/ledger.
- Refund path logs PII and depends on IDS wallet lookup.
- Deposit/withdrawal flows are undocumented and may be legacy.
- Failure responses from callbacks are not always distinguishable from success.

## Open questions

- [ ] Who owns daily reconciliation, and what is the source of truth: provider settlement or BERP?
- [ ] What are the refund approval limits and SLA?
- [ ] Are deposits/withdrawals still active? Who manages them?
- [ ] What is the provider's signature scheme?
- [ ] How should duplicate payment references be cleaned up?

## Evidence

- `app/Http/Controllers/Api/PaymentCallback.php`
- `app/Http/Controllers/NotifyController.php`
- `app/Models/Payment.php`, `PaymentRequest.php`, `RefundRequest.php`
- `database/migrations/*payments*`, `*deposits*`, `*withdrawals*`, `*refund*`
- `app/Filament/Resources/OrderResource/Pages/ViewOrder.php`
- `docs/03-api/API-001-partner-api-baseline.md`

## Handoff

- **Inputs used:** callbacks, refund action, payment/deposit/withdrawal schema, reports.
- **Decisions:** describe observed behavior; mark policy for finance validation.
- **Next:** BIZ-006 for reporting, BIZ-007 for notifications.
