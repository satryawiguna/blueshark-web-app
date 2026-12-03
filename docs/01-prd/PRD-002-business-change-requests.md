---
id: PRD-002
title: Business change requests from the validation session
status: in-review
owner: planner
created: 2026-12-04
updated: 2026-12-04
related:
  - BIZ-013
  - BIZ-011
  - BIZ-010
  - BIZ-014
  - BIZ-015
notion_page_id: 42b0105c-d06a-8168-b40d-c2adadf07f30
notion_url: https://app.notion.com/p/42b0105cd06a8168b40dc2adadf07f30
---

# Business change requests from the validation session

## Summary

The 2026-12-03 validation session produced 20 decisions. This PRD turns the approved changes into **15 actionable change requests**. The workbook marked 10 rows as `CHANGE`; several rows bundle multiple changes, so they are split here.

No code is changed by this document. Each CR needs its own implementation task, tests, and review.

## Source of decisions

- `BIZ-013` — validation workbook (20 decisions, 10 open items)
- `BIZ-011` — business rules and KPI catalog
- `BIZ-010` — RACI and decision rights
- `BIZ-014` — operational exceptions/runbook
- `BIZ-015` — executive summary

## Prioritization

| Priority | Meaning | CRs |
|---|---|---|
| **P0** | Security, privacy, or access risk | CR-009, CR-010, CR-011, CR-012 |
| **P1** | Money, revenue, or core operations | CR-001, CR-002, CR-003, CR-005, CR-006, CR-007, CR-008, CR-014, CR-015 |
| **P2** | Process/UI improvements | CR-004, CR-013 |

## Change requests

### CR-001 — MariiCAS approval queue and SLA

**Decision:** Admin ops owns MariiCAS approval with a **1 business day** SLA.

**Current:** Any admin with action access can approve/reject; no queue timestamp or SLA.

**Desired:**
- Record submitted/approved/rejected timestamps.
- Show an approval queue sorted by age.
- Notify Admin ops of new submissions and aging items.
- Report approval time.

**Acceptance criteria:**
- [ ] Each MariiCAS submission has a submitted timestamp.
- [ ] Approval/rejection records actor and timestamp.
- [ ] Queue shows age and SLA breach.
- [ ] SLA report exists.
- [ ] Customer receives approval/rejection notification.

**Dependencies:** CR-012 (audit), notification templates.
**Out of scope:** Changing eligibility rules.
**Priority:** P1.

### CR-002 — Refund approval and limits

**Decision:** Refunds go to the wallet; **Finance lead** approves without a limit; super admin for exceptions.

**Current:** Refund action has no approval threshold or role restriction.

**Desired:**
- Restrict refund action to Finance lead/super admin.
- Record approver, reason, amount, and provider reference.
- Handle provider failure/retry.

**Acceptance criteria:**
- [ ] Unauthorized roles cannot initiate a refund.
- [ ] Every refund records approver and reason.
- [ ] Failed refunds remain visible and retryable.
- [ ] Refund report shows status/age.

**Dependencies:** CR-012, wallet API.
**Priority:** P1.

### CR-003 — POS discount limit

**Decision:** Salesperson may discount up to **10%**; above that requires admin.

**Current:** Discount fields exist; no limit or approval.

**Desired:**
- Validate discount percentage at POS.
- Require admin override above 10%.
- Record actor and reason.
- Show discount in order/receipt.

**Acceptance criteria:**
- [ ] >10% is blocked for salesperson.
- [ ] Admin override is recorded.
- [ ] Order totals remain correct.
- [ ] Audit entry exists.

**Dependencies:** CR-012.
**Priority:** P1.

### CR-004 — Deposit and withdrawal operations

**Decision:** Deposit/withdrawal remain **active** and need UI + runbook.

**Current:** Tables exist; no Filament/Livewire flow observed.

**Desired:**
- Define lifecycle/statuses.
- Add back-office screens or a documented manual process.
- Link deposits to payments/withdrawals.
- Add runbook and reconciliation checks.

**Acceptance criteria:**
- [ ] Lifecycle is documented.
- [ ] Ops can create/view/apply/return a deposit.
- [ ] Ops can create/view a withdrawal.
- [ ] Ledger/report reconciles.
- [ ] Runbook exists.

