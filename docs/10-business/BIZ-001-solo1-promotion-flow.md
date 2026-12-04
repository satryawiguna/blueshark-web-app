---
id: BIZ-001
title: SOLO1 promotion business flow
status: in-review
owner: planner
created: 2026-12-03
updated: 2026-12-04
related:
  - BIZ-000
  - PRD-001
  - UX-001
  - SEC-001
notion_page_id: 42b0105c-d06a-81c7-a510-c42364a35db2
notion_url: https://app.notion.com/p/42b0105cd06a81c7a510c42364a35db2
---

# SOLO1 promotion business flow

## Summary

The SOLO1 flow takes a prospect from a public landing page through registration, MariiCAS eligibility, offer acceptance, payment, KYC/delivery submission, and receipt/WhatsApp follow-up. It is the most complex customer journey in BERP because it combines identity, rebate eligibility, payment, document upload, and admin approval.

## Trigger and entry points

- Customer visits `/lp/solo1`, usually from **MyMesra website** or **Setel app**.
- The page supports direct registration and magic-token login (`?token=...`).
- Channel source is captured at registration and used in reporting.

## Actors

| Actor | Responsibility |
|---|---|
| Prospect / promo customer | Register, prove eligibility, accept offer, pay, submit KYC/delivery |
| Sales/admin | Review MariiCAS evidence, approve/reject, send counter offer |
| MariiCAS | Provide QR application data |
| BPG/QBayar | Collect payment, send callback |
| YCloud/SMS | Send status/payment notifications |
| IDS | Identity sync/login |

## Preconditions

- `Promo Solo Bike` product exists (`Product::PROMO_SOLO_BIKE`).
- Payment modes are seeded/active.
- BPG/QBayar credentials and callback URL are configured.
- MariiCAS website is reachable for QR verification.

## Main flow

```mermaid
flowchart TD
  A[Landing page] --> B{Has magic token?}
  B -->|Yes| C[Validate token and log in]
  B -->|No| D[Register or log in]
  C --> E[Promo state]
  D --> E
  E --> F[Capture NRIC + channel source]
  F --> G{Has MariiCAS?}
  G -->|Yes| H[Scan QR URL or upload QR PDF]
  H --> I[System reads QR, checks marii.my, expiry]
  I --> J[Create order + store QR data]
  G -->|No| K[Counter offer path]
  K --> L[Admin sends counter offer]
  L --> M{Customer accepts?}
  M -->|Yes| N[Create/update counter-offer order]
  M -->|No| O[No purchase]
  J --> P[Accept terms]
  N --> P
  P --> Q[Choose payment mode]
  Q --> R[BPG hosted payment]
  R --> S{Callback status}
  S -->|Success| T[Record payment + magic token + WhatsApp]
  S -->|Fail| U[Payment failed / retry]
  T --> V[Upload NRIC images, selfie, colour, delivery]
  V --> W[Order completed + pre-booking WhatsApp]
  W --> X[Signed receipt]
```

### Step 1 — Register or log in

- Fields observed: name, phone, NRIC, optional email, password, channel source.
- If the phone already belongs to a user, the existing user is reused.
- A new user gets a `user_extensions` row for NRIC and a `promo_solo` row.
- IDS identity sync is attempted after user creation (`syncIdsId`).
- NRIC must be unique across `user_extensions`.
- The password field is required by validation, but the current code does not persist it when creating the user.

### Step 2 — Capture channel source

- Allowed values: `MyMesra website`, `Setel app`.
- Stored on `promo_solo.channel_source`.
- Used by the promotion tracking report.

### Step 3 — Determine MariiCAS eligibility

Two customer paths:

1. **Has MariiCAS** — scan the QR URL or upload the MariiCAS PDF.
2. **Does not have MariiCAS** — admin may send a counter offer; customer may accept.

### Step 4 — MariiCAS verification

- PDF is validated (max 5 MB, PDF only).
- The PDF is converted to an image; the QR is decoded.
- The decoded URL must contain `https://insentif.marii.my`.
- A RoachPHP spider fetches the application page and extracts customer name, expiry date, status, and code.
- Expired QR is rejected.
- QR data is stored on `user_extensions`:
  - `mariicas_qr_url`, `mariicas_qr_name`, `mariicas_qr_code`, `mariicas_qr_status`, `mariicas_qr_expiry_date`.
- The promo is marked `has_upload_marii_cas = 1`, `has_marii_cas_rebate = 1`, `marii_cas_approved = 0`.
- An order is created and linked to the promo.

### Step 5 — Accept terms or counter offer

- Standard path: customer accepts terms; order is created/updated with the standard amount (default `278.00`).
- Counter-offer path: admin sends counter offer (`send_counter_offer = 1`); customer accepts; amount defaults to `2999.00`.
- `customer_agreement` or `accept_counter_offer` is set to `1`.
- Order totals are updated with tax.

### Step 6 — Pay

- Customer chooses a payment mode (`fpx`, `duitnow`, `revenue_monster`).
- A `payment_requests` row is created with a unique payment reference.
- BPG/QBayar returns a hosted payment URL; the customer is redirected.
- On success, the callback creates a `payments` row, updates the request, creates a magic login token, and dispatches the payment-success WhatsApp.

### Step 7 — Submit KYC and delivery

