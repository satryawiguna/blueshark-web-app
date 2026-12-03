---
name: ship-feature
description: Orchestrate end-to-end delivery of a feature in BlueShark BERP, from discovery and PRD through architecture, planning, TDD implementation, testing, security review, documentation, and PR. Use when a feature is ready to move from idea to merged code.
---

# Ship feature

Run the full delivery loop with explicit gates. This skill coordinates the other skills and the five agents.

## When to use

- A feature is approved for delivery.
- A change touches multiple layers and needs a disciplined sequence.
- You want one command that enforces the Definition of Done.

Do not use this for a trivial typo or a one-line config change. For those, implement directly and run the gates.

## Inputs

- The feature request or ticket.
- Any existing discovery, PRD, or design docs.
- The target branch and deadline.

## Stage 0 — Triage

1. Classify the change:
   - **Trivial**: no auth/money/PII/schema/API. Direct implementation + gates.
   - **Standard**: one or two layers. PRD-lite + plan + tests + review.
   - **Sensitive**: auth, payments, PII, schema, or public API. Full workflow + security review.
2. If the request is fuzzy, run `/discover`.
3. If acceptance criteria are missing, run `/write-prd`.

**Gate:** scope and acceptance criteria are explicit.

## Stage 1 — Design

Run the design skills that apply:

- `/design-architecture`
- `/design-database`
- `/design-api`
- `/design-uiux`

Use the `architect` agent for trade-offs and ADRs. It is read-only.

**Gate:** boundaries, contracts, migration, rollback, and security are defined.

## Stage 2 — Plan

Use the `planner` agent. Produce `PLAN-###` with small vertical slices, file scope, acceptance criteria, tests, dependencies, and risk.

**Gate:** every task is independently verifiable; the app stays working after each task.

## Stage 3 — Implement

Use the `implementer` agent, one task at a time. Test-first. Run focused tests after each task. Run Pint, PHPStan, and the suite before handing off.

**Gate:** tasks complete; focused tests pass; the diff is small; no debug code or secrets.

## Stage 4 — Test

Use the `tester` agent. Cover the happy path, validation, authz, IDOR, empty state, external failure, and money boundaries. Run the full suite.

**Gate:** every criterion maps to a passing test.

## Stage 5 — Security review

Run `/security-review` for sensitive changes. Use the `reviewer` agent for an independent review of all changes.

**Gate:** no open blockers. Major findings resolved or explicitly accepted.

## Stage 6 — Documentation

Update the affected docs. Run `/notion-sync` to publish.

**Gate:** docs match the shipped behavior; the Notion map is current.

## Stage 7 — PR and merge

Create the PR with:

- Summary and acceptance criteria.
- Screenshots or recording for UI changes.
- Commands run and results.
- Migration and rollback notes.
- Risks and follow-ups.
- Links to the PRD, architecture, and Notion page.

Wait for CI (Pint on changed files, PHPStan, Pest against MySQL). Merge only with a green CI and an `APPROVE` verdict.

**Gate:** merged and a delivery record exists.

## Stop conditions

Stop and ask when:

- The plan conflicts with the code.
- A schema change is destructive.
- A payment, identity, or authorization rule is unclear.
- A dependency is needed.
- The test environment is broken.
- The diff grows beyond the approved scope.

## Output

- `docs/08-delivery/plans/PLAN-###-<slug>.md`
- `docs/08-delivery/reviews/REV-###-<slug>.md`
- `docs/08-delivery/DEL-###-<slug>.md`
- PR description and link

## Report

```markdown
## Ship report
- Feature:
- Triage: trivial | standard | sensitive
- Stages completed:
- Tests:
- Gates:
- Security findings:
- Docs:
- PR:
- Open items:
```
