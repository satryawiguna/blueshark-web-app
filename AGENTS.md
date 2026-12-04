# AGENTS.md — Blueshark BERP

Operating manual for AI coding agents working in this repository. Read this file before making changes.

## 1. What this project is

Blueshark BERP is a Laravel application for an e-bike retail business. It covers:

- **Retail and POS** — products, accessories, orders, bills, payments, receipts.
- **Promotions** — `PromoSolo` campaigns, enrollment, eligibility, approvals.
- **Subscriptions** — battery subscription plans, payment requests, receipts, OTP.
- **Customer portal** — order history and self-service in the `customer` Filament panel.
- **Admin back office** — Filament resources, reports, users, roles, broadcast settings.
- **Public flows** — Solo1 landing page, subscription wizard, order receipt/print.
- **Partner API** — dashboard and order lookup for external clients.
- **Integrations** — IDS login, Passport OAuth, Sanctum tokens, BPG, QBill, Gotenberg, Pusher, Sentry.

The business is money- and PII-sensitive. Treat every change to payments, subscriptions, identity, KYC, or customer data as security-sensitive.

## 2. Stack

| Layer | Technology |
|---|---|
| Language | PHP 8.3 (Composer requires `^8.2`) |
| Framework | Laravel 12 |
| Admin/customer UI | Filament 3 (panels: `admin`, `customer`) |
| Interactive UI | Livewire 3, Alpine.js, Tailwind CSS 4 |
| Database | MySQL 8, including SQL reporting views |
| Auth | Laravel Sanctum, Laravel Passport, IDS login, Filament Shield |
| API docs | Dedoc Scramble (`/docs/api`) |
| Tests | Pest 3 / PHPUnit |
| Formatting | Laravel Pint |
| Static analysis | Larastan / PHPStan (baseline committed) |
| Queue/cache/session | Database drivers (Pusher for broadcasting) |
| Build | Vite 6, npm |
| Agent runtime | Cursor-first; OpenCode-compatible |

## 3. Repository map

```text
app/
  Console/Commands/        Scheduled/CLI commands
  Contracts/               Service contracts
  Exports/                 Excel exports
  Filament/                Admin + customer Filament panels
  Helpers/                 Domain helpers
  Http/Controllers/        HTTP controllers (Api/ for partner API)
  Http/Middleware/         Custom middleware
  Jobs/                    Queued jobs
  Livewire/                Livewire components (POS, subscribe, landing)
  Models/                  Eloquent models
  Policies/                Authorization policies
  Providers/               Service + Filament panel providers
  Rules/                   Custom validation rules
  Services/                Business logic and integrations
  Spiders/                 RoachPHP crawlers
  Supports/                Small support classes
bootstrap/                 App bootstrap and middleware aliases
config/                    Configuration (never call env() outside this folder)
database/
  factories/               Model factories
  migrations/              Schema changes and SQL views
  seeders/                 Seed data
resources/                 Views, CSS, JS
routes/                    web.php, api.php, console.php, channels.php
tests/                     Pest tests (Feature/, Unit/)
.cursor/                   Cursor rules, subagents, skills, MCP config
.github/                   CI workflow and PR template
```

There is **no local `docs/` folder**. Product and engineering documentation lives in Notion.

## 4. Commands

```bash
# Setup
composer install
npm install
cp .env.example .env          # only if .env is missing
php artisan key:generate
php artisan migrate

# Development
composer dev                  # serve + queue + pail + vite
php artisan route:list
php artisan queue:listen --tries=1
php artisan pail

# Tests
php artisan test --compact
php artisan test --filter=OrderTest

# Formatting (changed files only)
php vendor/bin/pint --dirty
php vendor/bin/pint --test app/Filament/Resources/OrderResource.php

# Static analysis
php vendor/bin/phpstan analyse --memory-limit=1G --no-progress

# Full local gate
composer quality

# Assets
npm run build
```

