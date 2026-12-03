---
id: AI-004
title: Project portfolio and Cursor usage log
status: draft
owner: team
created: 2026-12-03
updated: 2026-12-03
related:
  - AI-001
  - AI-002
notion_page_id: 42b0105c-d06a-8156-9669-ee36979c6505
notion_url: https://app.notion.com/p/42b0105cd06a81569669ee36979c6505
---

# Project portfolio and Cursor usage log

Use this page to answer the email request: *“Your Laravel projects you built using Cursor (GitHub or live sites), and a sentence on how Cursor was used on each.”*

Keep every claim accurate. Link the repository or live site. If a link is private, say so and describe the project.

## Project log

| Project | Stack | Link | How Cursor was used |
|---|---|---|---|
| BlueShark BERP | Laravel 12, Filament 3, Livewire 3, MySQL 8, Pest | [GitHub](https://github.com/satryawiguna/blueshark-web-app) · Live: `<add URL>` | OpenCode is the primary runtime, with Cursor-compatible rules and skills: scoped instructions and five subagents drive Discover → PRD → Architecture → Plan → TDD implementation → review, with Notion MCP for the project OS. |
| `<project>` | `<stack>` | `<link>` | `<one sentence: what Cursor did, and what you still owned>` |
| `<project>` | `<stack>` | `<link>` | `<one sentence>` |

## Writing a good one-liner

Name the concrete work, not the tool:

- Good: “Used Cursor to scaffold Filament resources and Pest coverage for a multi-panel order back office; I owned the schema, authz, and payment rules.”
- Weak: “Used Cursor to write code faster.”

## What to include per project

- **What it is:** one sentence on the business and users.
- **Stack:** framework, database, UI, tests.
- **Link:** GitHub or live site. Mark private repos as private.
- **Cursor usage:** the specific stages and guardrails, not a generic claim.
- **Your ownership:** what you designed, reviewed, or decided yourself.

## BlueShark BERP — detailed entry

**What it is:** A Laravel application for an e-bike retailer covering POS, orders, payments, promotions, battery subscriptions, a customer portal, and a partner API.

**Stack:** Laravel 12, Filament 3 (admin and customer panels), Livewire 3, MySQL 8 with reporting views, Pest 3, Passport/Sanctum, Filament Shield, Scramble, Sentry.

**Cursor usage:**

- `.cursor/rules` encodes the API envelope, Filament panel rules, additive migrations, MySQL views, PII handling, and payment idempotency.
- Five subagents separate design, planning, implementation, testing, and review. Architect, Planner, and Reviewer are read-only; the Implementer cannot approve its own work.
- Stage skills produce discovery briefs, PRDs, architecture/ADRs, API contracts, UI/UX specs, database designs, test plans, and threat models.
- Notion MCP publishes the project OS so the team can review decisions outside the IDE.
- Quality gates: Pint on changed files, Larastan/PHPStan with a baseline, Pest against a dedicated MySQL test database, and changed-files CI.

**Ownership:** product rules, schema, authorization, payment behavior, and final review remain human decisions.

## Gaps to fill

- [x] Add the GitHub repository URL.
- [ ] Add the live site URL.
- [ ] Add the other Laravel projects and their one-line Cursor usage.
- [ ] Confirm what may be shared publicly.
