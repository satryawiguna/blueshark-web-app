---
id: BIZ-013
title: Business rules validation workbook
status: in-review
owner: planner
created: 2026-12-03
updated: 2026-12-04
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

## Session summary

| Field | Value |
|---|---|
| Session date | 2026-12-03 |
| Facilitator | AI-assisted documentation session |
| Participants | Business owner (answers in session) |
| Decisions confirmed | 20 |
| Decisions deferred | Open items marked below |
| Formal sign-off | Pending signatures |

**Status legend:** `CONFIRMED` = current behavior accepted; `CHANGE` = approved but requires implementation; `DEFER` = no decision yet; `OPEN` = technical/evidence gap.

## A. Commercial decisions

| ID | Decision | Approved decision | Current behavior | Status |
|---|---|---|---|---|
| C-01 | SOLO1 standard price | **RM278** | Default `278.00` via env | CONFIRMED |
| C-02 | Counter-offer price | **RM2,999** | Default `2999.00` via env | CONFIRMED |
| C-03 | MariiCAS rebate | Standard amount on approval; 0 on rejection | Implemented | CONFIRMED |
| C-04 | MariiCAS approval owner/SLA | **Admin ops, 1 business day** | Any admin; no SLA | CHANGE |
| C-05 | Counter-offer eligibility | **Deferred** | Admin sends; customer accepts | DEFER |
| C-06 | Tax rate | **0%** | Default `TAX_RATE=0` | CONFIRMED |
| C-07 | POS discount limit | **Salesperson up to 10%; above that admin** | No limit/approval | CHANGE |
| C-08 | Payment modes/minimums | **Deferred** | fpx, duitnow, revenue_monster | DEFER |
| C-09 | Refund destination | **Wallet only** | Wallet refund | CONFIRMED |
| C-10 | Refund approval | **Finance lead, no limit; super admin for exceptions** | No threshold/approval | CHANGE |
| C-11 | Deposit/withdrawal | **Still active; UI + runbook required** | Tables exist; no UI/flow | CHANGE |
| C-12 | Subscription prorate | **Current formula confirmed** | `bill / days * remaining days` | CONFIRMED |
| C-13 | RM 1.00 OTP adjustment | **Subtract RM1 when OTP has not been set** | Code subtracts | CONFIRMED |

## B. Operational decisions

| ID | Decision | Approved decision | Current behavior | Status |
|---|---|---|---|---|
| O-01 | Required KYC documents | **Deferred** | NRIC front/back + selfie | DEFER |
| O-02 | KYC verification owner/SLA | **Deferred** | Admin uploads/edits; no SLA | DEFER |
| O-03 | Delivery ETA/status | **Deferred** | No self-service ETA | DEFER |
| O-04 | Stock decrement | **At successful payment** | Not enforced in order flow | CHANGE |
| O-05 | Partial payment/cash | **Both allowed** | Partial possible; cash not seeded | CHANGE |
| O-06 | Cancellation/refund coupling | **Deferred** | Status `-1`; refund separate | DEFER |
| O-07 | Subscription dunning | **Retry 3x in 7 days, then pause + notify** | No retry policy | CHANGE |
| O-08 | Pause/cancel subscription | **Deferred** | Service methods; no customer UI | DEFER |
| O-09 | Billing calendar/timezone | **Deferred** | Jobs at 14:10/14:20 daily | DEFER |
| O-10 | Notification consent | **Opt-in per channel + opt-out** | No consent model | CHANGE |
| O-11 | Magic token | **24 hours, one-time** | 7 days, reusable | CHANGE |
| O-12 | Receipt link | **7 days** | 7-day signed URL | CONFIRMED |

## C. Access and governance decisions

| ID | Decision | Approved decision | Current behavior | Status |
|---|---|---|---|---|
| G-01 | Admin panel roles | **super_admin/sysadmin** | Not implemented — any authenticated user can enter | CONFIRMED |
| G-02 | Resource permissions | **Deferred** | Spatie + Shield; some gaps | DEFER |
| G-03 | Partner entitlement | **Token per partner + customer verification** | Client token + phone | CHANGE |
| G-04 | Rate limits | **API 60/min; callbacks 120/min** | Not implemented — no throttle middleware | CONFIRMED |
| G-05 | KYC retention | **7 years** | No policy | CHANGE |
| G-06 | Audit trail | **Refund, price, status, access** | No audit table | CHANGE |
| G-07 | Incident on-call | **Business hours + escalation** | Not documented | CHANGE |
| G-08 | Provider signature | **Engineering to define** | Not implemented | OPEN |
| G-09 | Payment reference uniqueness | **Clean duplicates, then enforce unique index** | Duplicate groups exist | OPEN |
| G-10 | Bill source of truth | **QBill** | Local bills; QBill edit broken | CHANGE |

## D. Metrics

| ID | Decision | Approved decision | Status |
|---|---|---|---|
| M-01 | Priority KPIs | **Landing conversion, MariiCAS upload/approval, payment success, subscription activation, recurring debit success, KYC completion, refund turnaround, unreconciled amount** | CONFIRMED |
| M-02 | Targets | **TBD per KPI** | DEFER |
| M-03 | Review cadence | **Deferred** | DEFER |

> Eight KPIs were selected. The catalog recommends starting with five; the business chose all eight. Assign targets in the next finance/ops review.

## Open items

| ID | Item | Owner | Next step |
|---|---|---|---|
| OPEN-01 | Provider callback signature scheme | Engineering + BPG | Confirm provider contract |
| OPEN-02 | Duplicate payment reference cleanup | Engineering + Finance | Identify duplicates, then migration |
| OPEN-03 | Delivery ETA/status | Ops | Define customer-facing status |
| OPEN-04 | Counter-offer eligibility | Admin/Sales | Define criteria |
| OPEN-05 | KYC verification SLA | Admin ops | Set SLA and queue |
| OPEN-06 | Pause/cancel policy | Business owner | Define customer policy |
| OPEN-07 | Billing calendar/timezone | Finance | Confirm 14:10/14:20 schedule |
| OPEN-08 | KPI targets | Finance/owner | Set per KPI |
| OPEN-09 | QBill implementation | Engineering | Restore/implement service |
| OPEN-10 | Payment modes/minimums | Finance | Confirm active modes |

## Validation log

| Date | Attendees | Decisions confirmed | Changes requested | Follow-ups |
|---|---|---|---|---|
| 2026-12-03 | Business owner (session) | 20 | 10 CHANGE items | 10 OPEN items |

## Sign-off

| Role | Name | Signature/date |
|---|---|---|
| Product owner |  |  |
| Finance lead |  |  |
| Operations lead |  |  |
| Engineering lead |  |  |

## How to use the output

1. `CONFIRMED` rows are policy; update `BIZ-011` validation status.
2. `CHANGE` rows become PRD/candidate changes; do not implement without a separate task.
3. `DEFER` rows stay open with an owner/date.
4. `OPEN` rows need engineering/provider evidence before a decision.

## Evidence

- `BIZ-010`, `BIZ-011`
- `BIZ-001`, `BIZ-003`, `BIZ-004`
- `docs/07-security/SEC-001-threat-model.md`

## Handoff

- **Inputs used:** all business flows, RACI, rules/KPI catalog.
- **Decisions:** 20 confirmed/change decisions; 10 open items.
- **Next:** update `BIZ-011`, create change requests for `CHANGE` rows, set KPI targets.
