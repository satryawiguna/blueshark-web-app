---
id: PLAN-007
title: Refund approval implementation plan
status: in-review
owner: architect
created: 2026-12-04
updated: 2026-12-04
related:
  - PRD-002
  - CR-002
  - BIZ-013
notion_page_id: 42b0105c-d06a-81f4-a9a1-fdf22a55eccc
notion_url: https://app.notion.com/p/42b0105cd06a81f4a9a1fdf22a55eccc
---

# Refund approval implementation plan (CR-002)

## Summary

Add an explicit refund approval flow: authorized roles request/approve, refund executes to the wallet, and every step is audited. Finance lead approves without a limit; super admin handles exceptions.

## Current state

- Refund action lives on the order payment tab.
- `Payment::refund` creates a `refund_requests` row, checks IDS wallet status, calls the wallet API, and updates the payment/refund.
- No approval threshold, role restriction, or separation between requester and approver.
- Refund logs contain PII.

## Target design

### Roles

- `refund.request` — Admin/Finance can request.
- `refund.approve` — Finance lead/super admin.
- `refund.execute` — Finance/system.
- Use Shield permissions; do not hardcode role names in the UI.

### Flow

```text
Request → Approve → Execute → Reconcile
```

1. Authorized user opens a payment and requests a refund with a reason.
2. Request is stored with requester, amount, reason.
3. Finance lead approves (or rejects with reason).
4. System executes the wallet refund once.
5. Provider result updates status; failures are retryable.
6. Audit records request/approve/execute/failure.

### Data model (proposed)

Add to `refund_requests`:

| Column | Type | Notes |
|---|---|---|
| `requested_by` | bigint nullable | User |
| `approved_by` | bigint nullable | User |
| `approved_at` | timestamp nullable | |
| `approval_notes` | text nullable | |
| `attempts` | unsigned integer default 0 | Retry count |
| `failure_reason` | text nullable | Provider/validation |
| `idempotency_key` | string nullable, unique | Prevent double execution |

Use existing `status` for lifecycle or add `approval_status` if the current `0/1/-1` semantics must stay.

## Application changes

| Area | Change |
|---|---|
| Payment/refund service | Transactional request/approve/execute |
| Filament action | Request/approve UI, role-aware |
| Policy | Refund permissions |
| Wallet client | Timeout/retry/idempotency |
| Audit | CR-012 calls |
| Logs | Remove PII |

## Security

- Separation of duties: requester cannot approve their own refund.
- No refund without reason and approval.
- Verify payment/order ownership and amount.
- One execution per idempotency key.
- Do not log customer name/phone/payload.

## Tests

- Unauthorized role cannot request/approve.
- Requester cannot approve own request.
- Approved request executes once.
- Provider failure leaves a retryable state.
- Duplicate execution is blocked.
- Audit rows exist.
- No PII in logs.

## Rollout and rollback

1. Add permissions + schema (no behavior change).
2. Enable request/approve for Finance lead.
3. Enable execution.
4. Rollback: disable approval flag; keep records.

## Tasks

| ID | Task | Acceptance |
|---|---|---|
| T-01 | Permissions/policy | Role tests |
| T-02 | Schema + model | Migration reversible |
| T-03 | Request/approve UI | Separation of duties |
| T-04 | Execute service | Idempotent wallet call |
| T-05 | Audit/logging | CR-012 + no PII |
| T-06 | Tests/docs | P1 tests pass |

## Acceptance criteria

- [ ] Only authorized roles can request/approve.
- [ ] Requester cannot approve own refund.
- [ ] Execution is idempotent.
- [ ] Failures are visible/retryable.
- [ ] Audit trail is complete.
- [ ] No PII in logs.

## Risks

| Risk | Mitigation |
|---|---|
| Self-approval | Policy + tests |
| Double refund | Idempotency key |
| Provider failure | Retry + reconciliation |
| Role confusion | Shield permissions + docs |

## Open questions

- [ ] Is the requester/approver split required for all amounts?
- [ ] What is the refund reason taxonomy?
- [ ] Should refunds be blocked after a dispute/chargeback?
- [ ] What is the reconciliation owner?

## Handoff

- **Inputs:** PRD-002, CR-002, BIZ-013, PLAN-003.
- **Next:** architect approval → implementer.
