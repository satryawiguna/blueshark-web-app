---
name: plan-delivery
description: Break a Blueshark BERP PRD and architecture into ordered, independently verifiable tasks with file scope, acceptance criteria, tests, and rollback. Use before implementation.
---

# Plan delivery

## When to use

Use after the PRD and architecture are approved, before any code is written.

## Inputs

- PRD with acceptance criteria.
- Architecture and ADRs.
- Relevant code paths and tests.
- Constraints from `AGENTS.md` and rules.

## Procedure

1. Identify the smallest vertical slice that delivers user value.
2. Split the work into tasks that each keep the app working.
3. For each task, define:
   - Behavior delivered.
   - Files likely touched (1–5).
   - Acceptance criteria.
   - Tests to add or update.
   - Dependencies.
   - Risk level.
   - Verification command.
4. Sequence the tasks.
5. Define the rollback strategy for schema and payment changes.
6. Add explicit tasks for Notion documentation and Docs Index updates.
7. Add cleanup tasks for flags, temporary code, and stale tests.

## Granularity

- One task should be reviewable in one sitting.
- Do not create "implement backend" tasks. Split by behavior.
- Every acceptance criterion maps to at least one test.
- Every task has a definition of done.

## Output

Publish a `PLAN-###` page under **Delivery**:

```markdown
# PLAN-### — <title>

## Goal
## Task list
### T1 — <name>
- Files:
- Acceptance criteria:
- Tests:
- Dependencies:
- Risk:
- Verification:
## Critical path
## Rollback
## Documentation tasks
## Handoff
- Inputs used:
- Task count:
- Critical path:
- Open questions:
- Next agent: implementer
```

Update the **Docs Index**.

## Quality checklist

- Tasks are ordered and independently verifiable.
- Every AC maps to a test.
- No unrelated refactor or mass reformat.
- Documentation task is included.