Local tests default to SQLite in `phpunit.xml` for fast checks. Tests that need MySQL views or database-specific behavior must use a dedicated MySQL test database (`berp_test`) through `.env.testing`; CI runs the suite against MySQL.

## 5. Non-negotiables

1. **Read before you write.** Inspect the relevant models, services, migrations, policies, and tests before proposing a change. Cite file paths in your summary.
2. **Never expose secrets.** Do not read, print, copy, or commit `.env`, keys, tokens, customer data, or production dumps. Use `.env.example` for configuration examples.
3. **Never edit an applied migration.** Add a new migration. The only exception is an unreleased migration on a local branch with explicit human approval.
4. **No destructive database commands** (`migrate:fresh`, `db:wipe`, `DROP TABLE`, truncation) without explicit human approval, and only against a local or test database.
5. **Never weaken authorization.** New Filament resources/pages need policies. Respect Shield roles and existing middleware.
6. **Preserve the API contract.** Keep the `code` / `data` / `message` envelope and existing status codes unless the task explicitly changes them.
7. **No business logic in controllers, Filament resources, or Blade.** Put it in `app/Services`, `app/Supports`, or a dedicated action class.
8. **Use `config()` in application code.** `env()` belongs only in `config/*.php`.
9. **No debug leftovers.** Do not commit `dd()`, `dump()`, `var_dump()`, `ray()`, `console.log`, or commented-out code.
10. **Run the gates before claiming done.** Pint, PHPStan, and Pest. Report the exact commands and results.
11. **Document in Notion.** Any behavior, schema, API, architecture, or delivery change is published to Notion through the `notion-sync` skill.
12. **Small, reviewable changes.** One logical change per branch/PR. Do not mass-reformat unrelated files.
13. **Do not edit** `vendor/`, `node_modules/`, `public/build/`, `public/css/filament/admin/theme.css` (generated), or `bootstrap/cache/`.
14. **Ask before adding a dependency, changing a schema, or altering auth/payment flows.**

## 6. Workflow

```text
Frame → Discover → PRD → Architecture → Plan
      → Implement (TDD) → Test → Static analysis
      → Review → Publish to Notion → PR → Merge
```

| Stage | Agent | Skill | Output | Gate |
|---|---|---|---|---|
| Frame | Main agent | — | Scoped task with constraints | Ambiguity resolved |
| Discover | Planner | `discover` | Discovery brief | Users, problem, constraints, risks |
| PRD | Planner | `write-prd` | PRD with acceptance criteria | Testable AC and non-goals |
| Architecture | Architect | `design-architecture` | Architecture doc + ADRs | Boundaries, authz, rollback |
| API | Architect | `design-api` | API contract | Envelope, auth, errors, idempotency |
| UI/UX | Planner | `design-uiux` | Flows, states, accessibility | Empty/loading/error states |
| Database | Architect | `design-database` | ERD, migration, backfill | Additive, indexed, reversible |
| Plan | Planner | `plan-delivery` | Ordered tasks | Each task 1–5 files, testable |
| Implement | Implementer | — | Code + tests | Focused test + gates |
| Test | Tester | `write-tests` | Test report | AC mapped to tests |
| Security | Reviewer | `security-review` | Threat model + findings | No open blocker |
| Review | Reviewer | — | Findings + verdict | APPROVE |
| Publish | Any | `notion-sync` | Notion pages + Docs Index | Mapping current |
| End-to-end | Main agent | `ship-feature` | Delivery record | All gates |

Every artifact ends with a **Handoff** section: inputs used, decisions, artifacts, verification, open questions, next agent.

## 7. Agent roster

| Agent | Use for | Can edit? | Definition |
|---|---|---|---|
| `architect` | Boundaries, ADRs, data model, API/UI contracts | Notion only | `.cursor/agents/architect.md` |
| `planner` | PRD → ordered tasks, acceptance criteria, test plan | Notion only | `.cursor/agents/planner.md` |
| `implementer` | Code and tests that follow an approved plan | Code + tests | `.cursor/agents/implementer.md` |
| `tester` | Test strategy, Pest tests, regression, coverage | Tests/fixtures | `.cursor/agents/tester.md` |
| `reviewer` | Independent review, security, performance, DoD | Read-only | `.cursor/agents/reviewer.md` |

