# Provider Subscription Management

**Document ID:** DOC-PROVIDER-014  
**Version:** 1.0  
**Status:** LOCKED BASELINE  

---

# 1. Overview

Subscription Management ialah modul utama yang mengurus hubungan antara:

- Guardian
- Student
- Provider
- Route
- Schedule Segment

Subscription mewakili persetujuan penggunaan servis pengangkutan sekolah.

---

# 2. Subscription Concept

Subscription bukan sekadar rekod bayaran.

Ia mewakili:


Student

+

Route Service

+

Period

+

Pricing Agreement


---

# 3. Subscription Relationship

Relationship:


Guardian

|

▼

Student

|

▼

Student Route Subscription

|

▼

Provider Route


---

# 4. Subscription Creation Principle

## Locked Decision

Guardian tidak create subscription secara terus.

Semua subscription bermula melalui:


Route Finder


---

# 5. Subscription Flow

Full flow:


Guardian Search Route

    |

    ▼

Select Provider Route

    |

    ▼

Select Student

    |

    ▼

Submit Subscription Request

    |

    ▼

Provider Review

    |

    ▼

Provider Accept

    |

    ▼

Subscription Created

    |

    ▼

Billing Begins


---

# 6. Route Finder Relationship

Route Finder ialah entry point utama subscription.

---

Guardian tidak pergi:


My Subscription

  |

  Create

---

Sebaliknya:


Route Finder

  |

Available Route

  |

Subscription Request


---

# 7. Subscription Status Lifecycle

Subscription mempunyai lifecycle:


Pending

|

Active

|

Suspended

|

Cancelled

|

Expired


---

# 7.1 Pending

Subscription request telah dihantar tetapi belum diterima provider.

---

# 7.2 Active

Student sedang menggunakan servis.

---

# 7.3 Suspended

Servis dihentikan sementara.

Contoh:

- Temporary stop
- Payment issue

---

# 7.4 Cancelled

Subscription dihentikan sebelum tamat.

---

# 7.5 Expired

Subscription tamat berdasarkan tempoh.

---

# 8. Subscription Type

Supported:


to_school

from_school

round_trip


---

## to_school

Student hanya menggunakan perjalanan pergi sekolah.

---

## from_school

Student hanya menggunakan perjalanan balik.

---

## round_trip

Student menggunakan kedua-dua arah.

---

# 9. Segment Reference

## Locked Decision

Subscription merujuk kepada:


Route Schedule Segment


Bukan:


Route


---

Reason:

Satu route boleh mempunyai:

- To School segment
- From School segment
- Different capacity
- Different schedule

---

# 10. Subscription Snapshot

Subscription mesti mempunyai historical snapshot.

---

Snapshot menyimpan maklumat ketika subscription dibuat.

Contoh:


Route Name

School

Pickup Stop

Schedule

Pricing


---

# 11. Snapshot Purpose

Snapshot memastikan:

Jika provider ubah:

- Route
- Stop
- Pricing
- Schedule

Subscription lama tidak berubah.

---

Example:

January:


Fee:

RM150


February:


Fee:

RM170


January subscription kekal:


RM150


---

# 12. Subscription Pricing

## Locked Decision

Harga akhir disimpan pada:


student_route_subscriptions


---

Pricing source:


Route Base Pricing

    |

    ▼

Subscription Override

    |

    ▼

Final Student Price


---

# 13. Subscription Cancellation

Cancellation tidak delete record.

---

Flow:


Active Subscription

    |

    ▼

Cancelled

    |

    ▼

Historical Record Maintained


---

# 14. Provider Actions

Provider boleh:

- View subscription request
- Accept request
- Reject request
- Suspend subscription
- Cancel subscription
- View history

---

# 15. Provider Cannot

Provider tidak boleh:

- Modify historical subscription
- Change old invoice relationship
- Delete subscription

---

# 16. Business Rules

---

## BR-SUB-001

Subscription bermula melalui Route Finder.

Status:


LOCKED


---

## BR-SUB-002

Guardian tidak boleh create subscription direct.

Status:


LOCKED


---

## BR-SUB-003

Subscription berkaitan kepada student.

Status:


LOCKED


---

## BR-SUB-004

Subscription reference menggunakan segment.

Status:


LOCKED


---

## BR-SUB-005

Subscription mempunyai snapshot.

Status:


LOCKED


---

## BR-SUB-006

Historical subscription tidak boleh diubah.

Status:


LOCKED


---

# 17. Current Phase Scope

Included:

- Subscription request
- Approval flow
- Active subscription
- Cancellation
- History tracking

---

Not included:

- Automatic renewal
- Subscription marketplace
- Discount engine

---

# 18. Future Enhancement

Potential features:

- Auto renewal
- Family package
- Promotional pricing
- Subscription recommendation

Status:


FUTURE


---

# 19. Locked Decisions Summary

| Decision | Status |
|---|---|
| Subscription starts from Route Finder | LOCKED |
| No direct guardian subscription creation | LOCKED |
| Subscription belongs to student | LOCKED |
| Segment reference | LOCKED |
| Snapshot required | LOCKED |
| Pricing stored in subscription | LOCKED |
| Historical subscription immutable | LOCKED |

---

**End of Document**