- Customer uploads front NRIC, back NRIC, selfie, selects colour, and enters delivery address/state/postcode.
- Files are stored on the public disk (`front-nric-images`, `back-nric-images`, `selfie-capture-images`); moving them to private storage is planned (`SEC-001` SEC-004, `PRD-002`).
- `promo_solo.status` becomes `1`; order status becomes `1`.
- `order_extensions` stores delivery and MariiCAS metadata.
- A pre-booking-completed WhatsApp is dispatched.

### Step 8 — Receipt

- The receipt is available via a public link (`/order-receipt/{id}`) shared by WhatsApp/Filament print; access is not yet signed or authenticated.
- The receipt shows order, customer, delivery, items, booking/security deposit, and totals.

## Decision table

| Condition | Outcome |
|---|---|
| Valid MariiCAS QR + not expired | QR stored, order created, admin approval pending |
| Invalid/non-MariiCAS URL | Rejected before fetch |
| Expired QR | Rejected |
| No MariiCAS + counter offer | Customer may accept counter offer or not purchase |
| Admin approves MariiCAS | `marii_cas_approved = 1`, rebate amount set (default 278), approval WhatsApp |
| Admin rejects MariiCAS | `marii_cas_approved = -1`, rebate amount 0, rejection WhatsApp |
| Payment success | Payment recorded, request paid, magic token created, success WhatsApp |
| Payment failure | Request remains/failed; customer retries |
| Duplicate NRIC | Registration rejected |

## Data created/updated

| Data | Table | Notes |
|---|---|---|
| User | `users` | Phone-based identity; password not persisted in current promo flow |
| KYC profile | `user_extensions` | NRIC, images, MariiCAS data |
| Promo participation | `promo_solo` | Channel, flags, offer, delivery |
| Order | `orders` | Customer snapshot, totals, status |
| Bike line | `order_bike_details` | Product/colour/price |
| Order extension | `order_extensions` | Delivery + MariiCAS metadata |
| Payment intent | `payment_requests` | Reference, amount, status |
| Payment | `payments` | Provider reference, amount |
| Magic token | `access_tokens` | Customer login |
| Notification log | external/YCloud | Template + phone |

## Business rules (observed / inferred)

- **Observed:** NRIC must be unique.
- **Observed:** MariiCAS QR must be from `insentif.marii.my` and not expired.
- **Observed:** Admin approval sets rebate to `PROMO_PAYABLE_AMOUNT` (default 278); rejection sets 0.
- **Observed:** Counter-offer amount defaults to 2999.
- **Observed:** Payment reference is `BPG_PREFIX-<timestamp><random>`.
- **Observed:** Order number is `BERP-<sequence>`.
- **Inferred:** A customer should not be able to pay twice for the same promo; the callback has a status check but no unique payment constraint.
- **Inferred:** KYC/delivery completion is required before the order is considered complete.
- **Unknown:** Whether the standard and counter-offer amounts are still commercially active.

## Exception and alternate flows

| Exception | Current behavior | Business impact |
|---|---|---|
| Invalid/expired MariiCAS QR | Alert; flow stops | Customer cannot proceed with rebate |
| MariiCAS site unavailable | Spider failure; no clear retry | Customer blocked |
| PDF conversion failure | Exception; likely 500 | Customer blocked; no audit |
| BPG timeout | Payment request may remain pending | Manual reconciliation |
| Duplicate callback | Status check; no unique constraint | Potential duplicate payment |
| Admin rejects MariiCAS | Order rebate set 0; customer notified | Customer may need counter offer |
| Customer abandons KYC | Order stays pending | Fulfilment delay |
| Magic token expired | Redirect to login | Customer cannot resume |

## KPIs

- Landing → registration conversion.
- Registration → MariiCAS upload.
- MariiCAS upload → admin decision time.
- Approval → payment conversion.
- Payment → KYC completion.
- Channel mix (MyMesra vs Setel).
- Drop-off by step.
- Support contacts per 100 applications.

## Pain points and risks

- Long single-page experience with unclear status.
- Manual MariiCAS approval creates a queue.
- KYC images were historically on the public disk; new uploads are private.
- Payment callback lacks provider signature verification.
- Magic tokens are delivered in WhatsApp links; token lifetime/one-time use needs review.
- Counter-offer and rebate rules are environment-driven, not documented in the UI.

## Open questions

- [ ] What are the approved standard and counter-offer prices today?
- [ ] Who approves MariiCAS, and what is the SLA?
- [ ] Is the counter offer automatically available or only after rejection?
- [ ] What is the consent/retention policy for NRIC, selfie, and MariiCAS documents?
- [ ] Should the customer see a status timeline after payment?

## Evidence

- `app/Livewire/LandingPage/Solo1.php`
- `app/Filament/Resources/PromoSoloResource.php`
- `app/Models/PromoSolo.php`
- `app/Http/Controllers/Api/PaymentCallback.php`
- `database/migrations/*promo_solo*`
- `docs/01-prd/PRD-001-berp-product-baseline.md`

## Handoff

- **Inputs used:** SOLO1 Livewire, promo admin actions, payment callback, schema, notifications.
- **Decisions:** describe the observed flow; mark commercial rules for validation.
- **Next:** BIZ-004 for payment/reconciliation, BIZ-006 for admin operations, BIZ-007 for notifications.
