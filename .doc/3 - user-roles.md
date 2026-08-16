# BAZRide User Roles

**Document ID:** DOC-PROD-003  
**Version:** 1.0  
**Status:** LOCKED BASELINE  

---

# 1. Overview

BAZRide menggunakan model **Role-Based Access Control (RBAC)** untuk mengawal akses pengguna berdasarkan tanggungjawab mereka dalam platform.

Terdapat tiga kategori pengguna utama:

1. Platform User
2. Provider User
3. Guardian User

---

# 2. User Architecture

BAZRide menggunakan konsep:

```
User
 |
 +-- Role
 |
 +-- Profile / Business Entity
```

---

## User Table Principle

Semua pengguna menggunakan satu sistem identity yang sama.

Contoh:

```
users

id
name
email
password
status
```

Role menentukan fungsi pengguna dalam sistem.

---

# 3. Platform Roles

## 3.1 Super Admin

Super Admin ialah tahap akses tertinggi dalam BAZRide.

Purpose:

Mengawal keseluruhan platform.

---

## Responsibilities

Super Admin boleh:

- Mengurus semua provider
- Mengurus semua guardian
- Mengurus platform settings
- Mengurus payment configuration
- Melihat semua transaksi
- Mengurus CMS
- Mengurus system configuration
- Mengakses semua laporan

---

## Access Scope

```
GLOBAL
```

Super Admin tidak terikat kepada provider atau guardian tertentu.

---

# 3.2 Admin

Admin ialah pengguna operasi dalaman BAZRide.

Purpose:

Membantu operasi harian platform.

---

## Responsibilities

Admin boleh:

- Review provider
- Support guardian
- Monitor transaksi
- Manage content
- View reports

---

## Access Scope

```
GLOBAL LIMITED
```

Akses bergantung kepada permission yang diberikan.

---

# 4. Provider Roles

Provider role digunakan untuk pengguna yang mengurus operasi pengangkutan.

---

# 4.1 Provider Owner

Provider Owner ialah pemilik akaun provider.

Relationship:

```
User

 |

Provider
```

---

## Responsibilities

Provider Owner boleh:

- Manage company profile
- Manage staff
- Manage vehicles
- Manage drivers
- Manage routes
- Manage subscriptions
- Manage billing
- View reports
- Manage provider settings

---

## Access Scope

```
OWN PROVIDER ONLY
```

Provider tidak boleh melihat data provider lain.

---

# 4.2 Provider Staff

Provider Staff ialah pengguna yang diberikan akses oleh Provider Owner.

Contoh:

- Admin pejabat
- Dispatcher
- Operator

---

## Responsibilities

Bergantung kepada permission.

Contoh:

Route Manager:

- Manage routes
- Manage schedule

Finance Staff:

- Manage invoice
- View payment

---

## Access Scope

```
ASSIGNED PROVIDER ONLY
```

---

# 4.3 Driver

Driver ialah individu yang menjalankan operasi perjalanan.

---

## Responsibilities

Driver mempunyai akses terhad.

Contoh:

- View assigned trips
- View schedule
- View pickup information

---

## Access Scope

```
ASSIGNED OPERATION ONLY
```

---

# 5. Guardian Role

Guardian ialah pengguna yang menggunakan servis pengangkutan.

---

## Responsibilities

Guardian boleh:

- Manage profile
- Manage children
- Search routes
- Submit coverage request
- Request subscription
- View subscription
- View invoice
- Make payment
- View receipt

---

## Access Scope

```
OWN DATA ONLY
```

---

# 6. Student Relationship

Student bukan user.

Student ialah business entity.

Relationship:

```
Guardian

  |

Student

  |

Subscription

  |

Provider
```

---

# 7. Permission Boundary

## Platform

Boleh akses:

```
Everything
```

---

## Provider

Boleh akses:

```
Own Provider Data
```

Tidak boleh:

- View competitor provider
- Modify platform settings
- Access other provider data

---

## Guardian

Boleh akses:

```
Own Family Data
```

Tidak boleh:

- View other students
- Modify provider data
- View provider financial information

---

# 8. Role Assignment Rules

## Provider

Role assignment:

```
Provider Owner
        |
        |
Provider Staff
```

Provider Owner boleh assign staff.

---

## Guardian

Guardian tidak mempunyai child role management.

---

# 9. Authentication Rules

Semua pengguna menggunakan:

- Email authentication
- Password authentication
- Account status control

---

# 10. Authorization Rules

Authorization mesti dilakukan melalui:

- Role
- Permission
- Policy
- Scope validation

---

# 11. Data Isolation Rules

## Provider Isolation

Provider A:

```
Cannot access Provider B
```

---

## Guardian Isolation

Guardian A:

```
Cannot access Guardian B
```

---

# 12. Future Consideration

Kemungkinan future:

- Provider branch management
- Multiple provider users
- Advanced permission groups
- Team management

---

# 13. Locked Decisions

Status:

```
LOCKED
```

Decisions:

- Menggunakan satu users table
- Role based access
- Provider scoped access
- Guardian own-data access
- Student bukan user
- Provider tidak boleh akses provider lain
- Guardian tidak boleh create subscription secara manual

---

**End of Document**