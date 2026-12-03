---
id: ADR-003
title: Partner API envelope and Passport client-token auth
status: accepted
owner: architect
created: 2026-12-03
updated: 2026-12-03
date: 2026-12-03
deciders:
  - BlueShark engineering
supersedes: ""
superseded_by: ""
notion_page_id: 42b0105c-d06a-817d-a803-d84362c9fd8d
notion_url: https://app.notion.com/p/42b0105cd06a817da803d84362c9fd8d
---

# ADR-003 — Partner API envelope and Passport client-token auth

## Status

Accepted. This records the current partner API contract.

## Context

External partners need to look up a customer's dashboard and purchases by phone number. The API is unversioned under `/api` and is consumed by a trusted partner integration. Laravel Passport is installed and the `client` middleware alias maps to `Laravel\Passport\Http\Middleware\CheckToken`.

## Decision

- Use an unversioned `/api` surface.
- Require a Passport client token via the `client` middleware for `POST /api/dashboard` and `POST /api/orders`.
- Use Sanctum for `GET /api/user`.
- Keep a consistent JSON envelope:
  - Success: `{ "code": 200, "data": ... }`
  - Error: `{ "code": 403, "message": "..." }`
- Identify the customer by `phone_no` in the request body.
- Keep the public payment callback outside auth but on the `api` middleware group.

## Consequences

### Positive

- Simple for partners; one token, one base URL.
- Consistent response shape across endpoints.
- Reuses Passport instead of a bespoke auth mechanism.

### Negative

- No versioning: a breaking change affects partners immediately.
- The client token is not tied to a customer; the endpoint trusts the supplied phone number.
- No pagination or rate limiting on the current endpoints.
- The payment callback has no signature verification or transaction boundary.
- Error handling returns `403` for validation failures, which is semantically wrong.

### Neutral

- A future `/api/v2` can coexist with `/api` during a deprecation window.

## Alternatives considered

| Alternative | Why rejected |
|---|---|
| Per-customer OAuth | Not compatible with the current partner integration |
| Signed request per phone | Stronger, but requires partner changes |
| GraphQL | Unnecessary for two read endpoints |

## Links

- `API-001`
- `SEC-001`
- `PRD-001`
