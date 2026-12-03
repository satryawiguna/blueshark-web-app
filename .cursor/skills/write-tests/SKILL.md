---
name: write-tests
description: Write and run Pest tests for a feature or bug fix. Use when you need a test plan, feature/unit tests, factories, fakes, authorization and IDOR coverage, edge cases, or a regression test.
---

# Write tests

Prove the behavior and prevent regressions. Tests are part of the change, not an afterthought.

## When to use

- A feature is implemented and needs verification.
- A bug needs a regression test.
- A change touches auth, payments, money, or PII.
- Coverage of an existing flow is missing.

## Inputs

- Acceptance criteria and the implementation plan.
- The diff or changed files.
- Existing tests and factories.
- Test environment: MySQL `berp_test` via `.env.testing`.

## Steps

1. Map every acceptance criterion to at least one test.
2. Identify the critical paths and failure modes.
3. Read existing tests for patterns.
4. Choose the level: unit for pure logic, feature for HTTP/DB/auth, Livewire for components.
5. Write the tests:
   - Happy path.
   - Validation failure.
   - Unauthenticated request.
   - Unauthorized request and IDOR.
   - Empty state.
   - External failure/timeout.
   - Money/subscription boundaries.
   - Payment callback replay, when applicable.
6. Use factories and fakes. No real external calls.
7. Run the focused tests.
8. Run the full suite.
9. Report exact results.

## Output

- Tests in `tests/Feature` or `tests/Unit`.
- A test plan in `docs/06-testing/TEST-###-<slug>.md` when the change is significant.
- A test report with pass/fail counts and gaps.

## Quality bar

- The test fails if the behavior regresses.
- External services are faked.
- No real PII or production data.
- No sleeps.
- Authorization is tested, not assumed.
- A bug fix includes a regression test.

## Commands

```bash
php artisan test --compact
php artisan test --filter=OrderTest
php artisan test tests/Feature/Api/OrderTest.php
```

## Handoff

End with scope, tests added, commands run, results, gaps, and `Next agent: reviewer`.
