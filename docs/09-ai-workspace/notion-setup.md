---
id: AI-005
title: Notion setup and publishing
status: approved
owner: team
created: 2026-12-03
updated: 2026-12-03
related:
  - AI-001
  - AI-002
  - AI-006
notion_page_id: 42b0105c-d06a-81af-94f6-fc6bc5482aa2
notion_url: https://app.notion.com/p/42b0105cd06a81af94f6fc6bc5482aa2
---

# Notion setup and publishing

The repository is configured to publish `docs/` to Notion through the official Notion MCP server. Repo Markdown remains canonical.

## Current state

- `opencode.json` contains the `notion` MCP server. `.cursor/mcp.json` keeps Cursor compatibility.
- The root page is **BlueShark Web App — Project OS** (`42b0105c-d06a-80c3-a5e6-c1c0b571d23b`).
- Bootstrap on 2026-12-03 created the phase pages, the Docs Index, and the ADR Log. Page and database IDs are in `docs/notion-map.yaml`.
- The initial bootstrap used the Cursor MCP connection. OpenCode is now connected to Notion as well, and the context baseline has been published.
- If OpenCode loses the connection, run `/mcps`, select **notion**, and sign in again.
- `docs/` remains the source of truth. Notion is the published mirror.

## One-time setup (OpenCode)

1. Start OpenCode in the project root.
2. Run `/mcps`.
3. Select **notion** and sign in.
4. Grant access to the **Project OS** page.
5. Verify:
   ```text
   opencode mcp list
   ```
   or ask the agent to read the root page and list its children.
6. If the page is not visible, share it with the integration in Notion (`••• → Connections`).

## Cursor fallback

If you still use Cursor, open **Customize → MCP**, select **notion**, and connect. The bootstrap is already complete, so do not run it again.

## Bootstrap status

The workspace was bootstrapped on 2026-12-03. **Do not run `/notion-sync bootstrap` again** — it would create duplicate pages. Use the existing phase pages and Docs Index from `docs/notion-map.yaml`.

The skill created:

```text
Project OS
├── Start Here
├── Discovery
├── PRDs
├── Architecture & ADRs
├── API
├── UI/UX
├── Database
├── Testing
├── Security
├── Delivery
├── AI Workspace
└── Templates
```

It also creates the **Docs Index** database with:

| Property | Type |
|---|---|
| ID | Title |
| Title | Rich text |
| Phase | Select |
| Status | Select |
| Owner | Rich text |
| Repo Path | Rich text |
| Notion URL | URL |
| Updated | Date |

The database IDs and URLs are written to `docs/notion-map.yaml`.

## Published during bootstrap

Bootstrap published these pages and added a Docs Index row for each:

- `docs/README.md` as **Start Here**
- `docs/09-ai-workspace/cursor-setup.md`
- `docs/09-ai-workspace/workflow.md`
- `docs/09-ai-workspace/prompt-library.md`
- `docs/09-ai-workspace/portfolio.md`
- `docs/09-ai-workspace/notion-setup.md`

Publish known issues separately:

```text
/notion-sync publish docs/08-delivery/KNOWN-ISSUES.md
```

## Continue in OpenCode

After the one-time `/mcps` sign-in:

```text
/reload
/notion-sync pull docs/README.md
/notion-sync publish docs/09-ai-workspace/opencode.md
/notion-sync publish docs/01-prd/PRD-001-order-cancellation.md
```

The existing page IDs in `docs/notion-map.yaml` mean the skill updates pages instead of creating duplicates.

## Publish a document

```text
/notion-sync publish docs/01-prd/PRD-001-order-cancellation.md
```

The skill:

1. Pulls the existing page, if any.
2. Checks for newer Notion edits or comments.
3. Converts Markdown to Notion blocks.
4. Creates or updates the page under the correct phase.
5. Updates the Docs Index row.
6. Writes `notion_page_id` and `notion_url` back into the frontmatter.
7. Updates `docs/notion-map.yaml`.
8. Reads the page back to verify.

## Pull from Notion

```text
/notion-sync pull docs/03-api/API-001-partner-orders.md
```

Pull before publishing when the team may have commented or edited in Notion. Repo wins for technical content; Notion wins for comments and editorial changes. If both changed, review the difference before overwriting.

## Troubleshooting

| Symptom | Fix |
|---|---|
| Notion not listed in MCP | Check `opencode.json`, run `opencode mcp list`, and `/reload` |
| MCP shows needs authentication | Run `/mcps`, select **notion**, and sign in |
| OAuth loops | `opencode mcp logout notion`, then `/mcps` again |
| Page not found | Share the Project OS page with the Notion integration |
| Rate limit | Publish sequentially; the skill batches writes |
| Partial content | Split long docs into child pages and republish |
| Wrong page | Check `docs/notion-map.yaml` before creating a duplicate |
| Duplicate phase pages | Stop; do not re-run bootstrap. Use the IDs in `docs/notion-map.yaml` |

## Manual fallback

If MCP is unavailable, copy the Markdown into the matching Notion page and leave `notion_page_id` empty. Do not invent page IDs. Record the manual publish in the delivery record.

## Security

- Grant access only to the project page.
- Never publish secrets, credentials, customer PII, or internal URLs.
- Do not change page permissions from the sync skill.
- Do not delete Notion pages from the sync skill.
