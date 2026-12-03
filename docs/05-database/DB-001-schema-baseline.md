---
id: DB-001
title: Database schema baseline
status: in-review
owner: architect
created: 2026-12-03
updated: 2026-12-03
related:
  - ARCH-001
  - ADR-002
  - SEC-001
notion_page_id: 42b0105c-d06a-81f1-ad51-da8f290ea679
notion_url: https://app.notion.com/p/42b0105cd06a81f1ad51da8f290ea679
---

# Database schema baseline

## Summary

The system of record is **MariaDB 11.3.2**, database `berp`. The snapshot has **54 schema objects: 50 base tables and 4 views**, **532 columns**, and only **11 enforced foreign keys**. Data volume in the development snapshot is small (39 orders, 25 promo records, 8 subscriptions, 26 users), but the schema already shows production-shaped risk: missing referential integrity, limited indexes, money stored as `double` in one table, and reporting rules embedded in views.

## ERD (logical)

Only the 11 enforced foreign keys are drawn as strict relationships; the rest are logical joins enforced by application code.

```mermaid
erDiagram
  USERS ||--o| USER_EXTENSIONS : has
  USERS ||--o{ ORDERS : places
  USERS ||--o{ ENROLLMENTS : enrolls
  USERS ||--o{ ACCESS_TOKENS : receives

  PRODUCTS ||--o{ PRODUCT_IMAGES : has
  ACCESSORIES ||--o{ ACCESSORY_IMAGES : has
  PRODUCTS ||--o{ ACCESSORY_PRODUCT : bundles
  ACCESSORIES ||--o{ ACCESSORY_PRODUCT : bundles

  ORDERS ||--o{ ORDER_BIKE_DETAILS : contains
  ORDERS ||--o{ ORDER_ACCE... : contains
  ORDERS ||--o| ORDER_EXTENSIONS : extends
  ORDERS ||--o{ ORDER_DOCUMENTS : has

  ORDERS ||--o{ PAYMENT_REQUESTS : requests
  ORDERS ||--o{ PAYMENTS : receives
  PAYMENT_REQUESTS ||--o{ PAYMENTS : settles
  PAYMENT_MODES ||--o{ PAYMENTS : classifies

  ORDERS ||--o| PROMO_SOLO : promoted
  USERS ||--o{ PROMO_SOLO : registers

  BILLS ||--o{ SUBSCRIPTIONS : bills
  ENROLLMENTS ||--o{ SUBSCRIPTIONS : activates
  SUBSCRIPTIONS ||--o{ SUBSCRIPTION_PAYMENT_REQUESTS : requests
  SUBSCRIPTION_PAYMENT_REQUESTS ||--o{ SUBSCRIPTION_RECEIPTS : receipts
```

The literal table name is `order_accecories_details` (legacy typo). Keep it unless a dedicated rename is approved.

## Table catalog

### Identity, access, and sessions (18)

| Table | Purpose | Key notes |
|---|---|---|
| `users` | Customers, staff, admins | `ids_id`, `phone_no`, `is_active`; password nullable |
| `user_extensions` | KYC profile | NRIC, driving licence, NRIC images, selfie, MariiCAS QR |
| `roles`, `permissions`, `model_has_roles`, `model_has_permissions`, `role_has_permissions` | Spatie Permission | One `super_admin` role with 118 permissions |
| `access_tokens` | Magic login tokens | `token`, JSON `data`, `expired_at` |
| `personal_access_tokens` | Sanctum | API user tokens |
| `oauth_access_tokens`, `oauth_auth_codes`, `oauth_clients`, `oauth_device_codes`, `oauth_refresh_tokens` | Passport | Client tokens and OAuth |
| `passport_credentials` | Cached client credentials | `access_token`, `expires_at` |
| `qr_login_sessions` | IDS QR login | 380 rows in snapshot |
| `password_reset_tokens`, `sessions` | Laravel auth/session | Database session driver |

### Catalog (8)

| Table | Purpose | Key notes |
|---|---|---|
| `products` | Bikes | `code` unique, `price`, `stock`, `colour_ids` |
| `product_images` | Product images | FK to products |
| `accessories` | Accessories | `code` unique, `price`, `stock` |
| `accessory_images` | Accessory images | FK to accessories |
| `accessory_product` | Product/accessory bundle | FKs to both |
| `master_options` | Generic option values | Used for colours; no type column |
| `countries` | Phone country codes | `country_code`, `phone_code` |
| `payment_modes` | Payment channels | `code` unique, minimum amount, active flag |

### Orders (5)

| Table | Purpose | Key notes |
|---|---|---|
| `orders` | Order header | `order_number` unique, customer/PII snapshot, MariiCAS rebate, discount/surcharge, tax, totals, status, cancellation, soft deletes |
| `order_bike_details` | Bike line | `order_id` FK, code, colour, quantity, price, tax, VIN/plate, road tax/insurance |
| `order_accecories_details` | Accessory line | `order_id` FK, optional bike line, code unique, quantity, price, tax |
| `order_extensions` | MariiCAS + delivery | One row per order; MariiCAS QR fields and delivery address |
| `order_documents` | Order documents | `document_type`, `document_path` |

### Payments (5)

| Table | Purpose | Key notes |
|---|---|---|
| `payment_requests` | Payment intent | customer/order, type, mode, reference, amount, status |
| `payments` | Payment record | request/order, mode, references, amount, status, refund fields |
| `deposits` | Deposits | request/order, applied payment, return/withdrawal fields |
| `withdrawals` | Withdrawals | user/customer, bank, amount, status |
| `refund_requests` | Refunds | `model_ids` varchar, order/customer, amounts, provider refund refs |

### Promotion (1)

