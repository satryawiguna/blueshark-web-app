---
id: REV-000
title: Review title
status: draft
owner: reviewer
created: YYYY-MM-DD
updated: YYYY-MM-DD
related: []
notion_page_id: ""
notion_url: ""
---

# Review report

## Summary

One paragraph: what was reviewed and the overall assessment.

## Scope

- Diff / files:
- Acceptance criteria:
- Out of scope:

## Findings

### Blocker

- [ ] `path:line` — issue. Why it matters. Suggested fix.

### Major

- [ ] `path:line` — issue. Why it matters. Suggested fix.

### Minor

- [ ] `path:line` — issue. Why it matters. Suggested fix.

### Nit

- [ ] `path:line` — issue. Suggested fix.

## Verification

| Check | Command | Result |
|---|---|---|
| Formatting | `pint --test` |  |
| Static analysis | `phpstan analyse` |  |
| Tests | `php artisan test` |  |
| Manual / visual |  |  |

## Definition of Done

- [ ] Acceptance criteria met.
- [ ] Tests added/updated.
- [ ] Authz and validation covered.
- [ ] No secrets/PII/debug code.
- [ ] Docs and Notion updated.
- [ ] No unrelated changes.

## Verdict

APPROVE | REQUEST CHANGES | COMMENT

## Handoff

- Blocker count:
- Major count:
- Next agent: parent / merge
