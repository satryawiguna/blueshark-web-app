---
id: AI-006
title: Running the workflow in OpenCode
status: approved
owner: team
created: 2026-12-03
updated: 2026-12-03
related:
  - AI-001
  - AI-002
  - AI-005
notion_page_id: 42b0105c-d06a-81ec-a6fe-c8c3c638abee
notion_url: https://app.notion.com/p/42b0105cd06a81eca6fec8c3c638abee
---

# Running the workflow in OpenCode

OpenCode is now the primary runtime for this workspace. The rules, agents, skills, and documentation are shared with Cursor, but the native entry points are OpenCode agents and slash commands.

## What changed

| Concern | OpenCode location |
|---|---|
| Project instructions | `AGENTS.md` + nested `AGENTS.md` files |
| Subagents | `.opencode/agents/*.md` |
| Slash commands | `.opencode/commands/*.md` |
| Skills | `.cursor/skills/*/SKILL.md`, loaded through `opencode.json` |
| MCP servers | `mcp.servers` in `opencode.json` |
| Notion | `notion` MCP server + `@notion-sync` |

`.cursor/` remains in the repository for Cursor compatibility. It is not the primary runtime anymore.

## Config

`opencode.json`:

```json
{
  "$schema": "https://opencode.ai/config.json",
  "skills": [".cursor/skills"],
  "mcp": {
    "servers": {
      "notion": {
        "type": "remote",
        "url": "https://mcp.notion.com/mcp"
      }
    }
  }
}
```

After editing config, run `/reload` or save the file; OpenCode reloads agents, commands, skills, and MCP servers automatically.

## Agents

All five agents are `mode: subagent`. The main Build agent launches them through the `subagent` tool.

| Agent | Responsibility | Permissions | File |
|---|---|---|---|
| `architect` | Boundaries, ADRs, DB/API/UI design | Docs only; shell ask | `.opencode/agents/architect.md` |
| `planner` | PRD → ordered tasks, acceptance criteria | Docs only; shell ask | `.opencode/agents/planner.md` |
| `implementer` | Code + tests from an approved plan | App/routes/database/tests/docs; shell ask with test/lint allowed | `.opencode/agents/implementer.md` |
| `tester` | Pest tests, coverage, regression | Tests/docs/factories; shell ask with test/lint allowed | `.opencode/agents/tester.md` |
| `reviewer` | Independent review and verdict | No edits; read-only git only | `.opencode/agents/reviewer.md` |

The separation is enforced by OpenCode permissions, not only by prompt text. The Reviewer cannot edit files. The Architect and Planner can write only under `docs/`.

## Commands

| Command | What it does | Agent used |
|---|---|---|
| `/discover` | Discovery brief | `planner` |
| `/prd` | PRD with Given/When/Then criteria | `planner` |
| `/architecture` | Architecture + ADRs | `architect` |
| `/api` | API contract + Scramble notes | `architect` |
| `/uiux` | Flows, states, accessibility | `planner` |
| `/database` | ERD, migrations, backfill, rollback | `architect` |
| `/implement` | Implement an approved plan, TDD | `implementer` |
| `/test` | Pest tests and coverage report | `tester` |
| `/security` | STRIDE threat model and findings | `reviewer` |
| `/review` | Independent review + verdict | `reviewer` |
| `/ship` | End-to-end orchestration | all |
| `/notion-sync` | Bootstrap/publish/pull Notion docs | main agent |

Skills can also be loaded directly with `@skill-id`, for example `@write-prd` or `@design-database`.

## Scoped instructions

OpenCode loads `AGENTS.md` from the workspace root and nested files as it explores:

- `app/AGENTS.md`
- `app/Filament/AGENTS.md`
- `app/Http/Controllers/Api/AGENTS.md`
- `database/AGENTS.md`
- `tests/AGENTS.md`
- `resources/AGENTS.md`
- `routes/AGENTS.md`
- `docs/AGENTS.md`

This replaces Cursor's glob-scoped `.mdc` rules with native OpenCode instructions.

## MCP and Notion

The Notion MCP server is configured in `opencode.json`. The workspace was bootstrapped on 2026-12-03, so the phase pages, Docs Index, and ADR Log already exist. Page IDs are in `docs/notion-map.yaml`.

OpenCode is connected to Notion. If the connection drops, run `/mcps`, select **notion**, and sign in again. Then:

```text
/notion-sync pull docs/README.md
/notion-sync publish docs/09-ai-workspace/opencode.md
```

Do **not** run `/notion-sync bootstrap` again. It would create duplicate pages.

Check the server:

```bash
opencode mcp list
```

## Models

- Agents inherit the session model unless you set `model` in their frontmatter.
- Use a stronger reasoning model for `architect` and `reviewer` if your provider offers one.
- Use a fast model for exploration.
- Do not hardcode model IDs in the shared agent files. Set them per developer or per session if needed.

## Workflow

Start with `/ship` for an end-to-end feature, or run stages explicitly:

```text
/discover order cancellation rules
/prd order cancellation
/architecture order cancellation
/database order cancellation audit columns
/api order cancellation
/uiux order cancellation screens
/implement PLAN-001
/test order cancellation
/security order cancellation
/review the current diff
/notion-sync publish docs/01-prd/PRD-001-order-cancellation.md
```

Every stage ends with a **Handoff** section. The next stage reads it.

## Troubleshooting

| Symptom | Fix |
|---|---|
| A command is missing | Check `.opencode/commands/`, then `/reload` |
| A skill is missing | Check `opencode.json` `skills`, then `/reload` |
| A subagent is missing | Check `.opencode/agents/`, then `/reload` |
| Notion tools are missing | Run `opencode mcp list`; if unauthenticated, `/mcps` |
| Permission denied on an edit | The agent is restricted. Use the correct agent or ask the human |
| Shell command prompts too often | Add a narrow allow rule to the agent's `permissions` |
| Changes do not apply | Save the file and `/reload` |

## Copy-ready answer (OpenCode variant)

> I run the same engineering system in OpenCode that I originally built for Cursor. The repository has a root `AGENTS.md` plus nested instructions for the application, Filament, API, database, tests, UI, routes, and docs. Five subagents — Architect, Planner, Implementer, Tester, Reviewer — are defined in `.opencode/agents` with real permissions: design agents can write only under `docs/`, the Reviewer is read-only, and the Implementer cannot approve its own work. Ten stage skills cover Discover, PRD, Architecture, API, UI/UX, Database, Test, Security, Notion sync, and end-to-end delivery. They are exposed as slash commands like `/discover`, `/prd`, `/architecture`, `/ship`, and `/notion-sync`. The official Notion MCP server publishes the project OS, and CI runs Pint on changed files, PHPStan/Larastan, and Pest against MySQL. Agents inherit the session model; I use stronger reasoning for design and review and a fast model for exploration.
