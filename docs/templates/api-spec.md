---
id: API-000
title: API contract title
status: draft
owner: architect
created: YYYY-MM-DD
updated: YYYY-MM-DD
related: []
notion_page_id: ""
notion_url: ""
---

# API contract

## Summary

One paragraph: what this API enables and for whom.

## Conventions

- Base path: `/api`
- Envelope:
  - Success: `{ "code": 200, "data": ... }`
  - Error: `{ "code": 403, "message": "..." }`
- Content type: `application/json`
- Dates: ISO 8601 in new APIs; preserve existing formats in legacy endpoints.
- Money: decimal string or integer minor units (choose one and state it).

## Authentication

| Caller | Mechanism | Middleware |
|---|---|---|
| Partner | Passport token | `client` |
| Customer | Sanctum | `auth:sanctum` |
| Public callback | Signature / shared secret | none |

## Resources

| Resource | Description | Owner |
|---|---|---|
|  |  |  |

## Endpoints

| Method | Path | Auth | Purpose | Idempotent |
|---|---|---|---|---|
| GET | `/api/...` |  |  |  |

## Request and response schemas

### `METHOD /api/path`

**Request**

```json
{}
```

**Response 200**

```json
{
  "code": 200,
  "data": {}
}
```

**Errors**

| Status | Code | Message | Cause |
|---|---|---|---|
| 422 | 422 |  |  |

## Pagination and filtering

- Parameters:
- Defaults:
- Maximum page size:
- Allowed sort columns:

## Idempotency

- Key:
- Storage:
- Replay behavior:

## Rate limits

| Endpoint | Limit | Window | Response |
|---|---|---|---|
|  |  |  |  |

## Examples

```bash
curl -X POST /api/... \
  -H "Authorization: Bearer <token>" \
  -H "Content-Type: application/json" \
  -d '{}'
```

## Scramble notes

- `@tags`:
- Annotations:
- Examples:

## Open questions

- [ ] 

## Handoff

- Inputs used:
- Decisions:
- Open questions:
- Next agent: planner
