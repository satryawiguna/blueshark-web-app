---
name: write-prd
description: Write a Product Requirements Document for Blueshark BERP with testable acceptance criteria, non-goals, and non-functional requirements. Use after discovery, before architecture or planning.
---

# Write PRD

## When to use

Use when the problem is understood but the requirements are not yet agreed. Do not design the solution here.

## Inputs

- The discovery brief (`DISC-###`).
- Business rules from **Business Context**.
- Relevant code evidence.

## Procedure

1. Define the goal and the users.
2. Write user stories in `As a ..., I want ..., so that ...` form.
3. Write acceptance criteria in Given/When/Then form. Each must be testable.
4. Define functional requirements, including edge cases and failure behavior.
5. Define non-functional requirements: security, performance, reliability, accessibility, observability.
6. Define non-goals explicitly.
7. Define dependencies and rollout constraints.
8. Define open questions. Do not guess business rules.

## Output

Publish a `PRD-###` page under **PRD**:

```markdown
# PRD-### — <title>

## Problem
## Goals and success measures
## Users and personas
## User stories
## Acceptance criteria
### AC-1 — <name>
- Given ...
- When ...
- Then ...
## Functional requirements
## Non-functional requirements
## Non-goals
## Dependencies and rollout
## Open questions
## Handoff
- Inputs used:
- Decisions:
- Open questions:
- Next agent: architect
```

Update the **Docs Index**.

## Quality checklist

- Every AC is observable and testable.
- Non-goals are explicit.
- Money, PII, auth, and schema impacts are named.
- No solution design is smuggled into the requirements.
- No invented business rules.

## Handoff

Next agent: `architect` for the design.
