---
id: BIZ-014
title: Operational exception and runbook matrix
status: in-review
owner: planner
created: 2026-12-03
updated: 2026-12-03
related:
  - BIZ-004
  - BIZ-006
  - BIZ-007
  - BIZ-009
notion_page_id: 42b0105c-d06a-81a1-b0d3-f5105685a9b8
notion_url: https://app.notion.com/p/42b0105cd06a81a1b0d3f5105685a9b8
---

# Operational exception and runbook matrix

## Purpose

This is a working runbook for the exceptions that cross customer, operations, finance, and engineering. It is **inferred** from the current code and flows; the business must confirm owners, SLAs, and escalation paths.

## Severity

| Severity | Definition | Examples |
|---|---|---|
| **S1** | Revenue or customer access is blocked for many users | Payment provider outage, IDS outage, production down |
| **S2** | A material flow is broken or money is at risk | Duplicate payments, refund failure, subscription debit outage |
| **S3** | A customer or small group is blocked | OTP failure, missing KYC, receipt link failure |
| **S4** | Cosmetic or low-impact | Notification typo, report formatting |

## Exception catalog

### Payments and refunds

| ID | Scenario | Detection | First responder | Escalation | Immediate action | Customer comms |
|---|---|---|---|---|---|---|
| PAY-01 | Payment provider timeout | Pending request, provider logs | Finance/ops | Engineering → provider | Check provider status; do not recreate blindly | “We are checking your payment” |
| PAY-02 | Callback reference mismatch | Log warning | Engineering | Finance | Verify request/reference; do not mark paid | “We are verifying your payment” |
| PAY-03 | Callback amount mismatch | `422`, log warning | Finance | Engineering | Compare provider amount/order; escalate | “We are verifying the amount” |
| PAY-04 | Duplicate callback/payment | Duplicate payment rows | Engineering | Finance | Identify duplicates; reverse/refund with approval | “We are correcting a duplicate” |
| PAY-05 | Payment paid at provider, not in BERP | Settlement mismatch | Finance | Engineering | Locate request, reconcile manually, add evidence | “We are reconciling your payment” |
| PAY-06 | Refund provider failure | Refund status failed | Finance | Provider/engineering | Retry per provider guidance; keep request open | “Your refund is being retried” |
| PAY-07 | Refund to non-wallet user | IDS check fails | Finance | Ops/customer | Confirm wallet/phone; alternative refund process | “We need to confirm your wallet” |
| PAY-08 | Deposit/withdrawal mismatch | Manual report | Finance | Admin | Reconcile against records; document | “We are reviewing your deposit” |

### Subscriptions

| ID | Scenario | Detection | First responder | Escalation | Immediate action | Customer comms |
|---|---|---|---|---|---|---|
| SUB-01 | E-mandate rejected | Enrollment status rejected | Ops | Customer/bank | Explain reason; retry with another bank | “Your mandate was rejected; please retry” |
| SUB-02 | E-mandate provider error | Exception/callback | Ops | Engineering/BPG | Reconcile enrollment; retry | “We are checking your enrollment” |
| SUB-03 | OTP not received | Customer report | Support | Ops | Check provider, resend, verify phone | “Please request a new OTP” |
| SUB-04 | OTP locked after 5 attempts | Verify false | Support | Ops | Resend OTP (resets attempts) | “Please request a new OTP” |
| SUB-05 | First payment failure | Request failed | Finance | Ops | Retry per policy; confirm amount | “We will retry your first payment” |
| SUB-06 | Recurring debit failure | Request failed | Finance | Ops/customer | Retry/dunning per policy | “Your debit failed; please ensure funds” |
| SUB-07 | Duplicate debit | Duplicate rows | Finance | Engineering | Stop retries, refund duplicate | “We are correcting a duplicate debit” |
| SUB-08 | `upg` callback error | 500/class-not-found | Engineering | Finance | Avoid path; use `debit`; fix class | “We are checking your payment” |

### Promo / MariiCAS

| ID | Scenario | Detection | First responder | Escalation | Immediate action | Customer comms |
|---|---|---|---|---|---|---|
| PRO-01 | Invalid MariiCAS QR | Customer alert | Support | Admin | Explain accepted QR source | “Use the official MariiCAS QR” |
| PRO-02 | Expired MariiCAS QR | Customer alert | Support | Admin | Ask for renewed QR | “Your QR has expired” |
| PRO-03 | MariiCAS site unavailable | Spider error | Engineering | Admin/MariiCAS | Retry later; manual evidence | “We are checking your eligibility” |
| PRO-04 | PDF conversion failure | Exception | Support | Engineering | Ask for image QR or retry | “Please retry your QR” |
| PRO-05 | Approval queue aging | No timestamp | Admin | Ops lead | Prioritize oldest; set SLA | “Your application is under review” |
| PRO-06 | Counter-offer confusion | Customer contact | Support | Admin | Explain offer/price | “Here is your offer” |
| PRO-07 | Duplicate NRIC | Validation error | Support | Admin | Verify identity; do not bypass | “This NRIC is already registered” |

### Orders / POS / KYC

