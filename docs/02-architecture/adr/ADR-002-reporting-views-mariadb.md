---
id: ADR-002
title: Use MariaDB reporting views for finance reports
status: accepted
owner: architect
created: 2026-12-03
updated: 2026-12-03
date: 2026-12-03
deciders:
  - BlueShark engineering
supersedes: ""
superseded_by: ""
notion_page_id: 42b0105c-d06a-8198-becb-d0c5c91b8265
notion_url: https://app.notion.com/p/42b0105cd06a8198becbd0c5c91b8265
---

# ADR-002 — Use MariaDB reporting views for finance reports

## Status

Accepted. This records the current reporting design.

## Context

Finance needs daily sales, promotion tracking, completed orders, and a payment-enriched order list. The data is small (development snapshot: 39 orders, 15 payments) and lives in the same MariaDB database as the transactional tables. There is no warehouse or ETL pipeline.

## Decision

Use read-only MariaDB views for reporting:

- `v_daily_sales_report`
- `v_promotion_tracking_report`
- `v_completed_order_report`
- `v_order_with_payment`

Filament report pages query view-backed models (`DailySalesReport`, `PromotionTrackingReport`, `CompletedOrderReport`, `OrderWithPayment`) and export with `maatwebsite/excel`.

## Consequences

### Positive

- Reports are close to the source data and easy to deploy.
- No ETL or separate warehouse to operate.
- Filament tables, filters, and Excel exports work directly on the views.

### Negative

- Reporting logic is coupled to the operational schema; a column rename breaks views.
- MySQL/MariaDB-specific SQL reduces portability.
- No history: views reflect current data, not point-in-time snapshots.
- View definitions are migrated as schema changes, which requires care during deploys.
- The views currently contain business rules (cancelled/deleted filters, payment status) that are not covered by tests.

### Neutral

- A warehouse or materialized summary can be introduced later without changing the report UI contract.

## Alternatives considered

| Alternative | Why rejected |
|---|---|
| Aggregate in PHP | More memory and N+1 risk; duplicates SQL logic |
| Separate warehouse | Operationally heavy for the current volume |
| Nightly snapshot tables | Useful later, but not required for current reporting |

## Links

- `ARCH-001`
- `DB-001`
- `docs/05-database/`
