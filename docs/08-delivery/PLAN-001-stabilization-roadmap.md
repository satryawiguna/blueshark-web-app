---
id: PLAN-001
title: Stabilization and remediation roadmap
status: in-review
owner: planner
created: 2026-12-03
updated: 2026-12-04
related:
  - DISC-001
  - PRD-001
  - SEC-001
  - TEST-001
notion_page_id: 42b0105c-d06a-8111-8b31-f76556284b87
notion_url: https://app.notion.com/p/42b0105cd06a81118b31f76556284b87
---

# Stabilization and remediation roadmap

## Summary

The system can keep operating while the highest-risk gaps are closed. This plan prioritizes **security and money**, then **correctness**, then **data integrity**, then **test coverage and observability**. It is deliberately sequenced so each step reduces risk without a rewrite.

## Progress (2026-12-04)

Scope decision: the 2026-12-03 hardening slice was reverted from `main` and preserved on the `security/hardening` branch. `main` is the unmodified application baseline plus documentation and the AI workspace, so every Phase 0 item below is **planned, not done**.

| Phase 0 item | Status |
|---|---|
| Rotate leaked IDS/QBill/central credentials | **Open — owner/provider action** |
| Purge secrets from public Git history | **Open — owner/provider action** |
| Protect POS | Planned (`security/hardening` has a draft) |
| Protect receipts | Planned |
| Private KYC storage + SVG removal | Planned |
| OTP logging removal + expiry/attempt lock | Planned |
| Transactional, amount-checked callbacks | Planned |
| Panel access restriction | Planned |
| API/callback rate limits | Planned |

Do not treat the branch as approved work: it was written before the business rules were confirmed. Re-implement it as the CRs in `PRD-002`, starting with `PLAN-003`.

## Phase 0 — Stop the line (this week)

| Task | Acceptance criteria | Evidence |
|---|---|---|
| Rotate leaked IDS/QBill/central credentials | New credentials active; old revoked; provider logs reviewed | SEC-001 |
| Purge secrets from public Git history | Repository history contains no secret; force-push coordinated | SEC-001 |
| Protect POS | Guest `/admin/pos/create` redirects to login; authorized staff can use it | SEC-002 |
| Protect receipts | Guest/other customer cannot open an order receipt; signed URL if needed | SEC-003 |
| Move PII to private storage | NRIC/selfie/MariiCAS not publicly retrievable; SVG rejected | SEC-004, SEC-012 |
| Stop OTP/PII logging | No OTP, NRIC, phone, or full payloads in logs/Sentry | SEC-005, SEC-010 |
| Add OTP attempt limit | Wrong OTP after N attempts locks/expires; resend cooldown | SEC-005 |

**Do not ship new features until Phase 0 is complete.**

## Phase 1 — Correctness and money

| Task | Acceptance criteria | Evidence |
|---|---|---|
| Restore or remove missing classes | `QBillService`, `PaymentRequestNotifyLog`, `Receipt`, `SendDebitNotify` resolved; admin bill edit and `upg` callback work | SEC-014 |
| Make callbacks transactional and idempotent | Replay creates no duplicate payment; amount/reference verified; unique constraint | SEC-006, SEC-007 |
| Fix bill edit | Editing a bill updates local + QBill consistently, or fails safely | PRD-001 |
| Fix first-payment prorate | Formula matches the approved rule; test covers OTP fee | PRD-001 |
| Add audit trail | Refund/status/price changes record actor, before/after, timestamp | SEC-018 |

## Phase 2 — Data integrity

| Task | Acceptance criteria | Evidence |
|---|---|---|
| Add missing FKs on core relations | Orphans cleaned; FKs on orders/payments/subscriptions/promo | DB-001 |
| Add report/filter indexes | `status`, date, and FK columns indexed | DB-001 |
| Fix money/timestamp types | `promo_solo.total_payable` decimal; `payments.refunded_at` timestamp | DB-001 |
| Harden views | Report totals verified against source queries; duplicate-row behavior documented | DB-001 |
| Encrypt broadcast secrets | `broadcast_settings.configuration` encrypted at rest | SEC-019 |

## Phase 3 — Test safety net

| Task | Acceptance criteria | Evidence |
|---|---|---|
| Add domain factories | Factories for orders, payments, promo, subscriptions | TEST-001 |
| Add P0 security tests | Public POS/receipt, OTP, callbacks, PII disk | TEST-001 |
| Add P1 flow tests | Order totals, promo registration, subscription enrollment, recurring billing | TEST-001 |
| Add API contract tests | Envelope, auth, validation, unknown phone | TEST-001 |
| Add report tests | Date filters, cancelled/deleted exclusions, export parity | TEST-001 |

## Phase 4 — Observability and API hardening

| Task | Acceptance criteria | Evidence |
|---|---|---|
| Structured logging + redaction | Request IDs, no PII, Sentry scrubbing | SEC-010 |
| Payment dashboards/alerts | Success/failure/replay metrics and alerts | ARCH-001 |
| API versioning/rate limits | `/api/v2` plan, throttle, partner-scoped tokens | API-001 |
| Dependency upgrade | `composer audit` clean or accepted; regression pass | KI-005 |
| Queue/worker health | Failed jobs visible and alerted | ARCH-001 |

## Phase 5 — Product instrumentation

- Add funnel events for promo, subscription, and POS.
- Add payment outcome metrics.
- Add report freshness checks.
- Add customer-facing subscription status and next-debit date.

## Sequencing rules

- One phase at a time for security-sensitive work.
- No destructive schema change without a verified backup.
- Every fix ships with a regression test.
- Every phase ends with a short delivery record and a Notion update.

## Open questions

- [ ] Who owns credential rotation at IDS/QBill?
- [ ] Can the repository be recreated instead of force-pushing history?
- [ ] Is downtime acceptable for FK/index migrations?
- [ ] Which reports are used for month-end close?

## Handoff

- **Inputs used:** DISC-001, PRD-001, SEC-001, TEST-001, DB-001.
- **Decisions:** security first; no rewrite.
- **Next agent:** implementer + tester for Phase 0.