| ID | Scenario | Detection | First responder | Escalation | Immediate action | Customer comms |
|---|---|---|---|---|---|---|
| ORD-01 | Order stuck pending | Status 0 | Ops | Admin | Check payment/fulfilment | “We are checking your order” |
| ORD-02 | Stock unavailable | Manual | Sales | Ops | Offer alternative/refund | “This item is unavailable” |
| ORD-03 | Receipt generation failure | Filament error | Support | Engineering | Retry, use HTML receipt | “We will resend your receipt” |
| ORD-04 | KYC missing/rejected | Admin review | Admin | Ops | Request specific document | “Please re-upload X” |
| ORD-05 | Delivery exception | Customer report | Ops | Logistics | Reconfirm address/ETA | “We are checking delivery” |
| ORD-06 | Public receipt link shared | Access report | Engineering | Security | Rotate/shorten links | “Please use the latest link” |

### Notifications / access / reports

| ID | Scenario | Detection | First responder | Escalation | Immediate action | Customer comms |
|---|---|---|---|---|---|---|
| NOT-01 | WhatsApp/SMS failure | Provider error/log | Support | Ops/engineering | Retry/resend | “We will resend” |
| NOT-02 | Magic link expired | Customer report | Support | Ops | Re-authenticate; issue new link | “Please log in again” |
| ACC-01 | Customer cannot log in | IDS error | Support | Engineering/IDS | Check IDS status; alternative login | “We are checking login” |
| ACC-02 | Staff cannot access admin | Permission denied | Admin | Super admin | Verify role/policy | Internal |
| ACC-03 | Partner API auth failure | 401 | Engineering | Partner | Rotate/verify token | Partner comms |
| REP-01 | Report mismatch | Finance check | Finance | Engineering | Identify view/source; reconcile manually | Internal |
| REP-02 | Export failure | Filament error | Finance | Engineering | Retry; use query export | Internal |

## Confirmed operating decisions (2026-12-03)

- **Refund:** wallet only; Finance lead approves without a limit; super admin for exceptions.
- **Dunning:** retry 3x within 7 days, then pause + notify.
- **Stock:** decrement at successful payment.
- **POS:** partial payment and cash are allowed.
- **Deposits/withdrawals:** active; UI and runbook still required.
- **On-call:** business hours + escalation.
- **Audit:** refund, price, status, and access changes.
- **KYC retention:** 7 years.

These are policy decisions; implementation items remain in `BIZ-013` and `BIZ-011`.

## Runbook template

Use this for every S1/S2:

1. **Detect and declare**
   - What happened, when, who is affected, how many?
   - Link the incident to the flow and system.
2. **Contain**
   - Stop retries/duplicate actions.
   - Protect customer data and money.
   - If needed, disable the failing path (feature flag/manual hold).
3. **Diagnose**
   - Check provider status, logs, request/payment rows, callbacks.
   - Confirm source of truth (provider settlement vs BERP).
4. **Recover**
   - Reconcile/refund/retry with approval.
   - Record every manual action.
5. **Communicate**
   - Customer message with next step and ETA.
   - Internal update with owner and timestamp.
6. **Close**
   - Confirm the customer/ledger is correct.
   - Add a regression test/runbook update.
   - Post-incident review for S1/S2.

## Escalation matrix (proposed)

| Level | Owner | When |
|---|---|---|
| L1 | Support/ops | First contact, known issue |
| L2 | Finance/admin | Money/order/subscription exception |
| L3 | Engineering | Code/provider/integration failure |
| L4 | Provider / super admin | Provider outage or access/security incident |

## Customer communication templates

- **Payment pending:** “We have received your payment request and are verifying it with the provider. We will update you shortly.”
- **Payment failed:** “Your payment was not completed. You can retry from the payment page or contact support.”
- **Refund:** “Your refund has been submitted. Wallet refunds are usually reflected within [TBD].”
- **OTP:** “Your OTP has expired. Please request a new one.”
- **KYC:** “We need a clearer copy of [document]. Please re-upload it.”
- **Delivery:** “We are checking your delivery status and will share an ETA.”

Replace `[TBD]` with approved SLAs.

## KPIs

- Exception volume by type/severity.
- Time to acknowledge (TTA).
- Time to resolve (TTR).
- Repeat contact rate.
- Refund/reconciliation aging.
- Customer satisfaction after exception.

## Open questions

- [ ] Who is on-call for S1/S2?
- [ ] What are the SLAs for each severity?
- [ ] Who can approve a manual refund/reconciliation?
- [ ] Which provider status page/contact is authoritative?
- [ ] Where is the incident log kept?
- [ ] Which exceptions require customer consent before retry?

## Evidence

- `BIZ-004`, `BIZ-006`, `BIZ-007`, `BIZ-009`
- `app/Http/Controllers/Api/PaymentCallback.php`, `NotifyController.php`
- `app/Console/Commands/RequestPayment.php`, `RequestFirstPayment.php`
- `app/Filament/Resources/OrderResource/Pages/ViewOrder.php`
- `docs/07-security/SEC-001-threat-model.md`

## Handoff

- **Inputs used:** payments, subscriptions, promo, orders, notifications, access, reports.
- **Decisions:** severity/SLA/escalation are proposals; validate with ops.
- **Next:** populate owners/SLAs in `BIZ-013`; create an incident log.
