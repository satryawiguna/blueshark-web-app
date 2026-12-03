---
name: discover
description: Run product discovery for a new feature, problem, or investigation. Use when the request is still fuzzy, when you need users, jobs-to-be-done, constraints, success metrics, or a go/no-go recommendation before writing a PRD.
---

# Discover

Turn a fuzzy request into a clear problem statement. Do **not** jump to a solution or write code.

## When to use

- A new feature or business request.
- A workflow that is manual, slow, or error-prone.
- A request that names a solution ("add a button") but not the problem.
- A decision that needs a go/no-go or build/buy recommendation.

## Inputs

- The request, ticket, or conversation.
- Access to the current app and docs.
- Any known constraints: timeline, budget, compliance, integrations.

If the request is missing the user or the outcome, ask up to five focused questions before continuing.

## Steps

1. Read `AGENTS.md`, `.cursor/rules/00-core.mdc`, and the relevant code paths.
2. State the problem in one sentence: who, what, why now.
3. Identify the users and personas affected.
4. Describe the current state and workarounds.
5. Write jobs-to-be-done.
6. List constraints: technical, operational, regulatory, budget, timeline.
7. Define success metrics with a current value, target, and measurement method.
8. List risks and assumptions, with a validation approach.
9. Consider build / buy / manual alternatives.
10. Recommend go, no-go, or investigate further, with the smallest next step.

## Output

Create `docs/00-discovery/DISC-###-<slug>.md` from `docs/templates/discovery-brief.md`.

Use the next available ID. Fill every section. Mark unknowns as open questions, not guesses.

## Quality bar

- The problem is stated without naming the solution.
- At least one persona and one job-to-be-done are specific to this business.
- Success is measurable.
- The recommendation is explicit.
- No code, schema, or API design yet.

## Handoff

End with inputs used, decisions, open questions, and `Next agent: planner`.
