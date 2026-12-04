---
name: write-tests
description: Write and run Pest tests for Blueshark BERP, covering acceptance criteria, validation, authorization, IDOR, empty states, external failures, money boundaries, and callback replay. Use after implementation.
---

# Write tests

## When to use

Use when a change is implemented and needs proof, or when a bug needs a regression test.

## Inputs

- Acceptance criteria and plan.
- The diff or changed files.
- Existing tests, factories, and fixtures.

## Procedure

1. Map every acceptance criterion to at least one test.
2. Identify critical paths and failure modes.
3. Reuse existing factories and test helpers.
4. Write the failing test first for a bug fix.
5. Cover:
   - Happy path.
   - Validation failure.
   - Unauthenticated access.
   - Unauthorized access and IDOR.
   - Empty state.
   - External failure or timeout.
   - Money, discount, subscription boundary cases.
   - Payment callback replay.
6. Run focused tests, then the full suite.
7. Report exact results.

## Environment

- Local fast checks: SQLite via `phpunit.xml`.
- View-dependent tests: MySQL `berp_test` via `.env.testing`.
- CI: MySQL 8.
- Never use the development or production database.

## Rules

- No sleeps. Freeze time when dates matter.
- Fake external services: `Http`, `Queue`, `Notification`, `Event`, `Storage`, `Bus`.
- Do not weaken or delete tests to pass.
- A bug fix includes a regression test that fails before the fix.

## Output

Publish a `TEST-###` page under **Testing** when a test plan or report is warranted:

```markdown
# TEST-### — <title>

## Scope
## Test matrix
| AC | Test | Type | Status |
## Commands run
## Result
## Gaps and risks
## Handoff
- Next agent: reviewer
```

Update the **Docs Index**.

## Quality checklist

- Every AC covered.
- Authz and IDOR covered.
- Error envelope covered for API changes.
- Tests fail if the behavior regresses.
- Suite green, or failures explained.
