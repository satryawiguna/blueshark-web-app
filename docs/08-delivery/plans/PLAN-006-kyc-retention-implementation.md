---
id: PLAN-006
title: KYC retention implementation plan
status: in-review
owner: architect
created: 2026-12-04
updated: 2026-12-04
related:
  - PRD-002
  - CR-011
  - BIZ-013
  - SEC-001
notion_page_id: 42b0105c-d06a-817f-b7a2-ca9ac548e8e0
notion_url: https://app.notion.com/p/42b0105cd06a817fb7a2ca9ac548e8e0
---

# KYC retention implementation plan (CR-011)

## Summary

Retain KYC documents (NRIC front/back, driving licence, selfie, MariiCAS files) for **7 years**, then delete or anonymize them, with legal hold support and audit. New uploads currently go to the **public** disk, so this plan assumes the private-storage change lands first; it then covers policy, metadata, purge, and customer requests.

## Current state

- KYC files are stored on the public disk (`front-nric-images`, `back-nric-images`, `selfie-capture-images`, MariiCAS uploads).
- `user_extensions` holds file paths and NRIC/MariiCAS data.
- No retention timestamp, legal hold, purge job, or deletion-request flow.
- The private-storage migration command does not exist on `main`; it must be built as part of this CR.

## Target design

### Data model (proposed)

Add to `user_extensions`:

| Column | Type | Notes |
|---|---|---|
| `kyc_retention_expires_at` | timestamp nullable | Calculated expiry |
| `kyc_legal_hold` | boolean default false | Blocks deletion |
| `kyc_deleted_at` | timestamp nullable | Soft deletion/anonymization |
| `kyc_deletion_reason` | string nullable | Retention, request, legal |

Alternative: a dedicated `kyc_documents` table if multiple documents/versions are needed. Prefer columns for the current single-profile model.

### Retention anchor

The business approved **7 years** but not the anchor. Options:

1. 7 years after the customer's last transaction.
2. 7 years after account closure.
3. 7 years after document upload.

**Recommended:** 7 years after the later of account closure or last transaction; legal hold overrides. Confirm in `BIZ-013`.

### Purge flow

1. Daily command `app:purge-expired-kyc` (name TBD).
2. Select records with `kyc_retention_expires_at <= now()` and `kyc_legal_hold = false`.
3. Delete files from the private disk.
4. Null file paths / anonymize sensitive fields.
5. Set `kyc_deleted_at` and reason.
6. Write an audit row (CR-012) without file content.
7. Report counts; dry-run mode by default.

### Customer request flow

- A customer can request deletion; ops verifies identity.
- If no legal/retention obligation, delete/anonymize and record.
- If retention/legal hold applies, explain and defer.

## Application changes

| Area | Change |
|---|---|
| `UserExtension` | Retention fields/casts/scopes |
| Upload flow | Set retention expiry on upload/update |
| Command | Purge expired KYC with dry-run |
| Admin | Show retention/legal hold; trigger deletion |
| KYC controller | Deny access after deletion |
| Audit | Log purge/deletion/access |

## Security and privacy

- Never log file contents or raw NRIC.
- Deletion must be irreversible for files; keep only non-sensitive metadata.
- Legal hold must be explicit and audited.
- Only authorized roles can set/clear legal hold.
- Ensure backups follow the same retention policy (process, not code).

## Tests

- Not-expired records are not deleted.
- Expired records are deleted/anonymized.
- Legal hold blocks deletion.
- KYC route denies deleted documents.
- Audit row is written.
- Dry run makes no changes.
- Customer deletion request is audited.

## Rollout and rollback

1. Deploy schema + admin fields (no deletion).
2. Backfill `kyc_retention_expires_at` from an agreed anchor.
3. Run dry-run report in staging, then production.
4. Enable the scheduled purge.
5. Rollback: disable the schedule; restore from backup only if policy allows.

## Tasks

| ID | Task | Acceptance |
|---|---|---|
| T-01 | Schema + model | Fields/scopes exist |
| T-02 | Expiry calculation | Backfill report |
| T-03 | Purge command | Dry-run + delete tests |
| T-04 | Legal hold | Blocks deletion; audited |
| T-05 | Admin UI | View/set hold; request deletion |
| T-06 | KYC access guard | Deleted docs denied |
| T-07 | Docs/runbook | Policy + ops steps |

## Acceptance criteria

- [ ] Retention anchor is documented.
- [ ] Expired KYC is deleted/anonymized.
- [ ] Legal hold blocks deletion.
- [ ] Deletion is audited.
- [ ] Customer request process exists.
- [ ] KYC access denies deleted documents.
- [ ] Dry-run and rollback are documented.

## Risks

| Risk | Mitigation |
|---|---|
| Deleting records still needed | Legal hold + dry run + approval |
| Backup copies retain data | Document backup retention |
| Wrong anchor date | Confirm policy before backfill |
| Ops error | Dry run + audit + restricted roles |

## Open questions

- [ ] What is the retention anchor (closure, last transaction, upload)?
- [ ] Who can set/clear legal hold?
- [ ] Delete or anonymize?
- [ ] What is the backup retention policy?
- [ ] How are customer deletion requests verified?

## Handoff

- **Inputs:** PRD-002, CR-011, BIZ-013, SEC-001.
- **Next:** legal/compliance confirmation → architect approval → implementer.
