---
name: design-database
description: Design schema changes, migrations, indexes, views, backfills, and rollbacks for MySQL. Use when a feature needs new tables or columns, a reporting view, a data migration, or a performance fix.
---

# Design database

Design the schema change before writing migrations. Additive only.

## When to use

- A new table, column, index, or constraint.
- A reporting view or query change.
- A backfill or data migration.
- A performance problem that needs an index or query redesign.

## Inputs

- The PRD and architecture.
- Existing migrations, models, factories, and views.
- Query patterns from the relevant resources, reports, and endpoints.

## Steps

1. Read the existing schema and the code that reads/writes it.
2. Draw the ERD with Mermaid.
3. For each table, define columns: type, nullability, default, index, notes.
4. Define foreign keys, unique constraints, and check constraints.
5. Define relationships and delete behavior.
6. Define views: purpose, refresh strategy, and the exact SQL.
7. Define the migration order:
   - Add new structures.
   - Backfill in chunks.
   - Switch reads/writes.
   - Remove old structures in a later release.
8. Define the backfill: source, batch size, idempotency, verification query.
9. Define rollback for schema and data.
10. Analyze performance: expected row counts, indexes, `EXPLAIN`, N+1 risks.
11. Define retention and PII handling.
12. Verify `migrate` and `migrate:rollback` on a local database.

## Output

Create `docs/05-database/DB-###-<slug>.md` from `docs/templates/database-design.md`.

## Quality bar

- No destructive change without explicit approval.
- Every migration has a working `down()`.
- Indexes match real query patterns.
- Backfills are chunked and restartable.
- Views follow the existing `DROP VIEW IF EXISTS` / `CREATE VIEW` pattern.
- Money precision and PII rules are respected.
- The design is tested on MySQL, not SQLite.

## Handoff

End with inputs used, decisions, open questions, and `Next agent: planner`.
