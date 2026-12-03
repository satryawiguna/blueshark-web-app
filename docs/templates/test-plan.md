---
id: TEST-000
title: Test plan title
status: draft
owner: tester
created: YYYY-MM-DD
updated: YYYY-MM-DD
related: []
notion_page_id: ""
notion_url: ""
---

# Test plan

## Summary

One paragraph: what this plan proves.

## Scope

- In scope:
- Out of scope:

## Strategy

| Layer | Purpose | Tools |
|---|---|---|
| Unit | Pure logic | Pest |
| Feature | HTTP, DB, auth | Pest + `RefreshDatabase` |
| Livewire | Component behavior | `Livewire::test()` |
| Manual / visual | UI states | Browser / screenshot |
| Security | Authz, IDOR, input abuse | Feature tests + review |

## Environment

- Database: MySQL `berp_test` via `.env.testing`.
- External services: faked.
- Time: frozen where relevant.
- Queue: sync or faked.

## Test cases

| ID | Given | When | Then | Type | Automation |
|---|---|---|---|---|---|
| TC-001 |  |  |  | Feature | Pest |

## Fixtures

| Model | Factory state | Notes |
|---|---|---|
|  |  |  |

## Authorization and security

| Actor | Attempt | Expected |
|---|---|---|
| Guest |  | 401 / redirect |
| Customer A | Read Customer B data | 403 / 404 |
| Admin |  | 200 |

## Regression

- Existing suites affected:
- New regression tests:
- Manual checks:

## Exit criteria

- [ ] All acceptance criteria covered.
- [ ] `php artisan test` passes.
- [ ] No real external calls.
- [ ] No PII in fixtures.
- [ ] Security cases pass.

## Risks

| Risk | Mitigation |
|---|---|
|  |  |

## Handoff

- Inputs used:
- Decisions:
- Gaps:
- Next agent: reviewer
