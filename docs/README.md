---
id: DOC-000
title: BlueShark BERP documentation index
status: approved
owner: team
created: 2026-12-03
updated: 2026-12-04
related: []
notion_page_id: 42b0105c-d06a-81fb-a748-d67790262ffe
notion_url: https://app.notion.com/p/42b0105cd06a81fba748d67790262ffe
---

# Documentation index

`docs/` is the source of truth for product, architecture, API, UI/UX, database, testing, security, and delivery decisions. Notion is the published mirror.

## Start here

1. Read `AGENTS.md` for the operating rules.
2. Read `docs/09-ai-workspace/opencode.md` for the primary runtime.
3. Pick a stage below and use its slash command, skill, and template.
4. End every document with a **Handoff** section.
5. Publish with `/notion-sync`.

## Scope of this baseline

`main` contains the **original application code**, this documentation set, and the AI workspace. The 2026-12-03 security hardening slice was moved to the `security/hardening` branch and is **not deployed**; do not assume any fix is live. `SEC-001` and `PLAN-001` are the authoritative list of open findings and planned remediation, and `PRD-002` turns the confirmed business decisions into change requests.

## Runtime

OpenCode is the primary runtime. The native commands are:

```text
/discover  /prd  /architecture  /api  /uiux  /database
/implement /test /security      /review /ship  /notion-sync
```

- Config: `opencode.json`
- Agents: `.opencode/agents/`
- Commands: `.opencode/commands/`
- Skills: `.cursor/skills/` (shared with Cursor)
- Scoped instructions: root and nested `AGENTS.md`

Cursor remains compatible through `.cursor/`. See `docs/09-ai-workspace/cursor-setup.md`.

## Project context baseline (as-is)

These documents are the reconstructed baseline of the project, not empty templates. Each one states its evidence and open questions.

| Document | What it covers |
|---|---|
| [DISC-001](00-discovery/DISC-001-blueshark-berp-context.md) | Users, problem, current state, constraints, risks |
| [PRD-001](01-prd/PRD-001-berp-product-baseline.md) | Capability map, user stories, requirements, NFRs |
| [PRD-002](01-prd/PRD-002-business-change-requests.md) | 15 change requests from the validation session |
| [ARCH-001](02-architecture/ARCH-001-berp-system-context.md) | Components, data flows, boundaries, failure modes |
| [ADR-001](02-architecture/adr/ADR-001-modular-monolith-dual-panels.md) | Modular monolith + dual Filament panels |
| [ADR-002](02-architecture/adr/ADR-002-reporting-views-mariadb.md) | MariaDB reporting views |
| [ADR-003](02-architecture/adr/ADR-003-partner-api-envelope.md) | Partner API envelope and client-token auth |
| [API-001](03-api/API-001-partner-api-baseline.md) | Current partner API contract and gaps |
| [UX-001](04-uiux/UX-001-current-experience-map.md) | Surfaces, flows, states, accessibility |
| [DB-001](05-database/DB-001-schema-baseline.md) | Tables, views, FKs, indexes, data quality |
| [TEST-001](06-testing/TEST-001-current-coverage-and-strategy.md) | Coverage baseline and P0/P1 test plan |
| [TEST-002](06-testing/TEST-002-audit-trail-test-plan.md) | Audit trail test plan (CR-012) |
| [SEC-001](07-security/SEC-001-threat-model.md) | Threat model and security findings |
| [PLAN-001](08-delivery/PLAN-001-stabilization-roadmap.md) | Prioritized remediation roadmap |
| [PLAN-002](08-delivery/plans/PLAN-002-change-request-delivery-plan.md) | Phased delivery plan for PRD-002 |
| [PLAN-003](08-delivery/plans/PLAN-003-audit-trail-implementation.md) | P0 audit trail implementation |
| [PLAN-004](08-delivery/plans/PLAN-004-magic-token-implementation.md) | P0 magic token hardening |
| [PLAN-005](08-delivery/plans/PLAN-005-partner-entitlement-implementation.md) | P0 partner entitlement |
| [PLAN-006](08-delivery/plans/PLAN-006-kyc-retention-implementation.md) | P0 KYC retention |
| [PLAN-007](08-delivery/plans/PLAN-007-refund-approval-implementation.md) | P1 refund approval |
| [PLAN-008](08-delivery/plans/PLAN-008-mariicas-sla-implementation.md) | P1 MariiCAS approval SLA |
| [PLAN-009](08-delivery/plans/PLAN-009-subscription-dunning-implementation.md) | P1 subscription dunning |
| [PLAN-010](08-delivery/plans/PLAN-010-pos-stock-and-payments-implementation.md) | P1 POS stock and payment modes |
| [PLAN-011](08-delivery/plans/PLAN-011-qbill-source-of-truth-implementation.md) | P1 QBill source of truth |
| [PLAN-012](08-delivery/plans/PLAN-012-pos-discount-implementation.md) | P1 POS discount limit |
| [PLAN-013](08-delivery/plans/PLAN-013-notification-consent-implementation.md) | P1 notification consent |
| [PLAN-014](08-delivery/plans/PLAN-014-kpi-instrumentation-implementation.md) | P1 KPI instrumentation |
| [PLAN-015](08-delivery/plans/PLAN-015-deposit-withdrawal-implementation.md) | P2 deposit/withdrawal |
| [PLAN-016](08-delivery/plans/PLAN-016-on-call-escalation-implementation.md) | P2 on-call/escalation |
| [DEL-001](08-delivery/CHANGE-REQUEST-TRACKER.md) | Consolidated change request tracker |
| [OPS-002](08-delivery/RELEASE-READINESS-CHECKLIST.md) | Release readiness checklist |
| [DEL-002](08-delivery/PHASE-0-KICKOFF.md) | Phase 0 kickoff and owner assignment |
| [OPS-001](08-delivery/KNOWN-ISSUES.md) | Known issues and technical debt |

