# Provider Driver Management

**Document ID:** DOC-PROVIDER-003  
**Version:** 1.0  
**Status:** REQUIREMENT BASELINE  

---

# 1. Overview

Driver Management ialah modul untuk Provider mengurus individu yang menjalankan operasi pengangkutan sekolah.

Driver ialah sebahagian daripada operasi Provider dan digunakan untuk assignment kepada perjalanan (**Route Trip**).

---

# 2. Driver Entity

Driver bukan User utama dalam sistem.

Driver ialah business entity di bawah Provider.

Relationship:

```
Provider

    |

    ▼

Driver

    |

    ▼

Route Trip Assignment
```

---

# 3. Driver Information

Setiap Driver mempunyai maklumat asas:

## Personal Information

- Full Name
- Identification Information
- Contact Number
- Email (optional)
- Photo

---

## Driving Information

- License Number
- License Type
- License Expiry Date

---

## Employment Information

- Employment Status
- Join Date
- Notes

---

# 4. Driver Status Lifecycle

Driver mempunyai status:

```
Active

   |

Inactive

   |

Archived
```

---

# 4.1 Active

Driver boleh digunakan untuk assignment.

---

# 4.2 Inactive

Driver masih wujud tetapi tidak boleh menerima assignment baharu.

---

# 4.3 Archived

Driver tidak lagi digunakan.

Historical assignment masih dikekalkan.

---

# 5. Driver Assignment

Driver boleh ditugaskan kepada:

```
Route Trip
```

Contoh:

```
Morning Trip

Vehicle A

Driver Ahmad
```

---

# 6. Assignment Rules

## RULE-DRIVER-001

Satu Route Trip mesti mempunyai driver yang sah sebelum operasi bermula.

Status:

```
LOCKED
```

---

## RULE-DRIVER-002

Driver hanya boleh digunakan oleh Provider yang sama.

Contoh:

```
Provider A Driver

Cannot assign

Provider B Route
```

Status:

```
LOCKED
```

---

# 7. Driver Availability

Current phase:

Availability dikawal secara manual melalui status driver.

---

Future consideration:

- Driver schedule
- Driver working hours
- Leave management

Status:

```
FUTURE
```

---

# 8. Driver Documents

Provider boleh menyimpan dokumen driver.

Contoh:

- Driving license
- Supporting documents
- Profile photo

---

## Storage

Menggunakan:

```
Spatie Media Library
```

---

# 9. Driver Relationship With Vehicle

Driver tidak memiliki vehicle.

Relationship:

```
Provider

   |

Vehicle

   |

Route Trip

   |

Driver
```

---

Vehicle assignment dan Driver assignment adalah dua entiti berbeza.

---

# 10. Driver Access

Current phase:

Driver tidak mempunyai full BAZRide panel.

Driver hanya merupakan rekod operasi Provider.

---

Future:

Driver App boleh diperkenalkan untuk:

- View assigned trips
- Navigation
- Student pickup list
- Attendance

Status:

```
FUTURE
```

---

# 11. Business Rules

---

## BR-DRIVER-001

Driver dimiliki oleh Provider.

Status:

```
LOCKED
```

---

## BR-DRIVER-002

Driver tidak boleh dikongsi antara Provider.

Status:

```
LOCKED
```

---

## BR-DRIVER-003

Historical assignment driver mesti dikekalkan.

Status:

```
LOCKED
```

---

# 12. Future Enhancement

Potential features:

- Driver mobile app
- Digital attendance
- Route navigation
- Driver performance
- Driver verification

Status:

```
FUTURE
```

---

**End of Document**