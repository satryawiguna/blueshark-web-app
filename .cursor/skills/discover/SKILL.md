---
name: discover
description: Explore the Blueshark BERP repository and business context to produce an evidence-based discovery brief. Use at the start of a feature, change request, or audit, before writing a PRD.
---

# Discover

## When to use

Use before any feature or change request that is not already specified. Do not write code in this skill.

## Inputs

- The request or problem statement.
- Access to the repository.
- Existing Notion pages under **Discover**, **Business Context**, **PRD**, and **Architecture & ADRs**.

## Procedure

1. Restate the request in one sentence: who has the problem, what changes, and why now.
2. Inspect the relevant code paths. Cite file paths, routes, models, migrations, services, and tests.
3. Identify the current behavior, not the intended behavior.
4. List constraints: money, PII, auth, MySQL views, Filament panels, unversioned API, legacy code.
5. List affected actors and surfaces.
6. List open questions. Ask at most three that block progress.
7. State what is explicitly out of scope.

## Output

Publish a `DISC-###` page under **Discover**:

```markdown
# DISC-### — <title>

## Summary
<one paragraph>

## Users and problem
## Current behavior (evidence)
- `path:line` — what it does.
## Desired outcome
## Constraints
## Affected surfaces
## Risks and unknowns
## Out of scope
## Open questions
## Handoff
- Inputs used:
- Decisions:
- Open questions:
- Next agent: planner
```

Update the **Docs Index**: ID, Title, Phase (Discover), Type (Discovery), Status (draft), Updated.

## Quality checklist

- Every claim about current behavior cites a file or route.
- No invented business rules.
- Non-goals are explicit.
- Risky areas are flagged early.

## Handoff

Next agent: `planner` for the PRD.
