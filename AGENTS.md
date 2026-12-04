# AGENTS.md — BlueShark BERP

Operating manual for AI coding agents working in this repository. Read this file before making changes.

## 1. What this project is

BlueShark BERP is a Laravel application for an e-bike retail business. It covers:

- **Retail and POS** — products, accessories, orders, bills, payments, receipts.
- **Promotions** — `PromoSolo` campaigns, enrollment, eligibility, approvals.
- **Subscriptions** — battery subscription plans, payment requests, receipts, OTP.
- **Customer portal** — customer order history and self-service in the `customer` Filament panel.
- **Admin back office** — Filament resources, reports, users, roles, broadcast settings.
- **Public flows** — Solo1 landing page, subscription wizard, order receipt/print.
- **Partner API** — dashboard and order lookup for external clients.
- **Integrations** — IDS login, Passport OAuth, Sanctum tokens, BPG, QBill, Gotenberg, Pusher, Sentry.

The business is money- and PII-sensitive. Treat every change to payments, subscriptions, identity, or customer data as security-sensitive.

## 2. Stack

| Layer | Technology |
|---|---|
| Language | PHP 8.3 (Composer requires `^8.2`) |
| Framework | Laravel 12 |
| Admin/customer UI | Filament 3 (panels: `admin`, `customer`) |
| Interactive UI | Livewire 3, Alpine.js, Tailwind CSS 4 |
| Database | MySQL 8, including SQL views |
| Auth | Laravel Sanctum, Laravel Passport, IDS login, Filament Shield |
| API docs | Dedoc Scramble (`/docs/api`) |
| Tests | Pest 3 / PHPUnit |
| Formatting | Laravel Pint |
| Static analysis | Larastan / PHPStan (baseline committed) |
| Queue/cache/session | Database drivers (Pusher for broadcasting) |
| Build | Vite 6, npm |
| Agent runtime | OpenCode V2 (primary); Cursor-compatible rules and skills in `.cursor/` |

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
bootstrap/                 App bootstrap, middleware aliases
config/                    Configuration (never call env() outside this folder)
database/
  factories/               Model factories
  migrations/              Schema changes and SQL views
  seeders/                 Seed data
docs/                      Versioned documentation (published to Notion)
resources/
  css/                     Tailwind + Filament theme source
  js/                      Frontend entrypoints
  views/                   Blade layouts and Livewire views
routes/                    web.php, api.php, console.php, channels.php
tests/                     Pest tests (Feature/, Unit/)
.opencode/                 OpenCode agents and slash commands
opencode.json              OpenCode skills + Notion MCP configuration
.cursor/                   Cursor-compatible rules, agents, skills, MCP config
```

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
php vendor/bin/phpstan analyse --memory-limit=1G

# Full local gate
composer quality

# Assets
npm run build
```

Tests use a dedicated MySQL database named `berp_test`, configured through `.env.testing` (not committed). Never point the test suite at the development database.

### OpenCode runtime

- Config: `opencode.json`
- Agents: `.opencode/agents/*.md`
- Slash commands: `.opencode/commands/*.md`
- Skills: `.cursor/skills/*/SKILL.md` (loaded through the `skills` config)
- Scoped instructions: nested `AGENTS.md` files
- MCP: `opencode mcp list`; authenticate with `/mcps`
- Reload after config changes: `/reload`

Workflow commands:

```text
/discover   /prd          /architecture   /api
/uiux       /database     /test           /security
/implement  /review       /ship           /notion-sync
```

Skills can also be loaded directly with `@skill-id`, for example `@write-prd`.

## 5. Non-negotiables

