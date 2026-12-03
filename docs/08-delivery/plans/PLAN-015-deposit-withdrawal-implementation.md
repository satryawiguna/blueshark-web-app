---
id: PLAN-015
title: Deposit and withdrawal implementation plan
status: in-review
owner: architect
created: 2026-12-04
updated: 2026-12-04
related:
  - PRD-002
  - CR-004
  - BIZ-004
  - BIZ-013
notion_page_id: 42b0105c-d06a-8140-9ac6-f9b0916af16f
notion_url: https://app.notion.com/p/42b0105cd06a81409ac6f9b0916af16f
---

# Deposit and withdrawal implementation plan (CR-004)

## Summary

The business confirmed deposits and withdrawals remain **active** and need an operational UI and runbook. The tables exist, but no flow or policy is visible. This plan defines the lifecycle, controls, and UI before implementation.

## Current state

- `deposits`: payment request/order, amount, applied payment, status, withdrawal link, return fields.
- `withdrawals`: user/customer, bank, amount, reference, status.
- No Filament resource or Livewire flow observed.
- Status values are integers with no documented semantics.

## Target design

### Lifecycle (proposed)

**Deposit**

1. Received (linked to payment request/order).
2. Held.
3. Applied to a payment.
4. Returned to customer / withdrawn.
5. Closed/cancelled.

**Withdrawal**

1. Requested.
2. Approved.
3. Paid out.
4. Reconciled / failed.

### Data model

- Keep existing tables; document status constants.
- Add `approved_by`, `approved_at`, `paid_at`, `failure_reason` if missing.
- Link deposit ↔ payment ↔ withdrawal with explicit references.
- Optional `deposit_movements` for history.

### UI

- Filament resources for deposits and withdrawals (Finance/ops).
- Create/view/apply/return deposit.
- Request/approve/pay withdrawal.
- Filters: status, customer, date, aging.
- Export for reconciliation.

### Runbook

- Who can receive/apply/return a deposit.
- Who approves a withdrawal.
- Bank detail verification.
- Reconciliation cadence.
- Customer communication.

## Application changes

| Area | Change |
|---|---|
| Status constants | Document/enforce |
| Filament resources | Deposit/withdrawal CRUD |
| Payment link | Apply deposit to payment |
| Withdrawal | Approval/payout |
| Reports | Aging/reconciliation |
| Audit | CR-012 |

## Security and controls

- Finance/ops roles only.
- Bank detail changes require verification.
- Approval separation for withdrawals.
- Audit all status/amount changes.
- No PII in logs.

## Tests

- Create/apply/return deposit.
- Deposit cannot be double-applied.
- Withdrawal request/approve/pay.
- Insufficient balance blocked.
- Bank detail verification.
- Aging report.
- Audit rows.

## Rollout and rollback

1. Document statuses/policy.
2. Add read-only views.
3. Enable create/apply.
4. Enable withdrawal approval/payout.
5. Rollback: disable writes; keep records.

## Tasks

| ID | Task | Acceptance |
|---|---|---|
| T-01 | Status/policy doc | Approved lifecycle |
| T-02 | Filament resources | CRUD + filters |
| T-03 | Apply/return flow | Balance tests |
| T-04 | Withdrawal flow | Approval/payout tests |
| T-05 | Reports | Aging + reconciliation |
| T-06 | Audit/runbook | Controls documented |

## Acceptance criteria

- [ ] Lifecycle/statuses documented.
- [ ] Ops can manage deposits.
- [ ] Withdrawals have approval/payout.
- [ ] No double-apply.
- [ ] Aging/reconciliation report exists.
- [ ] Audit trail complete.
- [ ] Runbook published.

## Risks

| Risk | Mitigation |
|---|---|
| Policy unclear | Approve lifecycle first |
| Double spend | Balance checks/transactions |
| Bank fraud | Verification + separation |
| Legacy data | Backfill/status mapping |

## Open questions

- [ ] What are the exact status values?
- [ ] Who approves withdrawals?
- [ ] Is deposit interest/fee involved?
- [ ] How are legacy deposits reconciled?
- [ ] What is the customer communication?

## Handoff

- **Inputs:** PRD-002, CR-004, BIZ-004, BIZ-013.
- **Next:** finance policy approval → implementer.
