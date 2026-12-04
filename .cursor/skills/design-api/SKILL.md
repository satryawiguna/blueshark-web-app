---
name: design-api
description: Design or review a Blueshark BERP API contract with the existing envelope, authentication, validation, idempotency, and Scramble documentation. Use when an endpoint is added or changed.
---

# Design API

## When to use

Use when adding, changing, or reviewing an endpoint under `/api`, a payment callback, or a partner integration.

## Inputs

- The PRD and architecture.
- Current routes in `routes/api.php`.
- `app/Http/Controllers/Controller.php` and `app/Http/Controllers/Api/*`.
- `config/scramble.php`, `config/auth.php`, `bootstrap/app.php`.

## Procedure

1. Define the consumer and the use case.
2. Define the method, path, auth middleware, and rate limit.
3. Define request validation: types, lengths, formats, existence, whitelisted sort columns, capped limit.
4. Define the success response using the existing envelope.
5. Define every error case and status code.
6. Define idempotency for callbacks and retries.
7. Define authorization: which identity can read which records.
8. Define Scramble annotations and examples.
9. Define the tests required.

## Contract rules

- Envelope: `{ code, data }`, `{ code, message, data }`, `{ code, message }`.
- Do not return `200` for a failure.
- Do not break existing fields without `/api/v2` and a deprecation note.
- Public callbacks verify signature, amount, currency, reference, and status.
- Never expose another customer's data.

## Output

Publish an `API-###` page under **API**:

```markdown
# API-### — <title>

## Consumer and use case
## Endpoint
- Method / path
- Auth / rate limit
## Request
## Success response
## Error cases
## Validation
## Idempotency
## Authorization
## Scramble notes
## Tests
## Handoff
```

Update the **Docs Index**.

## Quality checklist

- Envelope preserved.
- Status codes correct.
- Authz and validation explicit.
- Replay and retry behavior defined.
- Tests cover success, validation, auth, authz, and error envelope.