## Business flows

The business-flow series explains how the company operates, independent of code structure:

| Document | Flow |
|---|---|
| [BIZ-000](10-business/BIZ-000-business-context-and-glossary.md) | Actors, systems, glossary, status model |
| [BIZ-001](10-business/BIZ-001-solo1-promotion-flow.md) | SOLO1 promotion: register → MariiCAS → pay → KYC → receipt |
| [BIZ-002](10-business/BIZ-002-retail-pos-order-flow.md) | Retail/POS: customer → items → payment → receipt |
| [BIZ-003](10-business/BIZ-003-battery-subscription-flow.md) | Subscription: e-mandate → OTP → first/recurring payment |
| [BIZ-004](10-business/BIZ-004-payments-refunds-reconciliation-flow.md) | Payments, refunds, deposits, reconciliation |
| [BIZ-005](10-business/BIZ-005-customer-self-service-and-partner-api-flow.md) | Customer portal and partner API |
| [BIZ-006](10-business/BIZ-006-admin-operations-and-reporting-flow.md) | Admin operations and reports |
| [BIZ-007](10-business/BIZ-007-notifications-and-customer-communication-flow.md) | WhatsApp/SMS/FCM notifications |
| [BIZ-008](10-business/BIZ-008-identity-and-access-flow.md) | Identity and access boundaries |
| [BIZ-009](10-business/BIZ-009-end-to-end-business-process-map.md) | End-to-end process map and handoffs |
| [BIZ-010](10-business/BIZ-010-raci-and-decision-rights.md) | RACI and decision rights |
| [BIZ-011](10-business/BIZ-011-business-rules-and-kpi-catalog.md) | Business rules and KPI catalog |
| [BIZ-012](10-business/BIZ-012-customer-journey-map.md) | Customer journey map |
| [BIZ-013](10-business/BIZ-013-business-rules-validation-workbook.md) | Business rules validation workbook |
| [BIZ-014](10-business/BIZ-014-operational-exception-and-runbook-matrix.md) | Operational exception and runbook matrix |
| [BIZ-015](10-business/BIZ-015-executive-business-context-summary.md) | Executive business context summary |
| [BIZ-016](10-business/BIZ-016-business-rules-validation-pack.md) | Business rules validation pack |

## Lifecycle

```text
Discover → PRD → Architecture → API / UI-UX / Database
       → Plan → Implement → Test → Review → Deliver
```

| Stage | Folder | Skill | Template |
|---|---|---|---|
| Discover | `00-discovery/` | `/discover` | `templates/discovery-brief.md` |
| PRD | `01-prd/` | `/write-prd` | `templates/prd.md` |
| Architecture | `02-architecture/` | `/design-architecture` | `templates/architecture.md` |
| Decision record | `02-architecture/adr/` | `/design-architecture` | `templates/adr.md` |
| API | `03-api/` | `/design-api` | `templates/api-spec.md` |
| UI/UX | `04-uiux/` | `/design-uiux` | `templates/uiux-spec.md` |
| Database | `05-database/` | `/design-database` | `templates/database-design.md` |
| Testing | `06-testing/` | `/write-tests` | `templates/test-plan.md` |
| Security | `07-security/` | `/security-review` | `templates/threat-model.md` |
| Plan | `08-delivery/plans/` | planner agent | `templates/implementation-plan.md` |
| Review | `08-delivery/reviews/` | reviewer agent | `templates/review-report.md` |
| Delivery | `08-delivery/` | `ship-feature` | `templates/delivery-record.md` |
| AI workspace | `09-ai-workspace/` | — | — |

## Conventions

- File names: `<ID>-<kebab-slug>.md`, for example `PRD-001-order-cancellation.md`.
- IDs are stable and never reused.
- Status: `draft` → `in-review` → `approved` → `superseded`.
- Frontmatter is required. See `.cursor/rules/60-docs.mdc`.
- ADRs are immutable once accepted; supersede with a new ADR.
- Link code paths, tickets, and related docs.
- No secrets or customer PII.

## Agent map

| Agent | Owns |
|---|---|
| `architect` | Architecture, ADRs, database and API design |
| `planner` | PRDs, task breakdown, acceptance criteria |
| `implementer` | Code and tests |
| `tester` | Test strategy, Pest tests, coverage |
| `reviewer` | Independent review and verdict |

## Notion

- Root page: `42b0105c-d06a-80c3-a5e6-c1c0b571d23b`
- Mapping: `docs/notion-map.yaml`
- Publish/pull: `/notion-sync`
- Setup: `docs/09-ai-workspace/notion-setup.md`
- The Notion **Docs Index** tracks ID, Title, Phase, Status, Owner, Repo Path, Notion URL, and Updated.

## Operational notes

- Known issues and technical debt: `docs/08-delivery/KNOWN-ISSUES.md`
