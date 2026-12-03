---
id: PLAN-014
title: KPI instrumentation implementation plan
status: in-review
owner: architect
created: 2026-12-04
updated: 2026-12-04
related:
  - PRD-002
  - CR-015
  - BIZ-011
  - BIZ-015
notion_page_id: 42b0105c-d06a-8113-9d1f-c38251516759
notion_url: https://app.notion.com/p/42b0105cd06a81139d1fc38251516759
---

# KPI instrumentation implementation plan (CR-015)

## Summary

Instrument the 8 priority KPIs selected in the validation session: landing conversion, MariiCAS upload/approval, payment success, subscription activation, recurring debit success, KYC completion, refund turnaround, and unreconciled amount. The current system has reports but no product event stream.

## Current state

- No analytics events, dashboards, or targets.
- Daily reports use MariaDB views.
- Logs are unstructured and sometimes contain PII.

## Target design

### Event model (proposed)

`analytics_events`:

| Column | Type | Notes |
|---|---|---|
| `id` | bigint | PK |
| `name` | string | e.g. `promo.registered` |
| `occurred_at` | timestamp | Indexed |
| `subject_type`/`subject_id` | string/nullable | Order/user, internal only |
| `channel` | string nullable | MyMesra/Setel/store |
| `properties` | json nullable | Non-PII attributes |
| `created_at` | timestamp | |

Rules:
- No NRIC, phone, email, name, address, tokens, or document paths.
- Use IDs/channel/status/amount buckets where needed.
- Events are append-only; aggregate daily.

### Event catalog

| KPI | Events |
|---|---|
| Landing conversion | `landing.viewed`, `promo.registered` |
| MariiCAS upload/approval | `mariicas.uploaded`, `mariicas.approved`, `mariicas.rejected` |
| Payment success | `payment.started`, `payment.succeeded`, `payment.failed` |
| Subscription activation | `subscription.enrollment_started`, `emandate.created`, `otp.verified`, `subscription.activated` |
| Recurring debit success | `debit.attempted`, `debit.succeeded`, `debit.failed` |
| KYC completion | `kyc.started`, `kyc.completed` |
| Refund turnaround | `refund.requested`, `refund.approved`, `refund.succeeded`, `refund.failed` |
| Unreconciled amount | `reconciliation.run`, `reconciliation.variance` |

### Dashboard

- Filament page or external BI (Metabase/Looker) over the event table/warehouse.
- Refresh cadence: daily (or hourly for payment).
- Show definition, source, owner, target per KPI.
- No PII; aggregate by day/channel.

## Application changes

| Area | Change |
|---|---|
| Event service | `Analytics::track(name, properties)` |
| Controllers/Livewire/jobs | Emit at key points |
| Dashboard | Filament page/queries |
| Targets | Config/table with owner |
| Docs | KPI definitions |

## Tests

- Events emit on the expected action.
- No PII in event properties.
- Dashboard queries return correct aggregates.
- Duplicate events do not double-count where idempotency is required.
- Event failure never blocks the business action.

## Rollout and rollback

1. Add table/service (no behavior change).
2. Emit events in shadow mode.
3. Validate counts against existing reports.
4. Enable dashboard.
5. Rollback: disable emission flag; keep table.

## Tasks

| ID | Task | Acceptance |
|---|---|---|
| T-01 | Schema/service | Migration + unit tests |
| T-02 | Event wiring | Event tests |
| T-03 | Aggregates | Query tests |
| T-04 | Dashboard | 8 KPI views |
| T-05 | Targets/owners | Approved targets |
| T-06 | Docs | Definitions published |

## Acceptance criteria

- [ ] Each KPI has a definition, source, owner, target.
- [ ] Events emit without PII.
- [ ] Dashboard refreshes on the agreed cadence.
- [ ] Counts reconcile with reports.
- [ ] Event failure does not block checkout/payment.

## Risks

| Risk | Mitigation |
|---|---|
| PII leakage | Property allowlist + tests |
| Double counting | Idempotency keys |
| Event volume | Aggregate/batch |
| KPI disagreement | Owner sign-off |

## Open questions

- [ ] In-app table or external warehouse?
- [ ] Event retention period?
- [ ] Real-time vs daily?
- [ ] Who owns the dashboard?
- [ ] What are the targets?

## Handoff

- **Inputs:** PRD-002, CR-015, BIZ-011, BIZ-015.
- **Next:** choose tooling → implementer.
