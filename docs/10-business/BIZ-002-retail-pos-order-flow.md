---
id: BIZ-002
title: Retail and POS order flow
status: in-review
owner: planner
created: 2026-12-03
updated: 2026-12-03
related:
  - BIZ-000
  - BIZ-004
  - PRD-001
notion_page_id: 42b0105c-d06a-81fa-9d6d-c90568f46b90
notion_url: https://app.notion.com/p/42b0105cd06a81fa9d6dc90568f46b90
---

# Retail and POS order flow

## Summary

The retail/POS flow lets a salesperson capture a customer, add a bike and/or accessories, take payment, and produce a receipt. It shares the `orders`, `payments`, and receipt infrastructure with the SOLO1 promotion, but the in-store journey is shorter and staff-driven.

## Trigger and entry points

- Salesperson opens `/admin/pos/create` (standalone POS page) or the Filament order POS page.
- The route now requires `auth` + `can:create,App\Models\Order`.
- The POS page renders the **Customer → Item → Payment** wizard.

## Actors

| Actor | Responsibility |
|---|---|
| Salesperson / cashier | Identify customer, add items, take payment, print receipt |
| Customer | Provide identity/contact, pay |
| Admin | View orders, refund, resolve exceptions |
| BPG/QBayar | Process payment modes |
| IDS | Customer lookup/identity sync where used |

## Preconditions

- Product and accessory catalog entries exist with prices/stock.
- Payment modes are active.
- Staff has order-creation permission.
- A payment provider is configured for the selected mode.

## Main flow

```mermaid
flowchart TD
  A[POS open] --> B[Customer step]
  B --> C{Existing customer?}
  C -->|Yes| D[Search by phone/name or scan IDS]
  C -->|No| E[Create customer + address]
  D --> F[Item step]
  E --> F
  F --> G[Add bike and/or accessories]
  G --> H[Apply discount/surcharge/MariiCAS rebate if applicable]
  H --> I[Payment step]
  I --> J{Payment mode}
  J --> K[Create order + payment]
  K --> L[Print / share receipt]
  L --> M[Order visible in admin/customer portal]
```

### Step 1 — Customer

Observed capabilities:

- Search by phone/name.
- Select an existing customer or create a new one.
- Capture name, phone, and addresses.
- IDS QR/login integration is present in the POS customer component.
- Customer identity may be synced from IDS by phone.

Business questions:

- Is a customer record mandatory for a cash sale?
- Can the same phone have multiple customers?
- Which address is the billing vs delivery address?

### Step 2 — Items

Observed capabilities:

- Add bike lines (`order_bike_details`) and accessory lines (`order_accecories_details`).
- Bike line supports code, name, colour, quantity, price, discount, tax, VIN, plate, road tax/insurance expiry.
- Accessory line supports code, name, quantity, price, discount, tax, and optional bike link.
- Product/accessory images are available from the catalog.

Business questions:

- Is stock decremented at order creation, payment, or fulfilment?
- Are prices editable by the salesperson?
- Can an accessory be linked to a specific bike line?

### Step 3 — Payment

Observed capabilities:

- Payment modes seeded as **Online Banking (fpx)**, **DuitNow QR**, and **e-Wallets**.
- A payment request is created and the provider returns a hosted payment URL.
- Payments are recorded against the order; multiple payments can produce partial/overpaid status.
- The order view shows payment status derived from the paid sum.

Business questions:

- Are partial payments allowed in-store?
- Is cash a supported mode outside the seeded provider modes?
- Who reconciles a payment that succeeds at the provider but is not recorded locally?

### Step 4 — Receipt

- The order view has a **Print** action.
- The receipt is generated through Gotenberg from a signed receipt URL.
- The customer portal also exposes a Print action for the customer's own orders.
- The receipt shows customer, delivery, items, booking/security deposit, and totals.

## Order lifecycle

| Status | Meaning | Trigger |
|---|---|---|
| `0` | Pending | Order created, not completed |
| `1` | Completed | Payment/fulfilment completed; SOLO1 KYC also sets this |
| `-1` | Cancelled | Cancellation action/fields |

Payment status is derived, not stored as a single enum:

- `Not Paid`
- `Partially Paid`
- `Fully Paid`
- `Overpaid`

## Data created/updated

| Data | Table | Notes |
|---|---|---|
| Customer | `users` / `user_extensions` | Contact, optional KYC |
| Order | `orders` | Customer snapshot, totals, status, cancellation |
| Bike line | `order_bike_details` | Product/colour/price/tax/VIN/plate |
| Accessory line | `order_accecories_details` | Product/price/tax/quantity |
| Order extension | `order_extensions` | Delivery + MariiCAS metadata |
| Documents | `order_documents` | Document type/name/path |
| Payment request | `payment_requests` | Intent, reference, amount |
| Payment | `payments` | Provider reference, amount, status |
| Receipt | generated PDF | No separate retail receipt table observed |

## Business rules (observed / inferred)

- **Observed:** Order number format is `BERP-<sequence>`.
- **Observed:** Orders support soft delete and cancellation metadata.
- **Observed:** Payment status is derived from non-refunded payments vs `total_w_tax`.
- **Observed:** Order totals support discount, surcharge, tax, and MariiCAS rebate fields.
- **Inferred:** A completed order should have a fully paid or explicitly approved payment state; the code does not enforce this.
- **Inferred:** Stock should not go negative; the code does not show an atomic stock reservation in the order flow.
- **Unknown:** Whether salesperson attribution is mandatory.
- **Unknown:** Whether cash/offline payment is supported.

## Exception and alternate flows

| Exception | Current behavior | Business impact |
|---|---|---|
| Customer not found | Create new customer | Possible duplicates if phone format differs |
| Product out of stock | Not clearly enforced | Overselling |
| Payment provider failure | Payment request may remain pending | Manual follow-up |
| Partial payment | Multiple payment rows possible | Finance reconciliation |
| Receipt generation failure | Filament notification | Customer cannot receive proof |
| Order cancellation | Status `-1` + cancellation fields | Needs refund/deposit handling |
| Duplicate order | No idempotency key observed | Duplicate sales/charges |

## KPIs

- POS order completion time.
- Payment success rate by mode.
- Receipt print/share success.
- Cancellation/refund rate.
- Stock discrepancy rate.
- Orders per salesperson (if attribution is used).

## Pain points and risks

- The POS wizard steps are thin; much of the interaction may live in Blade/JS.
- No clear offline mode or provider outage handling.
- Stock is not visibly reserved/decremented in the order flow.
- Payment status is derived from sums; refunds and partial payments can make it ambiguous.
- No audit trail for price/discount overrides.

## Open questions

- [ ] Is stock decremented, and at which step?
- [ ] Are partial payments and deposits allowed at POS?
- [ ] Is cash/offline payment supported?
- [ ] Who can override price/discount?
- [ ] Is a customer record mandatory for a walk-in sale?
- [ ] What is the returns/refund policy for retail orders?

## Evidence

- `app/Livewire/POS/*`, `app/Livewire/OrderWizard.php`
- `app/Filament/Resources/OrderResource.php`
- `app/Filament/Resources/OrderResource/Pages/ViewOrder.php`
- `database/migrations/*orders*`, `*payments*`
- `docs/01-prd/PRD-001-berp-product-baseline.md`

## Handoff

- **Inputs used:** POS components, order resource, payment schema, receipt actions.
- **Decisions:** describe current behavior; mark stock/partial-payment rules for validation.
- **Next:** BIZ-004 for payment/reconciliation, BIZ-006 for admin operations.
