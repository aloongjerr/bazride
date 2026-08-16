# Provider Reports Management

**Document ID:** DOC-PROVIDER-016  
**Version:** 1.0  
**Status:** REQUIREMENT BASELINE  

---

# 1. Overview

Reports Management menyediakan gambaran keseluruhan operasi dan kewangan Provider.

Report digunakan untuk membantu Provider membuat keputusan berkaitan:

- Operasi route
- Kapasiti kenderaan
- Student subscription
- Kutipan bayaran
- Prestasi servis

---

# 2. Report Principle

## Locked Decision

Report hanya menunjukkan data Provider sendiri.

---

Provider A:

```
Can view:

Provider A Reports
```

---

Provider A:

```
Cannot view:

Provider B Reports
```

---

# 3. Report Categories

BAZRide menyediakan beberapa kategori laporan:

1. Operational Reports
2. Subscription Reports
3. Financial Reports
4. Utilisation Reports

---

# 4. Operational Reports

## 4.1 Route Report

Memaparkan:

- Active routes
- Draft routes
- Suspended routes
- Route status

---

Example:

```
Route:

Taman Maju → SK Seri Maju

Status:

Active
```

---

## 4.2 Trip Report

Memaparkan:

- Active trips
- Trip direction
- Vehicle assignment
- Driver assignment

---

## 4.3 Schedule Report

Memaparkan:

- Segment schedule
- Stop sequence
- ETA information

---

# 5. Subscription Reports

## 5.1 Active Subscription Report

Memaparkan:

- Active students
- Route
- Segment
- Subscription type
- Monthly fee

---

## 5.2 Subscription Status Report

Memaparkan:

- Pending
- Active
- Suspended
- Cancelled
- Expired

---

## 5.3 Student Route Report

Memaparkan:

Hubungan:

```
Student

    |

Subscription

    |

Route
```

---

# 6. Capacity Reports

## 6.1 Vehicle Utilisation Report

Memaparkan:

- Vehicle capacity
- Current usage
- Available seats

---

Calculation:

```
Vehicle Capacity

        -

Active Segment Subscription

        =

Available Seat
```

---

## 6.2 Segment Capacity Report

Capacity dikira berdasarkan:

```
Route Schedule Segment
```

---

Example:

```
Segment A

Capacity:

18

Used:

15

Available:

3
```

---

# 7. Financial Reports

## 7.1 Revenue Report

Memaparkan:

- Invoice amount
- Paid amount
- Outstanding amount

---

## 7.2 Payment Report

Memaparkan:

- Successful payment
- Pending payment
- Failed payment

---

## 7.3 Monthly Billing Report

Mengikut:

```
Accounting Period
```

---

# 8. Invoice Reports

Memaparkan:

- Invoice number
- Guardian
- Student
- Amount
- Status

---

# 9. Export Capability

Current phase:

Support export:

- CSV
- PDF (future consideration)

---

# 10. Report Filtering

Report boleh ditapis berdasarkan:

- Date period
- Route
- Trip
- School
- Status

---

# 11. Business Rules

---

## BR-REPORT-001

Provider report hanya berdasarkan provider sendiri.

Status:

```
LOCKED
```

---

## BR-REPORT-002

Financial report berdasarkan ledger/invoice data.

Status:

```
LOCKED
```

---

## BR-REPORT-003

Capacity report menggunakan segment calculation.

Status:

```
LOCKED
```

---

# 12. Current Phase Scope

Included:

- Route reports
- Subscription reports
- Invoice reports
- Payment reports
- Capacity reports

---

Not included:

- Advanced analytics
- AI prediction
- Business intelligence dashboard

---

# 13. Future Enhancement

Potential features:

- Revenue forecasting
- Demand analytics
- Route profitability analysis
- Customer behaviour analytics

Status:

```
FUTURE
```

---

# 14. Locked Decisions Summary

| Decision | Status |
|---|---|
| Provider scoped reporting | LOCKED |
| Financial reports based on accounting data | LOCKED |
| Capacity based on segment | LOCKED |
| Export support | LOCKED |

---

**End of Document**