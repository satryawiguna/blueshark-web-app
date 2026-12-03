---
id: ADR-001
title: Keep a modular monolith with dual Filament panels
status: accepted
owner: architect
created: 2026-12-03
updated: 2026-12-03
date: 2026-12-03
deciders:
  - BlueShark engineering
supersedes: ""
superseded_by: ""
notion_page_id: 42b0105c-d06a-81f4-aa14-fea0b0abbd7a
notion_url: https://app.notion.com/p/42b0105cd06a81f4aa14fea0b0abbd7a
---

# ADR-001 — Keep a modular monolith with dual Filament panels

## Status

Accepted. This records the architecture already in production; it is not a proposal to change it.

## Context

BERP serves retail, promotions, subscriptions, a customer portal, and a partner API. The codebase is a single Laravel application with Filament 3 panels for the back office (`admin`) and customers (`customer`), plus public Livewire flows. The team is small and the domain shares one database and one deployment.

## Decision

Keep a single Laravel deployable and extend it incrementally:

- One Laravel application and one MariaDB database.
- Filament `admin` panel for operations and reporting.
- Filament `customer` panel for customer self-service.
- Public Livewire wizards for acquisition and subscription.
- Services, jobs, and commands for workflows that outgrow a controller/component.
- Add new modules inside the monolith rather than new services.

## Consequences

### Positive

- Lowest migration risk; existing behavior is preserved.
- One deployment, one schema, one authorization model.
- Filament provides fast CRUD, tables, filters, and exports for the back office.
- Shared domain models avoid cross-service consistency problems.

### Negative

- Large Livewire components and controllers can become coupled.
- Panel boundaries are logical, not enforced; `User::canAccessPanel()` currently returns `true` for everyone.
- A single deployable couples release cadence and blast radius.
- Scaling requires a shared cache/queue/session strategy.

### Neutral

- Modules can be extracted later if a boundary proves stable and valuable.

## Alternatives considered

| Alternative | Why rejected |
|---|---|
| Microservices per domain | Too costly for the current team, data model, and volume |
| Separate admin SPA | Duplicates Filament's CRUD/reporting leverage |
| Rewrite | High risk; loses undocumented behavior and integrations |

## Links

- `ARCH-001`
- `SEC-001`
- `.opencode/agents/architect.md`
