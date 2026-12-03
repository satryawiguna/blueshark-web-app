---
id: PLAN-010
title: POS stock and payment modes implementation plan
status: in-review
owner: architect
created: 2026-12-04
updated: 2026-12-04
related:
  - PRD-002
  - CR-005
  - CR-006
  - BIZ-002
  - BIZ-013
notion_page_id: 42b0105c-d06a-8172-bc40-fd6d8830f993
notion_url: https://app.notion.com/p/42b0105cd06a8172bc40fd6d8830f993
---

# POS stock and payment modes implementation plan (CR-005 + CR-006)

## Summary

Implement two POS decisions: stock decrements at **successful payment**, and **partial payment + cash** are allowed. They are combined because both affect order completion and payment recording.

## Current state

- `products.stock` and `accessories.stock` exist; no atomic decrement in the order flow.
- Payment modes seeded: fpx, duitnow, revenue_monster. Cash is not a mode.
- Multiple payment rows are possible; the order completion rule is not enforced.
- Receipts show payment information but not a cash/partial breakdown.

## Target design

### Payment modes

- Add a `cash` mode (seeder/admin) with clear labeling.
- Record `payment_mode_code`, amount, cashier/actor, and reference for cash.
- Keep provider modes unchanged.

### Partial payment

- Order has a derived balance = `total_w_tax - sum(non-refunded payments)`.
- Allow multiple payments.
- Completion rule: order may complete only when balance is zero, unless an authorized override is recorded.
- Receipt shows all payments and remaining balance (if any).

### Stock

- Decrement stock **transactionally when payment succeeds**, exactly once.
- Use row locks/atomic update; prevent negative stock.
- If payment fails, no decrement.
- Refund/cancellation restock policy must be defined (open question).
- Show stock state/errors at POS.

## Data model (proposed)

| Change | Purpose |
|---|---|
| Add `cash` to `payment_modes` | Cash payments |
| Optional `inventory_movements` table | Audit stock changes (in/out, order, actor, reason) |
| Optional `orders.stock_deducted_at` | Idempotency marker |
| Optional `orders.completed_by`/`override_reason` | Partial-payment override |

`products.stock`/`accessories.stock` remain the current balance; movements provide history.

## Application changes

| Area | Change |
|---|---|
| POS payment step | cash option, partial balance, validation |
| Payment success | transactional stock decrement |
| Order completion | balance/override rule |
| Receipt | payment breakdown |
| Admin | stock movement view, override reason |
| Audit | CR-012 |

## Concurrency and idempotency

- Lock the product/accessory row or use `decrement` with a `where stock >= qty` guard.
- Mark the order as stock-deducted to avoid double decrement on callback retry.
- Use a DB transaction around payment + stock.

## Tests

- Cash payment records correctly.
- Partial payment shows balance and blocks completion.
- Authorized override completes with reason.
- Stock decrements once on payment success.
- Failed payment does not decrement.
- Concurrent payments do not oversell.
- Refund/cancel restock follows policy.
- Receipt shows breakdown.

## Rollout and rollback

1. Add cash mode + optional schema (no behavior change).
2. Enable cash at POS.
3. Enable stock decrement behind a flag; monitor.
4. Enable partial-payment completion rule.
5. Rollback: disable flags; stock balances remain.

## Tasks

| ID | Task | Acceptance |
|---|---|---|
| T-01 | Cash mode | Seeded/active, tests |
| T-02 | Payment breakdown | Receipt/balance tests |
| T-03 | Stock decrement | Transaction/concurrency tests |
| T-04 | Completion rule | Partial/override tests |
| T-05 | Admin/audit | Movement view + audit |
| T-06 | Docs/runbook | Ops steps |

## Acceptance criteria

- [ ] Cash can be recorded.
- [ ] Partial payments show balance.
- [ ] Completion requires zero balance or override.
- [ ] Stock decrements exactly once on success.
- [ ] No overselling under concurrency.
- [ ] Receipt shows all payments.
- [ ] Restock policy is documented.

## Risks

| Risk | Mitigation |
|---|---|
| Overselling | Atomic decrement + locks |
| Double decrement | Idempotency marker |
| Cash reconciliation | Cashier/reference + report |
| Inconsistent completion | Balance rule + override |

## Open questions

- [ ] Restock on cancellation/refund: automatic or manual?
- [ ] Can a salesperson override a remaining balance?
- [ ] Is cash counted in the same reconciliation report?
- [ ] Do we need an inventory movement ledger?
- [ ] Are stock quantities per colour/variant?

## Handoff

- **Inputs:** PRD-002, CR-005/006, BIZ-002, BIZ-013.
- **Next:** confirm restock/override policy → architect approval → implementer.
