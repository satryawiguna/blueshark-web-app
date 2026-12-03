---
id: AI-001
title: How the Cursor environment is set up
status: approved
owner: team
created: 2026-12-03
updated: 2026-12-03
related:
  - AI-002
notion_page_id: 42b0105c-d06a-81ce-a678-d041c4e439f1
notion_url: https://app.notion.com/p/42b0105cd06a81cea678d041c4e439f1
---

# How the Cursor environment is set up

> OpenCode is now the primary runtime. See `opencode.md` for native agents, slash commands, and Notion MCP setup. This page remains for Cursor-compatible setups and the Cursor-specific email answer.

This document describes the AI-assisted workspace for BlueShark BERP. It is both an operating guide and a ready-to-send answer to the question: *“How is your Cursor environment set up? Include rules files, models, MCP servers, and anything else you rely on.”*

## Overview

The workspace uses four layers:

| Layer | Location | Purpose |
|---|---|---|
| Rules | `.cursor/rules/*.mdc` + `AGENTS.md` | Always-on project knowledge and file-scoped conventions |
| Agents | `.cursor/agents/*.md` | Isolated roles with clear permissions |
| Skills | `.cursor/skills/*/SKILL.md` | Repeatable stage workflows loaded on demand |
| Docs | `docs/` + Notion | Versioned decisions, published to the team |

The guiding principle is **small context, strong constraints**: a short always-on core, scoped rules for the files being touched, and skills that load only when the task needs them.

## Rules

`AGENTS.md` is the full operating manual. `.cursor/rules/00-core.mdc` always applies and contains the non-negotiables.

| Rule | Scope | What it enforces |
|---|---|---|
| `00-core.mdc` | Always | Read-before-write, hard stops, quality gates, handoff |
| `10-laravel.mdc` | `app/`, `routes/`, `config/` | Thin controllers, services, transactions, config over env |
| `20-filament-livewire.mdc` | Filament, Livewire, views | Policies, panel boundaries, `wire:key`, states |
| `30-database.mdc` | Migrations, models | Additive migrations, MySQL views, indexes, no destructive DDL |
| `35-api.mdc` | API routes/controllers | Envelope, auth, validation, idempotency, Scramble |
| `40-testing.mdc` | `tests/` | Pest structure, factories, fakes, MySQL test DB |
| `45-security.mdc` | App, routes, config | Authz, PII, uploads, payments, SSRF |
| `50-uiux.mdc` | UI files | Brand, accessibility, empty/loading/error states |
| `60-docs.mdc` | `docs/` | Frontmatter, IDs, lifecycle, Notion mapping |
| `70-review.mdc` | Manual | Review checklist, severity, verdict format |

The rules are deliberately specific to this codebase: the API envelope from `app/Http/Controllers/Controller.php`, the two Filament panels, the MySQL views, the payment callbacks, and the PII types in this domain.

## Agents

| Agent | Responsibility | Permission |
|---|---|---|
| `architect` | Boundaries, ADRs, database/API/UI design | Docs only |
| `planner` | PRD → ordered tasks, acceptance criteria, test plan | Docs only |
| `implementer` | Code and tests that follow the plan | Write |
| `tester` | Test strategy, Pest tests, regression, coverage | Tests/fixtures |
| `reviewer` | Independent review, security, performance, DoD | Read-only |

The separation is intentional. The architect and planner may write only under `docs/`, so design does not drift into implementation. The implementer cannot approve its own work. The reviewer is fully read-only and runs in a fresh context with the diff and acceptance criteria.

## Skills

| Skill | Output |
|---|---|
| `/discover` | Discovery brief |
| `/write-prd` | PRD with Given/When/Then criteria |
| `/design-architecture` | Architecture doc + ADRs |
| `/design-api` | API contract + Scramble notes |
| `/design-uiux` | Flows, states, accessibility spec |
| `/design-database` | ERD, migration, backfill, rollback |
| `/write-tests` | Test plan + Pest tests |
| `/security-review` | STRIDE threat model + findings |
| `/notion-sync` | Publish/pull docs and update the map |
| `/ship-feature` | End-to-end orchestrator |

Skills reference the templates in `docs/templates/`, so every artifact has the same shape.

## MCP servers

`.cursor/mcp.json` configures the official Notion MCP server:

```json
{
  "mcpServers": {
    "notion": {
      "url": "https://mcp.notion.com/mcp"
    }
  }
}
```

Each developer completes OAuth in Cursor: **Customize → MCP → Notion → Connect**. Access is scoped to the project page. No Notion token is committed.

Optional additions, only if a task needs them:

- **Context7** for Laravel/Filament documentation lookup.
- **Playwright** for UI verification.

They are not enabled by default because every MCP server adds tool noise and a new trust boundary.

## Models

- **Auto / inherit** is the default. Subagents use `model: inherit` so they match the parent.
- Use a stronger reasoning model for `architect` and `reviewer`, where trade-offs and security matter.
- Use a fast model for exploration and codebase search. Cursor’s built-in Explore subagent already does this.
- Use the standard coding model for `implementer` and `tester`.
- Do not hardcode model IDs in agent files. Model availability changes; `inherit` keeps the workspace portable.

## Context hygiene

- `.cursorignore` blocks `.env`, keys, storage, dumps, and other secrets.
- `.cursorindexingignore` keeps `vendor/`, `node_modules/`, `public/build/`, `storage/`, and logs out of the semantic index while leaving them readable when needed.
- Rules are scoped by glob so unrelated conventions do not consume context.
- Skills and templates load on demand.
- Agents receive explicit inputs: the plan, the diff, the acceptance criteria, and the relevant files.
- Large outputs and logs stay in `docs/` or the PR, not pasted into chat.

## Notion

- Root page: **BlueShark Web App — Project OS**.
- Structure: Start Here, Discovery, PRDs, Architecture & ADRs, API, UI/UX, Database, Testing, Security, Delivery, AI Workspace, Templates.
- A **Docs Index** database tracks status, owner, repo path, and Notion URL.
- `docs/notion-map.yaml` is the source of mapping. The `notion-sync` skill updates it after publishing.
- Repo Markdown is canonical; Notion is the published mirror.

## Daily commands

```bash
composer dev
php artisan test --compact
php vendor/bin/pint --dirty
php vendor/bin/phpstan analyse --memory-limit=1G
composer quality
```

## Copy-ready answer

> I run Cursor as a small, opinionated engineering system rather than a chat window. The repo has an `AGENTS.md` operating manual and ten `.cursor/rules` files: one always-on core, plus scoped Laravel, Filament/Livewire, database, API, testing, security, UI/UX, docs, and review rules. I use five subagents — Architect, Planner, Implementer, Tester, Reviewer — with docs-only permissions for design and a fully read-only Reviewer so the Implementer cannot approve its own work. Ten skills cover Discover, PRD, Architecture, API, UI/UX, Database, Test, Security, Notion sync, and end-to-end delivery, each backed by a versioned template in `docs/`. I use the official Notion MCP server to publish docs to a project OS page, and Context7/Playwright only when a task needs them. `.cursorignore` keeps secrets out of context, and `.cursorindexingignore` keeps vendor/build noise out of the index. Models are inherited by default; I use stronger reasoning for architecture and review, and a fast model for exploration. Every change ends with Pint, PHPStan/Larastan, and Pest evidence before review.
