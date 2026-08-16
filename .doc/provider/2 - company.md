# Provider Company Management

**Document ID:** DOC-PROVIDER-002  
**Version:** 1.0  
**Status:** REQUIREMENT BASELINE  

---

# 1. Overview

Provider Company Management ialah modul yang mengurus maklumat asas syarikat pengangkutan sekolah yang menggunakan platform BAZRide.

Setiap Provider mesti mempunyai rekod syarikat sebelum boleh mengurus operasi seperti:

- Vehicle
- Route
- Subscription
- Billing

---

# 2. Provider Entity

Provider mewakili organisasi / pengusaha yang menyediakan servis pengangkutan sekolah.

Relationship:

```
User

 |

Provider

 |

Operations
```

---

# 3. Provider Profile Information

Provider profile mengandungi maklumat:

## Company Information

- Company Name
- Registration Number
- Business Type
- Description
- Contact Number
- Email
- Address

---

## Location Information

- Address
- State
- District
- Postcode
- Coordinates (optional)

Location digunakan untuk:

- Provider discovery
- Coverage matching
- Future location features

---

# 4. Provider Ownership

## Rule

Setiap Provider mesti mempunyai Owner.

Relationship:

```
Provider Owner

        |

        ▼

Provider
```

---

Provider Owner bertanggungjawab terhadap:

- Company setup
- Staff management
- Financial access
- Operational decisions

---

# 5. Provider Status Lifecycle

Provider mempunyai status:

```
Pending

   |

Active

   |

Suspended

   |

Archived
```

---

# 5.1 Pending

Status awal selepas pendaftaran.

Provider belum boleh menerima operasi penuh.

---

# 5.2 Active

Provider boleh:

- Create route
- Manage vehicle
- Accept subscription
- Generate invoice

---

# 5.3 Suspended

Provider tidak boleh menjalankan operasi baharu.

Data sejarah masih disimpan.

---

# 5.4 Archived

Provider tidak lagi aktif dalam sistem.

Historical data dikekalkan.

---

# 6. Provider Documents

Provider boleh menyimpan dokumen berkaitan.

Contoh:

- Business registration
- License documents
- Supporting documents

---

## Storage

Menggunakan:

```
Spatie Media Library
```

---

# 7. Provider Gallery

Provider boleh mengurus media syarikat.

Contoh:

- Company image
- Vehicle photos
- Service photos

---

## Media Rules

Media tidak disimpan secara manual dalam database.

Menggunakan:

```
Spatie Media Library
```

---

# 8. Provider Settings

Provider mempunyai setting sendiri.

Setting ini tidak bercampur dengan:

- Admin settings
- Guardian settings

---

Contoh:

## Company Settings

- Display name
- Logo
- Contact preference

---

## Operational Settings

- Default notification preference
- Business availability

---

# 9. Provider Creation Flow

```
User Registration

        |

Create Provider Profile

        |

Setup Company Information

        |

Upload Documents

        |

Setup Operation

        |

Provider Active

```

---

# 10. Business Rules

---

## BR-PROVIDER-001

Provider mesti mempunyai company profile sebelum menjalankan operasi.

Status:

```
LOCKED
```

---

## BR-PROVIDER-002

Satu Provider boleh mempunyai ramai staff.

Status:

```
LOCKED
```

---

## BR-PROVIDER-003

Provider hanya boleh mengakses data sendiri.

Status:

```
LOCKED
```

---

## BR-PROVIDER-004

Provider Owner mempunyai kawalan tertinggi dalam provider scope.

Status:

```
LOCKED
```

---

# 11. Future Enhancement

Potential future:

- Multiple branches
- Franchise support
- Provider team hierarchy
- Advanced KYC verification

Status:

```
FUTURE
```

---

**End of Document**