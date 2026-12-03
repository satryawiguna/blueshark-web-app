---
id: BIZ-013
title: Business rules validation workbook
status: in-review
owner: planner
created: 2026-12-03
updated: 2026-12-03
related:
  - BIZ-010
  - BIZ-011
  - BIZ-001
  - BIZ-003
  - BIZ-004
notion_page_id: 42b0105c-d06a-81c6-9671-d8585a3f2785
notion_url: https://app.notion.com/p/42b0105cd06a81c69671d8585a3f2785
---

# Business rules validation workbook

## Purpose

Use this workbook in a workshop with the business owner. Each row is a decision the repository cannot answer on its own. Fill **Owner**, **Decision**, **Status**, and **Target date** during the session.

## Status legend

| Status | Meaning |
|---|---|
| `CONFIRMED` | Business confirms the current behavior is correct |
| `CHANGE` | Business wants different behavior; create a change request |
| `DEFER` | Not decided yet; assign owner/date |
| `REJECT` | Current behavior is wrong and must stop |

## A. Commercial rules

| ID | Decision needed | Current observed behavior | Owner | Status | Target |
|---|---|---|---|---|---|
| C-01 | Standard SOLO1 price | Default `278.00` via env; product price also used | TBD | TBD | TBD |
| C-02 | Counter-offer price | Default `2999.00` via env | TBD | TBD | TBD |
| C-03 | MariiCAS rebate amount | Set to standard amount on approval; 0 on rejection | TBD | TBD | TBD |
| C-04 | Who can approve/reject MariiCAS, and SLA | Any admin with action access; no SLA | TBD | TBD | TBD |
| C-05 | Counter-offer eligibility | Admin sends; customer accepts | TBD | TBD | TBD |
| C-06 | Tax rate and formula | `amount * TAX_RATE / 100`; default 0 | TBD | TBD | TBD |
| C-07 | Discount/surcharge limits | Fields exist; no limit/approval | TBD | TBD | TBD |
| C-08 | Payment modes and minimums | fpx, duitnow, revenue_monster; seeded minimums | TBD | TBD | TBD |
| C-09 | Refund policy (wallet vs original rail) | Refund to customer wallet; requires IDS wallet user | TBD | TBD | TBD |
| C-10 | Refund approval threshold | No threshold/approval observed | TBD | TBD | TBD |
| C-11 | Deposit/withdrawal lifecycle | Tables exist; no UI/flow observed | TBD | TBD | TBD |
| C-12 | Subscription price and prorate | Bill amount; first payment prorated | TBD | TBD | TBD |
| C-13 | RM 1.00 OTP adjustment | Code subtracts; comment says add | TBD | TBD | TBD |

## B. Operational rules

| ID | Decision needed | Current observed behavior | Owner | Status | Target |
|---|---|---|---|---|---|
| O-01 | KYC documents required | NRIC front/back + selfie for promo | TBD | TBD | TBD |
| O-02 | KYC verification owner/SLA | Admin uploads/edits; no verification queue/SLA | TBD | TBD | TBD |
| O-03 | Delivery ETA and status | No ETA/status self-service observed | TBD | TBD | TBD |
| O-04 | Stock decrement timing | Not visible in order flow | TBD | TBD | TBD |
| O-05 | Partial payment / cash at POS | Multiple payments possible; cash not in seeded modes | TBD | TBD | TBD |
| O-06 | Order cancellation/refund coupling | Status `-1` + fields; refund is separate | TBD | TBD | TBD |
| O-07 | Subscription dunning/retry | No retry policy observed | TBD | TBD | TBD |
| O-08 | Pause/cancel subscription | Service methods exist; no customer UI | TBD | TBD | TBD |
| O-09 | Billing calendar/timezone | Jobs at 14:10/14:20 daily | TBD | TBD | TBD |
| O-10 | Notification consent/opt-out | No consent model observed | TBD | TBD | TBD |
| O-11 | Magic-token lifetime/one-time use | 7 days; reusable | TBD | TBD | TBD |
| O-12 | Receipt link lifetime | 7-day signed URL | TBD | TBD | TBD |

## C. Access and governance

| ID | Decision needed | Current observed behavior | Owner | Status | Target |
|---|---|---|---|---|---|
| G-01 | Admin panel roles | `super_admin`/`sysadmin` only | TBD | TBD | TBD |
| G-02 | Resource-level permissions | Spatie + Shield; some policies legacy/empty | TBD | TBD | TBD |
| G-03 | Partner token model | Client token + `phone_no`; no entitlement binding | TBD | TBD | TBD |
| G-04 | Partner rate limits | 60/min API, 120/min callbacks | TBD | TBD | TBD |
| G-05 | KYC retention/deletion | Private storage; no retention policy | TBD | TBD | TBD |
| G-06 | Audit trail | No audit table observed | TBD | TBD | TBD |
| G-07 | Incident ownership/on-call | Not documented | TBD | TBD | TBD |
| G-08 | Provider signature verification | Not implemented for promo callback | TBD | TBD | TBD |
| G-09 | Payment reference uniqueness | Duplicate groups exist; no unique index | TBD | TBD | TBD |
| G-10 | Bill source of truth | Local bills; QBill edit broken | TBD | TBD | TBD |

## D. Metrics and targets

| ID | Decision needed | Current source | Owner | Status | Target |
|---|---|---|---|---|---|
| M-01 | Top 5 business KPIs | `BIZ-011` catalog | TBD | TBD | TBD |
| M-02 | Landing conversion target | No analytics | TBD | TBD | TBD |
| M-03 | Payment success target | Partial (payments) | TBD | TBD | TBD |
| M-04 | Subscription activation target | Partial | TBD | TBD | TBD |
| M-05 | Recurring debit success target | Partial | TBD | TBD | TBD |
| M-06 | KYC completion target | Partial | TBD | TBD | TBD |
| M-07 | Refund turnaround target | Partial | TBD | TBD | TBD |
| M-08 | Unreconciled amount tolerance | No reconciliation job | TBD | TBD | TBD |

## Validation log

| Date | Attendees | Decisions confirmed | Changes requested | Follow-ups |
|---|---|---|---|---|
|  |  |  |  |  |

## Sign-off

| Role | Name | Signature/date |
|---|---|---|
| Product owner |  |  |
| Finance lead |  |  |
| Operations lead |  |  |
| Engineering lead |  |  |

## How to use the output

1. `CONFIRMED` rows update `BIZ-011` status from inferred to observed policy.
2. `CHANGE` rows become PRD/candidate changes (not code changes yet).
3. `DEFER` rows get an owner and a date; do not assume behavior.
4. `REJECT` rows become risk/incident items with an owner.

## Open questions

- [ ] Who facilitates the workshop?
- [ ] Which decisions block the next release?
- [ ] Which decisions can be deferred?

## Evidence

- `BIZ-010`, `BIZ-011`
- `BIZ-001`, `BIZ-003`, `BIZ-004`
- `docs/07-security/SEC-001-threat-model.md`

## Handoff

- **Inputs used:** all business flows, RACI, rules/KPI catalog.
- **Decisions:** none yet; workbook is blank by design.
- **Next:** business workshop; then update `BIZ-011` and create change requests.
