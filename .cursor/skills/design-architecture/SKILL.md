---
name: design-architecture
description: Design the technical architecture for a feature or system change. Use when you need boundaries, data flow, failure modes, security, observability, ADRs, and a migration path before planning implementation.
---

# Design architecture

Turn a PRD into a safe, minimal technical design. Stay read-only; do not edit application code.

## When to use

- A PRD is approved and the technical approach is not obvious.
- A change crosses modules, introduces a new integration, or alters a state machine.
- A new table, API, or background job is needed.
- A decision is hard to reverse.

## Inputs

- The PRD.
- Relevant code: controllers, services, models, migrations, policies, jobs.
- Constraints from `AGENTS.md` and the scoped rules.

## Steps

1. Read the PRD and the current implementation. Cite the files inspected.
2. State goals, constraints, and out-of-scope items.
3. Draw the context and container view with Mermaid.
4. Describe the primary data flow, including async work and failure handling.
5. Define module boundaries and shared contracts.
6. Define non-functional targets: performance, reliability, security, observability.
7. List failure modes and the response/recovery for each.
8. Analyze security: authn, authz, sensitive data, abuse cases.
9. Define logging, metrics, alerts, and dashboards.
10. Consider at least two options for non-trivial decisions. State trade-offs.
11. Record irreversible decisions as ADRs.
12. Define the migration/rollback path.

## Output

- `docs/02-architecture/ARCH-###-<slug>.md` from `docs/templates/architecture.md`
- `docs/02-architecture/adr/ADR-###-<slug>.md` for each significant decision
- `docs/05-database/DB-###-<slug>.md` if the schema changes
- `docs/03-api/API-###-<slug>.md` if the API changes

Prefer delegating the detailed database/API/UI design to `/design-database`, `/design-api`, and `/design-uiux` after the boundaries are set.

## Quality bar

- Boundaries are explicit: what belongs inside and outside.
- Failure modes are not hand-waved.
- Security is designed, not appended.
- The design fits the existing Laravel/Filament/MySQL patterns.
- Every irreversible choice has an ADR.

## Handoff

End with inputs used, decisions, open questions, risks, and `Next agent: planner`.
