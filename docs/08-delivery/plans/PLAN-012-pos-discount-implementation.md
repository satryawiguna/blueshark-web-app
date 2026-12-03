---
id: PLAN-012
title: POS discount limit implementation plan
status: in-review
owner: architect
created: 2026-12-04
updated: 2026-12-04
related:
  - PRD-002
  - CR-003
  - BIZ-002
  - BIZ-013
notion_page_id: 42b0105c-d06a-8187-af0d-e7d594c15fb3
notion_url: https://app.notion.com/p/42b0105cd06a8187af0de7d594c15fb3
---

# POS discount limit implementation plan (CR-003)

## Summary

Enforce the approved POS discount policy: salesperson may discount up to **10%**; above that requires an admin override with a reason. Record who approved and why.

## Current state

- `orders` has `discount_type`, `discount_value`, `total_discount`.
- Order line items also have discount fields.
- No limit, approval, or audit; discounts can be entered freely.

## Target design

### Rules

- Salesperson: maximum 10% total discount.
- Admin/super admin: may override above 10% with a reason.
- Discount cannot make the total negative.
- Every override is audited.

### Data model (proposed)

Add to `orders`:

| Column | Type | Notes |
|---|---|---|
| `discount_approved_by` | bigint nullable | Admin who approved |
| `discount_reason` | text nullable | Required for override |
| `discount_approved_at` | timestamp nullable | |

Use existing `discount_type`/`discount_value`/`total_discount`.

### UI

- POS discount input validates against the current user's limit.
- Above limit: show “Admin approval required”.
- Admin can approve inline or via an approval action.
- Receipt shows discount and approver (if any).

## Application changes

| Area | Change |
|---|---|
| POS validation | Limit by role |
| Order service | Recalculate totals |
| Admin override | Reason + audit |
| Receipt | Discount/approver |
| Audit | CR-012 |

## Security and controls

- Do not trust client-side validation; enforce server-side.
- Role check via Shield permission (`discount.override`).
- Require reason for override.
- Prevent negative totals.
- Audit before/after totals.

## Tests

- Salesperson ≤10% succeeds.
- Salesperson >10% is blocked.
- Admin override succeeds with reason.
- Override without reason fails.
- Totals remain correct.
- Audit row exists.
- Receipt shows discount.

## Rollout and rollback

1. Add permission + optional columns.
2. Enable server-side validation in shadow mode.
3. Enforce for salespeople.
4. Enable admin override.
5. Rollback: disable enforcement flag; keep data.

## Tasks

| ID | Task | Acceptance |
|---|---|---|
| T-01 | Permission | Shield role tests |
| T-02 | Schema | Migration reversible |
| T-03 | Validation | Limit tests |
| T-04 | Override UI | Reason + audit |
| T-05 | Receipt | Discount display |
| T-06 | Tests/docs | P1 tests pass |

## Acceptance criteria

- [ ] >10% blocked for salesperson.
- [ ] Admin override requires reason.
- [ ] Totals correct.
- [ ] Audit trail complete.
- [ ] Receipt shows discount/approver.

## Risks

| Risk | Mitigation |
|---|---|
| Sales friction | Clear message + quick admin approval |
| Bypass via API | Server-side enforcement |
| Wrong totals | Tests + audit |

## Open questions

- [ ] Is 10% per order or per line?
- [ ] Can admin override without limit?
- [ ] Are discounts allowed on promo orders?

## Handoff

- **Inputs:** PRD-002, CR-003, BIZ-002, BIZ-013.
- **Next:** confirm per-order/line policy → implementer.
