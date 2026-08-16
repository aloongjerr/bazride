# BAZRide Business Rules

**Document ID:** DOC-PROD-004  
**Version:** 1.0  
**Status:** LOCKED BASELINE  

---

# 1. Overview

Dokumen ini menyenaraikan business rules utama BAZRide.

Business rules ialah peraturan perniagaan yang menentukan bagaimana sistem mesti berfungsi tanpa bergantung kepada implementation tertentu.

Format:

```
BR-XXX

Rule

Reason

Status
```

---

# 2. Platform Business Rules

---

# BR-001: Platform Does Not Hold Customer Funds

## Rule

BAZRide tidak menyimpan atau memegang wang pelanggan.

Payment berlaku secara terus melalui cash/qr payment/online transfer/payment gateway (provider personally register) kepada provider.

---

## Payment Flow

```
Guardian

    |

    ▼

Provider
```

---

## BAZRide Responsibility

BAZRide hanya:

- Generate invoice
- Request payment
- Receive payment status
- Record transaction
- Calculate platform fee
- Generate reports

---

## Status

```
LOCKED
```

---

# BR-002: Payment Gateway

## Rule

Payment gateway rasmi BAZRide ialah:

```
Razorpay Curlec
```

---

## Status

```
LOCKED
```

---

# BR-003: Platform Revenue Comes From Platform Fee

## Rule

BAZRide menjana revenue melalui platform fee.

Contoh:

```
Invoice Payment

        |

        ▼

Platform Fee Calculation

        |

        ▼

Revenue Recognition
```

---

## Status

```
LOCKED
```

---

# BR-004: Money Storage Format

## Rule

Semua nilai wang disimpan dalam integer sen.

Contoh:

```
RM10.50

stored as

1050
```

---

## Reason

- Elak floating point issue
- Accounting accuracy
- Better database performance

---

## Status

```
LOCKED
```

---

# 3. Provider Rules

---

# BR-010: Provider Owns Operation

## Rule

Provider bertanggungjawab terhadap operasi pengangkutan sendiri.

Provider mengurus:

- Vehicle
- Driver
- Route
- Schedule
- Student service

---

## Status

```
LOCKED
```

---

# BR-011: Provider Data Isolation

## Rule

Provider hanya boleh melihat data milik provider sendiri.

Contoh:

```
Provider A

Cannot access

Provider B
```

---

## Status

```
LOCKED
```

---

# BR-012: Provider Must Create Route Before Accepting Subscription

## Rule

Provider tidak boleh menerima subscription tanpa route yang sah.

Flow:

```
Coverage Request

        |

Create Route

        |

Available Subscription
```

---

## Status

```
LOCKED
```

---

# 4. Coverage Rules

---

# BR-020: Coverage Based On Location

## Rule

Provider coverage ditentukan berdasarkan kawasan/postcode.

---

## Status

```
LOCKED
```

---

# BR-021: Coverage Request Is Not Subscription

## Rule

Coverage Request hanya permintaan supaya provider menyediakan servis di kawasan tertentu.

Ia bukan subscription.

---

## Flow

```
Guardian

 |

Coverage Request

 |

Provider Creates Route

 |

Subscription Available
```

---

## Status

```
LOCKED
```

---

# 5. Route Rules

---

# BR-030: Route Hierarchy

## Rule

Struktur route wajib:

```
Route

 |

Route Trip

 |

Route Schedule Segment

 |

Route Schedule Stop
```

---

## Status

```
LOCKED
```

---

# BR-031: Route Is Provider Owned

## Rule

Route dimiliki oleh provider.

---

## Status

```
LOCKED
```

---

# BR-032: Segment Is Operational Unit

## Rule

Route Schedule Segment adalah unit operasi sebenar.

Segment digunakan untuk:

- Seat availability
- Pricing
- ETA
- Subscription reference

---

## Status

```
LOCKED
```

---

# 6. Subscription Rules

---

# BR-040: Subscription Starts From Route Finder

## Rule

Semua subscription mesti bermula melalui Route Finder.

---

## Flow

