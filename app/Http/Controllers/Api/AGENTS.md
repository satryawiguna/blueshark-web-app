# Partner API conventions

Read the root `AGENTS.md` and `app/AGENTS.md` first.

## Contract

- Preserve the envelope:
  - Success: `{ "code": 200, "data": ... }`
  - Error: `{ "code": 403, "message": "..." }`
- Use the base controller helpers. Do not hand-build JSON.
- Use correct HTTP status codes.
- Do not add or rename fields in an existing response without explicit approval and a versioning plan.
- The current API is unversioned. A breaking change needs `/api/v2` and a deprecation note.

## Auth

- Partner endpoints use the `client` middleware (Passport `CheckToken`).
- User endpoints use `auth:sanctum`.
- Public callbacks are intentionally public; verify the payload and never trust the caller.
- Scope queries to the authenticated identity or verified phone/token. Test IDOR.

## Validation

- New endpoints use FormRequests.
- Validate types, lengths, formats, and existence.
- Whitelist `order_by` columns and cap `limit`.
- Return the first validation error in the existing envelope for compatibility.

## Documentation

- Annotate endpoints for Scramble (`@tags`, examples, responses).
- Keep `RestrictedApiDocsAccess` in place.
- Update `docs/03-api/` when the contract changes.

## Payments and callbacks

- Make callbacks idempotent.
- Verify amount, currency, reference, and status before mutating.
- Use a transaction and a unique constraint where possible.
- Log the reference, not the full payload.
- Never return internal exception details.

## Tests

Every new or changed endpoint needs feature tests for success, validation, authn, authz/IDOR, idempotent replay, and the error envelope.
