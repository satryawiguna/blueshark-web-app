# Business flows

This folder documents how BlueShark BERP works as a business, not how the code is structured. Each flow is reconstructed from the application, routes, database schema, and Filament/Livewire behavior as observed on **2026-12-03**.

## Documents

| ID | Flow | Primary actors |
|---|---|---|
| `BIZ-000` | Business context, actors, systems, and glossary | All |
| `BIZ-001` | SOLO1 promotion flow | Promo customer, admin, MariiCAS, BPG |
| `BIZ-002` | Retail / POS order flow | Salesperson, customer, finance |
| `BIZ-003` | Battery subscription flow | Subscriber, finance/ops, BPG, SMS/WhatsApp |
| `BIZ-004` | Payments, refunds, deposits, and reconciliation | Customer, finance, BPG, wallet |
| `BIZ-005` | Customer self-service and partner API | Customer, partner |
| `BIZ-006` | Admin operations and reporting | Admin, finance, ops |
| `BIZ-007` | Notifications and customer communication | Customer, admin, YCloud/SMS/FCM |
| `BIZ-008` | Identity and access | Customer, staff, admin, partner |
| `BIZ-009` | End-to-end business process map | All |
| `BIZ-010` | RACI and decision rights | All |
| `BIZ-011` | Business rules and KPI catalog | All |
| `BIZ-012` | Customer journey map | Customer-facing teams |
| `BIZ-013` | Business rules validation workbook | Business owners, finance, ops |
| `BIZ-014` | Operational exception and runbook matrix | Support, ops, finance, engineering |
| `BIZ-015` | Executive business context summary | Leadership/stakeholders |
| `BIZ-016` | Business rules validation pack | Workshop facilitator, owners |

## How to use these documents

- **Discovery / PRD:** start with `BIZ-000` and the relevant flow.
- **Architecture:** use the data and system touchpoints in each flow, then `ARCH-001`, `DB-001`, `API-001`.
- **UI/UX:** use the steps, decisions, and exception paths to design screens and states.
- **Testing:** each decision and exception is a test candidate.
- **Operations:** use the exception sections and KPIs to define runbooks.

## Conventions

- **Observed** means directly supported by code/schema.
- **Inferred** means a business rule implied by the implementation but not documented by the business.
- **Unknown** means the repository does not contain enough evidence.
- Money is MYR unless stated otherwise.
- Dates/times use the app's existing formats; do not assume timezone without validation.
- No customer PII or secrets are reproduced here.

## Open questions

Business owners should validate the inferred rules, prices, status transitions, SLAs, and retention policies before these documents are treated as policy.
