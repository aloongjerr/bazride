# Provider Route Trip Management

**Document ID:** DOC-PROVIDER-009  
**Version:** 1.0  
**Status:** LOCKED BASELINE  

---

# 1. Overview

Route Trip ialah perjalanan sebenar yang berlaku di bawah sesuatu Route.

Route menerangkan servis yang ditawarkan.

Route Trip menerangkan operasi perjalanan tertentu.

---

# 2. Route vs Route Trip

## Route

Representasi servis.

Contoh:

```
Taman Maju → SK Seri Maju
```

---

## Route Trip

Representasi perjalanan.

Contoh:

```
Morning Pickup Trip

07:00 AM
```

atau

```
Afternoon Return Trip

01:30 PM
```

---

Relationship:

```
One Route

    |

    +---- Morning Trip

    |

    +---- Afternoon Trip

```

---

# 3. Route Trip Entity

Route Trip dimiliki oleh Route.

Relationship:

```
Provider

    |

Route

    |

Route Trip
```

---

# 4. Trip Purpose

Route Trip digunakan untuk mengurus:

- Masa perjalanan
- Vehicle assignment
- Driver assignment
- Assistant assignment
- Schedule

---

# 5. Trip Direction

Route Trip boleh mempunyai direction.

Supported:

```
to_school

from_school
```

---

## to_school

Perjalanan membawa murid ke sekolah.

Contoh:

```
Home Area

↓

School
```

---

## from_school

Perjalanan membawa murid pulang.

Contoh:

```
School

↓

Home Area
```

---

# 6. Trip Information

Route Trip mempunyai:

---

## Basic Information

- Trip Name
- Direction
- Status
- Notes

---

## Operational Information

- Vehicle
- Driver
- Assistant
- Schedule

---

# 7. Vehicle Assignment

Setiap Trip boleh mempunyai vehicle.

Relationship:

```
Route Trip

      |

      ▼

Vehicle
```

---

Vehicle menentukan:

- Kapasiti
- Availability
- Operational capability

---

# 8. Driver Assignment

Trip boleh mempunyai driver.

Relationship:

```
Route Trip

      |

      ▼

Driver
```

---

Driver bertanggungjawab menjalankan perjalanan.

---

# 9. Assistant Assignment

Trip boleh mempunyai assistant.

Relationship:

```
Route Trip

      |

      ▼

Assistant
```

---

Assistant adalah optional.

---

# 10. Trip Lifecycle

Route Trip mempunyai status:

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

# 10.1 Draft

Trip sedang disediakan.

---

# 10.2 Active

Trip boleh digunakan dalam operasi.

---

# 10.3 Suspended

Trip dihentikan sementara.

---

# 10.4 Archived

Trip tidak digunakan lagi.

---

# 11. Trip Creation Flow

Provider:

```
Open Route

        |

Create Trip

        |

Select Direction

        |

Assign Vehicle

        |

Assign Driver

        |

Create Schedule Segment

        |

Activate Trip
```

---

# 12. Relationship With Schedule Segment

Route Trip mempunyai satu atau lebih segment.

Relationship:

```
Route Trip

    |

    +---- Segment 1

    |

    +---- Segment 2

    |

    +---- Segment N
```

---

# 13. Business Rules

---

## BR-TRIP-001

Trip mesti berada di bawah Route.

Status:

```
LOCKED
```

---

## BR-TRIP-002

Trip adalah operasi sebenar Route.

Status:

```
LOCKED
```

---

## BR-TRIP-003

Vehicle assignment berlaku pada Trip.

Status:

```
LOCKED
```

---

## BR-TRIP-004

Driver assignment berlaku pada Trip.

Status:

```
LOCKED
```

---

## BR-TRIP-005

Trip direction menentukan jenis perjalanan.

Status:

```
LOCKED
```

---

# 14. Current Phase Scope

Included:

- Create trip
- Manage direction
- Assign vehicle
- Assign driver
- Assign assistant
- Manage status

---

Not included:

- Real-time tracking
- Navigation
- Attendance

---

# 15. Future Enhancement

Potential features:

- Live trip tracking
- Driver mobile app
- Trip history
- Automatic route execution
- GPS integration

Status:

```
FUTURE
```

---

# 16. Locked Decisions Summary

| Decision | Status |
|---|---|
| Route has multiple trips | LOCKED |
| Trip represents real operation | LOCKED |
| Vehicle assigned to trip | LOCKED |
| Driver assigned to trip | LOCKED |
| Segment belongs to trip | LOCKED |
| Direction uses to_school/from_school | LOCKED |

---

**End of Document**