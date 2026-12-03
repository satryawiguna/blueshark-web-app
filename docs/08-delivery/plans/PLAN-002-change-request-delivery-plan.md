---
id: PLAN-002
title: Change request delivery plan
status: in-review
owner: planner
created: 2026-12-04
updated: 2026-12-04
related:
  - PRD-002
  - BIZ-013
  - BIZ-014
notion_page_id: 42b0105c-d06a-8104-9f86-f8618f82aa2c
notion_url: https://app.notion.com/p/42b0105cd06a81049f86f8618f82aa2c
---

# Change request delivery plan

## Summary

This plan sequences the 15 change requests in `PRD-002`. It starts with security/compliance controls, then money/operations, then process/UI. Each CR is delivered as its own branch, PR, tests, and documentation update.

## Guiding rules

- No code change starts until the CR scope is approved.
- One CR per PR; no mixed refactors.
- Additive migrations only; rollback defined before implementation.
- Security-sensitive CRs (P0) require a security review.
- Every CR updates `BIZ-011`/`BIZ-013` and the relevant docs.
- Feature-flag behavior changes where customers are affected.

## Phase 0 — Readiness

| Task | Output | Owner |
|---|---|---|
| Confirm CR owners and priority | RACI update | Product owner |
| Confirm provider/QBill contracts | Written contract notes | Engineering/Finance |
| Back up production data | Restore point | Ops |
| Agree release/rollback windows | Calendar | Ops |

**Gate:** owners, contracts, and rollback plan are confirmed.

## Phase 1 — P0 security, privacy, and governance

| CR | Why first | Depends on | Gate |
|---|---|---|---|
| CR-012 Audit trail | Required by refund/price/status/access changes | None | Audit rows + tests |
| CR-009 Magic token 24h one-time | Reduces account takeover | Auth flow | Replay/expiry tests |
| CR-010 Partner entitlement | Prevents cross-customer exposure | Partner onboarding | IDOR/entitlement tests |
| CR-011 KYC retention 7 years | Privacy/compliance | Legal policy | Deletion/legal-hold tests |

**Gate:** security review, data migration validated, no PII in logs, rollback tested.

## Phase 2 — P1 money and operations

| CR | Why now | Depends on | Gate |
|---|---|---|---|
| CR-002 Refund approval | Financial control | CR-012 | Role/threshold tests |
| CR-001 MariiCAS SLA | Approval queue health | CR-012 | SLA report |
| CR-003 POS discount limit | Margin control | CR-012 | Limit/override tests |
| CR-005 Stock at payment | Prevent overselling | Payment transaction | Concurrency test |
| CR-006 Partial + cash | POS completeness | CR-012 | Payment breakdown tests |
| CR-007 Dunning | Recover failed debits | Scheduler, CR-008 | Retry/pause tests |
| CR-008 Notification consent | Compliance | CR-012 | Opt-out tests |
| CR-014 QBill source | Plan integrity | QBill contract | Sync tests |
| CR-015 KPI instrumentation | Measure outcomes | Finance/ops | Dashboard + targets |

**Gate:** each CR passes Pint, PHPStan, Pest; manual smoke; release notes.

## Phase 3 — P2 process/UI

| CR | Why later | Depends on | Gate |
|---|---|---|---|
| CR-004 Deposit/withdrawal UI | Needs policy/runbook | Finance policy | Ops sign-off |
| CR-013 On-call/escalation | Process, not code | Ops | Published rota/runbook |

**Gate:** runbook approved and used in an incident drill.

## Dependency graph

```mermaid
flowchart LR
  A[CR-012 Audit] --> B[CR-002 Refund]
  A --> C[CR-001 MariiCAS]
  A --> D[CR-003 Discount]
  A --> E[CR-006 Partial/cash]
  F[CR-008 Consent] --> G[CR-007 Dunning]
  H[CR-010 Partner] --> I[Partner contract]
  J[CR-014 QBill] --> K[QBill contract]
  L[CR-009 Magic token] --> M[Auth flow]
  N[CR-011 KYC retention] --> O[Legal policy]
  P[CR-005 Stock] --> Q[Payment transaction]
  R[CR-015 KPI] --> S[Targets]
```

## Timeline (proposed)

| Window | Focus |
|---|---|
| Week 1 | Phase 0 + CR-012 audit |
| Week 2–3 | CR-009, CR-010, CR-011 |
| Week 4–6 | CR-002, CR-001, CR-003, CR-005 |
| Week 7–8 | CR-006, CR-007, CR-008, CR-014 |
| Week 9 | CR-015, CR-004, CR-013 |

Adjust after owner/contract confirmation.

## Definition of Done (per CR)

- [ ] CR scope and acceptance criteria approved.
- [ ] Implementation plan and rollback defined.
- [ ] Tests: happy path, validation, authz, failure.
- [ ] Pint, PHPStan, Pest pass.
- [ ] Security review for P0.
- [ ] Docs and Notion updated.
- [ ] Release notes and monitoring.
- [ ] `BIZ-011`/`BIZ-013` status updated.

## Risks

| Risk | Mitigation |
|---|---|
| P0 work blocked by partner/QBill contracts | Start contract conversations in Week 1 |
| Audit schema changes late | Land CR-012 first |
| Data migration errors | Dry run + backup + rollback |
| Scope creep | One CR per PR; defer open items |
| Customer disruption | Feature flags and staged rollout |

## Open items

- [ ] Who owns each CR?
- [ ] What are the target dates?
- [ ] Are provider/QBill contracts available?
- [ ] Which CRs can run in parallel?
- [ ] What is the release cadence?

## Handoff

- **Inputs used:** `PRD-002`, `BIZ-013`, `BIZ-014`.
- **Decisions:** phased delivery; audit first.
- **Next:** assign owners and start Phase 0; create one implementation task per CR.
