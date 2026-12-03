---
id: OPS-002
title: Release readiness checklist
status: in-review
owner: team
created: 2026-12-04
updated: 2026-12-04
related:
  - PRD-002
  - PLAN-002
  - DEL-001
  - SEC-001
notion_page_id: 42b0105c-d06a-81d6-9e99-ea592297d558
notion_url: https://app.notion.com/p/42b0105cd06a81d69e99ea592297d558
---

# Release readiness checklist

## Purpose

Use this checklist before promoting a release that contains any change request from `PRD-002`. It is a gate, not a suggestion. Check every item or record an explicit, owned exception.

## 1. Scope and approval

- [ ] CR is `APPROVED` in `DEL-001`.
- [ ] Scope and out-of-scope are explicit.
- [ ] Owner and target date are set.
- [ ] Acceptance criteria are testable.
- [ ] Implementation plan exists (`PLAN-00x`).
- [ ] Product/business sign-off recorded.

## 2. Code quality

- [ ] `php vendor/bin/pint --test <changed files>` passes.
- [ ] `php vendor/bin/phpstan analyse` passes.
- [ ] `php artisan test --compact` passes.
- [ ] CI is green on the PR.
- [ ] No debug code (`dd`, `dump`, `var_dump`, `ray`).
- [ ] No unrelated refactor/formatting churn.
- [ ] `npm run build` passes for UI changes.

## 3. Security

- [ ] Authz/IDOR tests for new access paths.
- [ ] No secrets in code, logs, docs, or screenshots.
- [ ] No PII in logs/events.
- [ ] Upload validation (MIME/size/private storage).
- [ ] Payment/webhook idempotency and signature status documented.
- [ ] Rate limits applied where relevant.
- [ ] Audit trail covers sensitive actions (CR-012).
- [ ] `composer audit` reviewed.

## 4. Data and migrations

- [ ] Migrations are additive and have `down()`.
- [ ] Backfill is chunked, restartable, and tested.
- [ ] Backup/restore point exists.
- [ ] Rollback steps are documented and tested.
- [ ] No destructive DDL without approval.
- [ ] Indexes added for new query patterns.

## 5. Business validation

- [ ] Rules confirmed in `BIZ-013`.
- [ ] UAT completed for the changed flow.
- [ ] Money/tax/prorate calculations verified.
- [ ] Customer-facing copy approved.
- [ ] Support/ops runbook updated (`BIZ-014`).

## 6. Operations

- [ ] Feature flag/rollout plan defined.
- [ ] Queue worker health confirmed.
- [ ] Scheduler/commands verified.
- [ ] Monitoring/alerts updated.
- [ ] On-call/escalation known (`BIZ-014`).
- [ ] Provider contacts available.
- [ ] Rollback owner assigned.

## 7. Documentation

- [ ] `docs/` updated (PRD, plan, rules, runbook).
- [ ] Notion pages updated and mapped.
- [ ] Release notes written.
- [ ] PR description contains evidence.
- [ ] Known issues updated.

## 8. Post-release

- [ ] Smoke test: admin login.
- [ ] Smoke test: customer flow.
- [ ] Smoke test: POS/payment.
- [ ] Smoke test: subscription flow.
- [ ] Smoke test: partner API (if changed).
- [ ] No error spike in Sentry/logs.
- [ ] KPI/dashboard shows expected change.
- [ ] Delivery record created.

## Sign-off

| Role | Name | Date | Decision |
|---|---|---|---|
| Product owner |  |  |  |
| Engineering lead |  |  |  |
| Finance lead |  |  |  |
| Operations lead |  |  |  |
| Security reviewer |  |  |  |

## Exceptions

| Item | Reason | Owner | Expiry |
|---|---|---|---|
|  |  |  |  |

## Handoff

- **Inputs:** PRD-002, PLAN-002, DEL-001, SEC-001.
- **Next:** attach this checklist to the release PR/record.
