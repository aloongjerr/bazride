# Provider Dashboard

**Document ID:** DOC-PROVIDER-001  
**Version:** 1.0  
**Status:** REQUIREMENT BASELINE  

---

# 1. Overview

Provider Dashboard ialah halaman utama selepas Provider berjaya login ke BAZRide.

Dashboard bertujuan memberikan gambaran keseluruhan operasi pengangkutan sekolah secara ringkas dan actionable.

Dashboard hanya memaparkan data provider sendiri.

---

# 2. Access Scope

## User

Provider Owner

Provider Staff (mengikut permission)

---

## Data Scope

```
Provider Owned Data Only
```

Provider tidak boleh melihat:

- Data provider lain
- Statistik global platform
- Financial data provider lain

---

# 3. Dashboard Objectives

Dashboard mesti membantu provider menjawab:

1. Berapa ramai student aktif sekarang?
2. Berapa route sedang berjalan?
3. Berapa kapasiti masih tersedia?
4. Berapa invoice belum dibayar?
5. Apakah tindakan yang perlu dibuat?

---

# 4. Dashboard Components

---

# 4.1 Operational Summary

Paparan ringkasan operasi.

Metrics:

- Active Routes
- Active Trips
- Active Students
- Active Subscriptions
- Total Vehicles
- Available Seats

---

# 4.2 Route Overview

Memaparkan status route.

Information:

- Active routes
- Draft routes
- Suspended routes
- Routes without subscription

---

# 4.3 Subscription Summary

Paparan subscription semasa.

Metrics:

- Pending Requests
- Active Subscriptions
- Expiring Subscriptions
- Cancelled Subscriptions

---

# 4.4 Student Summary

Paparan student.

Metrics:

- Total Students
- New Students
- Inactive Students

---

# 4.5 Vehicle Utilisation

Paparan penggunaan kenderaan.

Information:

- Vehicle assigned
- Capacity
- Occupancy
- Available seats

---

# 4.6 Financial Summary

Paparan ringkasan kewangan.

Metrics:

- Current Month Revenue
- Outstanding Invoice
- Paid Invoice
- Pending Payment

---

# 5. Quick Actions

Provider boleh melakukan tindakan pantas.

---

## Route Actions

- Create Route
- Manage Schedule
- View Route Requests

---

## Student Actions

- Add Student
- View Subscription Request

---

## Financial Actions

- View Invoice
- View Payment

---

# 6. Notification Area

Dashboard memaparkan notifikasi penting.

Contoh:

## Route

- Route belum lengkap
- Tiada vehicle assigned
- Schedule belum dibuat

---

## Subscription

- New subscription request
- Subscription pending approval

---

## Billing

- Invoice overdue
- Payment received

---

# 7. Dashboard Rules

---

## RULE-PROVIDER-DASHBOARD-001

Dashboard mesti menggunakan provider context.

Status:

```
LOCKED
```

---

## RULE-PROVIDER-DASHBOARD-002

Provider tidak boleh melihat data global.

Status:

```
LOCKED
```

---

## RULE-PROVIDER-DASHBOARD-003

Dashboard hanya menunjukkan data operasi aktif.

Status:

```
LOCKED
```

---

# 8. Future Enhancement

Potential future:

- Live trip monitoring
- Driver location tracking
- Student attendance
- Route performance analytics

Status:

```
FUTURE
```

---

**End of Document**