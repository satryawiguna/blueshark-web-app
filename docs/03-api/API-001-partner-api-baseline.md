---
id: API-001
title: Partner API contract baseline
status: in-review
owner: architect
created: 2026-12-03
updated: 2026-12-03
related:
  - ARCH-001
  - ADR-003
  - SEC-001
notion_page_id: 42b0105c-d06a-8131-8fb4-e8786a00c9a2
notion_url: https://app.notion.com/p/42b0105cd06a81318fb4e8786a00c9a2
---

# Partner API contract baseline

## Summary

The partner API exposes a customer dashboard, a purchase list, the current user, and a public payment callback. It is unversioned, uses a consistent `{code, data, message}` envelope, and trusts a `phone_no` supplied by the caller once a Passport client token is valid.

## Conventions

- **Base path:** `/api`
- **Content type:** `application/json`
- **Success envelope:** `{ "code": 200, "data": ... }`
- **Error envelope:** `{ "code": 403, "message": "..." }`
- **Dates:** existing format `d M Y, H:i` for dashboard and `d M Y | H:i` for purchases; not ISO 8601.
- **Money:** decimal numbers from the database; formatted as strings in some fields (`payment_amount`).
- **Versioning:** none. A breaking change requires `/api/v2` and a deprecation window.

## Authentication

| Endpoint | Mechanism | Middleware | Notes |
|---|---|---|---|
| `POST /api/dashboard` | Passport client token | `api`, `client` (`CheckToken`) | Any valid client token can query any phone number |
| `POST /api/orders` | Passport client token | `api`, `client` (`CheckToken`) | Same trust model |
| `GET /api/user` | Sanctum user token | `api`, `auth:sanctum` | Returns the authenticated user |
| `POST /api/payment_callback/promo/{request_id}` | None | `api` | Public callback; no signature verification |

There is no rate limiting middleware on these routes.

## Endpoints

| Method | Path | Auth | Purpose |
|---|---|---|---|
| POST | `/api/dashboard` | Client token | Customer order summary |
| POST | `/api/orders` | Client token | Customer purchase list |
| GET | `/api/user` | Sanctum | Current authenticated user |
| POST | `/api/payment_callback/promo/{request_id}` | Public | BPG/QBayar payment result |

## `POST /api/dashboard`

### Request

```json
{
  "phone_no": "+60123456789"
}
```

Validation: `phone_no` required, string, max 254. On failure, returns `403` with the first validation message.

### Response 200

```json
{
  "code": 200,
  "data": {
    "orders": [
      {
        "order_no": "BERP-0001",
        "order_date": "28 Oct 24, 10:12",
        "status_id": "1",
        "status": "Completed",
        "payment_status": "Fully Paid",
        "payment_amount": "2,999.00",
        "bike": {
          "name": "SOLO 1C",
          "code": "SOLO1C",
          "price": "2999.00",
          "image": "https://example.test/storage/products/solo1c.png"
        }
      }
    ]
  }
}
```

Notes:

- `status` comes from the `Order::orderStatus` accessor: `Cancelled`, `Pending`, `Completed`, or `Unknown`.
- `payment_status` comes from `Order::paymentStatus`: `Fully Paid`, `Overpaid`, `Partially Paid`, or `Not Paid`.
- Returns all orders, newest first; no pagination.
- Returns an empty `orders` array when the phone is unknown.
- Only the first bike is returned per order.

## `POST /api/orders`

### Request

```json
{
  "phone_no": "+60123456789"
}
```

### Response 200

```json
{
  "code": 200,
  "data": {
    "purchases": [
      {
        "order_no": "BERP-0001",
        "order_date": "28 Oct 24 | 10:12",
        "product_details_id": "42",
        "product_name": "SOLO 1C",
        "product_code": "SOLO1C",
        "product_price": "2999.00",
        "product_total_w_tax": "2999.00",
        "product_quantity": "1",
        "product_image": "https://example.test/storage/products/solo1c.png"
      },
      {
        "order_no": "BERP-0001",
        "product_details_id": "7",
        "product_name": "Helmet",
        "product_code": "ACC-HELMET",
        "product_price": "199.00",
        "product_quantity": "1",
        "product_image": null
      }
    ]
  }
}
```

