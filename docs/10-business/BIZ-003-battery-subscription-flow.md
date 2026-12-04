---
id: BIZ-003
title: Battery subscription business flow
status: in-review
owner: planner
created: 2026-12-03
updated: 2026-12-04
related:
  - BIZ-000
  - BIZ-004
  - PRD-001
notion_page_id: 42b0105c-d06a-814c-9bfb-f31b1ab1ae9c
notion_url: https://app.notion.com/p/42b0105cd06a814c9bfbf31b1ab1ae9c
---

# Battery subscription business flow

## Summary

The subscription flow enrolls a customer into a battery plan, authorizes an e-mandate, verifies the customer with an OTP, activates the subscription, collects the first prorated payment, and then attempts recurring debits on a daily schedule. It is the most operationally sensitive flow because failures affect recurring revenue and customer access.

## Trigger and entry points

- Customer opens `/subscribe/battery` from a campaign/link.
- The page renders a two-step wizard: **Customer → Subscription detail**.
- The customer must already exist or be created in the wizard's customer step.

## Actors

| Actor | Responsibility |
|---|---|
| Subscriber | Provide identity/bank, authorize mandate, verify OTP |
| Finance/ops | Monitor activation, failed debits, receipts, reports |
| BPG/QBayar | Create e-mandate, request debit, send callbacks |
| SMS/WhatsApp | Deliver OTP and status messages |
| IDS | Identity lookup where used |

## Preconditions

- An active `bills` plan exists.
- Bank list is available from BPG.
- Customer has a phone number and identity document.
- BPG e-mandate and debit credentials are configured.

## Main flow

```mermaid
flowchart TD
  A[/subscribe/battery] --> B[Customer step]
  B --> C[Select bill + bank + document]
  C --> D{Active enrollment?}
  D -->|Yes| E[Reuse enrollment + create pending subscription]
  D -->|No| F[Create enrollment + subscription]
  F --> G[BPG e-mandate page]
  G --> H[Enrollment callback]
  H --> I{Approved?}
  I -->|Yes| J[Enrollment active]
  I -->|No| K[Enrollment rejected]
  E --> L[OTP verification]
  J --> L
  L --> M{OTP valid?}
  M -->|No| N[Retry / resend]
  M -->|Yes| O[Subscription active]
  O --> P[First payment request 14:10]
  P --> Q[Recurring debit requests 14:20]
  Q --> R[Receipts + subscription report]
```

### Step 1 — Choose plan, bank, and document

Observed inputs:

- Bill code (currently the first `bills` row is selected in the component).
- Bank (`bank_id` from BPG).
- Document type and number (NRIC/passport).
- Customer from the wizard state.

### Step 2 — Enrollment and subscription creation

`SubscribeService::Subscription`:

1. Finds the bill by code.
2. Gets a BPG client-credentials token.
3. Looks for an active enrollment for the user + bank.
4. If found, reuses it and creates a pending subscription.
5. If not found, creates an enrollment and a pending subscription, then calls BPG e-mandate.
6. Stores the e-mandate URL and payment reference on the enrollment.
7. Redirects the customer to the e-mandate page.

### Step 3 — Enrollment callback

`NotifyController@enrollment` handles:

- `emandate_request` status:
  - `0` pending, `1` processing, `2` rejected, `9` rejected.
- `fpx_data`:
  - Stores `fpx_debitAuthCode`; activates subscriptions if enrollment is processing.
- `enrp`:
  - `approval_status = 0` → enrollment active, subscriptions active, enrollment-fee receipt created.
  - Other → enrollment rejected.

> Current code also references a `Receipt` model that does not exist on the `upg` path; the enrollment path uses `SubscriptionReceipt`.

### Step 4 — OTP verification

- OTP is generated when the customer requests it.
- Current implementation: the OTP hash is stored in `subscriptions.otp_hash`; there is **no expiry and no attempt limit**, and the OTP payload is written to the log (open finding SEC-005).
- OTP delivery is via SMS or WhatsApp through the broadcast API.
- On success: subscription status becomes active and the customer reaches the completion page.
- The OTP is required in the existing-enrollment path; the new-enrollment path redirects to e-mandate first.

> Open finding SEC-005: `SubsDetailPage::sendOtp` and `verifyEnrollment` log the OTP payload. Remove the logs, add an expiry and an attempt lock as part of `PLAN-001` Phase 0. A resend cooldown is not implemented.

### Step 5 — First payment

`app:request-first-payment` runs daily at **14:10**.

- Finds active subscriptions with `current_bill_cycle = 0`.
- Skips if a pending payment request already exists.
- Calculates a prorated amount:
  - `bill_amount / days_in_month * remaining_days_including_today`.
- If `otp_hash` is null, subtracts **1.00**; if not null, keeps the prorated amount.
  - The code comment says "add 1 for OTP"; the implementation subtracts. Validate the intended rule.
- Creates a pending `subscription_payment_requests` row.
- Calls BPG `request_debit` with the e-mandate number.

### Step 6 — Recurring debits

`app:request-payment` runs daily at **14:20**.

