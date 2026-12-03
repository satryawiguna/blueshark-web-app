# Database conventions

Read the root `AGENTS.md` first.

## Engine

- MySQL 8, InnoDB, `utf8mb4` / `utf8mb4_unicode_ci`.
- Tables plural `snake_case`; columns `snake_case`; foreign keys `<singular>_id`.
- Every table gets `id`, `created_at`, `updated_at` unless it is a view or pivot.
- Respect existing legacy names, including `order_accecories_details`. Rename only with a dedicated migration and approval.

## Migrations

- Additive only. Never edit an applied migration.
- Every migration has a working `down()`.
- One logical change per migration. Do not mix schema and large backfills.
- Do not change a column type in place if it can truncate or lock a large table. Add, backfill, switch, then drop later.
- Do not use `enum` for values likely to change. Use a lookup table or validated string.
- Add indexes for foreign keys, frequent filters, and sort columns. Avoid redundant indexes.
- Use `Schema::` for tables and `DB::statement()` for views/MySQL DDL.
- Views follow the existing pattern: `DROP VIEW IF EXISTS` then `CREATE VIEW` in `up()`; drop in `down()`.
- Name views `v_<purpose>`.

## Queries

- Use bindings for raw SQL. Never interpolate request data.
- Prefer Eloquent/Query Builder.
- Select only needed columns.
- Use `chunkById()` for backfills and exports.
- Check `EXPLAIN` for new report queries.
- No N+1 queries in loops.

## Data

- Preserve money precision. Do not convert to `float`.
- PII columns (NRIC, phone, address, selfie/document paths) must not be logged.
- Identity documents must not be public URLs.

## Testing

- Development DB: `berp`. Test DB: `berp_test` via `.env.testing`.
- Never run destructive commands without explicit approval.
- Add/update factories for new models.
- Verify `migrate` and `migrate:rollback` locally.
