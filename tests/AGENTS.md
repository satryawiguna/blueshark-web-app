# Testing conventions

Read the root `AGENTS.md` first.

## Tooling

- Pest 3 with the Laravel plugin.
- Feature tests in `tests/Feature`; pure logic in `tests/Unit`.
- Database feature tests use `RefreshDatabase`.
- Test DB: MySQL `berp_test` via `.env.testing`. Never use the development database.

## Structure

- One behavior per test. Name the behavior, not the method.
- Use `describe()` / `it()`.
- Arrange / Act / Assert. Keep setup small.
- Use factories. Do not hand-insert rows unless the migration is the subject.
- Use `actingAs()`, `Sanctum::actingAs()`, or `Passport::actingAs()`.

## Isolation

- Fake external systems: `Http`, `Queue`, `Notification`, `Event`, `Storage`.
- Use `Http::preventStrayRequests()`.
- Freeze time with `Carbon::setTestNow()` when dates matter.
- Never call a real payment, identity, SMS, or crawler service.
- Never use production data or real PII.

## Coverage

- Happy path, validation, unauthenticated, unauthorized/IDOR, empty state, external failure.
- Money/subscription boundaries and payment callback replay.
- A bug fix includes a regression test that fails before the fix.

## Quality

- No brittle HTML/timestamp assertions.
- Assert the API envelope.
- Prefer `assertDatabaseHas()` over raw SQL.
- No sleeps.
- Do not test framework internals.

## Commands

```bash
php artisan test --compact
php artisan test --filter=OrderTest
```
