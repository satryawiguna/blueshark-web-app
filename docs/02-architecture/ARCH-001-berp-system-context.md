---
id: ARCH-001
title: BlueShark BERP — system architecture baseline
status: in-review
owner: architect
created: 2026-12-03
updated: 2026-12-03
related:
  - PRD-001
  - API-001
  - DB-001
  - SEC-001
notion_page_id: 42b0105c-d06a-8117-a8e0-f484d649629b
notion_url: https://app.notion.com/p/42b0105cd06a8117a8e0f484d649629b
---

# BlueShark BERP — system architecture baseline

## Summary

BERP is a **Laravel modular monolith**. HTTP entry points are Laravel routes; the back office and customer portal are Filament panels; public acquisition and subscription flows are Livewire wizards; business logic is split across controllers, Livewire components, services, models, jobs, and scheduled commands. MariaDB is the system of record, including four reporting views. External systems provide identity, payments, billing, PDF generation, messaging, and error reporting.

## Goals and constraints

- **Goals:** preserve existing business behavior, keep one deployable unit, ship small changes safely, and make the system observable and testable.
- **Constraints:** existing schema and legacy naming; Filament 3 / Livewire 3 / Laravel 12; MariaDB 11.3.2 (MySQL-compatible, not MySQL 8); no existing domain test suite; public repository history contains previously committed secrets.
- **Out of scope:** microservices, event sourcing, multi-tenant isolation, a separate data warehouse.

## Context

```mermaid
flowchart LR
  subgraph Users
    Customer[Promo customer / subscriber]
    Staff[Salesperson / admin]
    Partner[Partner API client]
  end

  subgraph BERP[BlueShark BERP — Laravel monolith]
    Web[Public web + Livewire wizards]
    Admin[Filament admin panel]
    CustomerPanel[Filament customer panel]
    API[Partner API]
    Jobs[Queue jobs + scheduler]
    DB[(MariaDB 11.3)]
  end

  subgraph External
    IDS[IDS identity]
    BPG[BPG / QBayar payments]
    QBill[QBill billing]
    Gotenberg[Gotenberg PDF]
    YCloud[YCloud WhatsApp / SMS]
    Pusher[Pusher / FCM]
    Sentry[Sentry]
  end

  Customer --> Web
  Staff --> Admin
  Customer --> CustomerPanel
  Partner --> API
  Web --> DB
  Admin --> DB
  CustomerPanel --> DB
  API --> DB
  Jobs --> DB
  Web --> IDS
  Web --> BPG
  Admin --> QBill
  Web --> Gotenberg
  Jobs --> YCloud
  Web --> Pusher
  Web --> Sentry
  Admin --> Sentry
  API --> Sentry
```

## Containers and components

| Component | Responsibility | Location |
|---|---|---|
| Public web routes | Landing, subscription, receipts, callbacks | `routes/web.php` |
| Partner API routes | Dashboard, orders, payment callback, user | `routes/api.php` |
| Admin panel | Back office resources, reports, users, roles | `app/Filament/Resources`, `app/Filament/Pages` |
| Customer panel | My Orders and self-service | `app/Filament/Customer` |
| Livewire wizards | POS, subscription, SOLO1 | `app/Livewire` |
| Controllers | HTTP adapters and callback handling | `app/Http/Controllers` |
| Services | Subscription and broadcast orchestration | `app/Services` |
| Models | Relationships, scopes, casts, accessors | `app/Models` |
| Jobs | Async notifications | `app/Jobs` |
| Commands | Scheduled first/recurring payment requests | `app/Console/Commands` |
| Exports | Excel downloads | `app/Exports` |
| Policies | Spatie/Shield authorization | `app/Policies` |
| Middleware | API docs gate | `app/Http/Middleware` |
| Migrations | Schema and reporting views | `database/migrations` |

## Data flow

### SOLO1 promotion

```mermaid
sequenceDiagram
  participant C as Customer
  participant L as Solo1 Livewire
  participant DB as MariaDB
  participant IDS as IDS
  participant BPG as BPG/QBayar
  participant N as WhatsApp/SMS

  C->>L: Register / login
  L->>DB: users + user_extensions + promo_solo
  L->>IDS: sync identity
  C->>L: NRIC, channel, MariiCAS QR
  L->>L: Validate QR, spider MariiCAS
  L->>DB: store QR data, create order
  C->>L: Accept terms / counter offer
  L->>DB: update order totals
  C->>L: Choose payment mode
  L->>BPG: create payment request
  BPG-->>C: hosted payment page
  BPG->>L: callback
  L->>DB: payment + payment_request + access token
  L->>N: payment success notification
```

### Subscription

```mermaid
sequenceDiagram
  participant C as Subscriber
  participant W as SubscribeBatteryWizard
  participant S as SubscribeService
  participant BPG as BPG/QBayar
  participant DB as MariaDB
  participant N as SMS/WhatsApp

  C->>W: Customer details
  C->>W: Bank + document
  W->>S: Subscription()
  S->>DB: enrollment + subscription
  S->>BPG: e-mandate
  BPG-->>C: e-mandate page
  BPG->>W: enrollment callback
  W->>DB: enrollment status
  C->>W: Request OTP
  W->>N: send OTP
  C->>W: Verify OTP
  W->>DB: subscription active
  Note over W,DB: Daily scheduler creates recurring payment requests
```

### Retail payment callback

