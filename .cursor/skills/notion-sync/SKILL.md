---
name: notion-sync
description: Publish, update, or pull Blueshark BERP documentation in Notion through the Notion MCP. Use whenever a decision, PRD, architecture, API, database, test, security, or delivery artifact is created or changed.
---

# Notion sync

## When to use

Use at the end of every stage, and whenever an existing Notion page must be refreshed.

## Preconditions

- The Notion MCP server is connected in Cursor.
- You know the target section page (Start Here, AI Workspace, Discover, PRD, Architecture & ADRs, API, UI/UX, Database, Testing, Security, Delivery, Business Context, Templates).
- The root page is **Blueshark Web App's Workspace**; its ID is stored in `.cursor/notion.yaml`.

## Procedure

1. **Pull first.** Search Notion for an existing page with the same ID or title. If it exists, fetch it and preserve comments and newer human edits.
2. **Create or update** the page with Notion MCP:
   - `notion-search` to find the target section and existing page.
   - `notion-fetch` to read the current content.
   - `notion-create-pages` for a new page under the section page.
   - `notion-update-page` to replace or append content.
3. Use the document ID as the page title prefix: `PRD-001 — <title>`.
4. Keep the page shape: metadata, context and evidence, artifact, **Handoff**.
5. Update the **Docs Index** database row: ID, Title, Phase, Type, Status, Owner, Updated.
6. Update `.cursor/notion.yaml` only if a new top-level section was created.
7. Never publish `.env`, keys, customer PII, production dumps, or internal hostnames.

## Rules

- Notion is the source of truth. Do not create a local `docs/` fallback.
- Do not duplicate a page with the same ID.
- Do not mark a page `approved` for money, identity, PII, schema, or public API changes without human review.
- Keep page content readable: headings, short paragraphs, tables only where they help.

## Output

Report:

```markdown
## Notion sync
- Page: <title>
- Section: <section>
- Action: created | updated
- URL: <url>
- Docs Index: updated
```

## Troubleshooting

- If the MCP is disconnected, re-authenticate in Cursor settings; do not paste credentials into chat.
- If a page cannot be found, search by ID and by title before creating a new one.
- If the section is missing, create it under the root page and update `notion.yaml`.
