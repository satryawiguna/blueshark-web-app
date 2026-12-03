---
id: PLAN-004
title: Magic token implementation plan
status: in-review
owner: architect
created: 2026-12-04
updated: 2026-12-04
related:
  - PRD-002
  - CR-009
  - BIZ-013
  - SEC-001
notion_page_id: 42b0105c-d06a-8104-9607-e3b0791df4ed
notion_url: https://app.notion.com/p/42b0105cd06a81049607e3b0791df4ed
---

# Magic token implementation plan (CR-009)

## Summary

Reduce magic login token lifetime from 7 days to **24 hours** and make tokens **single-use**. The token is delivered by WhatsApp and used by the landing page/customer portal.

## Current state

- `access_tokens` stores `token`, JSON `data`, `expired_at`.
- `AccessToken::createUserLoginAccessToken` sets 7-day expiry.
- `Solo1::checkAccessToken` and `AccessTokenController` look up the token and log the user in.
- Tokens are reusable until expiry.

## Target design

### Data model (proposed)

Add to `access_tokens`:

| Column | Type | Notes |
|---|---|---|
| `token_hash` | string(64) nullable, unique | SHA-256 of the raw token |
| `used_at` | timestamp nullable | First successful use |
| `revoked_at` | timestamp nullable | Manual/admin revocation |
| `last_used_at` | timestamp nullable | Optional diagnostics |

Keep `token` temporarily for backward compatibility; stop writing it after migration.

### Lifetime and use

- New tokens: 24 hours, one-time.
- Login:
  1. Hash the presented token.
  2. Lock the row (`lockForUpdate`).
  3. Reject if missing, revoked, used, or expired.
  4. Mark `used_at`/`last_used_at` in the same transaction.
  5. Log the user in.
- Second use: reject with a clear message and a login link.
- Admin/support can revoke a token.

### Migration strategy

1. Add nullable columns.
2. Backfill `token_hash` for existing tokens (SHA-256 of `token`).
3. Keep plaintext lookup as a fallback for a limited window.
4. Switch lookup to `token_hash`.
5. Stop writing `token`; drop it in a later release after the longest old link expires.

## Application changes

| Area | Change |
|---|---|
| `AccessToken` model | `issueUserLoginToken`, `findValidByRawToken`, `consume` |
| `Solo1::checkAccessToken` | Consume token, handle used/expired |
| `AccessTokenController` | Same behavior |
| WhatsApp templates | Use the new token URL; no text changes required |
| Login page | Message for expired/used token |
| Admin | Optional token revocation view |

## Security and privacy

- Never log raw tokens.
- Use `hash_equals`/hash lookup, not plaintext comparison.
- Rate-limit magic-link attempts (already covered by route/API limits where applicable; add if needed).
- Do not include tokens in referrer-visible URLs beyond the intended link.
- Audit token issuance/revocation (CR-012).

## Tests

- Token valid for 24 hours.
- Token rejected after first use.
- Token rejected when expired, revoked, or unknown.
- Concurrent use: only one login succeeds.
- Legacy token fallback works during migration.
- No token appears in logs.

## Rollout and rollback

1. Deploy schema + model methods (no behavior change).
2. Backfill hashes; verify.
3. Switch new tokens to 24h + one-time.
4. Switch lookup to hash; keep fallback.
5. After the legacy window, remove fallback/plaintext.
6. Rollback: revert feature flag to 7-day reusable; keep hash columns.

## Tasks

| ID | Task | Acceptance |
|---|---|---|
| T-01 | Migration + backfill | Existing tokens hashed |
| T-02 | Model methods | Issue/find/consume tests |
| T-03 | Login wiring | Both entry points use consume |
| T-04 | Templates/UI | Expired/used message |
| T-05 | Logging/security | No raw token in logs |
| T-06 | Tests + docs | P0 tests pass |

## Acceptance criteria

- [ ] New tokens expire after 24 hours.
- [ ] A token can be used once.
- [ ] Expired/used/revoked tokens are rejected with guidance.
- [ ] Existing links have a defined migration path.
- [ ] Tests cover expiry, replay, and concurrency.
- [ ] No raw token in logs.

## Risks

| Risk | Mitigation |
|---|---|
| Old WhatsApp links break | Fallback window + customer message |
| Concurrent login | Row lock/transaction |
| Token hash migration gaps | Backfill report + dry run |
| Support confusion | Update runbook (BIZ-014) |

## Open questions

- [ ] Should the 24h clock start at issuance or first open?
- [ ] Should support be able to re-issue a token?
- [ ] How long is the legacy plaintext fallback window?
- [ ] Do we need token binding to device/IP?

## Handoff

- **Inputs:** PRD-002, CR-009, SEC-001.
- **Next:** architect approval → implementer.
