---
description: Review a diff against acceptance criteria and the Definition of Done
agent: build
---

Use the `reviewer` subagent to review:

$ARGUMENTS

Read the diff, the acceptance criteria, `AGENTS.md`, `docs/templates/review-report.md`, and `.cursor/rules/70-review.mdc`. Return findings by severity with `path:line` references, the verification evidence, and a verdict: APPROVE, REQUEST CHANGES, or COMMENT. Do not edit files.
