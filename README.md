# Blueshark BERP

Laravel application for Blueshark's e-bike retail business: POS, orders, payments, promotions, battery subscriptions, customer portal, reporting, and a partner API.

- Repository: https://github.com/satryawiguna/blueshark-web-app
- Public site: https://www.blueshark.com
- ERP: https://erp.blueshark.my/login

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

The default local suite uses SQLite in memory for fast checks. Tests that depend on MySQL views or MySQL-specific behavior need a dedicated `berp_test` database:

```bash
cp .env.testing.example .env.testing
# set DB_USERNAME / DB_PASSWORD for your local MySQL
php artisan key:generate --env=testing
mysql -u root -e "CREATE DATABASE IF NOT EXISTS berp_test CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci"
php artisan test --compact
```

CI runs the suite against MySQL 8.

## Quality gates

```bash
composer lint          # Pint on changed files
composer lint:check    # Pint check on changed files
composer analyse       # PHPStan/Larastan
composer test          # Pest
composer quality       # all of the above
```

The PHPStan baseline is committed. Improve it over time; do not weaken it silently. Pint is applied to changed files only because the legacy codebase is not fully formatted.

## AI-assisted workspace

This repository is **Cursor-first** and OpenCode-compatible:

- `AGENTS.md` — operating manual.
- `.cursor/rules/` — always-on core plus scoped Laravel, Filament/Livewire, database, API, testing, security, UI/UX, Notion, and review rules.
- `.cursor/agents/` — Architect, Planner, Implementer, Tester, Reviewer.
- `.cursor/skills/` — Discover, PRD, Architecture, API, UI/UX, Database, Plan, Tests, Security, Notion sync, and end-to-end delivery.
- `.cursor/mcp.json` — Notion and GitHub MCP servers.
- `.cursorignore` and `.cursorindexingignore` — secret and noise exclusion.

Documentation lives in **Notion**, under **Blueshark Web App's Workspace**. There is no local `docs/` folder.

## Project layout

```text
app/            Application code (Filament, Livewire, services, models, jobs)
config/         Configuration
database/       Migrations, factories, seeders
resources/      Views, CSS, JS
routes/         Web, API, console, channels
tests/          Pest tests
.cursor/        Cursor rules, agents, skills, MCP
.github/        CI workflow and PR template
```

## Known issues

- `app/Http/Controllers/NotifyController.php` references missing models and jobs and is excluded from PHPStan. See the Delivery and Security pages in Notion.
- The `security/hardening` branch contains unmerged hardening work and tests.
- Partner API is unversioned under `/api`.

## Contributing

Read `AGENTS.md` before changing code. Use the skills in `.cursor/skills/` for each stage and keep the PR template evidence complete.
