# BlueShark BERP

[![CI](https://github.com/satryawiguna/blueshark-web-app/actions/workflows/ci.yml/badge.svg)](https://github.com/satryawiguna/blueshark-web-app/actions/workflows/ci.yml)

Laravel application for BlueShark's e-bike retail business: POS, orders, payments, promotions, battery subscriptions, customer portal, reporting, and a partner API.

Repository: https://github.com/satryawiguna/blueshark-web-app

## Stack

- PHP 8.3, Laravel 12
- Filament 3 (admin and customer panels)
- Livewire 3, Alpine.js, Tailwind CSS 4
- MySQL 8 with reporting views
- Pest 3, Laravel Pint, Larastan/PHPStan
- Sanctum, Passport, Filament Shield
- Scramble API docs, Sentry, Pusher
- Vite 6

## Local setup

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate
composer dev
```

`composer dev` runs the app server, queue listener, log tail, and Vite together.

## Tests

Tests use a dedicated MySQL database named `berp_test` via `.env.testing`.

```bash
cp .env.testing.example .env.testing
# set DB_USERNAME / DB_PASSWORD for your local MySQL
php artisan key:generate --env=testing
mysql -u root -e "CREATE DATABASE IF NOT EXISTS berp_test CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci"
php artisan test --compact
```

## Quality gates

```bash
composer lint          # Pint on changed files
composer lint:check    # Pint check on changed files
composer analyse       # PHPStan/Larastan
composer test          # Pest
composer quality       # all of the above
```

The PHPStan baseline is committed. Improve it over time; do not weaken it silently. Pint is applied to changed files only because the legacy codebase is not fully formatted.

## AI-assisted workflow

This repository is set up for **OpenCode** as the primary runtime, with Cursor compatibility:

- `AGENTS.md` — the operating manual, plus scoped `AGENTS.md` files.
- `opencode.json` — skills and Notion MCP configuration.
- `.opencode/agents/` — Architect, Planner, Implementer, Tester, Reviewer.
- `.opencode/commands/` — `/discover`, `/prd`, `/architecture`, `/api`, `/uiux`, `/database`, `/implement`, `/test`, `/security`, `/review`, `/ship`, `/notion-sync`.
- `.cursor/rules/` and `.cursor/skills/` — shared with Cursor.
- `docs/` — versioned product and engineering documentation, published to Notion.

Start with:

- `docs/09-ai-workspace/opencode.md` — primary runtime and commands.
- `docs/09-ai-workspace/cursor-setup.md` — Cursor-compatible setup.
- `docs/09-ai-workspace/workflow.md` — prompt to merged code.
- `docs/README.md` — documentation index.

OpenCode quick start:

```bash
opencode mcp list
# then in the TUI
/reload
/mcps
/notion-sync pull docs/README.md
```

Notion root: **BlueShark Web App — Project OS** (`42b0105c-d06a-80c3-a5e6-c1c0b571d23b`).

## Project context

The repository now contains a reconstructed, evidence-based baseline of the product: Discovery, PRD, Architecture and ADRs, API, UI/UX, Database, Testing, Security, and a stabilization roadmap. Start at `docs/README.md#project-context-baseline-as-is`.

## Project layout

```text
app/            Application code (Filament, Livewire, services, models, jobs)
config/         Configuration
database/       Migrations, factories, seeders
docs/           Product and engineering documentation
resources/      Views, CSS, JS
routes/         Web, API, console, channels
tests/          Pest tests
.cursor/        Cursor rules, agents, skills, MCP
.github/        CI workflow and PR template
```

## Known issues

See `docs/08-delivery/KNOWN-ISSUES.md`.

## Contributing

Read `AGENTS.md` before changing code. Use the stage skills in `.cursor/skills/` and keep the PR template evidence complete.
