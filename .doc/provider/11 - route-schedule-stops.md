# Provider Route Schedule Stop Management

**Document ID:** DOC-PROVIDER-011  
**Version:** 1.0  
**Status:** LOCKED BASELINE  

---

# 1. Overview

Route Schedule Stop ialah lokasi spesifik yang digunakan dalam sesuatu Route Schedule Segment.

Stop mewakili tempat:

- Pickup murid
- Drop-off murid
- Intermediate point perjalanan

Stop menentukan urutan perjalanan dan membantu sistem memahami bagaimana sesuatu segment dilaksanakan.

---

# 2. Route Architecture Position

BAZRide menggunakan hierarchy:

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

# 3. Stop Concept

Segment menentukan bahagian perjalanan.

Stop menentukan lokasi yang dilalui dalam segment tersebut.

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
Taman Maju → School
```

Stops:

```
1. Jalan Mawar
2. Taman Maju Fasa 2
3. Bandar Baru
4. SK Seri Maju
```

---

# 4. Stop Entity

Stop berada di bawah Segment.

Relationship:

```
Route Schedule Segment

        |

        ▼

Route Schedule Stop
```

---

# 5. Stop Information

Setiap stop menyimpan:

---

## Location Information

- Stop Name
- Address
- Postcode
- Latitude
- Longitude

---

## Schedule Information

- Sequence Number
- Estimated Arrival Time
- Estimated Departure Time (optional)

---

## Operational Information

- Status
- Notes

---

# 6. Stop Sequence

## Locked Decision

Urutan stop menentukan perjalanan sebenar.

Example:

```
Sequence 1

Pickup Point A


Sequence 2

Pickup Point B


Sequence 3

School
```

---

Sequence digunakan untuk:

- Route execution
- ETA calculation
- Driver reference

---

# 7. Stop Type

Current supported concept:

```
Pickup

Drop-off
```

---

## Pickup Stop

Digunakan untuk mengambil murid.

---

## Drop-off Stop

Digunakan untuk menghantar murid.

---

# 8. Student Relationship With Stop

Student tidak terus dikaitkan dengan stop.

Relationship:

```
Student

    |

Subscription

    |

Segment Snapshot

    |

Stop
```

---

Reason:

Stop boleh berubah pada masa hadapan.

Historical subscription mesti kekal.

---

# 9. Stop and Subscription Snapshot

Apabila subscription dibuat, maklumat stop berkaitan disimpan dalam snapshot.

Contoh:

Subscription Januari:

```
Pickup:

Jalan Mawar

ETA:

6:45 AM
```

---

Jika provider ubah route:

```
Pickup:

Jalan Melur

ETA:

6:50 AM
```

---

Subscription lama masih menggunakan data asal.

---

# 10. Stop Creation Flow

Provider:

```
Create Segment

        |

Add Stop

        |

Set Location

        |

Set Sequence

        |

Set ETA

        |

Save
```

---

# 11. Stop Validation Rules

Sebelum segment aktif:

Minimum:

```
At least one stop required
```

---

Untuk perjalanan sekolah:

Recommended:

```
Pickup Stop(s)

+

School Stop
```

---

# 12. Business Rules

---

## BR-STOP-001

Stop mesti berada di bawah Segment.

Status:

```
LOCKED
```

---

## BR-STOP-002

Sequence menentukan urutan perjalanan.

Status:

```
LOCKED
```

---

## BR-STOP-003

Stop changes tidak boleh mengubah historical subscription.

Status:

```
LOCKED
```

---

## BR-STOP-004

Stop information termasuk dalam snapshot.

Status:

```
LOCKED
```

---

# 13. Current Phase Scope

Included:

- Create stop
- Update stop
- Arrange sequence
- Configure ETA
- Manage location

---

Not included:

- Live GPS tracking
- Automatic route calculation
- Traffic-aware ETA

---

# 14. Future Enhancement

Potential features:

- Google Maps integration
- Route visualisation
- Navigation support
- Real-time ETA
- Driver navigation app

Status:

```
FUTURE
```

---

# 15. Locked Decisions Summary

| Decision | Status |
|---|---|
| Stop belongs to Segment | LOCKED |
| Sequence defines journey order | LOCKED |
| Stop included in snapshot | LOCKED |
| Student does not directly own stop | LOCKED |
| Historical stop data preserved | LOCKED |

---

**End of Document**