---
id: AI-003
title: Prompt library
status: approved
owner: team
created: 2026-12-03
updated: 2026-12-03
related:
  - AI-001
  - AI-002
notion_page_id: 42b0105c-d06a-81f1-b150-eb4d78747485
notion_url: https://app.notion.com/p/42b0105cd06a81f1b150eb4d78747485
---

# Prompt library

Reusable prompts for this workspace. Replace `<...>` with specifics and reference real files.

## Principles

- Name the user, outcome, and constraints.
- Point to the files and rules that matter.
- Ask for a plan before code on non-trivial work.
- Ask for evidence, not assurances.
- One stage at a time. Do not ask for design, code, tests, and docs in one prompt.

## Discover

```text
Read AGENTS.md and the relevant code for <area>.
Use /discover to produce a discovery brief for <problem>.
Focus on users, current workaround, constraints, success metrics, and risks.
Do not propose a solution until the problem is clear.
```

## PRD

```text
Use /write-prd with the discovery brief at docs/00-discovery/<file>.
Write testable Given/When/Then acceptance criteria.
Call out non-goals, rollout, rollback, and open questions.
Do not write code.
```

## Architecture

```text
Use /design-architecture for <feature>.
Read the PRD at <path> and the current implementation in <files>.
Give me two options with trade-offs, then a recommendation.
Record irreversible decisions as ADRs.
Stay read-only.
```

## API

```text
Use /design-api for <endpoint or change>.
Preserve the existing envelope in app/Http/Controllers/Controller.php.
Define auth, validation, errors, pagination, idempotency, and Scramble annotations.
Map each endpoint to feature tests.
```

## UI/UX

```text
Use /design-uiux for <screen>.
Define empty, loading, error, and success states.
Include validation messages, responsive behavior, and WCAG 2.2 AA notes.
Map the design to Filament/Livewire components.
```

## Database

```text
Use /design-database for <change>.
Read the existing migrations and models first.
Produce an ERD, additive migration plan, indexes, backfill, and rollback.
Flag any destructive or locking operation.
```

## Plan

```text
Use the planner agent with the PRD at <path> and the architecture at <path>.
Break the work into small vertical slices. For each: files, acceptance criteria,
tests, dependencies, and risk. Keep the app working after every task.
```

## Implement

```text
Use the implementer agent. Implement <task IDs> only.
Read the plan and the scoped rules. Write the failing test first.
Run focused tests, then Pint, PHPStan, and the suite.
Do not touch unrelated files. Report evidence.
```

## Test

```text
Use the tester agent for <feature>.
Cover the happy path, validation, authz, IDOR, empty state, external failure,
and money/subscription boundaries. Fake external services. Run the full suite.
```

## Security review

```text
Use /security-review for <change>.
Model assets, actors, trust boundaries, and STRIDE.
Check authz, PII, uploads, payment idempotency, SSRF, and logging.
Return findings by severity with evidence.
```

## Review

```text
Use the reviewer agent on this diff.
Review against <PRD path> and .cursor/rules/70-review.mdc.
Run the gates yourself. Cite path:line. Return findings by severity and a verdict.
Do not edit code.
```

## Debug

```text
Investigate this failure: <error>.
Reproduce it with a failing test first.
Find the root cause, not the symptom.
Propose the smallest fix and the regression test.
Do not change unrelated behavior.
```

## Documentation

```text
Use docs/templates/<template>.md to write <doc>.
Use the next available <ID>.
Fill every section, mark assumptions, and end with a Handoff.
Update docs/README.md and docs/notion-map.yaml.
```

## Notion

```text
Use /notion-sync to publish <doc paths>.
Pull first, publish, write the page IDs back, and update docs/notion-map.yaml.
Report any page that could not be published.
```

## Handoff

```text
Summarize with:
- Inputs used
- Decisions
- Files changed
- Verification (commands and results)
- Open questions
- Next agent
```
