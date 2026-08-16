# BAZRide Event-Driven Architecture

**Document ID:** DOC-ARCH-004
**Version:** 1.0
**Status:** LOCKED BASELINE

---

# 1. Overview

BAZRide menggunakan Event-Driven Architecture (EDA) sebagai mekanisme utama untuk memproses business workflow.

Business event akan diterbitkan (dispatch) apabila sesuatu perubahan penting berlaku.

Event tersebut akan diproses oleh satu atau lebih Listener tanpa meletakkan business logic secara terus di dalam controller atau model.

---

# 2. Objectives

Architecture ini dibina untuk:

- Mengurangkan coupling antara module
- Menjadikan business process lebih modular
- Menyokong asynchronous processing
- Memudahkan penambahan feature baharu
- Mengelakkan duplicated business logic

---

# 3. Design Principles

Semua business workflow hendaklah menggunakan prinsip berikut:

- Thin Controller
- Thin Model
- Domain Event First
- Queue-Friendly
- Idempotent Listener
- Single Responsibility Listener

---

# 4. Event Flow

General flow:

```
User Action

      │

      ▼

Business Service

      │

      ▼

Persist Database

      │

      ▼

Dispatch Domain Event

      │

      ▼

Listeners

      │

      ├──────── Notification

      ├──────── Snapshot

      ├──────── Accounting

      ├──────── Logging

      └──────── Analytics
```

---

# 5. Event Categories

BAZRide mempunyai beberapa kategori event.

## Route Events

- RouteCreated
- RouteUpdated
- RouteArchived

---

## Trip Events

- RouteTripCreated
- RouteTripUpdated
- RouteTripArchived

---

## Segment Events

- RouteScheduleSegmentCreated
- RouteScheduleSegmentUpdated
- RouteScheduleSegmentArchived

---

## Subscription Events

- SubscriptionRequested
- SubscriptionApproved
- SubscriptionRejected
- SubscriptionActivated
- SubscriptionSuspended
- SubscriptionCancelled
- SubscriptionExpired

---

## Billing Events

- InvoiceGenerated
- InvoiceIssued
- InvoiceCancelled

---

## Payment Events

- PaymentPending
- PaymentSucceeded
- PaymentFailed

---

## Financial Events

- LedgerEntryCreated
- AccountingPeriodOpened
- AccountingPeriodClosed

---

# 6. Route Creation Flow

```
Create Route

      │

Save Route

      │

Dispatch RouteCreated

      │

Listeners Execute
```

---

# 7. Segment Creation Flow

## Locked Decision

Apabila Route Schedule Segment diwujudkan:

```
Create Segment

      │

Save Segment

      │

Dispatch RouteScheduleSegmentCreated

      │

Create Segment Snapshot

      │

Ready For Subscription
```

Status:

```
LOCKED
```

---

# 8. Subscription Approval Flow

```
Guardian Submit Request

      │

SubscriptionRequested

      │

Provider Approves

      │

SubscriptionApproved

      │

Create Billing Relation

      │

Send Notification
```

---

# 9. Invoice Generation Flow

```
Accounting Period Closed

      │

InvoiceGenerationStarted

      │

Generate Invoice

      │

InvoiceGenerated

      │

Send Payment Notification
```

---

# 10. Payment Flow

```
Razorpay Curlec Callback

      │

Verify Transaction

      │

PaymentSucceeded

      │

Create Ledger Entry

      │

Update Invoice

      │

Notify Guardian

      │

Notify Provider
```

---

# 11. Listener Principles

Setiap listener hanya mempunyai SATU tanggungjawab.

Contoh:

```
SubscriptionApproved

│

├── CreateInvoiceRelationListener

├── SendGuardianNotificationListener

├── SendProviderNotificationListener

├── CreateAuditLogListener

└── UpdateAnalyticsListener
```

---

# 12. Queue Strategy

Semua listener yang berat hendaklah dijalankan menggunakan queue.

Contoh:

- Email
- PDF Generation
- Notification
- Analytics
- Report Generation

Tidak sesuai menggunakan queue:

- Validation
- Authorization
- Critical database transaction

---

# 13. Transaction Rules

Dispatch event hanya selepas database transaction berjaya.

Contoh:

```
DB::transaction()

↓

Commit Success

↓

Dispatch Event
```

Jika transaction gagal:

```
NO EVENT
```

---

# 14. Event Naming Convention

Format:

```
<Entity><PastTense>

Examples:

RouteCreated

SubscriptionApproved

InvoiceGenerated

PaymentSucceeded
```

---

# 15. Event Location

Laravel Structure:

```
app/

 ├── Events/

 ├── Listeners/

 ├── Actions/

 ├── Services/

 └── Jobs/
```

---

# 16. Business Rules

## BR-EVENT-001

Business workflow menggunakan Domain Events.

Status:

```
LOCKED
```

---

## BR-EVENT-002

Segment creation menghasilkan snapshot.

Status:

```
LOCKED
```

---

## BR-EVENT-003

Heavy processing menggunakan Queue.

Status:

```
LOCKED
```

---

## BR-EVENT-004

Listener mesti mempunyai Single Responsibility.

Status:

```
LOCKED
```

---

## BR-EVENT-005

Event hanya dihantar selepas transaction berjaya.

Status:

```
LOCKED
```

---

# 17. Locked Decisions Summary

| Decision | Status |
|----------|--------|
| Event-Driven Architecture | LOCKED |
| Thin Controller | LOCKED |
| Thin Model | LOCKED |
| SegmentCreated triggers Snapshot | LOCKED |
| Queue for heavy processing | LOCKED |
| Post-Commit Event Dispatch | LOCKED |
| Single Responsibility Listener | LOCKED |

---

**End of Document**