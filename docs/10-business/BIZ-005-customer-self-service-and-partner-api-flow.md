---
id: BIZ-005
title: Customer self-service and partner API flow
status: in-review
owner: planner
created: 2026-12-03
updated: 2026-12-04
related:
  - BIZ-000
  - API-001
  - PRD-001
notion_page_id: 42b0105c-d06a-8173-ba87-cccd49a347a0
notion_url: https://app.notion.com/p/42b0105cd06a8173ba87cccd49a347a0
---

# Customer self-service and partner API flow

## Summary

Customers reach their own order history through a magic login token and the Filament customer panel. Partners reach a small read API by presenting a client token and a customer phone number. Both flows expose order data, so ownership and trust boundaries matter more than the UI.

## Actors

| Actor | Responsibility |
|---|---|
| Customer | Log in, view own orders, print receipt |
| Partner | Look up dashboard/purchases by phone |
| Admin | Support customer access and exceptions |
| IDS | Identity source |
| BPG/QBayar | Payment source for order status |

## Customer self-service flow

```mermaid
flowchart TD
  A[Payment/notification] --> B[Magic token link]
  B --> C[Validate access token]
  C -->|Valid| D[Log in]
  C -->|Invalid/expired| E[Login page]
  D --> F[/customer]
  F --> G[My Orders]
  G --> H[View order]
  H --> I[Print signed receipt]
```

### Magic login

- `access_tokens` stores `token`, JSON `data`, `expired_at`.
- Token type observed: `user_login`.
- Tokens are delivered in WhatsApp button parameters and receipt links.
- Validity default: 7 days.
- `Solo1::checkAccessToken` and `AccessTokenController` validate and log the user in.
- Invalid/expired tokens redirect to the login page.
- Tokens are bearer credentials; they should be treated as sensitive.

### Customer portal

- `/customer` is a Filament panel.
- `CustomerOrderResource` scopes the query to `customer_id = auth()->id()`.
- Customers can view their orders and print a receipt.
- The panel currently exposes order history; it does **not** expose subscription next-debit, pause/cancel, or full payment history beyond the order view.
- `User::canAccessPanel()` returns `true` for every authenticated user, so both the admin and the customer panel accept any logged-in user (open finding SEC-008).

### Receipt

- The receipt URL is signed (7-day lifetime).
- Unsigned requests are rejected.
- The receipt includes order, customer, delivery, items, and totals.

## Partner API flow

```mermaid
sequenceDiagram
  participant Partner
  participant API as BERP API
  participant DB as MariaDB
  Partner->>API: POST /api/orders {phone_no}
  API->>API: Validate client token
  API->>DB: Find user by phone
  API->>DB: Load orders + items
  API-->>Partner: {code, data.purchases}
```

### Endpoints

| Method | Path | Auth | Business purpose |
|---|---|---|---|
| POST | `/api/dashboard` | Passport client token (`client`) | Summary of a customer's orders |
| POST | `/api/orders` | Passport client token (`client`) | Purchase list for a customer |
| GET | `/api/user` | Sanctum | Current authenticated user |
| POST | `/api/payment_callback/promo/{request_id}` | Public | Provider payment callback |

### Business rules and gaps

- **Observed:** The customer is identified by `phone_no` in the request body.
- **Observed:** Response envelope is `{code, data}` / `{code, message}`.
- **Observed:** Dashboard returns order status, payment status, amount, and first bike.
- **Observed:** Orders endpoint returns bike and accessory purchase lines.
- **Observed:** No pagination, date filter, or rate-limit bypass.
- **Observed:** Partner API is unversioned.
- **Inferred:** The client token is issued to a trusted partner; the partner is expected to send only its own customer's phone number.
- **Unknown:** Whether the token is per-partner or global.
- **Unknown:** What entitlement model prevents one partner from querying another partner's customer.

## Data exposed

| Data | Customer portal | Partner API |
|---|---|---|
| Order number | Yes | Yes |
| Order date | Yes | Yes |
| Customer name/phone | Yes | Name not in purchases; phone is the query key |
| Bike/accessory details | Yes | Yes |
| Payment status/amount | Yes | Dashboard yes; purchases partial |
| Delivery address | Yes (order view) | No |
| NRIC/KYC | No | No |
| Subscription lifecycle | No | No |

## KPIs

- Magic-link login success rate.
- Customer portal monthly active customers.
- Receipt views/prints.
- Partner API request volume, error rate, latency.
- Partner data-access exceptions.

## Pain points and risks

- Phone number is both identifier and lookup key; phone changes can break lookup.
- Magic tokens are long-lived and delivered through messaging; one-time use/rotation should be reviewed.
- Customer portal does not show subscription status or next debit.
- Partner API has no pagination or versioning.
- Partner trust model is undefined; a leaked token could expose many customers.
- Customer data is returned even when the phone belongs to a different customer, if the caller is trusted.

## Open questions

- [ ] Is the partner client token per partner or shared?
- [ ] Should the partner pass a signed customer identifier instead of a phone number?
- [ ] Does the customer portal need subscription self-service?
- [ ] What is the magic-token lifetime and one-time-use policy?
- [ ] Should receipts be downloadable only while logged in, or also via signed links?

## Evidence

- `app/Http/Controllers/AccessTokenController.php`
- `app/Livewire/LandingPage/Solo1.php` (`checkAccessToken`)
- `app/Models/AccessToken.php`
- `app/Filament/Customer/Resources/CustomerOrderResource.php`
- `app/Http/Controllers/Api/DashboardController.php`, `OrderController.php`
- `routes/api.php`
- `docs/03-api/API-001-partner-api-baseline.md`

## Handoff

- **Inputs used:** magic token flow, customer panel, partner API, receipt route.
- **Decisions:** describe observed access; mark partner entitlement for validation.
- **Next:** BIZ-008 for identity/access, BIZ-006 for admin support.
