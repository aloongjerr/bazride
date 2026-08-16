# BAZRide Database Design

**Document ID:** DOC-ARCH-003  
**Version:** 1.0  
**Status:** LOCKED BASELINE

---

# 1. Overview

Dokumen ini menerangkan prinsip reka bentuk pangkalan data BAZRide.

Database direka supaya:

- mudah dikembangkan
- menyokong historical data
- mengelakkan data duplication
- menyokong audit
- menyokong accounting yang immutable

Dokumen ini adalah rujukan utama sebelum membina migration.

---

# 2. Design Principles

Semua database mesti mematuhi prinsip berikut:

- Normalized Data Model
- Historical First
- Immutable Financial Records
- Event Friendly
- Provider Scoped
- Soft Delete Where Appropriate
- No Business Logic Inside Database

---

# 3. Multi-Tenant Strategy

BAZRide **bukan** menggunakan multi-database.

Semua Provider berkongsi database yang sama.

Data diasingkan menggunakan:

```
provider_id
```

Contoh:

```
users
providers
vehicles
drivers
routes
subscriptions
```

Semua query Provider mesti discoped menggunakan `provider_id` apabila berkaitan.

---

# 4. User Architecture

## Locked Decision

Platform menggunakan satu jadual users.

```
users
```

Semua jenis pengguna berada dalam jadual yang sama.

Contoh:

- Super Admin
- Admin
- Provider
- Guardian

Role dan permission menentukan akses.

Status:

```
LOCKED
```

---

# 5. Money Storage

## Locked Decision

Semua nilai wang disimpan sebagai integer dalam unit sen.

Contoh:

```
RM150.00

↓

15000
```

Jenis column:

```php
unsignedBigInteger()
```

Laravel menggunakan custom cast:

```
AsCurrency
```

Status:

```
LOCKED
```

---

# 6. Route Hierarchy

## Locked Decision

Hierarchy Route ialah:

```
routes

    |

route_trips

    |

route_schedule_segments

    |

route_schedule_stops
```

Status:

```
LOCKED
```

---

# 7. Student Pricing

## Locked Decision

Harga student tidak disimpan dalam:

```
students
```

atau

```
routes
```

Harga sebenar disimpan dalam:

```
student_route_subscriptions
```

Sebab:

- historical pricing
- custom pricing
- future pricing flexibility

Status:

```
LOCKED
```

---

# 8. Subscription Relationship

Subscription menyimpan rujukan kepada segment.

Contoh:

```
to_school_segment_id

from_school_segment_id
```

Subscription juga menyimpan:

- subscription_type
- agreed pricing
- effective date
- snapshot reference

---

# 9. Snapshot Strategy

Snapshot digunakan untuk memastikan historical accuracy.

Snapshot diwujudkan apabila:

```
Route Schedule Segment Created
```

Snapshot menjadi rujukan subscription.

Perubahan route selepas itu tidak mengubah historical subscription.

Status:

```
LOCKED
```

---

# 10. Capacity Calculation

Seat availability dikira berdasarkan:

```
Route Schedule Segment
```

Bukan:

- Route
- Vehicle

Formula asas:

```
Vehicle Capacity

-

Active Subscription On Segment

=

Available Seats
```

Status:

```
LOCKED
```

---

# 11. Financial Tables

Financial domain terdiri daripada:

```
accounting_periods

invoices

payments

ledger_accounts

ledger_entries

platform_fees
```

Semua transaksi kewangan mesti melalui ledger.

---

# 12. Soft Delete Policy

Soft delete digunakan untuk master data yang mungkin dirujuk oleh historical records.

Contoh:

- Vehicles
- Drivers
- Routes
- Schools

Transaksi kewangan **tidak** boleh dipadam.

---

# 13. Timestamp Policy

Semua jadual menggunakan:

```
created_at

updated_at
```

Jika berkaitan:

```
deleted_at
```

---

# 14. UUID Policy

Current phase:

Primary Key menggunakan auto increment bigint.

UUID boleh dipertimbangkan pada API awam atau integrasi masa hadapan.

Status:

```
CURRENT DECISION
```

---

# 15. Foreign Key Rules

Semua relationship mesti menggunakan foreign key.

Contoh:

```
provider_id

guardian_id

student_id

route_id

route_trip_id

route_schedule_segment_id
```

Cascade delete hanya digunakan jika tidak menjejaskan historical data.

---

# 16. Indexing Strategy

Index wajib untuk:

- provider_id
- guardian_id
- student_id
- route_id
- accounting_period_id
- invoice_id
- payment_id
- status
- effective_date

Composite index digunakan apabila perlu untuk prestasi query.

---

# 17. Event-Friendly Database

Database direka untuk menyokong event-driven architecture.

Contoh event:

- RouteCreated
- SegmentCreated
- SubscriptionApproved
- InvoiceGenerated
- PaymentReceived

Perubahan penting akan diproses melalui event, bukan trigger database.

---

# 18. Business Rules

## BR-DB-001

Single users table.

Status:

```
LOCKED
```

---

## BR-DB-002

Money stored in sen.

Status:

```
LOCKED
```

---

## BR-DB-003

Route hierarchy locked.

Status:

```
LOCKED
```

---

## BR-DB-004

Pricing stored in subscription.

Status:

```
LOCKED
```

---

## BR-DB-005

Snapshot required.

Status:

```
LOCKED
```

---

## BR-DB-006

Capacity uses segment.

Status:

```
LOCKED
```

---

## BR-DB-007

Financial records are immutable.

Status:

```
LOCKED
```

---

# 19. Locked Decisions Summary

| Decision | Status |
|----------|--------|
| Single users table | LOCKED |
| Money stored in sen | LOCKED |
| Route → Trip → Segment → Stop | LOCKED |
| Pricing stored in subscription | LOCKED |
| Snapshot architecture | LOCKED |
| Segment-based capacity | LOCKED |
| Append-only accounting | LOCKED |

---

**End of Document**