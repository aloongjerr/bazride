# Provider Route Management

**Document ID:** DOC-PROVIDER-008  
**Version:** 1.0  
**Status:** LOCKED BASELINE  

---

# 1. Overview

Route Management ialah core module dalam BAZRide.

Route mewakili servis pengangkutan yang ditawarkan oleh Provider kepada Guardian.

Route menghubungkan:

- Provider
- School
- Vehicle Operation
- Schedule
- Student Subscription

---

# 2. Route Concept

Route menerangkan perjalanan utama.

Contoh:

```
Taman Maju

        |

        |

SK Seri Maju
```

Route bukan perjalanan tunggal.

Route ialah template operasi yang boleh mempunyai beberapa trip dan schedule.

---

# 3. Route Architecture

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

# 4. Route Entity

Route dimiliki oleh Provider.

Relationship:

```
Provider

    |

    ▼

Route
```

---

# 5. Route Information

Route mempunyai maklumat:

---

## Basic Information

- Route Name
- Description
- Status
- School
- Vehicle Reference

---

## Pricing Information

Default pricing:

- One Way Fee
- Round Trip Fee

---

## Operational Information

- Direction Support
- Active Period
- Notes

---

# 6. Route Pricing

## Principle

Route menyimpan harga asas.

Example:

```
Route:

Taman Maju → SK Seri Maju


One Way:

RM150


Round Trip:

RM250
```

---

Harga ini adalah default.

Harga sebenar student boleh berbeza melalui subscription.

---

# 7. Student Pricing Override

## Locked Decision

Harga student tidak disimpan dalam:

```
students
```

atau

```
routes
```

---

Harga sebenar disimpan dalam:

```
student_route_subscriptions
```

---

Reason:

Setiap subscription boleh mempunyai:

- Harga berbeza
- Effective date berbeza
- Historical pricing

---

# 8. Route Lifecycle

Route mempunyai lifecycle:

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

# 8.1 Draft

Route sedang disediakan.

Belum tersedia untuk subscription.

---

# 8.2 Active

Route tersedia untuk:

- Discovery
- Subscription
- Operation

---

# 8.3 Suspended

Route sementara tidak menerima subscription baharu.

Historical subscription masih berjalan.

---

# 8.4 Archived

Route tidak lagi digunakan.

Data sejarah dikekalkan.

---

# 9. Route Creation Flow

Provider:

```
Create Route

        |

Select School

        |

Configure Pricing

        |

Create Trip

        |

Create Schedule

        |

Publish Route
```

---

# 10. Route Discovery

Guardian tidak mencari Route secara direct berdasarkan nama.

Discovery berlaku melalui:

```
Location

+

School

+

Coverage
```

---

Flow:

```
Guardian Location

        |

Find Provider Coverage

        |

Find Available Route

        |

Select Subscription
```

---

# 11. Route vs Trip

## Route

Menentukan servis.

Example:

```
Taman Maju → SK Seri Maju
```

---

## Route Trip

Menentukan perjalanan tertentu.

Example:

```
Morning Pickup

Afternoon Return
```

---

Relationship:

```
One Route

    |

Many Trips
```

---

# 12. Route vs Segment

## Route

Keseluruhan perjalanan.

---

## Segment

Bahagian perjalanan.

Example:

```
Stop A

 |

Segment 1

 |

Stop B

 |

Segment 2

 |

School
```

---

Segment digunakan untuk:

- Seat calculation
- Subscription reference
- ETA

---

# 13. Route Rules

---

## BR-ROUTE-001

Route dimiliki oleh Provider.

Status:

```
LOCKED
```

---

## BR-ROUTE-002

Route mesti mempunyai School.

Status:

```
LOCKED
```

---

## BR-ROUTE-003

Route pricing adalah default pricing.

Status:

```
LOCKED
```

---

## BR-ROUTE-004

Student pricing disimpan pada subscription.

Status:

```
LOCKED
```

---

## BR-ROUTE-005

Route tidak sama dengan trip.

Status:

```
LOCKED
```

---

# 14. Current Phase Scope

Included:

- Create route
- Update route
- Manage pricing
- Assign school
- Manage lifecycle

---

Not included:

- Automatic route optimisation
- AI route generation
- Live navigation

---

# 15. Future Enhancement

Potential features:

- Route optimisation
- Traffic prediction
- Dynamic ETA
- AI demand analysis

Status:

```
FUTURE
```

---

# 16. Locked Decisions Summary

| Decision | Status |
|---|---|
| Route hierarchy locked | LOCKED |
| Route belongs to Provider | LOCKED |
| Route has base pricing | LOCKED |
| Student pricing stored in subscription | LOCKED |
| Route differs from Trip | LOCKED |
| Segment is operational unit | LOCKED |

---

**End of Document**