---
id: PLAN-016
title: On-call and escalation implementation plan
status: in-review
owner: planner
created: 2026-12-04
updated: 2026-12-04
related:
  - PRD-002
  - CR-013
  - BIZ-014
  - BIZ-013
notion_page_id: 42b0105c-d06a-8112-a734-d997e967547d
notion_url: https://app.notion.com/p/42b0105cd06a8112a734d997e967547d
---

# On-call and escalation implementation plan (CR-013)

## Summary

The business approved **business hours + escalation** for S1/S2. This is primarily a process change: publish the rota, escalation path, incident log, and runbooks, then drill them. No code change is required for v1.

## Current state

- No on-call rota, escalation matrix, or incident log documented.
- `BIZ-014` defines severity and exception catalog, but not named owners/contacts.

## Target operating model

### Coverage

| Window | Coverage |
|---|---|
| Business hours | Primary on-call + secondary |
| After hours | Escalation to secondary/manager; provider support for provider outages |
| Major incident | Incident lead + comms owner |

### Roles

| Role | Responsibility |
|---|---|
| Primary on-call | Triage S1/S2, contain, update incident log |
| Secondary | Backup/escalation |
| Incident lead | Coordinate major incidents and decisions |
| Comms owner | Customer/internal updates |
| Provider contact | BPG/QBill/IDS/YCloud escalation |

### Escalation matrix

| Severity | Acknowledge | Escalate if unresolved | Who |
|---|---|---|---|
| S1 | 15 min | 30 min | Secondary → manager → provider |
| S2 | 30 min | 2 hours | Secondary → manager |
| S3 | 1 business day | 2 business days | Ops lead |
| S4 | 3 business days | Next sprint | Team lead |

Confirm the numbers with ops.

## Deliverables

1. On-call rota and contact sheet.
2. Escalation matrix and provider contacts.
3. Incident log template (date, severity, owner, timeline, customer impact, resolution).
4. Post-incident review template for S1/S2.
5. Link to `BIZ-014` runbooks and `SEC-001` security incidents.
6. Communication templates (internal/customer).
7. Quarterly drill.

## Incident log fields

- Incident ID, detected at, severity, flow/system.
- Impact (customers, money, duration).
- Owner, responders.
- Timeline of actions.
- Root cause, resolution, follow-ups.
- Customer comms sent.

## Implementation steps

| Step | Output | Owner |
|---|---|---|
| 1 | Confirm rota/contacts | Ops lead |
| 2 | Publish escalation matrix | Ops lead |
| 3 | Create incident log | Ops/engineering |
| 4 | Link runbooks | Engineering |
| 5 | Run tabletop drill | Ops |
| 6 | Review and adjust | Ops |

## KPIs

- Acknowledge time vs target.
- Resolution time vs target.
- Incident volume by severity.
- Repeat incidents.
- Post-incident actions completed.

## Tests / drills

- Tabletop S1 payment provider outage.
- Tabletop S2 subscription debit failure.
- Contact list verification.
- Escalation timing drill.

## Acceptance criteria

- [ ] Rota and contacts are published.
- [ ] Escalation matrix is approved.
- [ ] Incident log is in use.
- [ ] S1/S2 runbooks are linked.
- [ ] At least one drill completed.
- [ ] Post-incident review template exists.

## Risks

| Risk | Mitigation |
|---|---|
| Unclear ownership | Named rota + escalation |
| Provider contact missing | Contract review |
| Burnout | Rotate primary/secondary |
| No follow-through | Track post-incident actions |

## Open questions

- [ ] Who is primary/secondary?
- [ ] What are the exact SLA numbers?
- [ ] What is the after-hours escalation path?
- [ ] Where is the incident log kept?
- [ ] Which provider contacts are current?

## Handoff

- **Inputs:** PRD-002, CR-013, BIZ-014, BIZ-013.
- **Next:** ops approval → publish rota/log → drill.
