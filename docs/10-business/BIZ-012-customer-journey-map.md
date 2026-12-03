---
id: BIZ-012
title: Customer journey map
status: in-review
owner: planner
created: 2026-12-03
updated: 2026-12-03
related:
  - BIZ-001
  - BIZ-002
  - BIZ-003
  - BIZ-005
  - BIZ-007
notion_page_id: 42b0105c-d06a-8156-aa3a-cd21c8362104
notion_url: https://app.notion.com/p/42b0105cd06a8156aa3acd21c8362104
---

# Customer journey map

## Summary

This journey map follows the customer across acquisition, qualification, purchase, onboarding, fulfilment, billing, support, and repeat use. Emotions and opportunities are **inferred** from the current screens and process; validate them with customer research.

## Personas

| Persona | Entry | Main need |
|---|---|---|
| Promo customer | MyMesra/Setel → landing | Understand the SOLO1 offer, prove eligibility, pay, submit KYC |
| Subscriber | Campaign/link → subscription wizard | Set up e-mandate, verify OTP, keep the plan active |
| Retail customer | Store → POS | Buy quickly, pay, get a receipt |
| Existing customer | WhatsApp/customer portal | See orders, get receipts, resolve issues |

## Journey overview

```mermaid
journey
  title BlueShark customer journey
  section Discover
    See campaign/channel: 3: Promo customer
    Open landing: 3: Promo customer
  section Consider
    Understand offer: 2: Promo customer
    Check MariiCAS: 2: Promo customer
  section Buy
    Register/login: 2: Promo customer
    Accept terms: 3: Promo customer
    Pay: 2: Promo customer
  section Onboard
    Upload KYC/delivery: 2: Promo customer
    Await approval: 2: Promo customer
  section Use
    Receive receipt: 4: Promo customer
    Subscribe: 3: Subscriber
    Verify OTP: 2: Subscriber
  section Renew
    Recurring debit: 3: Subscriber
    Get receipt: 4: Subscriber
  section Support
    View orders: 3: Existing customer
    Resolve issue: 2: Existing customer
```

## Stage detail

### 1. Discover

| Dimension | Observation |
|---|---|
| Customer goal | Understand whether the SOLO1 offer is relevant |
| Actions | Click campaign/link, open landing page |
| Touchpoints | MyMesra website, Setel app, WhatsApp, landing page |
| Systems | Landing (`/lp/solo1`), channel attribution |
| Emotions (inferred) | Curiosity, skepticism about eligibility |
| Pain points | Long page, unclear eligibility rules |
| Moments of truth | “Is this legitimate and worth my time?” |
| Opportunities | Clear value proposition, eligibility checker, channel-specific landing copy |
| KPI | Landing conversion by channel |

### 2. Consider and qualify

| Dimension | Observation |
|---|---|
| Customer goal | Know if they qualify and what they will pay |
| Actions | Read terms, register, submit NRIC, scan/upload MariiCAS QR, accept terms or counter offer |
| Touchpoints | Landing page, MariiCAS site, WhatsApp/SMS |
| Systems | Livewire `Solo1`, MariiCAS spider, IDS |
| Emotions (inferred) | Confusion, anxiety about document upload and price |
| Pain points | MariiCAS jargon, QR/PDF upload friction, counter-offer uncertainty |
| Moments of truth | “Did my QR work?” “Is my data safe?” “Why is the price different?” |
| Opportunities | Status timeline, plain-language eligibility explanation, document privacy notice |
| KPI | Registration completion, MariiCAS upload rate, approval time |

### 3. Buy

| Dimension | Observation |
|---|---|
| Customer goal | Pay securely and know the order is confirmed |
| Actions | Choose payment mode, complete provider payment, return to BERP |
| Touchpoints | Payment provider page, landing return, WhatsApp |
| Systems | BPG/QBayar, payment callback, magic token |
| Emotions (inferred) | Anxiety about payment success |
| Pain points | No dedicated success/failure screen; return to landing |
| Moments of truth | “Did my payment go through?” |
| Opportunities | Dedicated success page, status polling, receipt immediately |
| KPI | Payment success, checkout drop-off |

### 4. Onboard / KYC

| Dimension | Observation |
|---|---|
| Customer goal | Complete KYC/delivery so the order can proceed |
| Actions | Upload NRIC front/back, selfie, select colour, enter address |
| Touchpoints | Landing page, WhatsApp |
| Systems | Private KYC storage, order extension |
| Emotions (inferred) | Privacy concern, impatience |
| Pain points | Re-upload, unclear why documents are needed, no progress status |
| Moments of truth | “Is my identity data safe?” “When will I get my bike?” |
| Opportunities | Privacy notice, upload checklist, progress/status |
| KPI | KYC completion rate, time to complete |

### 5. Fulfil / handover

