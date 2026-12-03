---
id: DB-000
title: Database design title
status: draft
owner: architect
created: YYYY-MM-DD
updated: YYYY-MM-DD
related: []
notion_page_id: ""
notion_url: ""
---

# Database design

## Summary

One paragraph: the schema change and why.

## ERD

```mermaid
erDiagram
  ORDERS ||--o{ ORDER_ITEMS : contains
  ORDERS {
    bigint id PK
    string order_number
  }
  ORDER_ITEMS {
    bigint id PK
    bigint order_id FK
  }
```

## Tables

### `table_name`

| Column | Type | Null | Default | Index | Notes |
|---|---|---|---|---|---|
| id | bigint unsigned | no | auto | PK |  |
| created_at | timestamp | yes | null |  |  |

**Constraints**

- Foreign keys:
- Unique:
- Check:

**Query patterns**

- 

## Relationships

| From | To | Type | On delete |
|---|---|---|---|
|  |  |  |  |

## Views

| View | Purpose | Refresh strategy |
|---|---|---|
|  |  |  |

## Migration plan

1. Add new tables/columns.
2. Backfill in chunks.
3. Switch reads/writes.
4. Remove old columns in a later release.

- Migration files:
- Estimated duration:
- Lock risk:
- Online DDL considerations:

## Backfill

- Source:
- Batch size:
- Idempotency:
- Verification query:

## Rollback

- Schema rollback:
- Data rollback:
- Feature flag:

## Performance

- Expected row counts:
- Indexes:
- `EXPLAIN` notes:
- N+1 risks:

## Data retention and privacy

- PII columns:
- Retention:
- Access:
- Logging restrictions:

## Open questions

- [ ] 

## Handoff

- Inputs used:
- Decisions:
- Open questions:
- Next agent: planner
