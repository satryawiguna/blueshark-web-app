---
id: UX-001
title: Current experience map and UI/UX baseline
status: in-review
owner: planner
created: 2026-12-03
updated: 2026-12-03
related:
  - PRD-001
  - ARCH-001
  - SEC-001
notion_page_id: 42b0105c-d06a-817d-af76-dab330e791bd
notion_url: https://app.notion.com/p/42b0105cd06a817daf76dab330e791bd
---

# Current experience map and UI/UX baseline

## Summary

The product has five visible surfaces: the SOLO1 public landing page, the public subscription flow, the POS, the Filament admin panel, and the Filament customer portal. Each surface works, but they use different interaction patterns and share little design consistency. The biggest UX risks are unclear payment/subscription states and PII-heavy forms.

> Security slice 2026-12-03: POS now requires auth + `create_order`, receipts use signed URLs, OTP has expiry/attempt limits, and SVG uploads are rejected. PII is still stored on the public disk.

## Surfaces

| Surface | Entry | Primary users | Layout / tech |
|---|---|---|---|
| SOLO1 landing | `/lp/solo1` | Promo customers | Livewire + Tailwind, `layouts.lp`, brand gradient |
| Subscription | `/subscribe/battery` | Subscribers | Livewire wizard, `layouts.subscription`, Inter |
| POS | `/admin/pos/create` | Salespeople | Livewire wizard, `layouts.pos`, Outfit |
| Admin panel | `/admin` | Staff | Filament 3, brand primary `#1592E9` |
| Customer portal | `/customer` | Customers | Filament 3, same theme |
| Receipts | `/order-receipt/{id}`, `/print-order/{id}` | Customers/staff | Blade + Gotenberg PDF |

## Flows

### SOLO1 promotion

```mermaid
flowchart TD
  A[Landing page] --> B{Logged in?}
  B -->|No| C[Register or magic-token login]
  B -->|Yes| D[Promo dashboard]
  C --> D
  D --> E[NRIC + channel source]
  E --> F{MariiCAS?}
  F -->|Yes| G[Scan or upload QR PDF]
  F -->|No| H[Counter offer / no rebate path]
  G --> I[Terms or counter-offer acceptance]
  H --> I
  I --> J[Choose payment mode]
  J --> K[BPG hosted payment]
  K --> L[Callback / return]
  L --> M[Upload NRIC images, selfie, delivery address]
  M --> N[Receipt / WhatsApp notification]
```

Observed friction:

- Registration, terms, payment, and KYC are interleaved in one long page.
- The user must understand MariiCAS, rebate, and counter-offer rules without a clear status timeline.
- File uploads require NRIC front/back and a selfie; the privacy purpose is not explained.
- Payment success returns to the landing page; there is no dedicated success screen.

### Subscription

```mermaid
flowchart TD
  A[/subscribe/battery] --> B[Customer step]
  B --> C[Bill + bank + document]
  C --> D[E-mandate page]
  D --> E{Existing active enrollment?}
  E -->|Yes| F[OTP verification]
  E -->|No| G[Create enrollment + subscription]
  G --> F
  F --> H[OTP sent via SMS/WhatsApp]
  H --> I[Verify OTP]
  I --> J[Complete page]
  J --> K[Recurring debit scheduler]
```

Observed friction:

- OTP is required only in the existing-enrollment path; the first-time path redirects to e-mandate.
- No visible subscription lifecycle (active, paused, cancelled, next debit date) in the customer portal.
- The completion page only looks up a subscription by code; it does not explain next steps.

### POS

```mermaid
flowchart LR
  A[POS entry] --> B[Customer step]
  B --> C[Item step]
  C --> D[Payment step]
  D --> E[Order + payment records]
  E --> F[Receipt / print]
```

Observed friction:

- The POS route is public (`/admin/pos/create` uses only `web` middleware).
- The wizard steps are thin; much of the UI behavior is expected in Blade/JS.
- There is no explicit empty/loading/error state contract for each step.

### Admin and customer panels

```mermaid
flowchart TD
  A[Admin login] --> B[Dashboard]
  B --> C[Orders]
  B --> D[Promo Solo]
  B --> E[Customers / Users]
  B --> F[Products / Accessories / Bills / Master Options]
  B --> G[Reports]
  G --> H[Daily Sales]
  G --> I[Bike Daily Sales]
  G --> J[Promotion Tracking]
  G --> K[Completed Orders]
  G --> L[Subscriptions]
  C --> M[View / print]
  N[Customer login] --> O[My Orders]
  O --> P[View / print]
```

