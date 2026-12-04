---
id: PLAN-005
title: Partner entitlement implementation plan
status: in-review
owner: architect
created: 2026-12-04
updated: 2026-12-04
related:
  - PRD-002
  - CR-010
  - API-001
  - SEC-001
notion_page_id: 42b0105c-d06a-81d8-b637-d4e3992ac74b
notion_url: https://app.notion.com/p/42b0105cd06a81d8b637d4e3992ac74b
---

# Partner entitlement implementation plan (CR-010)

## Summary

Bind partner API access to a partner and a verified customer entitlement. The current API accepts any `phone_no` with a valid client token, which allows cross-customer access if a token is shared or leaked.

## Current state

- `POST /api/dashboard` and `POST /api/orders` use Passport `CheckToken` (`client` middleware).
- The request identifies a customer by `phone_no`.
- The token is not bound to a partner or a customer list.
- Rate limits: none today (no `throttle` middleware).
- API is unversioned.

## Target design

### Data model (proposed)

| Table | Purpose |
|---|---|
| `partners` | Partner identity: name, code, status, contact |
| `partner_clients` | Maps a Passport client ID to a partner |
| `partner_customers` | Entitlement: partner, customer/phone, status, valid_from, valid_to, consent_ref |

Optional: `partner_access_logs` (or use CR-012 audit) for access history.

### Request flow

1. Authenticate the Passport client token.
2. Resolve `partner` from `partner_clients` by client ID.
3. Look up the customer by `phone_no` (or a future customer token).
4. Check an active entitlement for `partner + customer`; reject if missing/expired.
5. Return the same envelope; log partner/customer/endpoint/result.
6. Do not reveal whether a customer exists when the partner is not entitled (return a generic 404/403).

### API versioning

- Add `/api/v2/dashboard` and `/api/v2/orders` with entitlement required.
- Deprecate `/api` with a sunset date; keep it only for explicitly allowlisted partners.
- Document the change in `API-001` and the partner contract.

## Migration and onboarding

1. Create partner records and map existing client IDs.
2. Backfill entitlements from known partner/customer relationships.
3. Run v2 in parallel; compare responses.
4. Migrate partners; then sunset v1.

If entitlement data is unavailable, v1 stays restricted to a single trusted partner until backfill is complete.

## Application changes

| Area | Change |
|---|---|
| API middleware | Resolve partner + entitlement |
| Dashboard/Order controllers | Scope by entitled customer |
| Partner admin | Read-only/CRUD for partners/entitlements |
| Audit | Log access (CR-012) |
| Docs/Scramble | v2 contract, deprecation notes |

## Security

- Per-partner token/credential; rotation and revocation supported.
- Least privilege: partner sees only entitled customers.
- Generic error responses to avoid customer enumeration.
- Rate limits per partner.
- Audit access and entitlement changes.
- No PII in logs beyond a reference.

## Tests

- Entitled partner can read entitled customer.
- Unentitled partner cannot read the customer.
- Expired/revoked entitlement is rejected.
- Revoked token is rejected.
- Customer enumeration is not possible via error differences.
- Rate limits apply per partner.
- v1 deprecation path works.

## Rollout and rollback

1. Deploy schema + admin (no API change).
2. Backfill partners/entitlements.
3. Enable v2 for pilot partner.
4. Migrate partners; sunset v1.
5. Rollback: disable v2; v1 remains for allowlisted partner.

## Tasks

| ID | Task | Acceptance |
|---|---|---|
| T-01 | Schema + models | Tables/indexes exist |
| T-02 | Entitlement middleware | Partner resolution + check |
| T-03 | v2 endpoints | Same contract + entitlement |
| T-04 | Partner admin | Manage partners/entitlements |
| T-05 | Audit + rate limit | Access logged/limited |
| T-06 | Docs/contract | v2 + deprecation |
| T-07 | Tests | IDOR/entitlement tests |

## Acceptance criteria

- [ ] Partner cannot query an unentitled customer.
- [ ] Token rotation/revocation is supported.
- [ ] Access and entitlement changes are audited.
- [ ] v2 contract and deprecation are documented.
- [ ] Rate limits remain per partner.
- [ ] Tests cover IDOR and enumeration.

## Risks

| Risk | Mitigation |
|---|---|
| Entitlement data missing | Pilot one partner; backfill first |
| Partner integration break | v2 parallel run + sunset window |
| Customer enumeration | Generic errors |
| Token leakage | Rotation/revocation + audit |

## Open questions

- [ ] Is the customer identifier phone or a partner-issued ID?
- [ ] Who owns entitlement data and consent?
- [ ] What is the v1 sunset date?
- [ ] Do partners need a self-service portal?

## Handoff

- **Inputs:** PRD-002, CR-010, API-001, SEC-001.
- **Next:** partner contract confirmation → architect approval → implementer.
