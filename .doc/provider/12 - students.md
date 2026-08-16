# Provider Student Management

**Document ID:** DOC-PROVIDER-012  
**Version:** 1.0  
**Status:** LOCKED BASELINE  

---

# 1. Overview

Student Management ialah modul untuk Provider mengurus murid yang menggunakan perkhidmatan pengangkutan sekolah.

Student ialah entiti utama dalam subscription, tetapi student **bukan user account** dalam BAZRide.

---

# 2. Student Concept

Student mewakili murid yang menerima servis pengangkutan.

Relationship utama:

```
Guardian

    |

    ▼

Student

    |

    ▼

Subscription

    |

    ▼

Provider
```

---

# 3. Student Is Not A User

## Locked Decision

Student tidak mempunyai login account sendiri.

Student hanya merupakan business entity.

---

Reason:

- Murid bukan pengguna sistem
- Semua tindakan dilakukan oleh Guardian
- Subscription berkait kepada student

---

Status:

```
LOCKED
```

---

# 4. Student Information

Student menyimpan maklumat:

---

## Personal Information

- Full Name
- Date of Birth (optional)
- Gender (optional)
- Profile Photo (optional)

---

## School Information

- School
- Class / Standard
- Academic Information

---

## Operational Information

- Pickup Requirement
- Notes
- Status

---

# 5. Guardian Relationship

Satu Guardian boleh mempunyai ramai Student.

Relationship:

```
Guardian

    |

    +---- Student A

    |

    +---- Student B

    |

    +---- Student C
```

---

# 6. Provider Relationship

Provider tidak memiliki student secara terus.

Student menjadi pelanggan Provider melalui subscription.

---

Correct relationship:

```
Guardian

    |

Student

    |

Student Route Subscription

    |

Provider
```

---

# 7. Student Lifecycle

Student mempunyai status:

```
Active

    |

Inactive

    |

Archived
```

---

# 7.1 Active

Student sedang menggunakan servis.

---

# 7.2 Inactive

Student masih dalam rekod tetapi tiada subscription aktif.

---

# 7.3 Archived

Student tidak lagi digunakan.

Historical data dikekalkan.

---

# 8. Student Subscription Relationship

Student boleh mempunyai:

- Satu subscription aktif
- Banyak historical subscriptions

---

Example:

```
Student A

2026 January

Route A

Active


2026 February

Route B

Active
```

---

# 9. Student Pricing Rule

## Locked Decision

Harga student tidak disimpan dalam student.

Tidak:

```
students.price
```

---

Harga disimpan dalam:

```
student_route_subscriptions
```

---

Reason:

Harga bergantung kepada:

- Route
- Direction
- Subscription period
- Agreement

---

Status:

```
LOCKED
```

---

# 10. Student Route Assignment

Student menggunakan route melalui subscription.

Flow:

```
Student

    |

Select Route

    |

Create Subscription

    |

Assign Segment

```

---

# 11. Student Capacity Impact

Student yang mempunyai subscription aktif akan menggunakan seat pada segment berkaitan.

---

Calculation:

```
Vehicle Capacity

        -

Active Segment Subscriptions

        =

Available Seats
```

---

# 12. Student Transfer

Current phase:

Student route transfer dikendalikan melalui subscription baharu.

---

Example:

```
Old Subscription

    |

Cancelled


New Subscription

    |

Created
```

---

Historical subscription tidak diubah.

---

# 13. Business Rules

---

## BR-STUDENT-001

Student bukan user.

Status:

```
LOCKED
```

---

## BR-STUDENT-002

Student dimiliki oleh Guardian.

Status:

```
LOCKED
```

---

## BR-STUDENT-003

Provider relationship berlaku melalui subscription.

Status:

```
LOCKED
```

---

## BR-STUDENT-004

Pricing disimpan dalam subscription.

Status:

```
LOCKED
```

---

## BR-STUDENT-005

Historical subscription student mesti dikekalkan.

Status:

```
LOCKED
```

---

# 14. Current Phase Scope

Included:

- Create student
- Update student
- Manage school information
- View subscription history

---

Not included:

- Student login
- Student attendance
- Student communication account

---

# 15. Future Enhancement

Potential features:

- Student attendance
- QR pickup verification
- Student notification
- School integration

Status:

```
FUTURE
```

---

# 16. Locked Decisions Summary

| Decision | Status |
|---|---|
| Student is business entity | LOCKED |
| Student is not a user | LOCKED |
| Guardian owns student | LOCKED |
| Subscription connects student and provider | LOCKED |
| Pricing stored in subscription | LOCKED |

---

**End of Document**