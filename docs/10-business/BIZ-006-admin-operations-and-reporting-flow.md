---
id: BIZ-006
title: Admin operations and reporting flow
status: in-review
owner: planner
created: 2026-12-03
updated: 2026-12-04
related:
  - BIZ-001
  - BIZ-002
  - BIZ-004
  - PRD-001
notion_page_id: 42b0105c-d06a-8190-9441-fbc6e1dfe9d9
notion_url: https://app.notion.com/p/42b0105cd06a81909441fbc6e1dfe9d9
---

# Admin operations and reporting flow

## Summary

The admin panel is the operational control room: orders, promotions, customers, users, products, accessories, bills, master options, and reports. It is also where manual exceptions are resolved — MariiCAS approvals, counter offers, refunds, and exports.

## Actors

| Actor | Responsibility |
|---|---|
| Admin / back office | Manage records, resolve exceptions |
| Finance | Reconcile, refund, export reports |
| Ops | Monitor orders, promos, subscriptions |
| Super admin | Full access and user management |

## Admin surfaces

| Surface | Route | Purpose |
|---|---|---|
| Dashboard | `/admin` | Entry point |
| Orders | `/admin/orders` | View, print, refund, POS entry |
| Promo Solo | `/admin/promo-solos` | Approve/reject MariiCAS, counter offer, view QR |
| Promo Solo (old) | `/admin/promo-solo-olds` | Legacy duplicate resource |
| Customers | `/admin/customers` | Customer + KYC documents |
| Users | `/admin/users` | Staff/admin accounts and roles |
| Products | `/admin/products` | Bike catalog |
| Accessories | `/admin/accessories` | Accessory catalog |
| Bills | `/admin/bills` | Subscription plans (edit path broken) |
| Master Options | `/admin/master-options` | Colours/options |
| Reports | `/admin/*-report` | Sales, promo, completed orders, subscriptions |
| Broadcast settings | not currently routed | Settings table exists; page class is commented out |

## Order operations

```mermaid
flowchart TD
  A[Order list] --> B[View order]
  B --> C{Action}
  C -->|Print| D[Gotenberg PDF from signed receipt]
  C -->|Refund| E[Payment tab refund action]
  C -->|Cancel| F[Status -1 + cancellation fields]
  E --> G[Refund request + wallet API]
```

Observed:

- Order list is read-only (view/print); edit is commented out.
- Payment status is derived from payments vs total.
- Refund is available per payment in the order view.
- Cancel fields exist on the order; the UI path is not obvious in the current resource.

## Promo operations

Observed actions:

| Action | Effect |
|---|---|
| Set Has Marii Cas | `has_marii_cas_rebate = 1` |
| Set Not Have Marii Cas | `has_marii_cas_rebate = -1` |
| View Marii Cas QR | Opens the private KYC document route |
| Approve Marii Cas | `marii_cas_approved = 1`; rebate amount set; approval WhatsApp |
| Reject Marii Cas | `marii_cas_approved = -1`; rebate 0; rejection WhatsApp |
| Send Counter Offer | `send_counter_offer = 1` |
| Delete | Soft delete |

Operational question: who is allowed to approve/reject, and what evidence is required?

## Customer and user management

- `CustomerResource` edits customer profile and KYC documents (public disk; private storage is planned).
- `UserResource` edits staff/admin accounts and roles.
- Admin panel access is not restricted in the current code: `canAccessPanel()` returns `true` for every authenticated user (open finding SEC-008).
- Customer panel remains available to authenticated customers.

## Bill management

- `BillResource` lists/creates bills locally.
- `EditBill` calls a missing `QBillService`; editing a bill currently fails.
- Bill fields: code, name, description, amount, frequency, interval, start delay, notify days, status, grandfathered flag.
- The subscription flow reads the first bill in the component; multi-bill selection needs validation.

## Reports

| Report | Source | What it answers |
|---|---|---|
| Daily Sales | `v_daily_sales_report` | Registrations, MariiCAS uploads/rejections, paid, finished |
| Bike Daily Sales | `order_bike_details` query | Bike sales for a date |
| Promotion Tracking | `v_promotion_tracking_report` | Registrations, sales, bike quantity, MyMesra/Setel mix |
| Completed Orders | `v_completed_order_report` | Customer, address, payment mode/reference |
| Subscription Report | `subscriptions` query | Subscription/user/bill status |

Observed:

- Reports have date filters and Excel exports.
- Views exclude cancelled/deleted orders according to their definitions.
- The completed-order view can duplicate rows when an order has multiple bike/payment lines.
- No reconciliation report or exception queue exists.

## Permissions

- Spatie Permission + Filament Shield.
- `super_admin` role has the observed permission set.
- `Gate::before` grants all abilities to `sysadmin` if that role is created.
- `POSPolicy` is empty; `PromoSoloPolicy` uses legacy `promo::solo::old` permission names. Verify with Shield.

## Exception and alternate flows

| Exception | Current behavior | Business impact |
|---|---|---|
| Bill edit | `QBillService` missing | Cannot update QBill-backed plans |
| Refund failure | Notification; payment unchanged | Manual retry |
| MariiCAS rejected | Rebate 0; customer notified | Customer may need counter offer |
| Report mismatch | Manual investigation | Finance close delay |
| Duplicate promo resource | Two “Solo” resources | Confusion over canonical screen |
| Broadcast page | Commented out | No UI to change providers/templates |
| No audit trail | Sensitive changes not logged | Weak accountability |

## KPIs

- Time to approve/reject MariiCAS.
- Exception queue age (payments, refunds, missing classes).
- Report accuracy vs provider settlement.
- Admin actions per day.
- Permission incidents.

## Pain points and risks

- Broken bill edit blocks plan maintenance.
- Duplicate promo resources create operational ambiguity.
- Reports are view-based and can drift from the operational schema.
- No audit trail for refunds, price changes, or status changes.
- Broadcast settings are not manageable from the current UI.
- Admin panel is only as safe as the policy/permission configuration.

## Open questions

- [ ] Who owns MariiCAS approval and refund approval?
- [ ] Which promo resource is canonical?
- [ ] Is QBill still the source of truth for bills?
- [ ] Which reports are used for month-end close?
- [ ] Should admin actions be audited, and for how long?

## Evidence

- `app/Filament/Resources/*`, `app/Filament/Pages/*`
- `app/Filament/Resources/OrderResource/Pages/ViewOrder.php`
- `app/Filament/Resources/BillResource/Pages/EditBill.php`
- `app/Exports/*`
- `docs/05-database/DB-001-schema-baseline.md`

## Handoff

- **Inputs used:** Filament resources/pages, exports, policies, reports.
- **Decisions:** describe the operational surface; mark policy/ownership for validation.
- **Next:** BIZ-007 for notifications, BIZ-008 for identity/access.