Architect and Planner write only to Notion. The Reviewer is fully read-only and returns its report in the response. No agent may approve its own work, and the Reviewer must run in a fresh context with the diff and acceptance criteria.

## 8. Definition of Done

A change is done only when:

- Acceptance criteria are met and demonstrated.
- Tests are added or updated, and `php artisan test` passes.
- `php vendor/bin/pint --test` passes on changed files.
- `php vendor/bin/phpstan analyse` passes (with the committed baseline).
- Authorization and validation are covered for new endpoints/screens.
- No secrets, PII, debug code, or unrelated changes are included.
- Documentation is published to Notion and the Docs Index is current.
- The PR description contains commands run, results, screenshots for UI changes, and risks.

## 9. Documentation and Notion

- **Notion is the source of truth for documentation.** The repo holds only machine-readable operating config.
- Root page: **Blueshark Web App's Workspace**.
- Use the `notion-sync` skill to create or update pages. Pull before publishing to avoid overwriting comments.
- Every document has a stable ID (`DISC-001`, `PRD-001`, `ARCH-001`, `ADR-001`, `API-001`, `UX-001`, `DB-001`, `TEST-001`, `SEC-001`, `PLAN-001`, `AI-001`–`AI-010`).
- Record each document in the **Docs Index** database: ID, Title, Phase, Type, Status, Owner, Updated.
- Do not put secrets, credentials, or customer PII in documentation.
- Do not create a local `docs/` folder.

## 10. Context hygiene

- Cursor loads this `AGENTS.md` plus the always-on `.cursor/rules/00-core.mdc`.
- OpenCode compatibility: `opencode.json` points OpenCode at `.cursor/skills` and the Notion MCP; `AGENTS.md` remains the shared operating manual.
- Scoped rules load by glob; keep them short and specific.
- Skills load on demand from `.cursor/skills/*/SKILL.md`; invoke them by name.
- Subagents live in `.cursor/agents/` and run in isolated context. Pass the plan, diff, acceptance criteria, and relevant files explicitly.
- MCP servers are configured in `.cursor/mcp.json`. Authenticate through Cursor; never paste credentials into chat.
- `.cursorignore` blocks secrets. `.cursorindexingignore` blocks vendor/build/log noise.
- Keep the root file focused. If guidance grows, move detail into a skill or a scoped rule.

## 11. Current baseline

- The repository is on branch `satryawiguna/blueshark-web-app`; `main` holds the original application code.
- The AI workspace was rebuilt on 2026-12-05 for Cursor-first operation. Notion is the documentation home.
- `app/Http/Controllers/NotifyController.php` references missing models and jobs (`Receipt`, `PaymentRequestNotifyLog`, `SendDebitNotify`, `SendSubscribeNotify`) and is excluded from PHPStan. The `/notify/*` routes point to it. Treat this as a P0 blocker: do not extend it; confirm the intended flow before changing it.
- `tests/Feature/ExampleTest.php` asserts the `/` redirect to `lp.solo1`.
- Test coverage is minimal. The `security/hardening` branch contains seven security test files and hardening changes that are **not merged** into `main`.
- Migrations create MySQL reporting views (`v_daily_sales_report`, `v_order_with_payment`, `v_complete_order_report`, `v_promotion_tracking_report`). They do not run on SQLite.
- The partner API is unversioned under `/api` and uses the `code` / `data` / `message` envelope.
- Pint is not clean across all legacy files. Gate only changed files; do not mass-reformat.

## 12. When in doubt

- Prefer the existing pattern over a new abstraction.
- Prefer a smaller change over a rewrite.
- Stop and ask when a change touches auth, payments, PII, schema, or a public API.
- If the plan conflicts with the code, report the conflict before implementing.