1. **Read before you write.** Inspect the relevant models, services, migrations, policies, and tests before proposing a change. Cite file paths in your summary.
2. **Never expose secrets.** Do not read, print, copy, or commit `.env`, keys, tokens, customer data, or production dumps. Use `.env.example` for configuration examples.
3. **Never edit an applied migration.** Add a new migration. The only exception is an unreleased migration on a local branch with explicit human approval.
4. **No destructive database commands** (`migrate:fresh`, `db:wipe`, `DROP TABLE`, truncation) without explicit human approval, and only against a local or test database.
5. **Never weaken authorization.** New Filament resources/pages need policies. Respect Shield roles and existing `RestrictedApiDocsAccess`.
6. **Preserve the API contract.** Keep the `code` / `data` / `message` envelope and existing status codes unless the task explicitly changes them.
7. **No business logic in controllers, Filament resources, or Blade.** Put it in `app/Services`, `app/Support`, or a dedicated action class.
8. **Use `config()` in application code.** `env()` belongs only in `config/*.php`.
9. **No debug leftovers.** Do not commit `dd()`, `dump()`, `var_dump()`, `ray()`, `console.log`, or commented-out code.
10. **Run the gates before claiming done.** Pint, PHPStan, and Pest. Report the exact commands and results.
11. **Update the docs** for any behavior, schema, API, or architecture change. Publish to Notion through the `notion-sync` skill.
12. **Small, reviewable changes.** One logical change per branch/PR. Do not mass-reformat unrelated files.
13. **Do not edit** `vendor/`, `node_modules/`, `public/build/`, `public/css/filament/admin/theme.css` (generated), or `bootstrap/cache/`.
14. **Ask before adding a dependency, changing a schema, or altering auth/payment flows.**

## 6. The workflow

Use `/ship` in OpenCode (or the `ship-feature` skill in Cursor) for end-to-end work, or run the stages individually.

```text
Discover → PRD → Architecture → API / UI-UX / Database → Plan
       → Implement (TDD) → Test → Review → Documentation → Merge
```

| Stage | OpenCode command | Skill | Primary output | Owner |
|---|---|---|---|---|
| Discover | `/discover` | `discover` | Discovery brief | Planner |
| PRD | `/prd` | `write-prd` | PRD with acceptance criteria | Planner |
| Architecture | `/architecture` | `design-architecture` | Architecture doc + ADRs | Architect |
| API | `/api` | `design-api` | API contract + Scramble notes | Architect |
| UI/UX | `/uiux` | `design-uiux` | Flows, states, accessibility spec | Planner |
| Database | `/database` | `design-database` | ERD, migrations, backfill plan | Architect |
| Plan | `/ship` or planner subagent | — | Implementation plan | Planner |
| Build | `/implement` | — | Code + tests | Implementer |
| Test | `/test` | `write-tests` | Test report + coverage notes | Tester |
| Security | `/security` | `security-review` | Threat model + findings | Reviewer |
| Review | `/review` | — | Findings + verdict | Reviewer |
| Publish | `/notion-sync` | `notion-sync` | Notion pages + mapping | Any |
| End-to-end | `/ship` | `ship-feature` | Orchestrated delivery | Main agent |

Every artifact ends with a **Handoff** section: inputs used, decisions made, open questions, and the next agent.

## 7. Agent roster

| Agent | Use for | Can edit? | Definition |
|---|---|---|---|
| `architect` | Boundaries, ADRs, data model, API/UI contracts | Docs only | `.opencode/agents/architect.md` |
| `planner` | PRD → ordered tasks, acceptance criteria, test plan | Docs only | `.opencode/agents/planner.md` |
| `implementer` | Code and tests that follow an approved plan | Yes | `.opencode/agents/implementer.md` |
| `tester` | Test strategy, Pest tests, regression, coverage | Tests/fixtures | `.opencode/agents/tester.md` |
| `reviewer` | Independent review, security, performance, DoD | No | `.opencode/agents/reviewer.md` |

Architect and Planner may write only under `docs/`. The Reviewer is fully read-only and returns its report in the response. No agent may approve its own work, and the Reviewer must run in a fresh context with the diff and acceptance criteria.

