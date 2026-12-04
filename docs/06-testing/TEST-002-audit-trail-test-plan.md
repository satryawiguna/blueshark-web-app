---
id: TEST-002
title: Audit trail test plan (CR-012)
status: in-review
owner: tester
created: 2026-12-04
updated: 2026-12-04
related:
  - PLAN-003
  - CR-012
  - PRD-002
  - SEC-001
notion_page_id: 42c0105c-d06a-8192-b3ac-c3465a864f39
notion_url: https://app.notion.com/p/42c0105cd06a8192b3acc3465a864f39
---

# Audit trail test plan (CR-012)

## Summary

Verify that sensitive actions write immutable, redacted audit records and that only authorized roles can read/export them. This is the first P0 implementation gate.

## Scope

In scope:

- Refund request/approve/execute/fail.
- Price/discount changes.
- Order/subscription status changes.
- Role/permission changes.
- KYC document access.
- Audit viewer access/export.
- Redaction and immutability.

Out of scope:

- Historical actions before deployment (no backfill).
- Partner API audit (unless approved for v1).
- External SIEM integration.

## Test levels

| Level | Purpose |
|---|---|
| Unit | Redaction, action names, before/after serialization |
| Feature | Each action writes a row; authz on viewer |
| Filament | View/filter/export behavior |
| Security | No PII/secrets; no update/delete; IDOR |

## Test cases

| ID | Given | When | Then | Type |
|---|---|---|---|---|
| AT-001 | A payment/order | Refund requested | Audit row with actor/amount/reason | Feature |
| AT-002 | Pending refund | Refund approved | Audit row with approver | Feature |
| AT-003 | Approved refund | Refund executed | Audit row with provider ref | Feature |
| AT-004 | Refund provider failure | Execution fails | Audit row marked failed | Feature |
| AT-005 | Order | Discount changed | Before/after totals, actor | Feature |
| AT-006 | Order | Status changed | Old/new status, actor | Feature |
| AT-007 | Subscription | Status changed | Old/new status, actor/system | Feature |
| AT-008 | User | Role/permission changed | Target/role, actor | Feature |
| AT-009 | KYC file | Authorized view | Viewer/document/owner audited | Feature |
| AT-010 | Audit row with PII | Created | PII redacted | Unit |
| AT-011 | Audit row | Attempt update/delete via app | Not possible | Feature |
| AT-012 | Non-admin user | Open audit viewer | 403 | Feature |
| AT-013 | Super admin | Filter/export | Same rows as view | Filament |
| AT-014 | Transaction failure | Action fails | No misleading success row | Feature |
| AT-015 | Audit viewer | View/export | Access itself audited | Feature |
| AT-016 | No auth | Open audit route | Redirect/401 | Feature |

## Fixtures and factories

- User + role/permission (Shield).
- Order + payment + payment request.
- Refund request.
- Subscription.
- UserExtension + KYC file on fake private disk.
- AuditLog factory for viewer tests.

## Environment

- MariaDB `berp_test` via `.env.testing`.
- `Storage::fake('local')` for KYC.
- `Queue::fake()` where actions dispatch jobs.
- `Carbon::setTestNow()` for timestamps.

## Exit criteria

- [ ] AT-001–AT-016 pass.
- [ ] No PII/secrets in audit rows.
- [ ] Unauthorized viewer denied.
- [ ] Export matches view.
- [ ] No update/delete path.
- [ ] CI green.
- [ ] `SEC-001` findings updated.

## Risks

| Risk | Mitigation |
|---|---|
| Missing action coverage | Checklist + review |
| Redaction gaps | Unit tests + allowlist |
| Audit volume | Sampling/retention |
| Viewer data leak | Role tests + audit access |

## Handoff

- **Inputs:** PLAN-003, CR-012, SEC-001.
- **Next:** implementer + tester implement AT-001–AT-016.
