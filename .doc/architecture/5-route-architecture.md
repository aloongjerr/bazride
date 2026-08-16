# BAZRide Route Architecture

**Document ID:** DOC-ARCH-005
**Version:** 1.0
**Status:** LOCKED BASELINE

---

# 1. Overview

Route Architecture ialah domain paling penting dalam operasi BAZRide.

Semua proses berikut bergantung kepada Route:

- Discovery
- Coverage
- Subscription
- Seat Capacity
- Billing
- Schedule
- ETA
- Historical Snapshot

Route bukan sekadar laluan di atas peta.

Ia adalah model operasi pengangkutan.

---

# 2. Route Aggregate

Route ialah Aggregate Root.

```
Route

│

├── Route Trips

│       │

│       ├── Route Schedule Segments

│       │           │

│       │           └── Route Schedule Stops

│       │

│       └── Vehicle Assignment

│

└── Pricing
```

---

# 3. Route Responsibility

Route bertanggungjawab terhadap:

- School
- Provider
- Base Pricing
- Operational Structure

Route TIDAK menyimpan:

- Student Price
- Invoice
- Payment

---

# 4. Route Trip

Route Trip mewakili operasi tertentu.

Contoh:

```
Morning Session

Afternoon Session

Friday Session
```

Trip mengurus:

- Vehicle
- Driver
- Assistant
- Operational Schedule

---

# 5. Route Schedule Segment

Segment ialah unit operasi sebenar.

Segment digunakan untuk:

- Capacity
- ETA
- Subscription Reference

Semua seat calculation berlaku pada Segment.

---

# 6. Route Schedule Stop

Stop mewakili lokasi sebenar.

Contoh:

```
Stop A

Stop B

Stop C

School
```

Stop digunakan untuk:

- Pickup
- Drop-off
- ETA

---

# 7. Pricing Architecture

Base Price:

```
Route
```

Final Price:

```
Student Route Subscription
```

Flow:

```
Route Base Price

↓

Subscription Agreement

↓

Final Student Fee
```

---

# 8. Capacity Architecture

Capacity bukan dikira pada Route.

Capacity dikira pada:

```
Route Schedule Segment
```

Formula:

```
Vehicle Capacity

-

Active Subscription

=

Available Seat
```

---

# 9. Subscription Relationship

Subscription menyimpan:

```
to_school_segment_id

from_school_segment_id
```

Bukan:

```
route_id sahaja
```

Ini membolehkan:

- One Way
- Return
- Different Capacity
- Different Schedule

---

# 10. Snapshot Architecture

Historical Snapshot memastikan:

Perubahan Route tidak mengubah subscription lama.

Snapshot mengandungi:

- Route
- Segment
- Stop
- Pricing
- ETA

---

# 11. Route Lifecycle

```
Draft

↓

Active

↓

Suspended

↓

Archived
```

---

# 12. Business Rules

## BR-ROUTE-ARCH-001

Route ialah Aggregate Root.

Status:

LOCKED

---

## BR-ROUTE-ARCH-002

Segment ialah unit operasi.

Status:

LOCKED

---

## BR-ROUTE-ARCH-003

Capacity dikira pada Segment.

Status:

LOCKED

---

## BR-ROUTE-ARCH-004

Pricing akhir berada pada Subscription.

Status:

LOCKED

---

## BR-ROUTE-ARCH-005

Snapshot menjaga historical accuracy.

Status:

LOCKED

---

# 13. Locked Decisions

| Decision | Status |
|----------|--------|
| Route Aggregate | LOCKED |
| Segment Operational Unit | LOCKED |
| Segment Capacity | LOCKED |
| Subscription Pricing | LOCKED |
| Historical Snapshot | LOCKED |

---

**End of Document**