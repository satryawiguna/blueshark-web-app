---
name: ship-feature
description: Orchestrate end-to-end delivery of a Blueshark BERP feature from discovery to merged PR, using the architect, planner, implementer, tester, and reviewer subagents with quality gates and Notion documentation.
---

# Ship feature

## When to use

Use for a complete feature or change request. For a one-line fix, use the implementer directly and still run the gates.

## Orchestration

```text
Frame → Discover → PRD → Architecture → Plan
      → Implement (TDD) → Test → Static analysis
      → Review → Publish → PR → Merge
```

## Procedure

1. **Frame.** Restate the user, outcome, constraints, and non-goals. Ask at most three blocking questions.
2. **Discover.** Run the `discover` skill. Output `DISC-###`.
3. **PRD.** Run `write-prd`. Output `PRD-###` with testable AC.
4. **Design.** Run `design-architecture`; add `design-api`, `design-database`, `design-uiux` as needed. Output `ARCH-###`, `ADR-###`, `API-###`, `DB-###`, `UX-###`.
5. **Plan.** Run `plan-delivery`. Output `PLAN-###` with tasks 1–5 files each.
6. **Implement.** Call the `implementer` subagent with the plan, AC, rules, and file scope. One task at a time. TDD where practical.
7. **Test.** Call the `tester` subagent. Map every AC to a test; cover authz, IDOR, empty, errors, money boundaries, callback replay.
8. **Static analysis.** Run:
   ```bash
   php vendor/bin/pint --dirty
   php vendor/bin/phpstan analyse --memory-limit=1G --no-progress
   php artisan test --compact
   composer audit
   ```
9. **Review.** Call the `reviewer` subagent in a fresh context with the diff, AC, plan, and evidence. Require a verdict.
10. **Publish.** Run `notion-sync` for the artifacts that changed and update the Docs Index.
11. **PR.** Include summary, AC, screenshots for UI, commands and results, migration/rollback notes, risks, and Notion links.
12. **Merge.** Only when CI is green and the reviewer returns `APPROVE`.

## Gates

- No implementation without an approved plan for money, identity, PII, schema, or public API changes.
- No merge with an open Blocker.
- No merge without test evidence.
- No merge without the Notion page and Docs Index updated.

## Output

End with a delivery record:

```markdown
## Delivery
- Feature:
- Artifacts:
- Tasks completed:
- Tests:
- Gates:
- Review verdict:
- Risks / follow-ups:
- Notion links:
```

## Stop conditions

Stop and ask when:

- A business rule is ambiguous.
- A schema change is destructive.
- A dependency is needed.
- A payment, identity, or authorization behavior is unclear.
- The plan conflicts with the code.
