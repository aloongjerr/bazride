# Provider Route Schedule Segment Management

**Document ID:** DOC-PROVIDER-010  
**Version:** 1.0  
**Status:** LOCKED BASELINE  

---

# 1. Overview

Route Schedule Segment ialah komponen paling penting dalam operasi Route di BAZRide.

Segment mewakili bahagian perjalanan sebenar yang digunakan untuk:

- Menentukan laluan operasi
- Mengira kapasiti tempat duduk
- Menentukan ETA
- Menjadi rujukan subscription
- Menyimpan historical snapshot

---

# 2. Route Architecture Position

BAZRide menggunakan struktur:

```
Route

    |

    ▼

Route Trip

    |

    ▼

Route Schedule Segment

    |

    ▼

Route Schedule Stop
```

---

# 3. Segment Concept

Route ialah servis.

Trip ialah perjalanan.

Segment ialah bahagian perjalanan.

---

Example:

Route:

```
Taman Maju → SK Seri Maju
```

Trip:

```
Morning Pickup
```

Segment:

```
Taman Maju

    |

    ▼

Bandar Baru

    |

    ▼

SK Seri Maju
```

---

# 4. Segment Direction

Segment mempunyai direction.

Supported:

```
to_school

from_school
```

---

# 4.1 To School Segment

Perjalanan membawa murid ke sekolah.

Example:

```
Pickup Area

    |

    ▼

School
```

---

# 4.2 From School Segment

Perjalanan membawa murid pulang.

Example:

```
School

    |

    ▼

Home Area
```

---

# 5. Segment Information

Segment menyimpan:

---

## Basic Information

- Route Trip
- Direction
- Sequence
- Status

---

## Location Information

- Starting Point
- Ending Point
- Stops Reference

---

## Operational Information

- ETA
- Duration
- Distance (optional)

---

# 6. Segment As Operational Unit

## Locked Decision

Segment ialah unit operasi sebenar.

Segment digunakan oleh sistem untuk:

- Subscription reference
- Seat availability
- Pricing calculation
- Schedule execution

---

Status:

```
LOCKED
```

---

# 7. Segment and Subscription Relationship

Subscription tidak merujuk terus kepada Route.

Subscription merujuk kepada segment.

---

Relationship:

```
Student Subscription

        |

        ▼

Route Schedule Segment
```

---

Reason:

Student mungkin menggunakan:

```
To School Only

atau

From School Only

atau

Both
```

---

# 8. Segment Pricing Relationship

Route menyimpan default pricing.

Segment menentukan perjalanan sebenar.

Subscription menyimpan harga akhir.

---

Flow:

```
Route Base Price

        |

        ▼

Segment Selection

        |

        ▼

Subscription Pricing
```

---

# 9. Segment Capacity Calculation

## Locked Decision

Seat availability dikira berdasarkan segment.

Bukan route.

---

Example:

Vehicle:

```
18 seats
```

---

Segment A:

```
Pickup A → Pickup B

10 students
```

Available:

```
8 seats
```

---

Segment B:

```
Pickup B → School

16 students
```

Available:

```
2 seats
```

---

# 10. Segment Creation Flow

Provider:

```
Create Route Trip

        |

Add Segment

        |

Configure Stops

        |

Set ETA

        |

Activate Segment
```

---

# 11. Subscription Snapshot Trigger

## Locked Decision

Apabila Route Schedule Segment dicipta, sistem akan menghasilkan snapshot berkaitan.

---

Flow:

```
Route Schedule Segment Created

        |

        ▼

Create Snapshot Data

        |

        ▼

Available For Subscription Reference
```

---

# 12. Why Snapshot Exists

Snapshot memastikan historical accuracy.

Contoh:

Bulan Januari:

```
Route A

RM150

Stop A
```

---

Bulan Februari:

Provider ubah:

```
Route A

RM170

Stop B
```

---

Subscription Januari masih melihat:

```
RM150

Stop A
```

---

# 13. Segment Lifecycle

Status:

```
Draft

    |

Active

    |

Suspended

    |

Archived
```

---

# 13.1 Draft

Segment belum tersedia.

---

# 13.2 Active

Segment boleh digunakan.

---

# 13.3 Suspended

Tidak menerima penggunaan baharu.

---

# 13.4 Archived

Tidak digunakan lagi.

---

# 14. Business Rules

---

## BR-SEGMENT-001

Segment berada di bawah Route Trip.

Status:

```
LOCKED
```

---

## BR-SEGMENT-002

Segment adalah operational unit.

Status:

```
LOCKED
```

---

## BR-SEGMENT-003

Capacity calculation menggunakan segment.

Status:

```
LOCKED
```

---

## BR-SEGMENT-004

Subscription reference menggunakan segment.

Status:

```
LOCKED
```

---

## BR-SEGMENT-005

Snapshot diwujudkan apabila segment dicipta.

Status:

```
LOCKED
```

---

# 15. Current Phase Scope

Included:

- Create segment
- Manage direction
- Configure stops
- Configure ETA
- Manage status

---

Not included:

- AI route optimisation
- Live traffic adjustment
- Automatic rerouting

---

# 16. Future Enhancement

Potential features:

- Traffic based ETA
- AI route optimisation
- Dynamic segment suggestion
- Historical performance analysis

Status:

```
FUTURE
```

---

# 17. Locked Decisions Summary

| Decision | Status |
|---|---|
| Route → Trip → Segment → Stop hierarchy | LOCKED |
| Segment is operational unit | LOCKED |
| Segment used for seat calculation | LOCKED |
| Segment used for subscription | LOCKED |
| Segment creation triggers snapshot | LOCKED |
| Direction uses to_school/from_school | LOCKED |

---

**End of Document**