# Provider Vehicle Management

**Document ID:** DOC-PROVIDER-005  
**Version:** 1.0  
**Status:** REQUIREMENT BASELINE  

---

# 1. Overview

Vehicle Management ialah modul untuk Provider mengurus semua kenderaan yang digunakan untuk operasi pengangkutan sekolah.

Vehicle merupakan salah satu komponen utama dalam operasi Route Trip kerana kapasiti tempat duduk ditentukan berdasarkan vehicle yang digunakan.

---

# 2. Vehicle Entity

Vehicle ialah business entity di bawah Provider.

Relationship:

```
Provider

    |

    ▼

Vehicle

    |

    ▼

Route Trip

    |

    ▼

Route Schedule Segment
```

---

# 3. Vehicle Information

Setiap vehicle mempunyai maklumat:

---

## Basic Information

- Vehicle Type
- Registration Number
- Manufacturer
- Model
- Year
- Colour

---

## Operational Information

- Seat Capacity
- Status
- Notes

---

## Identification

- Registration Plate Number
- Vehicle Image

---

# 4. Vehicle Capacity

## Rule

Capacity vehicle digunakan untuk menentukan jumlah maksimum student yang boleh menggunakan sesuatu perjalanan.

---

Example:

```
Vehicle Capacity:

18 seats


Current Subscription:

12 students


Available:

6 seats
```

---

# 5. Capacity Calculation Principle

## Locked Decision

Seat availability dikira berdasarkan:

```
Route Schedule Segment
```

Bukan keseluruhan Route.

---

## Reason

Satu vehicle boleh menjalankan route yang mempunyai segment berbeza.

Contoh:

```
Segment A → B

10 students


Segment B → School

15 students
```

Kapasiti perlu dikira berdasarkan segment sebenar.

---

# 6. Vehicle Status Lifecycle

Vehicle mempunyai status:

```
Active

   |

Maintenance

   |

Inactive

   |

Archived
```

---

# 6.1 Active

Vehicle boleh digunakan untuk Route Trip.

---

# 6.2 Maintenance

Vehicle tidak boleh digunakan untuk assignment baharu.

---

# 6.3 Inactive

Vehicle masih dalam rekod tetapi tidak aktif.

---

# 6.4 Archived

Vehicle tidak lagi digunakan.

Historical data dikekalkan.

---

# 7. Vehicle Assignment

Vehicle boleh digunakan oleh:

```
Route Trip
```

Contoh:

```
Morning Trip

Vehicle:

ABC1234
```

---

# 8. Vehicle Rules

---

## BR-VEHICLE-001

Vehicle dimiliki oleh Provider.

Status:

```
LOCKED
```

---

## BR-VEHICLE-002

Vehicle tidak boleh digunakan oleh Provider lain.

Status:

```
LOCKED
```

---

## BR-VEHICLE-003

Vehicle capacity menjadi sumber utama seat calculation.

Status:

```
LOCKED
```

---

# 9. Vehicle Relationship With Route

Vehicle tidak dimiliki oleh Route secara direct.

Relationship:

```
Provider

    |

Vehicle


Provider

    |

Route Trip

    |

Vehicle Assignment
```

---

# 10. Vehicle Documents

Provider boleh menyimpan:

- Vehicle registration document
- Insurance document
- Supporting documents

---

## Storage

Menggunakan:

```
Spatie Media Library
```

---

# 11. Current Phase Scope

Included:

- Create vehicle
- Update vehicle
- Manage capacity
- Assign vehicle
- Vehicle status

---

Not included:

- GPS tracking
- Maintenance scheduling
- Fuel management
- Vehicle expense management

---

# 12. Future Enhancement

Potential features:

- GPS tracking
- Real-time location
- Maintenance reminder
- Fuel tracking
- Vehicle inspection

Status:

```
FUTURE
```

---

# 13. Locked Decisions Summary

| Decision | Status |
|---|---|
| Vehicle belongs to Provider | LOCKED |
| Capacity stored on Vehicle | LOCKED |
| Capacity calculated by Segment | LOCKED |
| Vehicle assigned through Route Trip | LOCKED |

---

**End of Document**