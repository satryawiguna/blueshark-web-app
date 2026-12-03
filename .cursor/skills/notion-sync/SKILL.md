---
name: notion-sync
description: Publish, pull, or bootstrap project documentation in Notion through the official Notion MCP server. Use when syncing docs/ with the BlueShark Project OS page, creating the Docs Index database, or updating notion-map.yaml.
---

# Notion sync

Keep `docs/` and Notion in sync. Repo Markdown is canonical; Notion is the published mirror.

## Preconditions

- `opencode.json` contains the `notion` server (`https://mcp.notion.com/mcp`). `.cursor/mcp.json` keeps Cursor compatibility.
- OpenCode: run `/mcps`, select **notion**, and sign in. Cursor: **Customize → MCP → Notion → Connect**.
- The integration can access the project root page.
- This workspace was bootstrapped on 2026-12-03. The phase pages and Docs Index IDs are in `docs/notion-map.yaml`. Do **not** re-run bootstrap; update the existing pages.
- If the Notion tools are not available, **stop**. Do not invent page IDs or URLs. Report that `/mcps` authentication is required.

Root page:

```text
BlueShark Web App — Project OS
42b0105c-d06a-80c3-a5e6-c1c0b571d23b
```

## Inputs

- One or more doc paths, or the word `bootstrap`.
- `docs/notion-map.yaml`.
- The doc frontmatter.

## Bootstrap (first run only)

If `docs/notion-map.yaml` already contains `phases` and `database` IDs, skip creation. Read the root page, verify the mapped pages still exist, and publish the requested docs into the existing pages.

1. Read the root page and list its children.
2. Create the phase pages if missing:
   - Start Here
   - Discovery
   - PRDs
   - Architecture & ADRs
   - API
   - UI/UX
   - Database
   - Testing
   - Security
   - Delivery
   - AI Workspace
   - Templates
3. Create the **Docs Index** database with properties:
   - ID (title)
   - Title (rich text)
   - Phase (select)
   - Status (select)
   - Owner (rich text)
   - Repo Path (rich text)
   - Notion URL (url)
   - Updated (date)
4. Optionally create an **ADR Log** database.
5. Write the database IDs and URLs into `docs/notion-map.yaml`.
6. Publish the Start Here page and the AI Workspace docs.
7. Report what was created and what was skipped.

## Publish

For each doc:

1. Pull the current Notion page first, if it exists. Compare the last edited time and the frontmatter.
2. If Notion has newer comments or edits, summarize the difference and ask before overwriting.
3. Convert Markdown to Notion blocks:
   - Headings, paragraphs, lists, tables, code blocks, quotes, callouts, dividers.
   - Mermaid blocks as code blocks.
   - Links preserved.
4. Create or update the page under the correct phase page.
5. Set or update the Docs Index row.
6. Write `notion_page_id` and `notion_url` back into the doc frontmatter.
7. Update `docs/notion-map.yaml`.
8. Verify by reading the page back and checking the title and first heading.

## Pull

1. Read the Notion page.
2. Convert blocks back to Markdown.
3. Preserve repo frontmatter, updating `updated` and `notion_page_id`.
4. Do not overwrite local code links or IDs with Notion content.
5. Report a diff summary. Do not silently replace a doc.

## Conflict policy

- Repo wins for technical content, code links, IDs, and status.
- Notion wins for comments and editorial changes made by the team.
- When both changed, show the difference and ask.
- Never delete a Notion page from this skill.

## Limits and safety

- Notion API rate limits apply. Batch sequentially; do not fire dozens of parallel writes.
- Long docs may exceed block limits. Split into child pages or append in batches.
- Never publish secrets, credentials, customer PII, or internal URLs.
- Do not change page permissions unless asked.

## Report

```markdown
## Notion sync report
- Mode: bootstrap | publish | pull | verify
- Pages created:
- Pages updated:
- Pages skipped:
- Conflicts:
- Map updated: yes/no
- Errors:
```
