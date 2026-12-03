# Application conventions

Read the root `AGENTS.md` first.

## Structure

- Controllers are thin. Put business logic in `app/Services` or a focused action class.
- Reuse existing services. See `app/Services/SubscribeService.php` and `app/Services/BroadcastService.php`.
- Models hold relationships, scopes, casts, and small accessors. Not multi-step workflows.
- Use FormRequests for new endpoints and Filament actions. Existing inline `Validator::make` is legacy.
- Keep `app/helpers.php` small and pure. No business flows there.

## Data

- Wrap multi-table writes in `DB::transaction()`.
- Eager load relationships to avoid N+1.
- Preserve money precision. Do not cast money to `float`.
- Respect soft deletes on `Order`, `PromoSolo`, and any model using `SoftDeletes`.

## Config and secrets

- `env()` only in `config/*.php`. Application code uses `config()`.
- Never log tokens, passwords, NRIC, phone numbers, selfies, or full payment payloads.
- Log context IDs, not PII.

## HTTP

- Validate every request. New endpoints use FormRequests.
- Use the base controller envelope helpers.
- Use correct HTTP status codes.
- Whitelist `order_by` columns and cap `limit`.

## Style

- Follow the surrounding file. Do not introduce a new style in one file.
- Prefer early returns and clear names.
- Run Pint on changed files. Do not reformat unrelated code.
- Add a regression test for every bug fix.
