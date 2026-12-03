# Documentation conventions

Read the root `AGENTS.md` first.

## Source of truth

- `docs/` is canonical and versioned.
- Notion is the published mirror.
- If code and docs conflict, the code wins until the docs are corrected.

## Frontmatter

Every doc starts with:

```yaml
---
id: PRD-001
title: Short descriptive title
status: draft
owner: name-or-agent
created: YYYY-MM-DD
updated: YYYY-MM-DD
related: []
notion_page_id: ""
notion_url: ""
---
```

IDs: `DISC`, `PRD`, `ARCH`, `ADR`, `API`, `UX`, `DB`, `TEST`, `SEC`, `PLAN`, `REV`, `DEL`, `OPS`, `AI`, `DOC`. Never reuse an ID.

## Naming

`<ID>-<kebab-slug>.md` in the matching phase folder. Use the templates in `docs/templates/`.

## Content

- Start with a summary.
- State assumptions and open questions.
- Link code paths, tickets, and related docs.
- Use Mermaid for flows, ERDs, and sequences.
- End with a Handoff section.
- No secrets or customer PII.

## Lifecycle

Draft → In review → Approved → Superseded. ADRs are immutable once accepted; supersede with a new ADR and link both.

## Notion

- Keep `docs/notion-map.yaml` current.
- Publish/pull with `@notion-sync`.
- Pull before publishing.
- Write page IDs and URLs back into the frontmatter.
