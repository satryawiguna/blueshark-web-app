---
id: OPS-001
title: Known issues and technical debt
status: approved
owner: team
created: 2026-12-03
updated: 2026-12-03
related:
  - AI-001
notion_page_id: ""
notion_url: ""
---

# Known issues and technical debt

This file records issues discovered while setting up the AI-assisted workspace. Do not hide them; fix them with a dedicated change.

## KI-001 — `NotifyController` references missing classes

**Files:** `app/Http/Controllers/NotifyController.php`

**Missing symbols:**

- `App\Models\Receipt`
- `App\Jobs\SendDebitNotify`
- `App\Jobs\SendSubscribeNotify`

**Impact:** payment and subscription notification paths that hit these lines will throw a class-not-found error. The exact runtime impact depends on which callback path executes.

**Why it is not fixed here:** restoring these classes requires the original business behavior (notification payload, recipient, retry policy). Guessing would be riskier than documenting it.

**Current mitigation:** the file is excluded from PHPStan so the baseline can be generated. All other application code is analysed.

**Next step:** with the business owner, either restore the classes from version history or remove the dead code paths. Add tests for the callback path before changing it.

**Owner:** TBD
**Target:** next payment/subscription change

## KI-002 — Legacy formatting baseline

Pint reports style issues across many legacy files. The workspace gates formatting only on changed files. Do not mass-reformat unrelated code. A dedicated formatting commit can be scheduled separately.

## KI-003 — Notion bootstrap pending

`.cursor/mcp.json` is configured and Notion OAuth is connected in Cursor. The project tree and Docs Index still need to be created with `/notion-sync bootstrap`. Until then, `docs/` is the source of truth and `docs/notion-map.yaml` has empty page IDs.

## KI-004 — GitHub remote configured

The repository is pushed to `https://github.com/satryawiguna/blueshark-web-app` on `main`, and CI is green. No action needed.

## KI-005 — Dependency security advisories

`composer audit --no-dev` reports advisories across production dependencies, including `laravel/framework`, `symfony/*`, `guzzlehttp/*`, `league/commonmark`, `phpoffice/phpspreadsheet`, `filament/*`, and `livewire/livewire`. Several are high severity.

**Why it is not fixed here:** a broad `composer update` changes many packages and must be tested against the Filament panels, payment callbacks, PDF generation, and exports. Doing it silently during workspace setup would violate the “ask before adding/updating dependencies” rule.

**Recommended next step:**

1. Create a dedicated branch: `chore/security-dependency-update`.
2. Run `composer update --with-all-dependencies`.
3. Run `composer audit`, `php artisan test`, `npm run build`, and a manual smoke test of admin, customer, POS, and payment callback flows.
4. Fix any regressions, then merge as its own PR.

**Owner:** TBD
**Priority:** high
**Target:** before the next production release
