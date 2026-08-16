# Provider Settings

**Document ID:** DOC-PROVIDER-017  
**Version:** 1.0  
**Status:** REQUIREMENT BASELINE  

---

# 1. Overview

Provider Settings ialah modul untuk mengurus konfigurasi yang khusus kepada operasi sesuatu Provider.

Tetapan ini hanya memberi kesan kepada Provider tersebut dan tidak mempengaruhi Provider lain atau keseluruhan platform.

---

# 2. Scope

Provider Settings digunakan untuk mengawal:

- Operational preferences
- Notification preferences
- Business profile preferences
- Default system behaviour

---

Provider Settings **bukan** tempat untuk:

- Platform configuration
- Payment gateway configuration
- Platform fee configuration
- Global system configuration

---

# 3. Settings Hierarchy

BAZRide mempunyai dua tahap konfigurasi:

```
Platform Settings

        |

        ▼

Provider Settings
```

---

## Platform Settings

Diurus oleh:

```
Super Admin
```

Contoh:

- Razorpay Curlec configuration
- Platform fee
- Invoice settings
- Accounting configuration
- Global notification

---

## Provider Settings

Diurus oleh:

```
Provider Owner
```

Contoh:

- Company logo
- Contact information
- Notification preferences
- Business preferences

---

# 4. Company Settings

Provider boleh mengurus:

- Company Display Name
- Logo
- Contact Number
- Support Email
- Business Address

---

# 5. Operational Settings

Contoh tetapan operasi:

- Default route status
- Default trip status
- Default subscription approval behaviour *(manual approval untuk current phase)*
- Default notification recipients

---

> **Locked Decision**
>
> Semua subscription memerlukan tindakan Provider (review & approve). Tiada auto-approval dalam fasa semasa.

Status:

```
LOCKED
```

---

# 6. Notification Settings

Provider boleh memilih notifikasi yang ingin diterima.

Contoh:

- New subscription request
- Subscription cancellation
- Payment received
- Invoice generated
- Coverage request received

---

Delivery channel (current phase):

- In-app notification
- Email (optional)

---

Future:

- WhatsApp
- SMS
- Push Notification

---

# 7. Business Hours

Provider boleh menyimpan:

- Operating Days
- Operating Hours

Maklumat ini digunakan sebagai rujukan pelanggan.

---

# 8. Branding

Provider boleh mengurus identiti syarikat.

Contoh:

- Logo
- Banner
- Company description

Maklumat ini boleh dipaparkan dalam Route Finder dan halaman Provider.

---

# 9. Security Settings

Provider Owner boleh:

- Menukar kata laluan sendiri
- Mengurus staff access
- Mengaktifkan atau menyahaktifkan staff

Provider tidak boleh:

- Mengubah platform security policy
- Mengurus akaun Provider lain

---

# 10. Relationship With Platform Settings

Provider Settings mewarisi konfigurasi global apabila berkaitan.

Contoh:

```
Platform Currency

        |

        ▼

Provider Display
```

Tetapi Provider tidak boleh menukar:

- Currency
- Accounting rules
- Payment gateway
- Platform fee

---

# 11. Data Isolation

Semua tetapan adalah:

```
Provider Scoped
```

Provider A:

```
Cannot View

Provider B Settings
```

---

# 12. Storage Principle

Semua Provider Settings disimpan secara berasingan daripada Platform Settings.

Contoh konsep:

```
Platform Settings

↓

Global Configuration


Provider Settings

↓

Provider Specific Configuration
```

---

# 13. Business Rules

---

## BR-SETTING-001

Provider hanya boleh mengurus tetapan Provider sendiri.

Status:

```
LOCKED
```

---

## BR-SETTING-002

Payment gateway dikawal oleh Platform.

Status:

```
LOCKED
```

---

## BR-SETTING-003

Platform fee dikawal oleh Platform.

Status:

```
LOCKED
```

---

## BR-SETTING-004

Subscription memerlukan approval Provider.

Status:

```
LOCKED
```

---

## BR-SETTING-005

Provider Settings tidak boleh mengubah accounting behaviour.

Status:

```
LOCKED
```

---

# 14. Current Phase Scope

Included:

- Company preferences
- Notification preferences
- Branding
- Business hours
- Staff access preferences

---

Not included:

- Multi-branch configuration
- White-label branding
- Custom invoice template
- Custom payment gateway

---

# 15. Future Enhancement

Potential features:

- White-label provider portal
- Multi-branch settings
- Advanced notification rules
- API integration settings
- Provider-specific invoice branding

Status:

```
FUTURE
```

---

# 16. Locked Decisions Summary

| Decision | Status |
|---|---|
| Provider settings are provider-scoped | LOCKED |
| Platform controls Razorpay Curlec | LOCKED |
| Platform controls platform fee | LOCKED |
| Manual subscription approval | LOCKED |
| Accounting rules are global | LOCKED |

---

**End of Document**