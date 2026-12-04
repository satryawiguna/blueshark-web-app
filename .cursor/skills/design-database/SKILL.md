---
name: design-database
description: Design a MySQL 8 schema change for Blueshark BERP with ERD, additive migration, indexes, backfill, rollback, and data-quality checks. Use when a feature changes tables, columns, relations, or reporting views.
---

# Design database

## When to use

Use when a change adds or modifies tables, columns, indexes, relations, constraints, or reporting views.

## Inputs

- The PRD and architecture.
- Existing migrations in `database/migrations`.
- Existing models in `app/Models`.
- Reporting view definitions.

## Procedure

1. Map the entities and relationships affected.
2. Define the schema change: tables, columns, types, nullability, defaults, constraints.
3. Define indexes for the real query patterns.
4. Define the migration order and a working `down()`.
5. Define the backfill: chunking, idempotency, resume, verification.
6. Define compatibility with existing code during rollout.
7. Define data-quality checks and sample verification queries.
8. Define rollback and recovery.
9. For views, define drop/recreate order and output validation.

## Rules

- Additive only. Never edit an applied migration.
- Money is `decimal`, never `float`.
- MySQL 8 syntax; views are MySQL-specific.
- No destructive DDL without explicit human approval.
- PII columns are identified and excluded from logs and fixtures.

## Output

Publish a `DB-###` page under **Database**:

```markdown
# DB-### — <title>

## Entities and relationships
## Schema changes
## Indexes
## Migration order
## Backfill
## Compatibility
## Verification queries
## Rollback
## Risks
## Handoff
```

Update the **Docs Index**.

## Quality checklist

- Every migration has a `down()`.
- Indexes match real filters and joins.
- Backfill is chunked and reversible.
- No data loss on rollback.
- View changes validated against sample output.
