---
id: BIZ-007
title: Notifications and customer communication flow
status: in-review
owner: planner
created: 2026-12-03
updated: 2026-12-03
related:
  - BIZ-001
  - BIZ-003
  - BIZ-005
notion_page_id: 42b0105c-d06a-810d-8a87-c35c9964094a
notion_url: https://app.notion.com/p/42b0105cd06a810d8a87c35c9964094a
---

# Notifications and customer communication flow

## Summary

BERP communicates with customers through WhatsApp, SMS, FCM/push, and a native chat provider. Notifications carry promotion status, payment success, receipts, magic login links, and OTPs. The provider is selected from `broadcast_settings`; YCloud is the observed WhatsApp provider.

## Actors

| Actor | Responsibility |
|---|---|
| Customer | Receives status, receipt, login link, OTP |
| Admin | Configures/uses templates where available |
| YCloud | WhatsApp delivery |
| SMS provider | SMS delivery |
| FCM | Push delivery |
| Queue worker | Executes notification jobs |

## Channels

| Channel | Provider | Observed usage |
|---|---|---|
| WhatsApp | YCloud | Promo/payment/OTP notifications |
| SMS | Celcom / FM / iSMS | OTP and fallback |
| FCM | FCM | Push |
| Chat | Native | Provider exists; usage unclear |

`BroadcastService` chooses:

1. FCM if active.
2. WhatsApp if FCM is not active.
3. Remaining active providers.

`broadcast_settings` stores `type`, `provider`, `configuration` (longtext), and `is_active`.

## Notification triggers

| Trigger | Template | Data |
|---|---|---|
| MariiCAS QR uploaded | `blueshark_noti_mariicas` | Phone, image header, magic token button |
| MariiCAS approved | `blueshark_noti_mariicas_approved` | Phone, image, token |
| MariiCAS rejected | `blueshark_noti_mariicas_rejected` | Phone, image, token |
| Customer has no MariiCAS | `blueshark_noti_customer_have_no_mariicas` | Phone, image |
| Payment successful | `blueshark_noti_payment_successfully` | Phone, receipt PDF, token |
| Pre-booking order completed | `blueshark_noti_pre_booking_order_completed` | Phone, image |
| OTP | `otp` (WhatsApp) / SMS message | Phone, OTP |

## Main flow

```mermaid
sequenceDiagram
  participant Event as Business event
  participant Job as Queue job
  participant BS as BroadcastService
  participant DB as broadcast_settings
  participant Provider as YCloud/SMS/FCM
  participant Customer

  Event->>Job: dispatch(order, template)
  Job->>BS: broadcast(order, template)
  BS->>DB: load active settings
  BS->>Provider: send payload
  Provider-->>Customer: WhatsApp/SMS/Push
```

## Message content

- Promo messages include a customer login token as a button parameter, allowing a magic link.
- Payment-success messages include a generated receipt PDF link.
- OTP messages contain the OTP in the body/buttons.
- The observed `notify_url` in promo payloads is `http://localhost`, which is not a production callback URL.
- Some payloads include customer name/phone; do not log them.

## Business rules (observed / inferred)

- **Observed:** Only active `broadcast_settings` are used.
- **Observed:** FCM takes priority; WhatsApp is used when FCM is not active.
- **Observed:** Template codes are constants on `PromoSolo`.
- **Observed:** Receipt links are signed.
- **Observed:** OTP is sent via SMS or WhatsApp.
- **Inferred:** A customer should receive a message for every material status change (upload, approval, rejection, payment, completion).
- **Unknown:** Consent/opt-out policy.
- **Unknown:** Delivery/read tracking and retry policy.

## Exception and alternate flows

| Exception | Current behavior | Business impact |
|---|---|---|
| Provider down | Job/API error; no retry policy visible | Customer misses status |
| Missing settings | Falls back to available provider | Silent channel switch |
| Invalid phone | Provider error | No delivery |
| Magic token missing/expired | Button link fails | Customer cannot log in |
| Receipt generation fails | Payment notification may fail | No proof of payment |
| OTP delivery fails | Customer can request again | Activation delay |
| Localhost notify URL | Provider callback may fail | Delivery status not received |

## KPIs

- Delivery rate by channel.
- OTP delivery and verification rate.
- Magic-link click/login rate.
- Receipt delivery/open rate.
- Notification failure rate and retry success.
- Opt-out/complaint rate.

## Pain points and risks

- Magic tokens are sent through WhatsApp; messaging storage/retention is a credential risk.
- OTP and PII must never be logged (current code removed OTP logs; other logs still exist).
- No consent/opt-out model observed.
- No retry/backoff or dead-letter handling for provider failures.
- `notify_url` is hardcoded to localhost in promo payloads.
- Broadcast settings page is not available in the current UI.

## Open questions

- [ ] What is the consent/opt-out policy per channel?
- [ ] Who owns templates and provider configuration?
- [ ] What is the retry policy for failed notifications?
- [ ] Should magic tokens be one-time and shorter-lived?
- [ ] Is FCM actually active in production?

## Evidence

- `app/Services/BroadcastService.php`
- `app/Services/BroadcastServiceProviders/*`
- `app/Jobs/PromoSoloBroadcastMessageJob.php`, `PushOrderNotificationJob.php`
- `app/Models/PromoSolo.php`
- `app/Livewire/Subscribe/Battery/SubsDetailPage.php`
- `database/migrations/*broadcast_settings*`

## Handoff

- **Inputs used:** broadcast service/providers, jobs, templates, OTP path, settings table.
- **Decisions:** describe observed channels and templates; mark consent/retry for validation.
- **Next:** BIZ-008 for identity/access, SEC-001 for token/PII controls.
