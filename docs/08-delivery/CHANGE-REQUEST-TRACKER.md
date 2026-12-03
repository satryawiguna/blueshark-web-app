---
id: DEL-001
title: Change request tracker
status: in-review
owner: planner
created: 2026-12-04
updated: 2026-12-04
related:
  - PRD-002
  - PLAN-002
  - BIZ-013
notion_page_id: 42b0105c-d06a-814f-809b-e198947a6be5
notion_url: https://app.notion.com/p/42b0105cd06a814f809be198947a6be5
---

# Change request tracker

## Summary

One-page tracker for the 15 change requests in `PRD-002`. Update **Owner**, **Status**, and **Target** at each weekly review. Do not start implementation until the CR is approved and an implementation plan exists.

## Status model

| Status | Meaning |
|---|---|
| `PROPOSED` | In PRD, not approved for build |
| `APPROVED` | Scope/owner/target agreed |
| `IN PROGRESS` | Implementation underway |
| `BLOCKED` | Waiting on dependency/decision |
| `DONE` | Merged, verified, docs updated |
| `DEFERRED` | Intentionally postponed |

## Tracker

| CR | Title | Priority | Plan | Owner | Target | Status | Dependencies |
|---|---|---|---|---|---|---|---|
| CR-001 | MariiCAS approval queue + SLA | P1 | PLAN-008 | TBD | TBD | PROPOSED | CR-012, notifications |
| CR-002 | Refund approval + limits | P1 | PLAN-007 | TBD | TBD | PROPOSED | CR-012, wallet |
| CR-003 | POS discount limit 10% | P1 | PLAN-012 | TBD | TBD | PROPOSED | CR-012 |
| CR-004 | Deposit/withdrawal UI + runbook | P2 | PLAN-015 | TBD | TBD | PROPOSED | Finance policy |
| CR-005 | Stock decrement at payment | P1 | PLAN-010 | TBD | TBD | PROPOSED | Payment transaction |
| CR-006 | Partial payment + cash | P1 | PLAN-010 | TBD | TBD | PROPOSED | CR-012, finance |
| CR-007 | Subscription dunning 3x/7d | P1 | PLAN-009 | TBD | TBD | PROPOSED | CR-008, scheduler |
| CR-008 | Notification consent | P1 | PLAN-013 | TBD | TBD | PROPOSED | Legal, CR-012 |
| CR-009 | Magic token 24h one-time | P0 | PLAN-004 | TBD | TBD | PROPOSED | Auth flow |
| CR-010 | Partner entitlement | P0 | PLAN-005 | TBD | TBD | PROPOSED | Partner contract |
| CR-011 | KYC retention 7 years | P0 | PLAN-006 | TBD | TBD | PROPOSED | Legal policy |
| CR-012 | Audit trail | P0 | PLAN-003 | TBD | TBD | PROPOSED | None |
| CR-013 | On-call/escalation | P2 | PLAN-016 | TBD | TBD | PROPOSED | Ops approval |
| CR-014 | QBill source of truth | P1 | PLAN-011 | TBD | TBD | PROPOSED | QBill contract |
| CR-015 | KPI instrumentation | P1 | PLAN-014 | TBD | TBD | PROPOSED | Finance/ops targets |

## Phase view

### Phase 0 — readiness

- Confirm owner/target for all CRs.
- Confirm provider, QBill, partner, legal contacts.
- Backup and rollback window.

### Phase 1 — P0

- CR-012 audit trail **first**.
- CR-009 magic token.
- CR-010 partner entitlement.
- CR-011 KYC retention.

### Phase 2 — P1

- CR-001, CR-002, CR-003, CR-005, CR-006, CR-007, CR-008, CR-014, CR-015.

### Phase 3 — P2

- CR-004 deposit/withdrawal.
- CR-013 on-call/escalation.

## Weekly review agenda

1. Blocked CRs and decisions needed.
2. P0 progress and security review.
3. P1 progress and release window.
4. Docs/Notion updates.
5. Next week's targets.

## Governance

- One CR per branch/PR.
- No code until CR is `APPROVED`.
- Every PR links the CR and plan.
- `BIZ-011`/`BIZ-013` updated when behavior changes.
- Release uses `OPS-002` readiness checklist.

## Current blockers

| Blocker | CR | Owner | Next step |
|---|---|---|---|
| Provider signature scheme unknown | CR-010/CR-002 | Engineering + BPG | Confirm contract |
| QBill contract/credentials | CR-014 | Engineering + Finance | Confirm API access |
| Legal anchor for KYC retention | CR-011 | Legal/compliance | Confirm anchor |
| Consent legal basis | CR-008 | Legal | Confirm policy |
| Partner entitlement data | CR-010 | Partner/ops | Backfill list |

## Handoff

- **Inputs:** PRD-002, PLAN-002, BIZ-013.
- **Next:** assign owners at the weekly review; start Phase 0.
