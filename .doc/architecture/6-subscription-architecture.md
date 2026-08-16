# BAZRide Subscription Architecture

**Document ID:** DOC-ARCH-006
**Version:** 1.0
**Status:** LOCKED BASELINE

---

# 1. Overview

Subscription ialah domain paling penting dalam BAZRide.

Subscription menjadi penghubung antara:

- Guardian
- Student
- Provider
- Route
- Billing

Tiada hubungan terus antara Guardian dan Provider tanpa Subscription.

---

# 2. Architecture

```
Guardian

    │

Student

    │

Subscription Request

    │

Provider Approval

    │

Student Route Subscription

    │

Invoice

    │

Payment

    │

Ledger
```

---

# 3. Subscription Aggregate

Aggregate Root:

```
Student Route Subscription
```

Children:

```
Pricing

Segment Reference

Snapshot

Billing Relation
```

---

# 4. Lifecycle

```
Requested

↓

Pending Review

↓

Approved

↓

Active

↓

Suspended

↓

Cancelled

↓

Expired
```

---

# 5. Request Flow

```
Guardian

↓

Route Finder

↓

Coverage Match

↓

Choose Route

↓

Choose Student

↓

Submit Request
```

---

# 6. Approval Flow

```
Provider Review

↓

Approve

↓

Subscription Created

↓

Snapshot Created

↓

Billing Ready
```

---

# 7. Snapshot

Subscription mempunyai snapshot immutable.

Snapshot mengandungi:

- Route
- Segment
- Stops
- Pricing
- ETA

Snapshot digunakan untuk historical reference.

---

# 8. Pricing

Route:

```
Base Price
```

Subscription:

```
Final Agreed Price
```

Invoice:

```
Amount To Bill
```

---

# 9. Relationship

```
Guardian

↓

Student

↓

Student Route Subscription

↓

Provider

↓

Route

↓

Segments
```

---

# 10. Financial Relationship

```
Subscription

↓

Invoice

↓

Payment

↓

Financial Transaction

↓

Ledger Entries
```

---

# 11. Business Rules

- Subscription diperlukan sebelum billing.
- Subscription mempunyai snapshot.
- Subscription pricing adalah immutable selepas diaktifkan.
- Historical subscription tidak boleh diubah.

---

# 12. Locked Decisions

| Decision | Status |
|----------|--------|
| Subscription is Aggregate Root | LOCKED |
| Snapshot Required | LOCKED |
| Pricing Stored in Subscription | LOCKED |
| Provider Relationship Through Subscription | LOCKED |
| Immutable Historical Subscription | LOCKED |

---

**End of Document**