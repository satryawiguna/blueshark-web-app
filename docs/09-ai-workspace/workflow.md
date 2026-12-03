---
id: AI-002
title: How we build and test a feature with Cursor
status: approved
owner: team
created: 2026-12-03
updated: 2026-12-03
related:
  - AI-001
notion_page_id: 42b0105c-d06a-810b-8ff0-c80a8d179842
notion_url: https://app.notion.com/p/42b0105cd06a810b8ff0c80a8d179842
---

# How we build and test a feature with Cursor

> OpenCode is now the primary runtime. See `opencode.md` for the native commands (`/discover`, `/prd`, `/architecture`, `/ship`, and so on). This page remains the Cursor-specific answer and the shared stage playbook.

This is the end-to-end workflow from the first prompt to merged code. It is also a ready-to-send answer to: *“Walk us through how you build and test a feature with Cursor, from the first prompt to merged code, including tests, static analysis, and review.”*

## The short version

```text
Frame → Discover → PRD → Design → Plan → Implement (TDD)
     → Test → Static analysis → Review → Docs → PR → Merge
```

No stage is skipped for changes that touch money, identity, PII, schema, or a public API.

## Stage 1 — Frame the request

Start with a concrete prompt that names the user, the outcome, and the constraints.

```text
We need customers to cancel an order before it is packed.
Read AGENTS.md and the order/payment code.
Use /discover to produce a brief, then /write-prd with acceptance criteria.
Do not write code yet.
```

The agent reads `AGENTS.md`, the core rule, and the relevant files. It asks one focused question if the requirement is ambiguous. The output is a discovery brief and a PRD in `docs/`.

**Gate:** acceptance criteria are testable and non-goals are explicit.

## Stage 2 — Design before code

Run the design skills in parallel where they do not depend on each other:

```text
/design-architecture for the cancellation state machine and authorization.
/design-database for any status/audit columns and indexes.
/design-api if the partner API changes.
/design-uiux for the admin and customer cancellation screens.
```

The architect produces `ARCH-###`, `ADR-###` for irreversible decisions, and the database/API/UI contracts. It is read-only, so it cannot quietly start coding.

**Gate:** boundaries, failure modes, authz, migration, rollback, and test strategy are defined.

## Stage 3 — Plan the smallest vertical slice

Use the `planner` agent with the PRD and design docs. It writes `PLAN-###` with tasks, file scope, acceptance criteria, tests, dependencies, and risk.

```text
Use the planner agent. Break this into tasks that each keep the app working.
Map every acceptance criterion to a test. Include the docs and Notion task.
```

**Gate:** every task is independently verifiable and small enough to review.

## Stage 4 — Implement with TDD

Use the `implementer` agent. It works one task at a time:

1. Write the failing test.
2. Implement the smallest change.
3. Run the focused test.
4. Refactor only what it touched.
5. Run the gates.
6. Report evidence.

```text
Implement T1 and T2 only. Read the plan and the scoped rules.
Write the failing Pest test first. Do not touch unrelated files.
```

The implementer stops and reports if the plan conflicts with the code, if a schema change would be destructive, or if a dependency is needed.

**Gate:** focused tests pass; the diff is small; no debug code or secrets.

## Stage 5 — Test like an adversary

Use the `tester` agent. It maps criteria to tests and adds the cases the implementer is likely to miss:

- Validation failure.
- Unauthenticated and unauthorized access.
- IDOR: Customer A cannot read Customer B's order.
- Empty state.
- External service failure.
- Money and subscription boundaries.
- Payment callback replay, if applicable.

```text
Use the tester agent. Cover authz, IDOR, validation, and empty states.
Run the full suite and report exact results.
```

**Gate:** every acceptance criterion maps to a passing test; the suite is green.

## Stage 6 — Static analysis and formatting

```bash
php vendor/bin/pint --test <changed files>
php vendor/bin/phpstan analyse --memory-limit=1G
php artisan test --compact
composer audit
```

The baseline is committed, so PHPStan starts green and improves over time. Pint is applied to changed files only; the legacy codebase is not mass-reformatted.

**Gate:** all commands pass, or the exception is documented with a reason.

## Stage 7 — Independent review

Use the `reviewer` agent in a fresh context:

```text
Review this diff against the acceptance criteria and .cursor/rules/70-review.mdc.
Check authz, PII, payment idempotency, tests, and docs.
Run the gates if permitted, or verify the tester's evidence and CI output.
Return findings by severity and a verdict.
```

The reviewer cites `path:line`, explains why each issue matters, and returns `APPROVE`, `REQUEST CHANGES`, or `COMMENT`. It cannot approve with an open blocker.

For sensitive changes, run `/security-review` first and attach the threat model.

**Gate:** no open blockers; major findings resolved or explicitly accepted.

## Stage 8 — Documentation and Notion

Update `docs/`:

- PRD status.
- Architecture/ADR if the design changed.
- API/DB/UI docs if the contract changed.
- Test plan and review report.
- Delivery record.

Then:

```text
/notion-sync publish docs/01-prd/PRD-001-order-cancellation.md
```

The skill pulls first, publishes, writes the Notion page ID back into the frontmatter, and updates `docs/notion-map.yaml`.

**Gate:** docs match the shipped behavior; the Notion mapping is current.

## Stage 9 — PR and merge

The PR description includes:

- Summary and acceptance criteria.
- Screenshots or a short recording for UI changes.
- Commands run and results.
- Migration and rollback notes.
- Risks and follow-ups.
- Links to the PRD, architecture, and Notion page.

CI runs Pint (changed files), PHPStan, and Pest against MySQL. Merge only when CI is green and the review verdict is `APPROVE`.

## What “done” means here

- The acceptance criteria are demonstrated, not asserted.
- Tests cover the happy path, validation, authz, and the edge cases that matter.
- Pint, PHPStan, and Pest pass.
- No secrets, PII, debug code, or unrelated changes.
- Docs and Notion are current.
- The change is small enough to review and safe to roll back.

## Copy-ready answer

> I start with a prompt that names the user, the outcome, and the constraints, and I ask Cursor to read `AGENTS.md` and the relevant code before proposing anything. I use a Discover → PRD → Architecture → Plan sequence, with docs-only Architect and Planner subagents so design is settled before code. The Planner breaks the work into small vertical slices, each with acceptance criteria and a test plan. The Implementer works test-first with Pest, one slice at a time, and runs Pint, PHPStan/Larastan, and the suite after each slice. A separate Tester agent covers validation, authorization, IDOR, empty states, external failures, and payment replay. A read-only Reviewer agent runs in a fresh context, reviews the diff against the criteria, verifies the gates and CI evidence, and returns findings by severity with an APPROVE or REQUEST CHANGES verdict. I publish the PRD, design, test plan, and review to Notion through MCP, then open a PR with the commands, results, screenshots, migration/rollback notes, and risks. CI runs Pint on changed files, PHPStan, and Pest against MySQL; I merge only when CI is green and the review is approved.