- Finds active subscriptions with `current_bill_cycle > 0`.
- Skips if a pending request already exists.
- Creates a pending request for `current_bill_cycle + 1`.
- Calls BPG `request_debit`.

### Step 7 — Debit callback and receipt

`NotifyController@debit`:

- Requires a matching `fpx_payment_reference`.
- On success (`00` or `R00`):
  - Marks the request paid.
  - Advances `current_bill_cycle`.
  - Extends `expired_at` based on monthly/yearly frequency.
  - Sets the subscription active.
  - Creates a `subscription_receipts` row with receipt number `BS-{id}`.
- On failure: marks the request failed with the FPX status.

### Step 8 — Completion and reporting

- `/subscribe/{subscription_code}` shows the completion page.
- Subscription report lists subscriptions with user and bill.
- Customer self-service does **not** currently show next debit date, pause/cancel, or payment history beyond what the portal exposes.

## Status model

| Entity | Values |
|---|---|
| Enrollment | `0` pending, `1` processing, `2` active, `-1` rejected |
| Subscription | `0` pending, `1` active, `2` pause, `-1` cancel |
| Subscription payment request | `0` pending, `1` paid, `-1` failed |
| FPX result | `00`/`R00` success; R-codes for failures |
| Bill frequency | `MONTH`, `YEAR` (seed/UI); service also supports DAY/WEEK internally |

## Data created/updated

| Data | Table | Notes |
|---|---|---|
| Bill | `bills` | Plan/amount/frequency/interval |
| Enrollment | `enrollments` | Bank, document, mandate refs, status |
| Subscription | `subscriptions` | Bill snapshot, start/expiry, status, OTP |
| Payment request | `subscription_payment_requests` | Amount, cycle, FPX refs/response |
| Receipt | `subscription_receipts` | Bill snapshot, payment reference |
| Notification | external | OTP, status |

## Business rules (observed / inferred)

- **Observed:** Active enrollment for the same user + bank is reused.
- **Observed:** BPG e-mandate is required for a new enrollment.
- **Observed:** OTP has no expiry and no attempt limit, and the payload is logged (open finding SEC-005).
- **Observed:** First payment is prorated; recurring payments use the full bill amount.
- **Observed:** Monthly expiry extends to end of month; yearly to end of year.
- **Observed:** `current_bill_cycle` tracks the billing cycle.
- **Inferred:** A subscription should not be billed twice for the same cycle.
- **Unknown:** Dunning/retry policy for failed debits.
- **Unknown:** Pause/cancel policy and customer self-service.

## Exception and alternate flows

| Exception | Current behavior | Business impact |
|---|---|---|
| BPG client credentials fail | Payment request marked failed / exception | Enrollment blocked |
| E-mandate rejected | Enrollment rejected; subscriptions cancelled | Customer cannot subscribe |
| OTP wrong | Alert and retry; no attempt limit | Brute-force risk |
| Debit failed | Request failed; subscription remains active | Revenue loss; manual follow-up |
| Duplicate scheduled run | Pending request check prevents duplicate | Mostly protected |
| `upg` callback | References missing classes (`Receipt`, `PaymentRequestNotifyLog`, `SendDebitNotify`) | Runtime failure on that path |
| Customer cancels | `SubscribeService::cancelSubscription` sets status cancel | No self-service UI observed |
| Renewal | `renewSubscription` requires cancelled + expired | Manual/back-office only |

## KPIs

- Enrollment start → e-mandate approved.
- Enrollment → OTP verified.
- Subscription activation rate.
- First payment success rate.
- Recurring debit success rate.
- Failed debit recovery time.
- Active/paused/cancelled mix.
- Revenue per cycle.

## Pain points and risks

- Two scheduled payment commands depend on queue/worker health.
- First-payment formula and OTP RM 1.00 adjustment need business confirmation.
- `upg` callback is broken due to missing classes.
- No dunning/retry policy observed.
- No customer self-service for pause/cancel/next debit.
- Receipt numbering depends on the insert ID.
- OTP resend cooldown is missing.

## Open questions

- [ ] What is the approved prorate formula and the RM 1.00 OTP adjustment?
- [ ] What is the retry/dunning policy for failed debits?
- [ ] Can customers pause/cancel, and with what notice?
- [ ] What is the billing calendar/timezone for the 14:10/14:20 jobs?
- [ ] Which callback path is active: `debit`, `upg`, or both?

## Evidence

- `app/Livewire/Subscribe/Battery/SubsDetailPage.php`
- `app/Services/SubscribeService.php`
- `app/Console/Commands/RequestFirstPayment.php`, `RequestPayment.php`
- `app/Http/Controllers/NotifyController.php`
- `app/Models/Enrollment.php`, `Subscription.php`, `SubscriptionPaymentRequest.php`
- `routes/console.php`

## Handoff

- **Inputs used:** subscription wizard, service, commands, callbacks, schema.
- **Decisions:** describe observed behavior; mark billing policy for validation.
- **Next:** BIZ-004 for payment/reconciliation, BIZ-007 for notifications.