**Dependencies:** Finance policy.
**Priority:** P2.

### CR-005 — Stock decrement at successful payment

**Decision:** Stock decrements at **successful payment**.

**Current:** No atomic stock reservation/decrement visible in the order flow.

**Desired:**
- Decrement stock transactionally after payment success.
- Prevent negative stock.
- Handle refunds/cancellations per policy.

**Acceptance criteria:**
- [ ] Stock decrements exactly once per paid order.
- [ ] Concurrent payments do not oversell.
- [ ] Failed payments do not decrement.
- [ ] Cancellation/refund policy is defined and tested.

**Dependencies:** Payment transaction, inventory policy.
**Priority:** P1.

### CR-006 — Partial payment and cash

**Decision:** Partial payment and cash are **allowed** at POS.

**Current:** Multiple payments are possible; cash is not in seeded payment modes.

**Desired:**
- Add cash as a payment mode.
- Allow partial payments with a clear remaining balance.
- Record cashier/actor.
- Print receipt with payment breakdown.

**Acceptance criteria:**
- [ ] Cash payment can be recorded.
- [ ] Partial payment shows balance.
- [ ] Order cannot complete while balance remains unless approved.
- [ ] Receipt shows all payments.

**Dependencies:** Finance policy, CR-012.
**Priority:** P1.

### CR-007 — Subscription dunning

**Decision:** Retry **3x within 7 days**, then **pause + notify**.

**Current:** No retry policy observed; failed requests remain failed.

**Desired:**
- Schedule retries at defined intervals.
- Stop after 3 failures.
- Pause subscription and notify customer.
- Record attempts and outcome.

**Acceptance criteria:**
- [ ] Retry schedule is implemented.
- [ ] Exactly 3 attempts max.
- [ ] Subscription pauses after final failure.
- [ ] Customer is notified.
- [ ] Ops report shows failed/locked subscriptions.

**Dependencies:** Scheduler, CR-008.
**Priority:** P1.

### CR-008 — Notification consent

**Decision:** **Opt-in per channel + opt-out** for WhatsApp/SMS/push.

**Current:** No consent model observed.

**Desired:**
- Capture channel consent.
- Honor opt-out immediately.
- Keep transactional messages compliant.
- Record consent source/time.

**Acceptance criteria:**
- [ ] Consent is stored per channel.
- [ ] Opt-out blocks non-transactional sends.
- [ ] Transactional messages still send where legally allowed.
- [ ] Consent audit exists.

**Dependencies:** CR-012.
**Priority:** P1.

### CR-009 — Magic token 24 hours, one-time

**Decision:** Magic login token is valid for **24 hours** and **single-use**.

**Current:** 7 days, reusable.

**Desired:**
- Reduce lifetime to 24 hours.
- Invalidate after first successful login.
- Reject expired/used tokens with a clear recovery path.

**Acceptance criteria:**
- [ ] Token expires after 24 hours.
- [ ] Second use is rejected.
- [ ] Expired/used token shows recovery guidance.
- [ ] Existing links are handled during rollout.

**Dependencies:** Auth flow, notification templates.
**Priority:** P0.

### CR-010 — Partner API entitlement

**Decision:** **Token per partner + customer verification**.

**Current:** Client token + arbitrary `phone_no`.

**Desired:**
- Bind token to a partner.
- Verify customer entitlement/phone ownership.
- Log partner access.
- Version/deprecate the current endpoint if needed.

**Acceptance criteria:**
- [ ] Partner cannot query an unentitled customer.
- [ ] Token rotation/revocation is supported.
- [ ] Access is audited.
- [ ] Contract/versioning is documented.
- [ ] Rate limits remain.

**Dependencies:** Partner onboarding, API contract.
**Priority:** P0.

### CR-011 — KYC retention 7 years

**Decision:** Retain KYC for **7 years**, then delete.

**Current:** Private storage; no retention/deletion policy.

**Desired:**
- Define retention clock and legal hold.
- Add deletion job/report.
- Handle account deletion requests.
- Document access.

