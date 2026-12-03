---
id: PLAN-011
title: QBill source-of-truth implementation plan
status: in-review
owner: architect
created: 2026-12-04
updated: 2026-12-04
related:
  - PRD-002
  - CR-014
  - BIZ-006
  - BIZ-013
notion_page_id: 42b0105c-d06a-814c-a366-fc09beb09c9c
notion_url: https://app.notion.com/p/42b0105cd06a814ca366fc09beb09c9c
---

# QBill source-of-truth implementation plan (CR-014)

## Summary

Make **QBill** the source of truth for subscription bills/plans, with BERP as a synchronized local cache. The current `EditBill` calls a missing `QBillService`, so plan edits fail; creation is local-only.

## Current state

- `bills` stores code, name, amount, frequency, interval, start delay, notify days, status, grandfathered flag.
- `BillResource` creates bills locally.
- `EditBill` calls `App\Services\QBillService::updateBill/deleteBill`; the class is missing.
- No sync status/error fields.

## Target design

### Source of truth

- QBill is the master for bill code/name/amount/frequency/interval/start delay/notify days.
- BERP stores a local projection for subscription creation and reporting.
- If QBill is unavailable, reads use the local projection; writes fail safely with a clear message.

### Data model (proposed)

Add to `bills`:

| Column | Type | Notes |
|---|---|---|
| `qbill_id` | string nullable, unique | QBill identifier |
| `sync_status` | string default `pending` | `pending`, `synced`, `failed` |
| `last_synced_at` | timestamp nullable | |
| `sync_error` | text nullable | Last error (no secrets) |

### Sync flow

```mermaid
flowchart TD
  A[Admin create/update/delete bill] --> B[QBill API]
  B -->|success| C[Update local projection + synced]
  B -->|failure| D[Mark failed + visible error]
  D --> E[Retry command]
  E --> B
```

- Create: QBill first, then local row (or local pending + immediate sync).
- Update: QBill first, then local.
- Delete: QBill (or deactivate) first, then local policy.
- Retry: scheduled/command for `failed` rows with backoff.
- Never silently diverge; show sync status in Filament.

## Application changes

| Area | Change |
|---|---|
| `QBillService` | Restore/implement with timeout, auth, errors |
| BillResource | create/update/delete through service |
| EditBill | remove `new Bill($response)` anti-pattern; persist |
| Sync status | table column/badge/filter |
| Retry | command/scheduler |
| Tests | fake QBill HTTP |
| Docs/runbook | sync failures |

## Security

- QBill credentials from env/config only.
- No secrets in logs.
- Validate amounts/currency from QBill.
- Authorize bill changes via Shield.
- Audit changes (CR-012).

## Tests

- Create bill syncs and stores QBill ID.
- Update bill syncs; local matches.
- Delete/deactivate follows policy.
- QBill failure marks failed and does not corrupt local data.
- Retry succeeds after failure.
- Unauthorized role cannot change bills.
- No secrets/PII in logs.

## Rollout and rollback

1. Confirm QBill contract/credentials.
2. Backfill `qbill_id`/sync status for existing bills (report unknowns).
3. Enable read/sync status only.
4. Enable create/update.
5. Enable delete.
6. Rollback: disable writes; local projection remains.

## Tasks

| ID | Task | Acceptance |
|---|---|---|
| T-01 | QBill contract | Endpoints/auth confirmed |
| T-02 | Service | Create/update/delete tests |
| T-03 | BillResource wiring | No local-only writes |
| T-04 | Sync fields/UI | Status/filter/retry |
| T-05 | Retry command | Backoff + tests |
| T-06 | Docs/runbook | Ops steps |

## Acceptance criteria

- [ ] Create/update/delete sync with QBill.
- [ ] Local projection matches QBill.
- [ ] Failures are visible/retryable.
- [ ] No local-only writes.
- [ ] Existing bills are backfilled/reported.
- [ ] Tests cover success/failure.
- [ ] Audit trail exists.

## Risks

| Risk | Mitigation |
|---|---|
| Missing contract/credentials | Confirm before implementation |
| Partial writes | QBill-first or transactional pending state |
| Existing bill drift | Backfill report + manual review |
| Deletion policy | Confirm deactivate vs delete |

## Open questions

- [ ] What is the QBill API contract/auth?
- [ ] Is delete allowed, or only deactivate?
- [ ] How are existing bills reconciled?
- [ ] Is local read allowed during QBill outage?
- [ ] Who owns QBill support/escalation?

## Handoff

- **Inputs:** PRD-002, CR-014, BIZ-006, BIZ-013.
- **Next:** confirm QBill contract → architect approval → implementer.