## Screen inventory

| Screen | Route | Component | Auth | Notes |
|---|---|---|---|---|
| Landing | `/lp/solo1` | `LandingPage\Solo1` | Public | Multi-step promo funnel |
| Subscription | `/subscribe/battery` | `Subscribe\Battery\MainPage` | Public | Wizard wrapper |
| Subscription complete | `/subscribe/{code}` | `Subscribe\Complete` | Public | Looks up by code |
| POS | `/admin/pos/create` | `POS\MainPosPage` | Auth + `create_order` | Renders `OrderWizard` |
| POS (Filament) | `/admin/orders/pos` | `OrderResource\Pages\PosCreateOrder` | Filament admin | Alternative entry |
| Admin orders | `/admin/orders` | `OrderResource` | Filament admin | View/print only |
| Admin promos | `/admin/promo-solos` | `PromoSoloResource` | Filament admin | Duplicate with old resource |
| Admin customers | `/admin/customers` | `CustomerResource` | Filament admin | User model |
| Admin users | `/admin/users` | `UserResource` | Filament admin | Shield permissions |
| Admin bills | `/admin/bills` | `BillResource` | Filament admin | Edit is broken |
| Reports | `/admin/*-report` | Filament pages | Filament admin | View-backed |
| Customer orders | `/customer/my-orders` | `CustomerOrderResource` | Filament customer | Scoped to self |
| Receipt | `/order-receipt/{id}` | `Order\OrderReceipt` | Signed URL | PII/order details; 7-day link |
| Print | `/print-order/{id}` | `Order\OrderInvoicePrint` | Auth | Print layout |

## States

| State | Current handling | Gap |
|---|---|---|
| Loading | Global `show-loading` / `hide-loading` events, SweetAlert | No consistent per-action state; some actions lack feedback |
| Empty | Some tables use default Filament empty state; landing has conditional sections | No tailored empty-state copy for reports/orders |
| Error | SweetAlert and Filament notifications; some flows return silently | Callback and API errors are not user-visible |
| Success | SweetAlert and Filament notifications | No dedicated payment/subscription success page |
| Permission denied | Filament default / 403 | No explanation or recovery path |

## Accessibility (observed)

- Forms use visible labels in Filament; public Blade forms mix labels, placeholders, and custom JS.
- SweetAlert modals inject raw HTML (`verificationAlert`), including the user's phone number.
- Focus management and keyboard behavior are not documented.
- Custom gradients and white text need contrast verification.
- Loading overlays may not announce status to screen readers.
- No automated accessibility tests.

## Design language

- **Admin/customer panels:** Filament theme, primary `#1592E9`, dark mode off.
- **Landing:** dark gradient hero (`#2D8ACA` to `#741F4C`), white type, SOLO1 product imagery.
- **Subscription:** Inter, light background, green WhatsApp action.
- **POS:** Outfit, light background, blue primary actions.
- **Money:** `RM` prefix, `number_format($state, 2)`.
- **Dates:** `d M Y | H:i` and `d M Y, H:i` in different surfaces.

## Pain points and recommendations

| Pain point | Impact | Recommendation |
|---|---|---|
| Public POS | Unauthorized access | **Resolved 2026-12-03:** auth + `can:create,App\Models\Order` |
| Public receipt | PII exposure | **Resolved 2026-12-03:** signed 7-day URLs; unsigned requests 403 |
| Long promo page | Drop-off, confusion | Split into a stepper with a clear status timeline |
| Unclear payment state | Support burden | Dedicated success/failure screens and status polling |
| No subscription self-service | Support burden | Show active plan, next debit, payment history, cancel/pause |
| Inconsistent formats | Trust and readability | Shared money/date formatters |
| Mixed UI patterns | Maintenance | Standardize on Filament components for admin; shared Blade components for public |
| Missing empty/error states | User confusion | Define states per screen and test them |

## Open questions

- [ ] Is the SOLO1 page the only acquisition funnel, or are MyMesra/Setel separate?
- [ ] Should the public receipt remain linkable for WhatsApp?
- [ ] What is the expected mobile breakpoint for POS?
- [ ] Is there an approved brand/accessibility guideline beyond the color?

## Handoff

- **Inputs used:** routes, Livewire components, Blade views, Filament resources/pages, layouts.
- **Decisions:** document current experience; no redesign implemented.
- **Open questions:** above.
- **Next agent:** planner for a UX remediation slice.
