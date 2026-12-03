---
id: PLAN-001
title: Stabilization and remediation roadmap
status: in-review
owner: planner
created: 2026-12-03
updated: 2026-12-03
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

## Progress (2026-12-03)

| Phase 0 item | Status |
|---|---|
| Protect POS | **Done** — `auth` + `can:create,App\Models\Order`; tests added |
| Protect receipts | **Done** — signed URLs; unsigned requests 403 |
| OTP logging and attempts | **Done** — logs removed, 5-minute expiry, 5-attempt lock |
| SVG uploads | **Done** — removed from KYC validation |
| Callback transaction and amount check | **Done** — transaction, row lock, amount/reference checks; provider signature still open |
| Duplicate customer resource | **Done** — dead `Customer\OrderResource` removed |
| Rotate leaked secrets | **Open** — owner/provider action; history purge pending |
| Private PII storage | **Done for new uploads** — private `local` disk + authorized `/kyc/{userExtension}/{document}`; run `app:migrate-kyc-to-private` for legacy files |
| Rate limits | **Done** — API 60/min, callbacks 120/min |
| Audit trail | **Open** |
| API IDOR | **Open** — needs partner/customer entitlement model |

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
