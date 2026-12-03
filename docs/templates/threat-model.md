---
id: SEC-000
title: Threat model title
status: draft
owner: reviewer
created: YYYY-MM-DD
updated: YYYY-MM-DD
related: []
notion_page_id: ""
notion_url: ""
---

# Threat model

## Summary

One paragraph: what is being protected and from whom.

## Assets

| Asset | Sensitivity | Where it lives |
|---|---|---|
| Customer PII | High | MySQL, storage |
| Payment records | High | MySQL, QBill/BPG |
| Admin access | High | Passport, Shield |
| Promo eligibility | Medium | MySQL, services |

## Actors

| Actor | Trust level | Capabilities |
|---|---|---|
| Customer | Authenticated | Own orders, subscription |
| Partner | Authenticated | Dashboard, order lookup |
| Admin | High | Back office |
| Anonymous | Untrusted | Landing page, public callbacks |
| External service | Semi-trusted | Webhooks, IDS |

## Trust boundaries

```mermaid
flowchart LR
  U[Browser] -->|HTTPS| W[Laravel]
  W --> D[(MySQL)]
  W --> P[Payment provider]
  W --> I[IDS]
  W --> S[Storage]
```

## STRIDE analysis

| Threat | Scenario | Impact | Likelihood | Mitigation | Owner |
|---|---|---|---|---|---|
| Spoofing |  |  |  |  |  |
| Tampering |  |  |  |  |  |
| Repudiation |  |  |  |  |  |
| Information disclosure |  |  |  |  |  |
| Denial of service |  |  |  |  |  |
| Elevation of privilege |  |  |  |  |  |

## Authorization matrix

| Resource | Guest | Customer | Partner | Admin |
|---|---|---|---|---|
| Own orders | No | Read | No | Read |
| Other customer orders | No | No | No | Read |

## Findings

| ID | Severity | Finding | Evidence | Fix |
|---|---|---|---|---|
| SEC-001 |  |  |  |  |

## Mitigations

- 

## Residual risk

| Risk | Accepted by | Rationale |
|---|---|---|
|  |  |  |

## Verification

- Tests:
- Manual checks:
- Scans:

## Handoff

- Inputs used:
- Findings:
- Next agent: implementer / reviewer
