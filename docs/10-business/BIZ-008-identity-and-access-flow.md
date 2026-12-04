---
id: BIZ-008
title: Identity and access flow
status: in-review
owner: planner
created: 2026-12-03
updated: 2026-12-04
related:
  - BIZ-005
  - SEC-001
  - PRD-001
notion_page_id: 42b0105c-d06a-81a5-8c6a-eceb9fa566b7
notion_url: https://app.notion.com/p/42b0105cd06a81a58c6aeceb9fa566b7
---

# Identity and access flow

## Summary

BERP has four access paths: IDS identity/login, magic login tokens, Filament panel authentication, and partner API tokens. The business needs customers to reach their own orders, staff to reach operations, and partners to reach a narrow read API — without crossing boundaries.

## Actors and access paths

| Actor | Path | Credential |
|---|---|---|
| Customer | Landing/login, customer panel | IDS session or magic token |
| Salesperson/admin | Admin panel | Filament session + role/permission |
| Partner | Partner API | Passport client token |
| Provider | Payment/identity callback | Public callback (no user session) |
| Developer | Local only | `dev-login` route |

## Customer identity

```mermaid
flowchart TD
  A[Customer] --> B{Entry}
  B -->|IDS login| C[IDS OAuth/session]
  B -->|Magic token| D[access_tokens]
  C --> E[User]
  D --> E
  E --> F[Customer panel]
  F --> G[Own orders]
```

Observed:

- IDS package routes provide `/login`, QR login, and related views.
- `syncIdsId` links the local user to IDS after registration.
- Magic token type: `user_login`.
- Token default lifetime: 7 days.
- Token is used in WhatsApp links and `/` with `?token=...`.
- Invalid/expired tokens redirect to login.
- Customer panel requires authentication; order queries are scoped to the authenticated user.

## Staff/admin access

Observed:

- Filament `admin` panel uses `Authenticate`.
- `User::canAccessPanel()` returns `true` for every authenticated user, so both the admin and customer panels accept any logged-in user (open finding SEC-008).
- Spatie Permission + Filament Shield provide resource/page permissions.
- `Gate::before` grants all abilities to `sysadmin` if that role exists.
- `POSPolicy` is empty; `PromoSoloPolicy` uses legacy `promo::solo::old` permission names.

## Partner access

Observed:

- `POST /api/dashboard` and `POST /api/orders` use Passport `CheckToken` via the `client` middleware.
- `GET /api/user` uses Sanctum.
- The partner identifies a customer by `phone_no`.
- The token is not bound to a customer/partner entitlement in the code.
- Rate limits: none. The partner API and public callbacks have no `throttle` middleware (open finding SEC-020).

## Provider callbacks

- Payment callbacks are public under `/api/payment_callback/*` and `notify/*`.
- No provider signature/shared-secret verification is implemented for the promo callback.
- `notify/*` is excluded from CSRF by design.
- Callback endpoints have no rate limit and no provider signature verification.

## Access matrix (intended)

| Resource | Guest | Customer | Partner | Staff | Super admin |
|---|---|---|---|---|---|
| Landing / subscribe | Read | Read | — | — | — |
| POS | No | No | No | Create (with permission) | Create |
| Own orders | No | Read | No | Read | Read |
| Other customers' orders | No | No | No | Read | Read |
| KYC documents | No | Own only | No | Read | Read |
| Admin reports | No | No | No | Read | Read |
| Partner dashboard/orders | No | No | Read (entitled) | No | No |
| Payment callback | Provider only | No | No | No | No |

## Status and expiry

| Credential | Lifetime / status | Notes |
|---|---|---|
| IDS session | Managed by IDS | External |
| Magic token | 7 days default | Bearer credential in URL/message |
| Passport client token | Provider-configured | Used by partner |
| Sanctum token | Provider-configured | Used by `/api/user` |
| OTP | No expiry, no attempt limit (SEC-005) | Current code |
| Filament session | Laravel session | Database session driver |

## Business rules (observed / inferred)

- **Observed:** Customers can only see their own orders in the portal.
- **Observed:** Both panels accept any authenticated user (SEC-008).
- **Observed:** `dev-login` is limited to `APP_ENV=local`.
- **Observed:** Partner API and callbacks have no rate limit (SEC-020).
- **Inferred:** A partner token should be scoped to a partner and its entitled customers.
- **Inferred:** Magic tokens should be one-time or short-lived for sensitive actions.
- **Unknown:** MFA for staff/admin.
- **Unknown:** Session timeout/remember-me policy.

## Exception and alternate flows

| Exception | Current behavior | Business impact |
|---|---|---|
| Invalid magic token | Redirect to login | Customer cannot resume |
| Expired magic token | Redirect to login | Support contact |
| IDS unavailable | Login blocked | Customer/staff access blocked |
| Missing role | Admin panel denied | Staff cannot work |
| Leaked partner token | Can query arbitrary phone numbers | Cross-customer data exposure |
| Leaked magic token | Account access until expiry | Account takeover |
| `dev-login` in production | Guarded by `APP_ENV=local` | Mitigated |

## KPIs

- Login success rate by method.
- Magic-link expiry/support rate.
- Partner API auth failures.
- Permission-denied rate by role.
- Security incidents involving credentials.

## Pain points and risks

- Magic tokens are long-lived bearer credentials delivered by messaging.
- Partner token is not bound to a customer/partner entitlement.
- Admin access depends on role naming (`super_admin`/`sysadmin`) and Shield permissions.
- No MFA observed.
- Legacy policy permission names may not match current resources.

## Open questions

- [ ] Is MFA required for staff/admin?
- [ ] What is the approved magic-token lifetime and one-time-use policy?
- [ ] Is the partner token per partner? What entitlement model applies?
- [ ] Are `super_admin` and `sysadmin` both intentional roles?
- [ ] What is the session timeout policy?

## Evidence

- `app/Models/User.php`, `AccessToken.php`
- `app/Http/Controllers/AccessTokenController.php`
- `app/Providers/AuthServiceProvider.php`, `Filament/*PanelProvider.php`
- `bootstrap/app.php`
- `routes/web.php`, `routes/api.php`
- `docs/07-security/SEC-001-threat-model.md`

## Handoff

- **Inputs used:** user/access-token models, IDS flow, Filament panels, policies, API middleware.
- **Decisions:** describe observed access; mark entitlement/MFA for validation.
- **Next:** SEC-001 for controls, API-001 for partner contract.