| Dimension | Observation |
|---|---|
| Customer goal | Receive the bike/accessory as promised |
| Actions | Wait for confirmation, coordinate delivery or store pickup |
| Touchpoints | WhatsApp, admin, delivery |
| Systems | Order status, order extension, notifications |
| Emotions (inferred) | Anticipation |
| Pain points | No delivery ETA/self-service status |
| Moments of truth | “When will it arrive?” |
| Opportunities | Delivery status, ETA, handover checklist |
| KPI | Fulfilment time, delivery exceptions |

### 6. Subscribe and renew

| Dimension | Observation |
|---|---|
| Customer goal | Keep the battery subscription active without friction |
| Actions | Choose bill/bank, authorize e-mandate, verify OTP, receive receipts |
| Touchpoints | Subscription wizard, bank/e-mandate page, SMS/WhatsApp |
| Systems | BPG e-mandate/debit, subscription receipts |
| Emotions (inferred) | Trust concern about recurring debits |
| Pain points | No next-debit date, no pause/cancel self-service, failed debit uncertainty |
| Moments of truth | “How much will be debited and when?” |
| Opportunities | Billing calendar, next debit, payment history, pause/cancel |
| KPI | Activation, first payment success, recurring success |

### 7. Support and self-service

| Dimension | Observation |
|---|---|
| Customer goal | Resolve an issue without contacting support |
| Actions | Open customer portal, view order, print receipt, contact support |
| Touchpoints | Customer panel, WhatsApp, admin |
| Systems | Magic token, customer panel, signed receipt |
| Emotions (inferred) | Frustration if access/receipt fails |
| Pain points | Magic token expiry, no subscription self-service, limited order detail |
| Moments of truth | “Can I get proof of purchase?” |
| Opportunities | Better login recovery, receipt history, subscription status |
| KPI | Portal adoption, support contacts, receipt success |

### 8. Repeat and advocate

| Dimension | Observation |
|---|---|
| Customer goal | Buy again or recommend BlueShark |
| Actions | Repeat purchase, referral, respond to campaigns |
| Touchpoints | WhatsApp, landing, store |
| Systems | Promo records, customer profile |
| Emotions (inferred) | Loyalty if experience was smooth |
| Pain points | No loyalty/referral program observed |
| Moments of truth | “Was it worth it?” |
| Opportunities | Referral codes, retention campaigns, service reminders |
| KPI | Repeat purchase, referral rate |

## Channel map

| Channel | Role in journey | Current evidence |
|---|---|---|
| MyMesra website | Acquisition | Channel source option, promotion report |
| Setel app | Acquisition | Channel source option, promotion report |
| Landing page | Consider/qualify/buy/onboard | `Solo1` Livewire |
| WhatsApp | Status, magic link, receipt, OTP | YCloud templates |
| SMS | OTP/fallback | Broadcast service |
| POS | Retail purchase | POS wizard |
| Customer panel | Self-service | Filament customer panel |
| Admin panel | Support/exception | Filament admin panel |
| Partner API | Partner lookup | `/api/dashboard`, `/api/orders` |

## Pain points ranked

| Rank | Pain point | Impact | Opportunity |
|---|---|---|---|
| 1 | Unclear payment/eligibility status | Drop-off, support contacts | Status timeline + success page |
| 2 | KYC privacy and effort | Abandonment | Privacy notice + checklist |
| 3 | No subscription self-service | Support burden | Next debit, pause/cancel, history |
| 4 | Magic link expiry | Access failure | Recovery flow, shorter/one-time tokens |
| 5 | Counter-offer/price confusion | Trust | Explain price and eligibility clearly |
| 6 | Delivery ETA missing | Anxiety | Delivery status/ETA |
| 7 | Receipt access | Proof of purchase | Receipt history in portal |

## Opportunities

- Add a **status timeline** across promo, payment, KYC, and delivery.
- Add a **dedicated payment result** page with retry/help.
- Add **privacy-first KYC** copy and upload checklist.
- Add **subscription self-service**: next debit, history, pause/cancel request.
- Add **receipt history** and resend via WhatsApp.
- Add **delivery ETA/status**.
- Add **referral/retention** campaigns.

## Open questions

- [ ] Which journey stage has the highest drop-off today?
- [ ] What do customers actually say in support tickets?
- [ ] Is MyMesra or Setel the dominant channel?
- [ ] Do customers expect self-service cancellation/pause?
- [ ] What proof of purchase do customers need?

## Evidence

- `BIZ-001`, `BIZ-002`, `BIZ-003`, `BIZ-005`, `BIZ-007`
- `resources/views/livewire/landing-page/solo1.blade.php`
- `resources/views/livewire/subscribe/**`
- `app/Filament/Customer/**`
- `app/Services/BroadcastService.php`

## Handoff

- **Inputs used:** screens, flows, notifications, portal, support paths.
- **Decisions:** emotions/opportunities are inferred; validate with research/tickets.
- **Next:** BIZ-013 validation workbook; UX backlog prioritization.
