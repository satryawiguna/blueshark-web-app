---
name: write-prd
description: Write a product requirements document from a discovery brief. Use when you need goals, non-goals, personas, user stories with Given/When/Then acceptance criteria, non-functional requirements, rollout, and testable scope before design.
---

# Write PRD

Convert a discovery brief into a testable product requirement. Do **not** write code.

## When to use

- A discovery brief exists and the team is deciding what to build.
- A feature request needs acceptance criteria.
- A change touches money, identity, PII, or a public API and needs explicit scope.

If no discovery brief exists, run `/discover` first or ask for the missing context.

## Inputs

- `docs/00-discovery/DISC-###-<slug>.md`
- Business rules and constraints.
- Existing behavior and screens.

## Steps

1. Read the discovery brief and the relevant code.
2. Write a one-paragraph summary: what, for whom, why.
3. Define goals and non-goals. Non-goals prevent scope creep.
4. List personas and their primary needs.
5. Write user stories:
   - `As a ... I want ... so that ...`
   - Acceptance criteria in Given/When/Then.
   - One story per independently testable behavior.
6. List functional requirements with priority (Must/Should/Could).
7. List non-functional requirements: security, performance, reliability, accessibility, observability, compliance.
8. Define analytics events and properties.
9. Define rollout: feature flag, migration, backfill, rollback, communication.
10. List dependencies and risks.
11. List open questions.

## Output

Create `docs/01-prd/PRD-###-<slug>.md` from `docs/templates/prd.md`.

## Quality bar

- Every acceptance criterion is testable and observable.
- Non-goals are explicit.
- Money, PII, auth, and failure paths are addressed.
- Rollout and rollback are defined.
- No schema or code details unless they are genuine constraints.

## Handoff

End with inputs used, decisions, open questions, and `Next agent: architect`.