| Table | Purpose | Key notes |
|---|---|---|
| `promo_solo` | SOLO1 registration | customer, channel, MariiCAS flags, agreement/counter-offer, colour, delivery, `total_payable double`, status, soft deletes |

### Subscriptions (5)

| Table | Purpose | Key notes |
|---|---|---|
| `bills` | Subscription plan | `code` unique, amount, frequency, interval, start delay, notify days, soft deletes |
| `enrollments` | E-mandate enrollment | user, ID type/number, bank, status, e-mandate refs, soft deletes |
| `subscriptions` | Subscription | code, user/enrollment/bill, bill snapshot, start/expiry, status, `otp_hash`/`otp_expires_at`/`otp_attempts`, cycle |
| `subscription_payment_requests` | Recurring debit intent | subscription/user, amount, status, cycle, FPX refs/response |
| `subscription_receipts` | Subscription receipt | bill snapshot, payment request, payment reference, receipt number |

### Operations (8)

`jobs`, `failed_jobs`, `job_batches`, `cache`, `cache_locks`, `migrations`, `broadcast_settings`, `ids_package_settings`.

`broadcast_settings.configuration` is a `longtext`; treat it as secret material.

## Views

| View | Grain | What it does | Risk |
|---|---|---|---|
| `v_daily_sales_report` | One row per order date | Registrations, uploaded/rejected MariiCAS, paid, finished | Joins orders → promo → payments; counts can multiply if multiple payments |
| `v_promotion_tracking_report` | One row per promo date | Registrations, total sales, bike quantity, MyMesra/Setel counts | Joins orders → bike details; multiple bikes multiply sums |
| `v_completed_order_report` | One row per order+bike+payment | Customer, email, colour, address, payment mode/reference | Inner joins; duplicate rows per bike/payment |
| `v_order_with_payment` | One row per order | Paid amount and payment status (`Not Paid`…`Over Paid`) | Left join payments with status filter; group by order |

All views are created in migrations with `DROP VIEW IF EXISTS` + `CREATE VIEW`. They are MariaDB-specific.

## Foreign keys and indexes

**Enforced FKs (11):**

- `accessory_images.accessory_id` → `accessories.id`
- `accessory_product.accessory_id/product_id` → `accessories.id`/`products.id`
- `order_accecories_details.order_id` → `orders.id`
- `order_bike_details.order_id` → `orders.id`
- `product_images.product_id` → `products.id`
- `user_extensions.user_id` → `users.id`
- Spatie pivot FKs (`model_has_*`, `role_has_permissions`)

**Missing FKs on core relations:** `orders.customer_id`, `orders.salesperson_id`, `payments.order_id`, `payments.payment_request_id`, `promo_solo.order_id`, `promo_solo.customer_id`, `enrollments.user_id`, `subscriptions.user_id/enrollment_id/bill_id`, `subscription_payment_requests.subscribe_id`, `subscription_receipts.subscription_payment_request_id`, `refund_requests.order_id/customer_id`.

**Indexes observed:**

- Unique: `orders.order_number`, `products.code`, `accessories.code`, `payment_modes.code`, `bills.code`.
- Non-unique: `orders.customer_id`, `orders.salesperson_id`, `payments.order_id`, `payments.payment_request_id`, `promo_solo.customer_id`.
- Missing: `payments.status`, `orders.status`, `promo_solo.status`, `subscriptions.status`, `enrollments.status`, `subscription_payment_requests.status`, date columns used by reports.

## Data quality and schema drift

| Issue | Evidence | Impact |
|---|---|---|
| Money as `double` | `promo_solo.total_payable` | Rounding errors |
| Timestamp stored as varchar | `payments.refunded_at` | Sorting/filtering unreliable |
| Column referenced but absent | `SubscriptionReceipt::where('merchant_id')`, `$sub->merchant_id` in `NotifyController` | Runtime SQL error on `upg` |
| Model fillable drift | `SubscriptionPaymentRequest` lists `failure_reason`, `is_resolve`, `support_notes`, `manual_payment_link`, `manual_link_created_by` not in schema | Confusing mass assignment; dead fields |
| Legacy typo | `order_accecories_details` | Permanent naming debt |
| Generic options | `master_options` has no type/group column | Ambiguous lookups |
| `colour_ids` semantics | `promo_solo.colour_ids` is varchar and holds one ID, despite the plural name | Misleading |
| No FKs | Only 11 for 50 tables | Orphans and inconsistent reports |
| No audit table | No created_by/updated_by on sensitive records | Weak accountability |

## Migration and backfill guidance

1. **Additive only.** Never edit an applied migration.
2. **One concern per migration.** Separate index/FK additions from data backfills.
3. **Views:** `DROP VIEW IF EXISTS` then `CREATE VIEW`; test on MariaDB.
4. **Backfills:** chunk by primary key, restartable, idempotent, with a verification query.
5. **FK rollout:** clean orphans first, then add the constraint in a low-traffic window; MariaDB does not support `NOT VALID`.
6. **Rollback:** every migration has `down()`; view rollbacks restore the previous definition or drop the view.
7. **Test on MariaDB**, not SQLite; the reporting views and raw SQL are MariaDB-specific.
8. **Do not rename legacy columns** without a dual-read/dual-write window.

## Open questions

- [ ] Which tables are expected to grow beyond 1M rows first?
- [ ] Is `promo_solo.total_payable` allowed to change to `decimal(10,2)`?
- [ ] Are there production orphan rows blocking FK additions?
- [ ] Should `broadcast_settings.configuration` be encrypted?
- [ ] Is `qr_login_sessions` still used by the current IDS flow?

## Handoff

- **Inputs used:** live `information_schema`, 72 migration files, models, views, controllers.
- **Decisions:** document the schema as-is; propose additive fixes only.
- **Open questions:** above.
- **Next agent:** planner for a DB hardening slice.