## 8. Definition of Done

A change is done only when:

- Acceptance criteria are met and demonstrated.
- Tests are added or updated, and `php artisan test` passes.
- `php vendor/bin/pint --test` passes on changed files.
- `php vendor/bin/phpstan analyse` passes (with the committed baseline).
- Authorization and validation are covered for new endpoints/screens.
- No secrets, PII, debug code, or unrelated changes are included.
- Documentation is updated, and the Notion mapping is current.
- The PR description contains commands run, results, screenshots for UI changes, and risks.

## 9. Documentation and Notion

- `docs/` is the source of truth. Markdown is versioned with the code.
- Use the templates in `docs/templates/` and the frontmatter schema in `docs/README.md`.
- `docs/notion-map.yaml` maps repo docs to Notion pages. Keep it current.
- The workspace was bootstrapped on 2026-12-03. Do not re-run `/notion-sync bootstrap`; update the existing pages.
- Notion MCP is configured in `opencode.json`. Authenticate with `/mcps`, then publish or pull with `/notion-sync`. Pull before publishing to avoid overwriting comments.
- Do not put secrets, credentials, or customer PII in documentation.

## 10. Context hygiene

- OpenCode loads this `AGENTS.md` plus nested `AGENTS.md` files as it explores. The root file is the source of truth; nested files add area-specific rules.
- Skills are discovered from `.cursor/skills` through `opencode.json` and load on demand. Invoke them with `/command` or `@skill-id`.
- The five subagents live in `.opencode/agents/`. They run in isolated context; pass the files, decisions, and constraints they need explicitly.
- Slash commands live in `.opencode/commands/`.
- MCP servers are configured in `opencode.json`. Authenticate with `/mcps`. Do not paste credentials into chat.
- `.cursor/` remains for Cursor compatibility. Keep `.cursor/rules`, `.cursor/skills`, and `.cursor/agents` in sync when you change the workflow.
- Keep the root and nested `AGENTS.md` files focused. If guidance grows, move detail into a skill or a scoped `AGENTS.md`.

## 11. Current baseline

- The repository is Git-initialized on `main` and pushed to `https://github.com/satryawiguna/blueshark-web-app`.
- `main` holds the **original application code**, the documentation set, and the AI workspace. Do not assume any security fix from the 2026-12-03 analysis is deployed.
- The 2026-12-03 hardening work (POS auth, signed receipts, private KYC storage, OTP expiry/lock, callback transaction and amount checks, panel access, rate limits, dead-code removal) is preserved on the `security/hardening` branch. It was not approved against the confirmed business rules and must be re-implemented as the CRs in `PRD-002`.
- `docs/07-security/SEC-001-threat-model.md` lists the open findings; `docs/08-delivery/PLAN-001-stabilization-roadmap.md` orders the remediation.
- CI is green: Pint (changed files), PHPStan, Pest against MySQL, and the asset build.
- `tests/Feature/ExampleTest.php` asserts the `/` redirect to `lp.solo1`.
- The test suite uses MySQL `berp_test` via `.env.testing`.
- Pint is **not** clean across all legacy files. Gate only changed files; do not mass-reformat. The files that fail at baseline are listed in `.github/pint-legacy.txt` and skipped by the changed-files gate; remove a line only after that file has been formatted in a dedicated commit.
- PHPStan runs with a committed baseline. Improve the baseline opportunistically, never weaken it silently.
- Notion MCP is configured in `opencode.json` and connected; re-authenticate with `/mcps` if it disconnects before `/notion-sync`.
- Known issues are tracked in `docs/08-delivery/KNOWN-ISSUES.md`.

## 12. When in doubt

- Prefer the existing pattern over a new abstraction.
- Prefer a smaller change over a rewrite.
- Stop and ask when a change touches auth, payments, PII, schema, or a public API.
- If the plan conflicts with the code, report the conflict before implementing.
