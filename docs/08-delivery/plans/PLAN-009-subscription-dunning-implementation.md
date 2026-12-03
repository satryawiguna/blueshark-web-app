---
id: PLAN-009
title: Subscription dunning implementation plan
status: in-review
owner: architect
created: 2026-12-04
updated: 2026-12-04
related:
  - PRD-002
  - CR-007
  - BIZ-003
  - BIZ-013
notion_page_id: 42b0105c-d06a-81eb-9597-d6aa69d85a90
notion_url: https://app.notion.com/p/42b0105cd06a81eb9597d6aa69d85a90
---

# Subscription dunning implementation plan (CR-007)

## Summary

Add a bounded dunning policy for failed subscription debits: **retry 3 times within 7 days**, then **pause the subscription and notify the customer**. The current daily command can create a new request after a failure, but there is no attempt limit, retry schedule, or pause transition.

## Current state

- `app:request-payment` runs daily at 14:20.
- It skips a subscription only if a **pending** request exists; a failed request does not block the next attempt.
- No retry count, next retry time, or pause-on-final-failure.
- Debit callback marks the request paid/failed; subscription stays active on failure.

## Target design

### Data model (proposed)

Add to `subscriptions`:

| Column | Type | Notes |
|---|---|---|
| `dunning_attempts` | unsigned tinyint default 0 | Failed attempts in current cycle |
| `dunning_started_at` | timestamp nullable | First failure |
| `next_debit_at` | timestamp nullable | Next scheduled retry |
| `paused_reason` | string nullable | `dunning_exhausted`, manual, etc. |
| `last_debit_failure_at` | timestamp nullable | Diagnostics |

Use existing `status` `2` (pause) when dunning is exhausted.

### Policy

- Max **3 attempts** per cycle.
- Retry within **7 days**; schedule: T+0 (initial), T+2 days, T+4 days (example; confirm).
- On success: reset dunning counters.
- On final failure: set subscription `status = 2` (pause), `paused_reason = dunning_exhausted`, notify customer.
- Do not create a new request while a retry is scheduled.
- Ops can resume/pause manually.

### Scheduler

- Extend `app:request-payment` or add `app:process-dunning`.
- Select subscriptions with `next_debit_at <= now()` and active status.
- Create a request only if no pending request exists.
- On callback failure, increment attempts and set `next_debit_at`.
- On success, clear dunning fields.

## Application changes

| Area | Change |
|---|---|
| Schema/model | dunning fields/scopes |
| Command/scheduler | retry due selection |
| Debit callback | update counters/next retry/pause |
| Notifications | failed attempt + final pause |
| Admin | show attempts/next retry; manual resume |
| Audit | CR-012 |

## Customer communication

- Attempt failure: “We could not debit your subscription. We will retry on [date].”
- Final failure: “Your subscription has been paused after 3 failed attempts. Please update your payment method.”
- Resume: “Your subscription is active again.”

## Tests

- First failure schedules retry.
- Retry count increments; no more than 3 attempts.
- Success resets counters.
- Final failure pauses and notifies.
- No duplicate request while a retry is scheduled.
- Manual resume works.
- Audit rows exist.

## Rollout and rollback

1. Add schema/fields (no behavior change).
2. Backfill dunning counters to 0 for active subscriptions.
3. Enable scheduler in dry-run/report mode.
4. Enable retries.
5. Rollback: disable dunning flag; subscriptions remain active.

## Tasks

| ID | Task | Acceptance |
|---|---|---|
| T-01 | Schema/model | Migration reversible |
| T-02 | Retry scheduler | Due selection tests |
| T-03 | Callback counters | Attempt/pause tests |
| T-04 | Notifications | Attempt/final messages |
| T-05 | Admin visibility | Attempts/next retry/resume |
| T-06 | Tests/docs | P1 tests pass |

## Acceptance criteria

- [ ] Max 3 attempts within 7 days.
- [ ] No duplicate requests while retry scheduled.
- [ ] Success resets dunning.
- [ ] Final failure pauses and notifies.
- [ ] Ops can resume.
- [ ] Audit trail complete.

## Risks

| Risk | Mitigation |
|---|---|
| Retry charges customer incorrectly | Stop on success; idempotency |
| Customer confusion | Clear notifications |
| Scheduler overlap | Row lock + due check |
| Policy mismatch | Confirm retry days/times |

## Open questions

- [ ] Exact retry intervals (T+2/T+4?) and timezone.
- [ ] Pause or cancel after final failure?
- [ ] Is there a grace period before pause?
- [ ] Who can manually resume?
- [ ] Should retries pause during a customer dispute?

## Handoff

- **Inputs:** PRD-002, CR-007, BIZ-003, BIZ-013.
- **Next:** confirm retry policy → architect approval → implementer.
