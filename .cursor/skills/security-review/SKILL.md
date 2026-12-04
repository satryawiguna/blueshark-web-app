---
name: security-review
description: Threat-model and security-review Blueshark BERP changes involving auth, PII/KYC, payments, uploads, callbacks, or public APIs. Use before merging sensitive changes or when asked for a security audit.
---

# Security review

## When to use

Use for any change that touches identity, authorization, KYC/PII, payments, refunds, subscriptions, uploads, callbacks, or public endpoints.

## Inputs

- The diff or design.
- The architecture and data flow.
- Existing policies, middleware, routes, and tests.

## Procedure

1. List assets: money, KYC documents, customer PII, tokens, order state.
2. List actors and trust boundaries.
3. Apply STRIDE:
   - Spoofing
   - Tampering
   - Repudiation
   - Information disclosure
   - Denial of service
   - Elevation of privilege
4. Check the Blueshark-specific risks:
   - IDOR on orders, payments, receipts, subscriptions, KYC.
   - Panel access boundaries (`admin` vs `customer`).
   - OTP expiry, attempt limits, replay.
   - Payment callback signature, amount, reference, idempotency.
   - Signed or tokenized receipt links.
   - Private KYC storage and authorized download.
   - Rate limits on login, OTP, callbacks, public lookup.
   - Secrets in code, config, logs, and docs.
5. Classify findings: Blocker, Major, Minor, Nit.
6. Propose a concrete fix and a verification test for each finding.
7. State what could not be verified.

## Rules

- Do not exploit production systems.
- Do not include real PII or secrets in the report.
- A finding without a reproduction or code reference is a hypothesis, not a finding.
- Do not approve with an open Blocker.

## Output

Publish a `SEC-###` page under **Security**:

```markdown
# SEC-### — <title>

## Scope and assumptions
## Assets and actors
## Trust boundaries
## STRIDE analysis
## Findings
### Blocker
- [ ] `path:line` — issue. Impact. Fix. Test.
### Major
### Minor
## Verification
## Residual risk
## Handoff
```

Update the **Docs Index**.

## Quality checklist

- Each finding cites code.
- Each finding has a concrete fix.
- Authz and IDOR are explicitly checked.
- Payment replay and amount checks are explicitly checked.
- No secrets or PII in the report.