**Acceptance criteria:**
- [ ] Retention policy is documented.
- [ ] Expired files are deleted or anonymized.
- [ ] Legal hold overrides deletion.
- [ ] Deletion is audited.
- [ ] Customer request process exists.

**Dependencies:** Compliance/legal.
**Priority:** P0.

### CR-012 — Audit trail

**Decision:** Audit **refund, price, status, and access** changes.

**Current:** No audit table/package observed.

**Desired:**
- Append-only audit records: actor, action, target, before/after, timestamp, source.
- Cover refunds, discounts/prices, order/subscription status, roles/access.
- Provide a back-office view/export.

**Acceptance criteria:**
- [ ] Sensitive actions write audit rows.
- [ ] Audit rows are immutable to normal users.
- [ ] Search/export exists.
- [ ] Tests cover each action.
- [ ] Retention aligns with policy.

**Dependencies:** None.
**Priority:** P0.

### CR-013 — On-call and escalation

**Decision:** **Business hours + escalation** for S1/S2.

**Current:** Not documented.

**Desired:**
- Publish on-call rota/contacts.
- Define escalation for after-hours.
- Link to `BIZ-014` runbooks.
- Record incident log.

**Acceptance criteria:**
- [ ] Rota and contacts exist.
- [ ] Escalation path is documented.
- [ ] Incident log is used.
- [ ] Post-incident review for S1/S2.

**Dependencies:** Ops.
**Priority:** P2.

### CR-014 — QBill as source of truth

**Decision:** **QBill** is the source of truth for bills/plans.

**Current:** Local `bills` table; `QBillService` missing; edit path broken.

**Desired:**
- Restore/implement QBill integration.
- Sync create/update/delete.
- Show sync status/errors.
- Define local cache/fallback.

**Acceptance criteria:**
- [ ] Create/update/delete sync with QBill.
- [ ] Local record reflects QBill.
- [ ] Sync failures are visible and retryable.
- [ ] Tests cover success/failure.
- [ ] Runbook exists.

**Dependencies:** QBill credentials/API.
**Priority:** P1.

### CR-015 — KPI instrumentation

**Decision:** Track 8 priority KPIs: landing conversion, MariiCAS upload/approval, payment success, subscription activation, recurring debit success, KYC completion, refund turnaround, unreconciled amount.

**Current:** No product analytics; reports only.

**Desired:**
- Define events/metrics and sources.
- Add instrumentation without PII.
- Build a dashboard.
- Set targets with owners.

**Acceptance criteria:**
- [ ] Each KPI has a definition, source, owner, target.
- [ ] Dashboard refreshes on a defined cadence.
- [ ] No PII in events.
- [ ] Targets are approved.

**Dependencies:** Finance/ops.
**Priority:** P1.

## Cross-cutting requirements

- **Audit** every CR that changes money, price, status, or access.
- **Feature flags** for rollout where behavior changes.
- **Data migrations** must be additive and reversible.
- **Tests** for happy path, validation, authz, and failure.
- **Docs/Notion** updated per CR.
- **No code change** without an approved CR and a separate implementation task.

## Rollout

1. Approve CR scope and owner.
2. Write implementation plan (`PLAN-002`).
3. Implement one CR per PR.
4. Run Pint, PHPStan, Pest, and manual smoke tests.
5. Update `BIZ-011`/`BIZ-013` status and release notes.

## Risks

| Risk | Mitigation |
|---|---|
| Scope creep across 15 CRs | One CR per PR; explicit out-of-scope |
| Conflicting rules | `BIZ-013` is the decision source |
| Partner/QBill dependencies | Confirm contracts before implementation |
| Data migration mistakes | Backups, dry runs, rollback |

## Open items (not in this PRD)

Provider signature scheme, duplicate payment-reference cleanup, delivery ETA/status, counter-offer eligibility, KYC verification SLA, pause/cancel policy, billing calendar/timezone, KPI targets, payment mode minimums.

## Handoff

- **Inputs used:** `BIZ-013`, `BIZ-011`, `BIZ-010`, `BIZ-014`, `BIZ-015`.
- **Decisions:** 15 CRs prioritized.
- **Next:** `PLAN-002` for sequencing; then one implementation task per CR.
