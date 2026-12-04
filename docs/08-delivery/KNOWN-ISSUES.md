---
id: OPS-001
title: Known issues and technical debt
status: approved
owner: team
created: 2026-12-03
updated: 2026-12-04
related:
  - AI-001
notion_page_id: 42b0105c-d06a-81ac-96b1-e42e8bad1276
notion_url: https://app.notion.com/p/42b0105cd06a81ac96b1e42e8bad1276
---

# Known issues and technical debt

This file records issues discovered during the as-is analysis of the project. Do not hide them; fix them with a dedicated change. The detailed security analysis is in `docs/07-security/SEC-001-threat-model.md`; the remediation order is in `docs/08-delivery/PLAN-001-stabilization-roadmap.md`.

> **Scope note (2026-12-04):** the 2026-12-03 hardening slice was reverted from `main` and preserved on the `security/hardening` branch. This file therefore describes the code as it runs today: the security issues below are **open**, not fixed. Treat the branch as a draft to re-implement through `PRD-002`, not as delivered work.

## KI-001 — `NotifyController` references missing classes

**Files:** `app/Http/Controllers/NotifyController.php`

**Missing symbols:**

- `App\Models\Receipt`
- `App\Models\PaymentRequestNotifyLog`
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

## KI-003 — Notion bootstrap and context publishing completed

The project tree, Docs Index, and ADR Log were created on 2026-12-03. OpenCode is connected to Notion and the context baseline (DISC-001, PRD-001, ARCH-001, ADR-001–003, API-001, UX-001, DB-001, TEST-001, SEC-001, PLAN-001, OPS-001) has been published. Page and database IDs are in `docs/notion-map.yaml`. If OpenCode loses the connection, run `/mcps`. `.cursor/mcp.json` remains for Cursor compatibility.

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

## KI-006 — Missing classes on active admin/callback paths

- `App\Services\QBillService` is used by `BillResource\Pages\EditBill`; editing a bill throws a class-not-found error.
- `App\Models\PaymentRequestNotifyLog` is used by `NotifyController@upg`; the public UPG callback throws.
- `App\Models\Receipt` and `App\Jobs\SendDebitNotify` are used by `NotifyController@upg` after a successful payment.
- `App\Models\CustomerOrder`, `App\Models\Customer`, and several unused imports are dead references.

**Next step:** restore the original implementations from version history or remove the dead paths. Add a feature test before changing behavior.

## KI-007 — Secrets exposed in public Git history

`config/ids.php` and `config/qbill.php` previously contained hardcoded client secrets, a JWT, and an API key. The current working tree reads from environment variables, but the public repository history still contains the values.

**Required:** rotate all affected credentials at IDS/QBill; purge history or recreate the repository; audit provider logs. See `SEC-001`, finding SEC-001.

## KI-008 — Public POS and receipt routes

- `/admin/pos/create` has only `web` middleware and renders the order wizard.
- `/order-receipt/{id}` has only `web` middleware and renders order/PII details by sequential ID.

**Next step:** require authentication and ownership, or use signed URLs. Add regression tests.

## KI-009 — PII storage, OTP logging, and unsafe uploads

- NRIC front/back, selfie, and MariiCAS PDFs are stored on the public disk.
- KYC image validation allows `svg`, creating a stored-XSS risk.
- OTPs are logged in plaintext and there is no attempt limit.
- Several controllers/services log full request or payment payloads.

**Next step:** private disk, remove `svg`, stop logging PII/OTP, add OTP expiry/lockout. See `SEC-001`, findings SEC-004/005/010/012.

## KI-010 — Authorization and API trust gaps

- `User::canAccessPanel()` returns `true` for every authenticated user.
- The partner API accepts an arbitrary `phone_no` with a shared client token.
- `POSPolicy` is empty; `PromoSoloPolicy` uses legacy `promo::solo::old` permission names.

**Next step:** define panel access by role, bind partner tokens to a partner/customer entitlement, verify policies, and add authz/IDOR tests. See `SEC-001`, findings SEC-008/009.

## KI-011 — Schema integrity and performance

50 base tables and 4 views have only 11 enforced foreign keys. Core relations (`orders.customer_id`, `payments.order_id`, subscription relations, promo relations) are unenforced. Report/filter columns lack indexes. `promo_solo.total_payable` is a `double`; `payments.refunded_at` is a varchar.

**Next step:** additive FK/index migrations after orphan cleanup; fix money/timestamp types. See `DB-001`.

## KI-012 — Domain test coverage is effectively zero

Only two example tests exist, and only `UserFactory` is available. CI is green because it tests almost nothing.

**Next step:** follow the P0/P1 plan in `TEST-001`; add factories and security/flow tests before the next risky change.
