---
name: design-architecture
description: Design system boundaries, data flows, failure modes, and ADRs for Blueshark BERP. Use after a PRD, before planning or implementation, when a feature changes architecture, data, or cross-cutting behavior.
---

# Design architecture

## When to use

Use when a change affects boundaries, data flow, integrations, non-functional requirements, or more than one module. Do not write code.

## Inputs

- The PRD with acceptance criteria.
- Current code paths, migrations, policies, and tests.
- Existing architecture and ADRs in Notion.

## Procedure

1. Map the affected modules and data flows.
2. Consider at least two options for non-trivial decisions. State trade-offs.
3. Choose the smallest change that fits the existing modular monolith.
4. Define the contract: inputs, outputs, errors, auth, idempotency, side effects.
5. Define failure modes: timeout, retry, duplicate callback, partial write, concurrent update.
6. Define the migration and rollback path.
7. Define observability: logs, metrics, alerts, and PII rules.
8. Record irreversible or cross-cutting decisions as ADRs.

## Output

Publish under **Architecture & ADRs**:

- `ARCH-###` — context, components, flows, boundaries, failure modes, NFRs, verification.
- `ADR-###` — context, decision, alternatives, consequences, status.
- `DB-###` / `API-###` when the schema or contract changes.

Use Mermaid for diagrams where it helps.

Update the **Docs Index**.

## Quality checklist

- Boundaries are explicit.
- Authz and validation are defined before implementation.
- Failure modes and rollback are covered.
- Money and PII handling are stated.
- No hidden coupling to legacy behavior.
- ADRs are immutable once accepted.

## Handoff

Next agent: `planner` for the implementation plan.
