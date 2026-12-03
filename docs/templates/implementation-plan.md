---
id: PLAN-000
title: Implementation plan title
status: draft
owner: planner
created: YYYY-MM-DD
updated: YYYY-MM-DD
related: []
notion_page_id: ""
notion_url: ""
---

# Implementation plan

## Summary

One paragraph: what ships when this plan is complete.

## Assumptions

- 

## Tasks

| ID | Task | Files | Acceptance | Tests | Depends on | Risk |
|---|---|---|---|---|---|---|
| T1 |  |  |  |  |  |  |

## Task details

### T1 — Task title

**Changes**

- 

**Acceptance criteria**

- [ ] 

**Tests**

- [ ] 

**Notes**

- 

## Sequencing

1. 
2. 

Keep the application working after each task. Do not leave a half-migrated schema or an unregistered route.

## Verification

```bash
php vendor/bin/pint --test <changed files>
php vendor/bin/phpstan analyse --memory-limit=1G
php artisan test --compact
```

Manual checks:

- 

## Rollback

- Code:
- Schema:
- Feature flag:
- Data:

## Risks

| Risk | Impact | Mitigation |
|---|---|---|
|  |  |  |

## Open questions

- [ ] 

## Handoff

- Inputs used:
- Task count:
- Critical path:
- Next agent: implementer
