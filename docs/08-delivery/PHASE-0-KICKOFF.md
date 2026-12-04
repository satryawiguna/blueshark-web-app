---
id: DEL-002
title: Phase 0 kickoff and owner assignment
status: in-review
owner: planner
created: 2026-12-04
updated: 2026-12-04
related:
  - DEL-001
  - PLAN-002
  - PRD-002
  - BIZ-013
notion_page_id: 42c0105c-d06a-81c5-bf79-d37334f92bd6
notion_url: https://app.notion.com/p/42c0105cd06a81c5bf79d37334f92bd6
---

# Phase 0 kickoff and owner assignment

## Purpose

Leave Phase 0 with named owners, target dates, confirmed contracts, a restore point, and an approved CR-012 scope. No feature implementation starts before these are complete.

## Attendees

| Role | Why |
|---|---|
| Product owner | Priorities/targets |
| Engineering lead | Feasibility/contracts |
| Finance lead | Refund/reconciliation/QBill |
| Operations lead | Runbook/on-call/KYC |
| Security reviewer | P0 controls |
| Partner/QBill/BPG contacts | Contracts/credentials |

## Agenda (60 minutes)

| Time | Topic | Output |
|---|---|---|
| 5 min | Review PRD-002 and DEL-001 | Shared priority |
| 15 min | Assign owner/target per CR | Completed tracker |
| 10 min | Provider/QBill/partner contracts | Contract owners/dates |
| 10 min | Legal/compliance (KYC, consent) | Policy owners |
| 10 min | Backup/access/environments | Readiness confirmation |
| 10 min | CR-012 audit scope | Approved scope |

## Owner assignment worksheet

Fill during the meeting. Update `DEL-001` afterward.

| CR | Title | Owner | Target | Status |
|---|---|---|---|---|
| CR-001 | MariiCAS approval queue + SLA |  |  |  |
| CR-002 | Refund approval + limits |  |  |  |
| CR-003 | POS discount limit |  |  |  |
| CR-004 | Deposit/withdrawal UI + runbook |  |  |  |
| CR-005 | Stock decrement at payment |  |  |  |
| CR-006 | Partial payment + cash |  |  |  |
| CR-007 | Subscription dunning |  |  |  |
| CR-008 | Notification consent |  |  |  |
| CR-009 | Magic token 24h one-time |  |  |  |
| CR-010 | Partner entitlement |  |  |  |
| CR-011 | KYC retention 7 years |  |  |  |
| CR-012 | Audit trail |  |  |  |
| CR-013 | On-call/escalation |  |  |  |
| CR-014 | QBill source of truth |  |  |  |
| CR-015 | KPI instrumentation |  |  |  |

## Readiness checklist

### Contracts and access

- [ ] BPG/QBayar: refund, e-mandate, debit, callback signature contract.
- [ ] QBill: API contract, credentials, test environment.
- [ ] Partner: entitlement data, onboarding contact.
- [ ] IDS: test credentials/behavior.
- [ ] Wallet: refund contract/test environment.
- [ ] YCloud/SMS: consent/opt-out capabilities.

### Legal and compliance

- [ ] KYC retention anchor (closure/last transaction/upload).
- [ ] Legal hold process.
- [ ] Consent basis for existing customers.
- [ ] Audit log retention.
- [ ] Data deletion request process.

### Environments and data

- [ ] Staging environment matches production.
- [ ] Production backup/restore point.
- [ ] Test MySQL database and fixtures.
- [ ] Feature-flag mechanism.
- [ ] Monitoring/alerts access.
- [ ] Incident log location.

### CR-012 audit scope

- [ ] Covered actions approved (refund, price/discount, status, access, KYC access).
- [ ] Audit view roles approved.
- [ ] Redaction fields approved.
- [ ] Retention approved.
- [ ] Test plan approved (`TEST-002`).

## Decisions needed in Phase 0

| Decision | Owner | Needed for |
|---|---|---|
| Provider signature scheme | Engineering + BPG | CR-010/CR-002 |
| QBill source/contract | Finance + engineering | CR-014 |
| KYC retention anchor | Legal | CR-011 |
| Consent legal basis | Legal | CR-008 |
| Partner entitlement data | Partner/ops | CR-010 |
| Audit retention | Security/legal | CR-012 |
| KPI targets | Finance/owner | CR-015 |

## Phase 1 entry criteria

- [ ] All CRs have owner/target in `DEL-001`.
- [ ] Contracts/credentials confirmed or explicitly deferred.
- [ ] Backup/rollback procedure confirmed.
- [ ] CR-012 scope/test plan approved.
- [ ] Security review scheduled.

## Sign-off

| Role | Name | Date |
|---|---|---|
| Product owner |  |  |
| Engineering lead |  |  |
| Finance lead |  |  |
| Operations lead |  |  |
| Security reviewer |  |  |

## Handoff

- **Inputs:** DEL-001, PLAN-002, PRD-002, BIZ-013.
- **Next:** update DEL-001; start CR-012 when entry criteria are met.
