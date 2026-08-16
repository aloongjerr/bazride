# Provider School Management

**Document ID:** DOC-PROVIDER-006  
**Version:** 1.0  
**Status:** REQUIREMENT BASELINE  

---

# 1. Overview

School Management ialah modul untuk Provider mengurus sekolah yang berkaitan dengan operasi pengangkutan mereka.

School digunakan sebagai destinasi utama dalam Route.

---

# 2. School Entity

School ialah business entity yang digunakan dalam konteks operasi Provider.

Relationship:

```
Provider

    |

    ▼

School

    |

    ▼

Route

    |

    ▼

Student Subscription
```

---

# 3. School Ownership Model

## Rule

School bukan dimiliki oleh Provider secara eksklusif.

Satu sekolah boleh digunakan oleh lebih daripada satu Provider.

---

Example:

```
School A

    |

    +---- Provider X Route

    |

    +---- Provider Y Route
```

---

# 4. School Information

School menyimpan maklumat:

---

## Basic Information

- School Name
- School Type
- Address
- Contact Information

---

## Location Information

- Address
- State
- District
- Postcode
- Coordinates

---

## Operational Information

- School Session
- Notes

---

# 5. School Purpose

School digunakan untuk:

- Route destination
- Student association
- Route Finder filtering
- Operational planning

---

# 6. School Relationship With Route

Route biasanya mempunyai satu school destination.

Relationship:

```
Route

    |

    ▼

School
```

---

Example:

```
Route:

Taman A → SK Seri Maju
```

---

# 7. Multiple School Support

## Current Decision

BAZRide menyokong konsep:

```
One Route → One Main School
```

---

Reason:

Route sekolah biasanya dibina berdasarkan destinasi sekolah tertentu.

---

Future consideration:

```
One Route → Multiple Schools
```

Status:

```
FUTURE
```

---

# 8. School Discovery

School boleh digunakan untuk membantu guardian mencari servis.

Contoh:

Guardian memilih:

```
School:

SK Seri Maju

Location:

Postcode 32000
```

---

System mencari provider yang mempunyai route ke sekolah tersebut.

---

# 9. School Data Source

## Current Phase

School boleh dicipta oleh Provider.

---

Future:

Kemungkinan menggunakan:

- Central school directory
- Government school database integration

Status:

```
FUTURE
```

---

# 10. Business Rules

---

## BR-SCHOOL-001

School boleh digunakan oleh lebih daripada satu Provider.

Status:

```
LOCKED
```

---

## BR-SCHOOL-002

School adalah destination utama Route.

Status:

```
LOCKED
```

---

## BR-SCHOOL-003

Student tidak terus terikat kepada School melalui Route.

Student relationship berlaku melalui subscription.

Status:

```
LOCKED
```

---

# 11. Current Phase Scope

Included:

- Create school
- Update school
- Assign school to route
- View school information

---

Not included:

- School account
- School admin portal
- School payment management

---

# 12. Future Enhancement

Potential features:

- School partnership
- School administrator portal
- School announcements
- School route marketplace

Status:

```
FUTURE
```

---

# 13. Locked Decisions Summary

| Decision | Status |
|---|---|
| School is shared entity | LOCKED |
| Route links to school | LOCKED |
| Provider can manage school records | LOCKED |
| Student relationship through subscription | LOCKED |

---

**End of Document**