---
description: Design schema changes, migrations, and rollbacks
agent: build
---

Load the `@design-database` skill.

Use the `architect` subagent to design the database change for:

$ARGUMENTS

Read the existing migrations, models, factories, and views. Produce an ERD, additive migration plan, indexes, backfill, rollback, and performance notes. MySQL only. Write the design under `docs/05-database/` and end with a Handoff section.
