---
id: BIZ-010
title: RACI and decision rights
status: in-review
owner: planner
created: 2026-12-03
updated: 2026-12-03
related:
  - BIZ-009
  - BIZ-006
  - BIZ-008
notion_page_id: 42b0105c-d06a-8184-9083-de1a9b71dfac
notion_url: https://app.notion.com/p/42b0105cd06a81849083de1a9b71dfac
---

# RACI and decision rights

## Summary

The repository does not contain a formal RACI. This document infers responsibilities from the roles, routes, Filament actions, and permissions that exist. Treat it as a **proposal to validate**, not an approved operating model.

**Legend:** R = responsible, A = accountable, C = consulted, I = informed.

## RACI matrix

| Activity | Customer | Salesperson | Admin | Finance | Super Admin | Partner | External provider |
|---|---|---|---|---|---|---|---|
| Channel campaign | I | — | C | — | A | — | — |
| Landing registration | R | — | I | — | A | — | I (IDS) |
| Customer identity verification | R | C | C | — | A | — | R (IDS) |
| MariiCAS QR submission | R | — | I | — | A | — | C (MariiCAS) |
| MariiCAS review/approval | I | C | R | — | A | — | I |
| Counter offer decision | C | C | R | — | A | — | — |
| Promo pricing/rebate | I | — | C | C | A | — | — |
| Retail order capture | C | R | C | — | A | — | — |
| Discount/surcharge override | I | R | C | C | A | — | — |
| Payment collection | R | R | I | C | A | — | R (BPG) |
| Payment reconciliation | I | — | C | R | A | — | C (BPG) |
| KYC/delivery verification | R | C | R | — | A | — | — |
| Order fulfilment/handover | I | R | C | — | A | — | — |
| Subscription enrollment | R | — | C | C | A | — | R (BPG) |
| OTP verification | R | — | I | — | A | — | R (SMS/WhatsApp) |
| Subscription activation | I | — | R | C | A | — | C (BPG) |
| Recurring billing | I | — | C | R | A | — | R (BPG) |
| Failed debit recovery | I | — | C | R | A | — | C (BPG) |
| Refund approval | I | C | C | R | A | — | R (wallet) |
| Refund execution | I | — | C | R | A | — | R (wallet) |
| Bill/plan management | — | — | R | C | A | — | C (QBill) |
| Customer support | R | C | R | C | A | — | — |
| Reports/close | — | — | C | R | A | — | — |
| Partner API access | — | — | C | — | A | R | — |
| Security incident | I | I | C | C | A | C | C |

## Decision rights (proposed)

| Decision | Accountable | Consulted | Evidence / gap |
|---|---|---|---|
| Approve/reject MariiCAS | Admin | Sales, Finance | Filament actions exist; approver policy not enforced |
| Send counter offer | Admin | Sales | Filament action exists; eligibility rule not explicit |
| Standard vs counter-offer price | Super admin / business owner | Finance, Admin | Environment-driven; no approval workflow |
| Discount/surcharge on an order | Salesperson | Admin | Fields exist; no approval/audit |
| Refund approval | Finance | Admin, Super admin | Refund action exists; approval threshold not enforced |
| Bill/plan change | Admin | Finance, QBill | Edit path broken (`QBillService` missing) |
| Partner access/rotation | Super admin | Engineering | Token scope/rotation policy undefined |
| Access role changes | Super admin | Admin | Shield/roles; no audit trail |
| KYC retention/deletion | Super admin | Legal/compliance | No policy in code |
| Production incident | Super admin / engineering | Finance, Ops | No on-call/runbook observed |

## Confirmed decision rights (2026-12-03)

These decisions were confirmed in the validation session and supersede the proposed defaults where they differ.

| Decision | Confirmed owner | Notes |
|---|---|---|
| MariiCAS approval | Admin ops | 1 business day SLA |
| Refund approval | Finance lead | No limit; super admin for exceptions |
| POS discount | Salesperson up to 10%; admin above | Enforce limit in process |
| Deposit/withdrawal | Finance/ops | Active; UI + runbook required |
| Partner access | Super admin + engineering | Token per partner + customer verification |
| KYC retention | Super admin + compliance | 7 years |
| Audit trail | Super admin + engineering | Refund, price, status, access |
| On-call | Operations lead | Business hours + escalation |
| Bill source of truth | Finance + engineering | QBill |
| KPI ownership | Product owner + finance | 8 priority KPIs; targets TBD |

## Current enforcement in the system

| Control | Enforced? | Notes |
|---|---|---|
| Admin panel access | Partial | Restricted to `super_admin`/`sysadmin` in current code |
| Resource/page permissions | Partial | Spatie + Shield; some policies are empty/legacy |
| Customer data ownership | Yes | Customer order query scoped to `auth()->id()` |
| Partner customer entitlement | No | Partner sends `phone_no`; token not scoped |
| MariiCAS approver | No | Any admin with action access can approve |
| Refund approver/limit | No | Refund action has no threshold/approval |
| Discount override | No | Fields available; no limit/audit |
| Bill edit | Broken | Missing `QBillService` |
| Audit trail | No | No audit table/package observed |

## Gaps and recommended decisions

1. **MariiCAS approval SLA and role** — define who can approve/reject and the target turnaround.
2. **Refund threshold** — define who can approve refunds above a value and the evidence required.
3. **Discount limits** — define salesperson limits and escalation.
4. **Partner entitlement** — define whether tokens are per partner and how customer consent/phone verification works.
5. **KYC retention** — define retention, access, and deletion owners.
6. **Audit trail** — define which actions must be logged and for how long.
7. **Incident ownership** — define on-call and escalation.

## Open questions

- [ ] Is the RACI approved by the business?
- [ ] Who is accountable for month-end reconciliation?
- [ ] Who can approve a refund, and up to what amount?
- [ ] Who can change prices, bills, and promo rules?
- [ ] Who owns KYC data retention and deletion?
- [ ] Who owns partner access and token rotation?

## Evidence

- `app/Filament/Resources/PromoSoloResource.php` (approve/reject/counter offer)
- `app/Filament/Resources/OrderResource/Pages/ViewOrder.php` (refund)
- `app/Models/User.php` (panel access)
- `app/Policies/*` (permissions)
- `BIZ-006`, `BIZ-008`

## Handoff

- **Inputs used:** roles, Filament actions, policies, current access controls.
- **Decisions:** proposed RACI; requires business sign-off.
- **Next:** BIZ-011 for rules and KPIs.
