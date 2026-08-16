# BAZRide Domain Model

**Document ID:** DOC-ARCH-002  
**Version:** 1.0  
**Status:** LOCKED BASELINE

---

# 1. Overview

Dokumen ini menerangkan domain model BAZRide.

Domain model ialah gambaran bagaimana setiap business entity saling berkaitan tanpa mengambil kira implementation database.

Dokumen ini menjadi asas kepada:

- Database Schema
- Eloquent Relationship
- Domain Service
- Business Rules
- Event Architecture

---

# 2. Design Principles

Domain model BAZRide dibina berdasarkan prinsip berikut:

- Domain-Driven Design (DDD)
- Clear Aggregate Boundaries
- Historical Data Preservation
- Provider Data Isolation
- Immutable Financial Records

---

# 3. Core Domains

Platform dibahagikan kepada domain berikut:

```
Platform Domain

Provider Domain

Guardian Domain

Financial Domain

Notification Domain
```

---

# 4. Provider Domain

Provider Domain mengurus operasi pengangkutan.

```
Provider

├── Staff
├── Driver
├── Assistant
├── Vehicle
├── School
├── Coverage
├── Route
├── Route Trip
├── Route Schedule Segment
└── Route Schedule Stop
```

---

# 5. Guardian Domain

Guardian Domain mengurus pelanggan.

```
Guardian

├── Student
├── Coverage Request
├── Subscription
├── Invoice
└── Payment
```

---

# 6. Financial Domain

Financial Domain mengurus transaksi.

```
Accounting Period

├── Invoice
├── Payment
├── Ledger
└── Platform Fee
```

---

# 7. Aggregate Boundaries

## Provider Aggregate

Root:

```
Provider
```

Children:

- Staff
- Driver
- Assistant
- Vehicle
- Coverage
- Route

---

## Route Aggregate

Root:

```
Route
```

Children:

- Route Trip
- Route Schedule Segment
- Route Schedule Stop

---

## Guardian Aggregate

Root:

```
Guardian
```

Children:

- Student

---

## Subscription Aggregate

Root:

```
Student Route Subscription
```

Children:

- Snapshot
- Invoice Relationship

---

## Financial Aggregate

Root:

```
Accounting Period
```

Children:

- Invoice
- Payment
- Ledger Entries

---

# 8. Domain Relationships

```
Guardian
    │
    ▼
Student
    │
    ▼
Student Route Subscription
    │
    ▼
Provider
    │
    ▼
Route
    │
    ▼
Route Trip
    │
    ▼
Route Schedule Segment
    │
    ▼
Route Schedule Stop
```

---

# 9. Financial Relationships

```
Subscription
      │
      ▼
Invoice
      │
      ▼
Payment
      │
      ▼
Ledger Entries
```

---

# 10. Ownership Rules

## Platform Owns

- Users
- Authentication
- Settings
- CMS

---

## Provider Owns

- Vehicles
- Drivers
- Assistants
- Routes
- Trips
- Segments
- Stops
- Coverage

---

## Guardian Owns

- Students

---

## Subscription Owns

- Pricing
- Snapshot
- Historical Agreement

---

# 11. Entity Classification

## Master Data

- School
- Provider
- Vehicle
- Driver
- Assistant

---

## Operational Data

- Route
- Trip
- Segment
- Stop
- Coverage

---

## Transaction Data

- Subscription
- Invoice
- Payment

---

## Financial Data

- Ledger
- Accounting Period

---

# 12. Historical Data Rules

Historical data mesti dikekalkan untuk:

- Subscription
- Invoice
- Payment
- Ledger
- Snapshot

Tiada historical record boleh diubah selepas disahkan.

---

# 13. Data Isolation

## Provider

```
Provider A

Cannot access

Provider B
```

---

## Guardian

```
Guardian A

Cannot access

Guardian B
```

---

# 14. Locked Decisions

| Decision | Status |
|----------|--------|
| DDD Architecture | LOCKED |
| Aggregate Root Design | LOCKED |
| Subscription-centric relationship | LOCKED |
| Historical preservation | LOCKED |
| Provider isolation | LOCKED |
| Immutable financial records | LOCKED |

---

**End of Document**