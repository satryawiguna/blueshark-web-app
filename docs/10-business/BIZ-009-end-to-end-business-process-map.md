---
id: BIZ-009
title: End-to-end business process map
status: in-review
owner: planner
created: 2026-12-03
updated: 2026-12-04
related:
  - BIZ-001
  - BIZ-002
  - BIZ-003
  - BIZ-004
  - BIZ-006
notion_page_id: 42b0105c-d06a-8106-8ac9-c660eeece2fd
notion_url: https://app.notion.com/p/42b0105cd06a81068ac9c660eeece2fd
---

# End-to-end business process map

## Summary

This map connects the individual flows into one operating model: acquisition → registration/qualification → offer configuration → payment → fulfilment → billing/serving → reconciliation/reporting → support. It shows where handoffs, systems, and exception paths cross team boundaries.

## Stage map

```mermaid
flowchart LR
  subgraph Acquire
    A1[Channel campaign]
    A2[Landing / POS / partner]
  end
  subgraph Qualify
    Q1[Register / identify]
    Q2[MariiCAS / eligibility]
    Q3[Terms / counter offer]
  end
  subgraph Transact
    T1[Order / items]
    T2[Payment request]
    T3[Provider payment]
    T4[Callback / receipt]
  end
  subgraph Fulfil
    F1[KYC / delivery]
    F2[POS handover]
    F3[Subscription activation]
  end
  subgraph Bill
    B1[First payment]
    B2[Recurring debit]
    B3[Receipt]
  end
  subgraph Serve
    S1[Customer portal]
    S2[WhatsApp/SMS]
  end
  subgraph Reconcile
    R1[Reports]
    R2[Refunds / exceptions]
  end

  A1 --> A2 --> Q1 --> Q2 --> Q3 --> T1 --> T2 --> T3 --> T4
  T4 --> F1 --> B1 --> B2 --> B3
  T4 --> F2
  T4 --> F3 --> B1
  B3 --> S1
  T4 --> S2
  B3 --> R1
  T4 --> R2
  R2 --> S1
```

## Swimlane view

```mermaid
flowchart TD
  subgraph Customer
    C1[Visit / receive link]
    C2[Register / log in]
    C3[Prove eligibility]
    C4[Accept offer]
    C5[Pay]
    C6[Submit KYC/delivery]
    C7[Receive receipt/status]
  end
  subgraph SalesAdmin[Sales / Admin]
    A1[Configure promo / order]
    A2[Review MariiCAS]
    A3[Send counter offer]
    A4[Confirm order / handover]
    A5[Resolve exceptions]
  end
  subgraph Finance
    F1[Monitor payments]
    F2[Reconcile]
    F3[Refund]
  end
  subgraph BERP
    B1[Create records]
    B2[Call providers]
    B3[Process callbacks]
    B4[Generate receipts]
    B5[Reports]
  end
  subgraph Providers
    P1[BPG/QBayar]
    P2[MariiCAS]
    P3[IDS]
    P4[YCloud/SMS]
  end

  C1 --> C2 --> C3 --> C4 --> C5
  A1 --> A2 --> A3 --> C4
  C5 --> P1 --> B3 --> F1
  C6 --> A4 --> B4 --> C7
  B3 --> B5 --> F2
  F3 --> P1
  P2 --> C3
  P3 --> C2
  B3 --> P4 --> C7
```

## Stage details

### 1. Acquire

| Input | Activity | Output | Systems |
|---|---|---|---|
| Campaign/channel | Customer reaches landing, POS, or partner | Session/lead | Landing, POS, API |
| Channel source | Capture MyMesra/Setel | `promo_solo.channel_source` | BERP |

### 2. Qualify

| Input | Activity | Output | Systems |
|---|---|---|---|
| Customer details | Register/login, NRIC, phone | User + KYC profile | IDS, BERP |
| MariiCAS QR | Scan/upload, validate, fetch | Eligibility data | MariiCAS, Roach |
| Offer | Terms/counter offer | Agreement flags | BERP |

### 3. Transact

| Input | Activity | Output | Systems |
|---|---|---|---|
| Items/amount | Create order and payment request | `orders`, `payment_requests` | BERP |
| Payment mode | Redirect to provider | Hosted payment | BPG/QBayar |
| Callback | Validate reference/amount, record | `payments`, request status | BPG, BERP |

### 4. Fulfil

