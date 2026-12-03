---
name: design-api
description: Design or change a partner or customer API contract. Use when defining endpoints, request/response schemas, auth, validation, errors, pagination, idempotency, rate limits, or Scramble documentation.
---

# Design API

Define the contract before implementation. Preserve the existing envelope and auth model.

## When to use

- A new API endpoint.
- A change to an existing request or response.
- A payment callback or partner integration.
- A breaking change that needs a versioning plan.

## Inputs

- The PRD and architecture.
- `routes/api.php`, `app/Http/Controllers/Api/`, `app/Http/Controllers/Controller.php`.
- `bootstrap/app.php` middleware aliases.
- `config/scramble.php`.

## Steps

1. Read the existing controllers, routes, middleware, and response helpers.
2. Confirm the envelope:
   - Success: `{ "code": 200, "data": ... }`
   - Error: `{ "code": 403, "message": "..." }`
3. Define authentication and authorization per endpoint.
4. Model the resources and their ownership.
5. Define each endpoint: method, path, purpose, auth, idempotency.
6. Define request and response schemas with examples.
7. Define errors: status, code, message, cause.
8. Define pagination, filtering, sorting, and maximum page size.
9. Define idempotency for writes, especially payment callbacks.
10. Define rate limits.
11. Define Scramble annotations (`@tags`, examples, response types).
12. Map each endpoint to feature tests.
13. Decide whether the change is backward compatible. If not, propose `/api/v2` and a deprecation plan.

## Output

Create `docs/03-api/API-###-<slug>.md` from `docs/templates/api-spec.md`.

## Quality bar

- No breaking change without explicit approval and a versioning plan.
- Every endpoint has auth, validation, error, and authz tests.
- The contract covers IDOR: a caller cannot read another customer's data.
- Callbacks are idempotent and verified.
- Scramble annotations are complete enough to generate useful docs.

## Handoff

End with inputs used, decisions, open questions, and `Next agent: planner`.
