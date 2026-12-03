---
id: BIZ-016
title: Business rules validation pack
status: in-review
owner: planner
created: 2026-12-03
updated: 2026-12-03
related:
  - BIZ-011
  - BIZ-013
  - BIZ-015
notion_page_id: 42b0105c-d06a-81b6-8be6-cf96da10fa3b
notion_url: https://app.notion.com/p/42b0105cd06a81b68be6cf96da10fa3b
---

# Business rules validation pack

## Purpose

A 60–90 minute workshop pack for the highest-impact decisions. Use `BIZ-013` for the full workbook; this pack is the shortlist that unblocks delivery.

## Pre-read

- `BIZ-000` — context and glossary
- `BIZ-011` — rules and KPI catalog
- `BIZ-015` — executive summary

## Agenda (90 minutes)

| Time | Topic | Output |
|---|---|---|
| 10 min | Context and current state | Shared understanding |
| 20 min | Commercial rules | Price/rebate/refund decisions |
| 20 min | Subscription rules | Prorate/dunning/OTP decisions |
| 15 min | Operations and KYC | Approval/SLA/retention decisions |
| 15 min | Access and partner | Entitlement/roles decisions |
| 10 min | KPIs and next steps | Top 5 KPIs + owners |

## Top decisions

| # | Decision | Current behavior | Recommended default | If undecided |
|---|---|---|---|---|
| 1 | SOLO1 standard price | `278` env default | Confirm the commercial price | Promo pricing inconsistent |
| 2 | Counter-offer price | `2999` env default | Confirm eligibility + price | Customer/ops confusion |
| 3 | MariiCAS approval owner/SLA | Any admin with action | Assign owner + 1 business day | Queue aging |
| 4 | Refund policy and limit | Wallet refund, no threshold | Threshold + approver | Finance risk |
| 5 | First-payment prorate + RM 1.00 OTP | Code subtracts RM 1.00 | Confirm formula and direction | Wrong first bill |
| 6 | Dunning/retry | No policy | Retry schedule + max attempts | Revenue leakage |
| 7 | Stock/partial payment/cash | Not explicit | Define POS rules | Overselling/disputes |
| 8 | Deposit/withdrawal | Tables exist, no UI | Confirm active or retire | Ledger ambiguity |
| 9 | Partner entitlement | Phone-based lookup | Per-partner scope | Cross-customer exposure |
| 10 | KYC retention/deletion | No policy | Define retention + owner | Privacy risk |
| 11 | Notification consent | No opt-out | Define consent per channel | Compliance risk |
| 12 | Top KPIs/targets | Catalog only | Pick 5 + targets | No measurable goals |

## Decision log template

| ID | Decision | Status | Owner | Date | Impacted flow |
|---|---|---|---|---|---|
| D-01 |  | CONFIRMED / CHANGE / DEFER / REJECT |  |  |  |
| D-02 |  |  |  |  |  |

## Session results (2026-12-03)

| ID | Decision | Status |
|---|---|---|
| D-01 | SOLO1 standard price: RM278 | CONFIRMED |
| D-02 | Counter offer: RM2,999 | CONFIRMED |
| D-03 | MariiCAS approval: Admin ops, 1 business day | CHANGE |
| D-04 | Refund: wallet only; finance lead approves, no limit | CHANGE |
| D-05 | Prorate: current formula; subtract RM1 if OTP not set | CONFIRMED |
| D-06 | Dunning: retry 3x in 7 days, then pause + notify | CHANGE |
| D-07 | Stock decrement at successful payment | CHANGE |
| D-08 | Partial payment + cash allowed | CHANGE |
| D-09 | Deposit/withdrawal active; UI + runbook required | CHANGE |
| D-10 | Partner: token per partner + customer verification | CHANGE |
| D-11 | KYC retention: 7 years | CHANGE |
| D-12 | Notification consent: opt-in per channel + opt-out | CHANGE |
| D-13 | Audit trail: refund, price, status, access | CHANGE |
| D-14 | On-call: business hours + escalation | CHANGE |
| D-15 | Tax rate: 0% | CONFIRMED |
| D-16 | Magic token: 24 hours, one-time | CHANGE |
| D-17 | Receipt link: 7 days | CONFIRMED |
| D-18 | Bill source of truth: QBill | CHANGE |
| D-19 | Discount: salesperson up to 10%; above that admin | CHANGE |
| D-20 | Priority KPIs: all 8 selected | CONFIRMED |

Formal signatures are still pending. The full detail is in `BIZ-013`.

## Workshop rules

- One decision per row; no mixing policy and implementation.
- If a decision needs data, assign an owner and date — do not guess.
- `CHANGE` decisions become PRD candidates, not immediate code changes.
- `REJECT` decisions become risk/incident items.
- Record the decision in `BIZ-013` and update `BIZ-011` status.

## Outputs

1. Completed decision log.
2. Updated `BIZ-011` (observed → confirmed policy).
3. Updated `BIZ-013` (owner/status/target).
4. A short list of change requests.
5. A KPI baseline plan.

## Sign-off

| Role | Name | Date |
|---|---|---|
| Product owner |  |  |
| Finance lead |  |  |
| Operations lead |  |  |
| Engineering lead |  |  |

## Handoff

- **Inputs used:** `BIZ-011`, `BIZ-013`, `BIZ-015`.
- **Decisions:** none yet; workshop output.
- **Next:** update rules catalog and create change requests.
