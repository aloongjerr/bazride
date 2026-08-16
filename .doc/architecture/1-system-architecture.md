# BAZRide System Architecture

**Document ID:** DOC-ARCH-001  
**Version:** 1.0  
**Status:** LOCKED BASELINE

---

# 1. Overview

Dokumen ini menerangkan seni bina (architecture) keseluruhan BAZRide.

Architecture ini menjadi rujukan utama sepanjang pembangunan sistem dan semua keputusan di dalam dokumen ini dianggap sebagai baseline yang telah dikunci (locked), kecuali dinyatakan sebaliknya.

---

# 2. Architectural Principles

BAZRide dibangunkan berdasarkan prinsip berikut:

- Domain-Driven Design (DDD)
- Modular Architecture
- Event-Driven Processing
- Immutable Financial Records
- Historical Data Preservation
- Provider Data Isolation
- Append-Only Accounting Ledger

---

# 3. High-Level Architecture

```
                    +----------------------+
                    |      Guardian        |
                    +----------+-----------+
                               |
                               |
                               ▼
                    +----------------------+
                    |     Route Finder     |
                    +----------+-----------+
                               |
                               ▼
                    +----------------------+
                    |   Subscription Flow  |
                    +----------+-----------+
                               |
        +----------------------+----------------------+
        |                                             |
        ▼                                             ▼
+----------------------+                  +----------------------+
|      Provider        |                  |    Billing Engine    |
+----------+-----------+                  +----------+-----------+
           |                                         |
           ▼                                         ▼
+----------------------+                  +----------------------+
|  Route Management    |                  | Payment Integration  |
+----------+-----------+                  +----------+-----------+
           |                                         |
           ▼                                         ▼
+----------------------+                  +----------------------+
| Operational Engine   |                  | Accounting Engine    |
+----------------------+                  +----------------------+
```

---

# 4. Major Domains

BAZRide dibahagikan kepada domain utama berikut:

## Platform Domain

Mengurus:

- Authentication
- Authorization
- Platform Settings
- CMS
- Administration

---

## Provider Domain

Mengurus:

- Company
- Vehicle
- Driver
- Assistant
- Coverage
- School
- Route
- Trip
- Segment
- Stop
- Subscription
- Billing

---

## Guardian Domain

Mengurus:

- Student
- Route Finder
- Coverage Request
- Subscription
- Invoice
- Payment

---

## Financial Domain

Mengurus:

- Accounting Period
- Invoice
- Payment
- Ledger
- Platform Fee

---

# 5. Domain Relationship

```
Guardian

     |

Student

     |

Subscription

     |

Route

     |

Trip

     |

Segment

     |

Stops
```

---

# 6. Financial Relationship

```
Subscription

      |

Invoice

      |

Payment

      |

Ledger
```

---

# 7. Technical Stack

Backend:

- Laravel 12

Admin Framework:

- Filament 4

Database:

- MySQL

Media:

- Spatie Media Library

Settings:

- Spatie Laravel Settings

Permission:

- Filament Shield

Payment Gateway:

- Razorpay Curlec

---

# 8. Multi Panel Architecture

Platform menggunakan beberapa panel Filament:

```
Admin Panel

Provider Panel

Guardian Panel
```

Semua panel menggunakan database yang sama tetapi access scope berbeza.

---

# 9. Core Principles

## Historical First

Historical data tidak boleh rosak apabila route berubah.

---

## Immutable Accounting

Ledger tidak boleh diedit.

---

## Provider Isolation

Provider hanya melihat data sendiri.

---

## Guardian Ownership

Guardian memiliki Student.

---

## Subscription Centric

Hubungan antara Guardian dan Provider berlaku melalui Subscription.

---

# 10. Locked Decisions

| Decision | Status |
|----------|--------|
| Domain Driven Architecture | LOCKED |
| Event Driven Design | LOCKED |
| Route hierarchy | LOCKED |
| Subscription architecture | LOCKED |
| Append-only ledger | LOCKED |
| Razorpay Curlec | LOCKED |

---

**End of Document**