```
Guardian Search

        |

Select Route

        |

Select Student

        |

Request Subscription

        |

Provider Approval

        |

Subscription Created
```

---

## Status

```
LOCKED
```

---

# BR-041: Guardian Cannot Create Subscription Directly

## Rule

Guardian tidak boleh create subscription secara manual melalui:

```
My Subscription
```

---

## Status

```
LOCKED
```

---

# BR-042: Subscription Belongs To Student

## Rule

Subscription adalah hubungan antara:

```
Student

Provider

Route
```

---

## Status

```
LOCKED
```

---

# BR-043: Student Pricing Stored In Subscription

## Rule

Harga sebenar student disimpan dalam:

```
student_route_subscriptions
```

Bukan:

```
students
```

---

## Reason

Harga boleh berbeza mengikut:

- Route
- Direction
- Agreement
- History

---

## Status

```
LOCKED
```

---

# 7. Snapshot Rules

---

# BR-050: Subscription Requires Snapshot

## Rule

Subscription mesti mempunyai snapshot historical.

---

## Purpose

Memastikan:

- Data lama kekal
- Route change tidak memberi kesan kepada sejarah
- Billing tepat

---

## Status

```
LOCKED
```

---

# BR-051: Snapshot Created During Segment Creation

## Rule

Snapshot diwujudkan apabila:

```
Route Schedule Segment Created
```

---

## Status

```
LOCKED
```

---

# 8. Capacity Rules

---

# BR-060: Capacity Calculated By Segment

## Rule

Seat availability dikira berdasarkan:

```
Route Schedule Segment
```

Bukan keseluruhan route.

---

## Reason

Satu route boleh mempunyai kapasiti berbeza mengikut perjalanan.

---

## Status

```
LOCKED
```

---

# 9. Billing Rules

---

# BR-070: Monthly Billing Cycle

## Rule

BAZRide menggunakan fixed 12-month cycle.

```
Month 1
...
Month 12
```

---

## Status

```
LOCKED
```

---

# BR-071: Accounting Period Lifecycle

## Rule

Setiap bulan mempunyai lifecycle:

```
Open

 |

Closed

 |

Archived
```

---

## Monthly Timeline

### Day 1

Period opened.

---

### Day 24

Editing closed.

---

### Day 25

Invoice generation.

---

## Status

```
LOCKED
```

---

# 10. Accounting Rules

---

# BR-080: Double Entry Accounting

## Rule

Semua transaksi kewangan menggunakan double-entry accounting.

---

## Status

```
LOCKED
```

---

# BR-081: Ledger Is Append Only

## Rule

Ledger entry tidak boleh diubah atau dipadam.

---

## Correction Method

Correction dilakukan melalui:

- Adjustment entry
- Reversal entry

---

## Status

```
LOCKED
```

---

# 11. Deferred Feature Rules

---

# BR-090: Provider Badge Deferred

## Rule

Feature:

- Verified Provider
- Trusted Provider

tidak termasuk current phase.

---

## Status

```
DEFERRED
```

---

# BR-091: Rating System Deferred

## Rule

Provider rating/review belum dibangunkan.

---

## Status

```
DEFERRED
```

---

# 12. Summary of Locked Rules

| ID | Rule | Status |
|---|---|---|
| BR-001 | Platform does not hold funds | LOCKED |
| BR-002 | Razorpay Curlec payment gateway | LOCKED |
| BR-003 | Revenue from platform fee | LOCKED |
| BR-004 | Money stored as sen | LOCKED |
| BR-010 | Provider owns operation | LOCKED |
| BR-020 | Coverage based on postcode | LOCKED |
| BR-021 | Coverage request is not subscription | LOCKED |
| BR-030 | Route hierarchy | LOCKED |
| BR-040 | Subscription starts from Route Finder | LOCKED |
| BR-041 | No direct subscription creation | LOCKED |
| BR-050 | Subscription snapshot | LOCKED |
| BR-060 | Segment capacity | LOCKED |
| BR-070 | 12 month cycle | LOCKED |
| BR-080 | Double entry accounting | LOCKED |
| BR-081 | Append-only ledger | LOCKED |

---

**End of Document**