```mermaid
sequenceDiagram
  participant BPG as BPG/QBayar
  participant API as PaymentCallback
  participant DB as MariaDB
  participant T as AccessToken
  participant J as PromoSoloBroadcastMessageJob

  BPG->>API: POST /api/payment_callback/promo/{request_id}
  API->>DB: find payment_request
  API->>API: check status and reference
  API->>DB: create payment, update request
  API->>T: create customer login token
  API->>J: dispatch success notification
```

### POS

```mermaid
flowchart LR
  Cashier --> POS[/admin/pos/create/]
  POS --> W[OrderWizard]
  W --> C[CustomerPage]
  W --> I[ItemPage]
  W --> P[PaymentPage]
  C --> DB[(customers)]
  I --> DB2[(products/accessories)]
  P --> DB3[(payments)]
  W --> Receipt[Receipt / print]
```

## Boundaries

- **Admin vs customer:** separate Filament panels and navigation, but the same `User` model and `canAccessPanel()` implementation.
- **Public vs authenticated:** landing, subscription, receipts, and callbacks are public; admin/customer panels use Filament auth; partner API uses Passport client tokens or Sanctum.
- **Domain vs integration:** `SubscribeService`, `Bpg`, `ApiRequest`, and broadcast providers wrap external systems; however, many Livewire components call external systems directly.
- **Read vs write models:** reporting uses read-only views (`v_*`) and view-backed models; transactional tables are separate.

## Non-functional architecture

| Area | Current design | Assessment |
|---|---|---|
| Performance | Small dataset; report queries use views; no pagination on some API/dashboard paths | Adequate for current volume; needs indexes and limits |
| Reliability | DB queue/session/cache; daily scheduler; callbacks | Single points of failure; no retry/backoff policy for most external calls |
| Security | Filament auth, Shield permissions, Passport/Sanctum, IDS | Critical gaps in public routes, PII storage, webhook verification, secrets |
| Observability | Sentry, Laravel logs, `/up` health route | No structured metrics, traces, or PII scrubbing |
| Scalability | Monolith with DB drivers | Can scale vertically; horizontal scaling needs shared cache/queue/session |
| Maintainability | Services for some domains; large Livewire/controllers for others | Mixed; missing classes and duplicate resources |

## Failure modes

| Failure | Detection | Current response | Risk |
|---|---|---|---|
| BPG/QBayar timeout | HTTP exception / log | Error alert; request may remain pending | Duplicate or lost payment |
| Callback replay | Status check only | Early return if `status == 1` | Race condition / duplicate payment |
| Missing env config | Null config / runtime error | Unhandled | Feature outage |
| Missing class (`QBillService`, `Receipt`, notification jobs) | 500 error | None | Admin/callback failure |
| DB view drift | Report mismatch | Manual | Wrong finance numbers |
| PII upload path guess | Public disk | Publicly accessible | Privacy breach |
| Queue worker down | Jobs accumulate | No alert | Delayed notifications |

## Security architecture

See `SEC-001` for the full threat model. Architectural controls that exist:

- Filament panel authentication and Spatie/Shield permissions.
- Passport `CheckToken` for partner endpoints; Sanctum for `/api/user`.
- `RestrictedApiDocsAccess` for Scramble docs.
- CSRF exception limited to `notify/*`.
- `dev-login` restricted to `APP_ENV=local`.

Architectural controls that were missing and are now partially addressed:

- Provider signature verification is still missing on public payment callbacks.
- Public receipts now require a signed URL; unsigned requests are rejected.
- `/admin/pos/create` now requires `auth` and `can:create,App\Models\Order`.
- New KYC uploads use the private `local` disk; legacy files require `app:migrate-kyc-to-private`; some logs still contain PII.
- Admin panel access is now restricted to `super_admin`/`sysadmin`; the customer panel remains open to authenticated users.
- Hardcoded secrets were removed from the current config; history exposure and credential rotation remain open.

## Recent security changes (2026-12-03)

- POS authorization and policy test.
- Signed receipt URLs and unsigned-request rejection test.
- OTP expiry, attempt lock, and plaintext-log removal.
- Payment callback transaction, row lock, amount/reference checks, and PII payload-log removal.
- SVG removed from KYC upload validation.
- Dead duplicate customer `OrderResource` removed.

## Observability

- **Sentry:** configured via `sentry/sentry-laravel`; exception handling is wired in `bootstrap/app.php`.
- **Logs:** Laravel log channel; many `Log::info` calls include request payloads, OTPs, and PII.
- **Health:** `/up` route from Laravel's health configuration.
- **Missing:** request IDs, structured JSON logs, queue metrics, payment success/failure dashboards, alerting on callback failures.

## Decisions

| ADR | Decision |
|---|---|
| `ADR-001` | Keep a modular monolith with dual Filament panels |
| `ADR-002` | Use MariaDB reporting views for finance reports |
| `ADR-003` | Use an unversioned partner API with a `{code,data,message}` envelope and Passport client tokens |

## Open questions

- [ ] What is the production worker/queue topology?
- [ ] Are reports expected to be real-time or nightly?
- [ ] Is the partner API intended for one partner or many?
- [ ] What is the recovery plan for a failed BPG callback?
- [ ] Should the customer panel remain Filament or move to a dedicated frontend?

## Handoff

- **Inputs used:** routes, panels, Livewire, services, jobs, commands, schema, configs.
- **Decisions:** see ADRs.
- **Open questions:** above.
- **Next agent:** planner for `PLAN-001`; reviewer for `SEC-001`.
