---
id: ARCH-000
title: Architecture title
status: draft
owner: architect
created: YYYY-MM-DD
updated: YYYY-MM-DD
related: []
notion_page_id: ""
notion_url: ""
---

# Architecture

## Summary

One paragraph: the design in plain language.

## Goals and constraints

- Goals:
- Constraints:
- Out of scope:

## Context

```mermaid
flowchart LR
  Actor[User or system] --> App[BlueShark BERP]
  App --> DB[(MySQL)]
  App --> Ext[External service]
```

Describe the actors, systems, and data flows.

## Containers and components

| Component | Responsibility | Technology | Owner |
|---|---|---|---|
|  |  |  |  |

## Data flow

Describe the primary flow step by step. Include async work, retries, and failure handling.

```mermaid
sequenceDiagram
  participant C as Client
  participant A as App
  participant D as Database
  C->>A: Request
  A->>D: Query
  D-->>A: Result
  A-->>C: Response
```

## Boundaries

- What belongs in this module:
- What must stay outside:
- Shared contracts:

## Non-functional requirements

| Area | Target | Approach |
|---|---|---|
| Performance |  |  |
| Reliability |  |  |
| Security |  |  |
| Observability |  |  |

## Failure modes

| Failure | Detection | Response | Recovery |
|---|---|---|---|
|  |  |  |  |

## Security

- Authentication:
- Authorization:
- Sensitive data:
- Abuse cases:

## Observability

- Logs:
- Metrics:
- Alerts:
- Dashboards:

## Decisions

| ADR | Decision | Status |
|---|---|---|
| ADR-000 |  | proposed |

## Open questions

- [ ] 

## Handoff

- Inputs used:
- Decisions:
- Open questions:
- Next agent: planner
