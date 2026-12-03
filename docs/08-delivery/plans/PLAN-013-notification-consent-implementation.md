---
id: PLAN-013
title: Notification consent implementation plan
status: in-review
owner: architect
created: 2026-12-04
updated: 2026-12-04
related:
  - PRD-002
  - CR-008
  - BIZ-007
  - BIZ-013
notion_page_id: 42b0105c-d06a-8196-baa8-d50bf3c77633
notion_url: https://app.notion.com/p/42b0105cd06a8196baa8d50bf3c77633
---

# Notification consent implementation plan (CR-008)

## Summary

Implement **opt-in per channel + opt-out** for WhatsApp, SMS, and push, while preserving legally permitted transactional messages. The current system sends based on provider settings, not customer consent.

## Current state

- `BroadcastService` selects active providers from `broadcast_settings`.
- `PromoSoloBroadcastMessageJob` and OTP flows send without a consent check.
- No consent, opt-out, or suppression model.

## Target design

### Data model (proposed)

`notification_consents`:

| Column | Type | Notes |
|---|---|---|
| `id` | bigint | PK |
| `user_id` | bigint | Customer |
| `channel` | string | `whatsapp`, `sms`, `push` |
| `purpose` | string | `transactional`, `marketing` |
| `status` | string | `opted_in`, `opted_out` |
| `source` | string | landing, portal, admin, import |
| `consented_at` | timestamp nullable | |
| `revoked_at` | timestamp nullable | |
| `updated_at` | timestamp | |

Unique key: `(user_id, channel, purpose)`.
Optional `notification_suppressions` for hard bounces/complaints.

### Enforcement

- Before sending a **marketing** message: require `opted_in`.
- **Transactional** messages (OTP, payment success, receipt) follow legal/operational policy; a customer opt-out should still be honored where required by law. Mark the policy per message type.
- Hard bounces/complaints create a suppression regardless of consent.
- Log the consent decision with the send attempt (no PII).

### Customer experience

- Consent toggles in the customer portal.
- Clear explanation per channel.
- Opt-out link/command in messages where feasible.
- Admin can view/update consent with reason.

## Application changes

| Area | Change |
|---|---|
| Consent service | `canSend(user, channel, purpose)` |
| Broadcast job | Check before send |
| OTP | Purpose=`transactional` policy |
| Portal | Consent toggles |
| Admin | Consent view/update |
| Audit | Consent changes |

## Tests

- Marketing send blocked without opt-in.
- Marketing send allowed with opt-in.
- Opt-out blocks marketing.
- Transactional policy behaves as approved.
- Suppression blocks sends.
- Consent change is audited.
- No PII in logs.

## Rollout and rollback

1. Add table/service (no behavior change).
2. Backfill existing consent as `unknown` (do not assume opt-in).
3. Enforce for marketing first.
4. Enforce transactional per policy.
5. Rollback: disable enforcement flag; keep records.

## Tasks

| ID | Task | Acceptance |
|---|---|---|
| T-01 | Schema/model | Migration reversible |
| T-02 | Consent service | Unit tests |
| T-03 | Broadcast enforcement | Send/block tests |
| T-04 | Portal/admin UI | Toggle/update tests |
| T-05 | Audit | Consent changes logged |
| T-06 | Docs/runbook | Policy documented |

## Acceptance criteria

- [ ] Consent is stored per channel/purpose.
- [ ] Marketing respects opt-in/opt-out.
- [ ] Transactional policy is documented/enforced.
- [ ] Suppression works.
- [ ] Consent changes are audited.
- [ ] No PII in logs.

## Risks

| Risk | Mitigation |
|---|---|
| Assuming consent for existing users | Default `unknown`; re-consent campaign |
| Blocking critical OTP | Transactional policy + fallback |
| Provider-side opt-out | Sync suppression |
| Legal ambiguity | Legal review |

## Open questions

- [ ] What is the legal basis for existing customers?
- [ ] Which messages are transactional vs marketing?
- [ ] Is double opt-in required?
- [ ] How do we handle WhatsApp provider opt-outs?

## Handoff

- **Inputs:** PRD-002, CR-008, BIZ-007, BIZ-013.
- **Next:** legal review → implementer.
