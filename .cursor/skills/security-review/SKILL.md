---
name: security-review
description: Run a security and threat-model review for changes touching auth, payments, PII, uploads, webhooks, or public endpoints. Use when you need STRIDE analysis, an authorization matrix, findings by severity, and mitigations.
---

# Security review

Find security problems before they ship. Do not edit code unless explicitly asked; produce findings and fixes.

## When to use

- Login, IDS, Passport, Sanctum, roles, permissions, or policies.
- Payments, refunds, subscriptions, promo eligibility, or callbacks.
- NRIC, phone numbers, selfies, MariiCAS documents, addresses, or exports.
- File uploads, PDFs, QR codes, or external URLs.
- API docs access, broadcast settings, or admin-only reports.

## Inputs

- The change or feature.
- The architecture and data flow.
- Relevant routes, controllers, middleware, policies, models, and jobs.
- The acceptance criteria.

## Steps

1. List the assets and their sensitivity.
2. List the actors and trust levels.
3. Draw the trust boundaries.
4. Run a STRIDE analysis: spoofing, tampering, repudiation, information disclosure, denial of service, elevation of privilege.
5. Build an authorization matrix: guest, customer, partner, admin.
6. Check:
   - IDOR: can a caller read another customer's data?
   - Mass assignment of roles, statuses, amounts.
   - Validation and output escaping.
   - Secrets in code, logs, docs, or Sentry.
   - PII in logs, queue payloads, and exports.
   - Upload type, size, storage location, and filename handling.
   - Payment signature, amount, currency, reference, replay, and ordering.
   - SSRF in spiders, PDF fetchers, and callback URLs.
   - Rate limits on public endpoints.
   - CSRF exceptions and `RestrictedApiDocsAccess`.
7. Classify findings by severity and propose a concrete fix.
8. State residual risk and who accepts it.
9. Map each finding to a test.

## Output

Create `docs/07-security/SEC-###-<slug>.md` from `docs/templates/threat-model.md`.

## Quality bar

- Findings are specific and evidenced, not generic.
- Every finding has a severity and a fix.
- The authz matrix covers cross-tenant access.
- Payment and upload paths are examined.
- Residual risk is explicit.

## Handoff

End with inputs used, findings, mitigations, and `Next agent: implementer / reviewer`.
