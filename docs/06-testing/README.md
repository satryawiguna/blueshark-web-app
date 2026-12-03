# Testing

Purpose: prove behavior and prevent regressions.

Use `/write-tests` and `docs/templates/test-plan.md`.

Store plans as `TEST-###-<slug>.md`.

Tests use Pest 3, factories, and the MySQL `berp_test` database. External services are faked. Every acceptance criterion maps to a test.

## Commands

```bash
php artisan test --compact
php artisan test --filter=OrderTest
```
