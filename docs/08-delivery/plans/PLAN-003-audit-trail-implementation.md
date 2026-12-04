---
id: PLAN-003
title: Audit trail implementation plan
status: in-review
owner: architect
created: 2026-12-04
updated: 2026-12-04
related:
  - PRD-002
  - CR-012
  - BIZ-013
  - SEC-001
notion_page_id: 42b0105c-d06a-8159-95c1-eadcd165db34
notion_url: https://app.notion.com/p/42b0105cd06a815995c1eadcd165db34
---

# Audit trail implementation plan (CR-012)

## Summary

Add an append-only audit trail for sensitive actions: refunds, price/discount changes, order/subscription status changes, and access/role changes. This is a P0 prerequisite for CR-002, CR-003, CR-006, and CR-008.

## Current state

- No audit table, package, or observer found.
- Filament actions, `Payment::refund`, `PaymentCallback`, and status changes mutate records without actor/before-after history.
- Logs are unstructured and sometimes contain PII; they are not an audit trail.

## Target design

**Append-only table** `audit_logs`:

| Column | Type | Notes |
|---|---|---|
| `id` | bigint | PK |
| `actor_id` | bigint nullable | User ID; null for system/provider |
| `actor_type` | string | `user`, `system`, `provider` |
| `action` | string | e.g. `refund.created`, `order.status_changed` |
| `auditable_type` | string | Model/table name |
| `auditable_id` | string | Record ID |
| `before` | json nullable | Redacted snapshot |
| `after` | json nullable | Redacted snapshot |
| `context` | json nullable | Request ID, provider ref, reason |
| `ip_address` | string nullable | Request IP |
| `user_agent` | string nullable | Request UA |
| `created_at` | timestamp | Indexed |

Indexes: `(auditable_type, auditable_id)`, `actor_id`, `action`, `created_at`.

**Service:** `App\Services\AuditLogger` with `record(action, subject, before, after, context)`.
- Redacts PII fields (`nric`, `phone_no`, `email`, `selfie`, document paths, tokens).
- Does not log secrets.
- Writes in the same transaction as the change where possible.

## Coverage

| Action | Source | What to log |
|---|---|---|
| Refund initiated/completed/failed | `Payment::refund`, Filament refund | payment/order, amount, actor, reason, provider ref |
| Price/discount change | POS/order create/update | before/after totals, actor, reason |
| Order status change | Filament/order flow | old/new status, actor |
| Subscription status change | Service/commands | old/new status, actor/system |
| Role/permission change | Shield/UserResource | target user, role/permission, actor |
| KYC document access | KYC upload/serve path (the private route is added by the KYC hardening work in CR-011) | viewer, document type, owner (no file content) |
| Partner API access (optional) | API middleware | partner, endpoint, customer reference, result |

## Application changes (proposed)

1. Add `audit_logs` migration and `AuditLog` model.
2. Add `AuditLogger` service with redaction allowlist.
3. Wire explicit calls at sensitive actions (avoid global model events that log everything).
4. Add a read-only Filament `AuditLogResource` for `super_admin`/`sysadmin`.
5. Add filters: actor, action, subject, date.
6. Add an export for investigations.
7. Add retention policy (align with 7-year KYC retention or a separate decision).

## Security and privacy

- Append-only: no update/delete routes; DB user should not have update/delete privileges on the table.
- Redact PII and secrets before writing.
- Restrict viewing to `super_admin`/`sysadmin`.
- Do not log request bodies or tokens.
- Audit the auditors: viewing/exporting the audit log should itself be audited.

## Tests

- Each covered action writes exactly one row.
- Unauthorized roles cannot view the audit resource.
- PII fields are redacted.
- A failed change does not leave a misleading audit row (or is marked failed).
- Audit rows cannot be updated/deleted via the app.
- Export contains the same rows as the view.

## Rollout and rollback

1. Deploy table + service (no behavior change).
2. Enable per action behind a config flag.
3. Verify rows in staging.
4. Enable in production for refunds and status first.
5. Rollback: disable flags; keep table (no destructive rollback).

## Tasks

| ID | Task | Acceptance |
|---|---|---|
| T-01 | Migration + model | Table/indexes exist, reversible |
| T-02 | AuditLogger + redaction | Unit tests for redaction |
| T-03 | Refund/status wiring | Rows written in transaction |
| T-04 | Filament resource | Super admin can view/filter/export |
| T-05 | Role/access wiring | Shield changes logged |
| T-06 | KYC access wiring | Viewer/document/owner logged |
| T-07 | Tests + docs | P0 tests pass |

## Acceptance criteria

- [ ] Sensitive actions write immutable audit rows.
- [ ] Actor, action, subject, before/after, context are present.
- [ ] PII/secrets are redacted.
- [ ] Only super admin/sysadmin can view.
- [ ] Export and retention are documented.
- [ ] Tests cover each action.

## Risks

| Risk | Mitigation |
|---|---|
| Logging too much/PII | Explicit wiring + redaction tests |
| Performance | Async write after transaction if needed |
| Incomplete coverage | Action checklist + review |
| Audit log tampering | Append-only + DB privileges |

## Open questions

- [ ] Is 7-year retention approved for audit logs?
- [ ] Which actions are mandatory vs optional?
- [ ] Should partner API access be audited in v1?
- [ ] Who can export audit data?

## Handoff

- **Inputs:** PRD-002, CR-012, SEC-001.
- **Next:** architect approval → implementer task per T-01..T-07.
