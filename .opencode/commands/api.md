---
description: Design or change an API contract
agent: build
---

Load the `@design-api` skill.

Use the `architect` subagent to design the API contract for:

$ARGUMENTS

Preserve the `code` / `data` / `message` envelope and the existing auth middleware. Cover auth, validation, errors, pagination, idempotency, rate limits, Scramble annotations, and tests. Write the contract under `docs/03-api/` and end with a Handoff section.