Notes:

- Bike records include `order_date` and `product_total_w_tax`; accessory records do not. This inconsistency is part of the current contract.
- Returns all matching orders; no pagination or limit.
- `product_details_id` is a string, not an integer.
- Images are generated with `asset('storage/...')`.

## `GET /api/user`

Returns the Laravel user object for the Sanctum-authenticated request:

```json
{
  "id": 1,
  "name": "Example User",
  "email": "user@example.test",
  "phone_no": "+60123456789",
  "email_verified_at": null,
  "created_at": "...",
  "updated_at": "..."
}
```

`password` and `remember_token` are hidden by the model.

## `POST /api/payment_callback/promo/{request_id}`

### Request

The callback expects a BPG/QBayar-shaped payload:

```json
{
  "data": {
    "status": 1,
    "payment_reference": "BPG-0001-20261203120000",
    "payment_mode": "FPX",
    "external_reference": "EXT-123",
    "payment_amount": 2999.00
  }
}
```

### Behavior

1. Validate the nested `data` payload (`status`, `payment_reference`, `payment_amount`; optional mode/external reference).
2. Start a database transaction and lock the `PaymentRequest` row (`lockForUpdate`).
3. If not found, already paid, or the reference does not match, return `200` and do nothing.
4. If the amount differs from the payment request by more than 0.01, return `422` and do nothing.
5. If `data.status == 1`:
   - Resolve `PaymentMode` by `code`; fall back to ID `1`.
   - Create a `Payment` with status `1`.
   - Update the `PaymentRequest` status, external reference, and mode.
   - Create a customer login access token.
   - Dispatch `PromoSoloBroadcastMessageJob` after commit.
6. If the status is not `1`, mark the request failed (`-1`).
7. Log only IDs/references, never the full payload.

### Gaps

- No provider signature/shared-secret verification.
- No unique constraint on `(payment_request_id, payment_reference)`; the dev database already contains three duplicate groups, so a unique index needs cleanup first.
- Empty `200` responses for not-found/reference-mismatch make failures indistinguishable from success to the caller.
- The route is under the `api` group but has no auth.

## Errors

| Status | Code | When |
|---|---|---|
| 403 | 403 | Validation failure (base controller default) |
| 401 | 401 | Missing/invalid Sanctum token on `/api/user` |
| 401 | 401 | Missing/invalid Passport client token on dashboard/orders |
| 422 | 422 | Invalid callback payload or amount mismatch |
| 200 | 200 | Callback accepted, including not-found/duplicate/reference-mismatch cases |

## Pagination, filtering, sorting

None implemented. `OrderController` contains commented-out `order_numbers` filtering. All orders for a phone are returned. This is a scaling and data-minimization risk.

## Rate limits

Applied on 2026-12-03: partner API 60 requests/minute, payment callback 120/minute, `notify/*` 120/minute. The middleware is asserted by `RateLimitTest`.

## Documentation

- Scramble is configured for paths starting with `api`.
- API docs are at `/docs/api`, middleware `web` + `RestrictedApiDocsAccess`.
- `RestrictedApiDocsAccess` checks `Gate::allows('viewApiDocs')`; no gate is defined in the repository, so non-local access returns `403`.
- Tags observed: `01. Dashboard`, `02. Order`, `03. Payment Callback`.

## Open questions

- [ ] Is the client token global or per partner?
- [ ] Is `phone_no` the intended customer identifier, or should the partner pass a customer token?
- [ ] Does the partner need pagination and date filters?
- [ ] What is the agreed error contract for callbacks?
- [ ] Should the callback return a signed acknowledgement?

## Handoff

- **Inputs used:** `routes/api.php`, `app/Http/Controllers/Api/*`, `app/Http/Controllers/Controller.php`, `bootstrap/app.php`, `config/scramble.php`.
- **Decisions:** preserve the current contract; document gaps rather than change it silently.
- **Open questions:** above.
- **Next agent:** planner for API hardening.