| Input | Activity | Output | Systems |
|---|---|---|---|
| Payment success | KYC/delivery or POS handover | Completed order | BERP |
| E-mandate | Enrollment + OTP | Active subscription | BPG, SMS/WhatsApp |
| Documents | Private KYC storage | Auditable files | BERP |

### 5. Bill

| Input | Activity | Output | Systems |
|---|---|---|---|
| Active subscription | First payment at 14:10 | Prorated request | BERP, BPG |
| Active subscription | Recurring debit at 14:20 | Cycle request | BERP, BPG |
| Debit callback | Receipt + expiry extension | `subscription_receipts` | BERP |

### 6. Serve

| Input | Activity | Output | Systems |
|---|---|---|---|
| Magic token | Customer logs in | Own orders | Customer panel |
| Payment/status | Notification | WhatsApp/SMS | YCloud/SMS |
| Receipt | Public URL by order ID | PDF/HTML | Gotenberg |

### 7. Reconcile

| Input | Activity | Output | Systems |
|---|---|---|---|
| Payments/requests | Compare to provider | Exception list | Reports |
| Refund request | Wallet refund | `refund_requests` | Wallet API |
| Reports | Daily/promo/completed/subscription | Excel/ops view | Filament |

### 8. Support

| Input | Activity | Output | Systems |
|---|---|---|---|
| Failed payment/debit | Retry/refund/manual fix | Resolved exception | Admin |
| Missing KYC | Follow-up | Completed order | Admin/WhatsApp |
| Access issue | Token/role support | Restored access | Admin |

## Handoffs

| From → To | Artifact | Trigger | SLA / risk |
|---|---|---|---|
| Marketing → Customer | Landing/link | Campaign | Channel attribution loss |
| Customer → IDS | Identity | Registration | IDS outage blocks access |
| Customer → MariiCAS | QR | Eligibility | MariiCAS outage blocks promo |
| Customer → BPG | Payment | Checkout | Provider outage blocks payment |
| BPG → BERP | Callback | Payment result | Missing signature/replay |
| BERP → Admin | Promo/payment exception | Callback/status | Manual queue |
| Admin → Customer | Approval/counter offer | Review | Approval SLA undefined |
| BERP → Finance | Reports | Daily/month-end | View drift |
| BERP → Customer | Notification/receipt | Status change | Delivery failure |

## Cross-flow dependencies

- **Order ↔ Payment:** an order's payment status is derived from payment rows.
- **Promo ↔ Order:** MariiCAS approval changes the order rebate.
- **Subscription ↔ Bill:** a subscription snapshots the bill at creation; later bill edits do not automatically update existing subscriptions.
- **Receipt ↔ Access token:** payment success creates a magic token used by WhatsApp/customer portal.
- **Reports ↔ Schema:** views depend on operational columns and filters.
- **Admin ↔ Provider:** refunds and bill edits depend on external APIs.

## Exception map

| Exception | First responder | Escalation |
|---|---|---|
| Payment pending/failed | Finance/ops | Admin/provider support |
| Callback mismatch | Engineering | Finance |
| MariiCAS rejected | Admin | Sales/customer |
| E-mandate rejected | Ops | Customer/bank |
| Recurring debit failed | Finance | Customer/ops |
| Refund failed | Finance | Provider |
| KYC missing | Admin | Customer |
| Report mismatch | Finance | Engineering |

## Stage KPIs

| Stage | KPI |
|---|---|
| Acquire | Channel conversion, cost per lead |
| Qualify | Registration completion, MariiCAS upload rate |
| Transact | Payment success, checkout drop-off |
| Fulfil | KYC completion, order fulfilment time |
| Bill | Activation, first payment success, recurring success |
| Serve | Portal adoption, receipt delivery |
| Reconcile | Unreconciled amount, refund turnaround |
| Support | Exception age, repeat contacts |

## Open questions

- [ ] Who owns each handoff and what are the SLAs?
- [ ] Which provider is the source of truth for payment/refund status?
- [ ] What is the escalation path outside business hours?
- [ ] Which reports are used for daily operations vs month-end close?

## Evidence

- `BIZ-001` through `BIZ-008`
- `ARCH-001`, `DB-001`, `API-001`
- `app/Filament/*`, `app/Livewire/*`, `app/Console/Commands/*`

## Handoff

- **Inputs used:** all business flow documents and system architecture.
- **Decisions:** describe the cross-flow operating model; mark SLAs for validation.
- **Next:** BIZ-010 for RACI, BIZ-011 for rules/KPIs.
