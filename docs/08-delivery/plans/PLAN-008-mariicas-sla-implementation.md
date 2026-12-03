---
id: PLAN-008
title: MariiCAS approval SLA implementation plan
status: in-review
owner: architect
created: 2026-12-04
updated: 2026-12-04
related:
  - PRD-002
  - CR-001
  - BIZ-001
  - BIZ-013
notion_page_id: 42b0105c-d06a-81f3-8cf0-c9551b9fab2e
notion_url: https://app.notion.com/p/42b0105cd06a81f38cf0c9551b9fab2e
---

# MariiCAS approval SLA implementation plan (CR-001)

## Summary

Make the MariiCAS review queue operational: record submission/review timestamps, assign Admin ops, enforce a 1-business-day SLA, and report aging. Approval/rejection already exists; it lacks timestamps, queue behavior, and ownership.

## Current state

- `PromoSoloResource` actions: set has/not have MariiCAS, view QR, approve, reject, send counter offer.
- Approve sets `marii_cas_approved = 1` and rebate; reject sets `-1` and rebate 0.
- No submitted/reviewed timestamps, reviewer identity, or SLA.
- Any admin with action access can review.

## Target design

### Data model (proposed)

Add to `promo_solo`:

| Column | Type | Notes |
|---|---|---|
| `mariicas_submitted_at` | timestamp nullable | When QR/eligibility submitted |
| `mariicas_reviewed_at` | timestamp nullable | Approve/reject time |
| `mariicas_reviewed_by` | bigint nullable | Admin user |
| `mariicas_rejection_reason` | text nullable | Customer/ops context |
| `mariicas_sla_due_at` | timestamp nullable | Submitted + 1 business day |

Backfill:
- `mariicas_submitted_at` from `created_at`/`updated_at` where evidence exists; otherwise leave null and flag.
- Do not invent review timestamps.

### Queue

- Filament table sorted by `mariicas_submitted_at` ascending, then ID.
- Badges: `On time`, `Due soon`, `Breached`.
- Filters: unassigned, pending, breached, channel.
- Only Admin ops can approve/reject; super admin override.

### Notifications

- Admin ops notified on new submission.
- Daily aging digest for breached/due-soon.
- Customer notified on approve/reject (already exists).

### Reporting

- Approval time = reviewed_at - submitted_at.
- SLA compliance %.
- Queue age distribution.
- Reviewer workload.

## Application changes

| Area | Change |
|---|---|
| Schema/model | timestamps, reviewer, SLA |
| Filament queue | sort/filter/badges/actions |
| Policy | Admin ops approve/reject |
| Notifications | new/aging |
| Report | approval time/SLA |
| Audit | CR-012 |

## Business rules

- SLA: **1 business day** from submission.
- Business hours/timezone: **TBD** (open question).
- Rejection requires a reason.
- Admin ops owns the queue; super admin can override.

## Tests

- Submission sets timestamp/SLA due.
- Approve/reject sets reviewer + reviewed_at.
- Queue order and SLA badges.
- Breach filter/report.
- Unauthorized role cannot approve/reject.
- Rejection requires reason.
- Audit rows exist.

## Rollout and rollback

1. Add schema (no behavior change).
2. Backfill submitted timestamps where safe; report unknowns.
3. Enable queue/SLA display.
4. Enable role restriction.
5. Rollback: disable SLA display/role flag; keep data.

## Tasks

| ID | Task | Acceptance |
|---|---|---|
| T-01 | Schema/model | Migration reversible |
| T-02 | Backfill report | Unknowns listed |
| T-03 | Queue UI | Sort/filter/badges |
| T-04 | Role/policy | Admin ops only |
| T-05 | Notifications | New/aging |
| T-06 | Report | SLA % and age |
| T-07 | Tests/docs | P1 tests pass |

## Acceptance criteria

- [ ] Timestamps and reviewer are recorded.
- [ ] Queue is sorted by age with SLA badges.
- [ ] 1-business-day SLA is visible/reported.
- [ ] Admin ops owns approval; super admin override.
- [ ] Rejection reason is required.
- [ ] Customer notifications still send.

## Risks

| Risk | Mitigation |
|---|---|
| Missing historical timestamps | Backfill report + nulls |
| SLA timezone ambiguity | Confirm business hours/timezone |
| Reviewer bottleneck | Escalation + daily digest |
| Role confusion | Shield permission + docs |

## Open questions

- [ ] What defines a business day (Mon–Fri? holidays? timezone)?
- [ ] Who is in the Admin ops group?
- [ ] Is rejection reason mandatory for all rejects?
- [ ] What happens when SLA is breached?

## Handoff

- **Inputs:** PRD-002, CR-001, BIZ-001, BIZ-013.
- **Next:** confirm business hours → architect approval → implementer.
