## Summary

<!-- What changed, for whom, and why. Link the Notion artifact. -->

## Type of change

- [ ] Feature
- [ ] Bug fix
- [ ] Security fix
- [ ] Refactor
- [ ] Documentation / workspace
- [ ] Dependency update

## Acceptance criteria

<!-- Copy the AC from the Notion PRD and tick them off. -->

- [ ] AC-1
- [ ] AC-2

## Changes

<!-- Key files and behavior. Mention schema, API, auth, and UI changes. -->

## Verification

```bash
php vendor/bin/pint --test <changed files>
php vendor/bin/phpstan analyse --memory-limit=1G --no-progress
php artisan test --compact
npm run build
```

Results:

<!-- Paste the exact output or a short summary. -->

## Screenshots / recordings

<!-- Required for UI changes. -->

## Migration and rollback

<!-- Required for schema changes. Include the down() behavior and backfill rollback. -->

## Risks and follow-ups

## Documentation

- Notion page:
- Docs Index updated: [ ]

## Checklist

- [ ] Acceptance criteria demonstrated.
- [ ] Tests added or updated and passing.
- [ ] Pint passes on changed files.
- [ ] PHPStan passes with the committed baseline.
- [ ] Authorization and validation covered.
- [ ] No secrets, PII, debug code, or unrelated changes.
- [ ] Notion documentation published and Docs Index current.
- [ ] Reviewer verdict is APPROVE.
