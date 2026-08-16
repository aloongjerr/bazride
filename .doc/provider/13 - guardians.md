# Provider Guardian Management

**Document ID:** DOC-PROVIDER-013  
**Version:** 1.0  
**Status:** LOCKED BASELINE  

---

# 1. Overview

Guardian Management ialah modul untuk Provider melihat dan mengurus pelanggan yang menggunakan servis pengangkutan mereka.

Guardian ialah pemilik akaun yang membuat permintaan servis bagi pihak student.

---

# 2. Guardian Concept

Guardian ialah customer dalam BAZRide.

Relationship:

```
Guardian

    |

    ▼

Student

    |

    ▼

Subscription

    |

    ▼

Provider
```

---

# 3. Guardian Ownership Model

## Locked Decision

Guardian account dimiliki oleh platform, bukan Provider.

---

Maksudnya:

Provider tidak create guardian account.

Guardian mendaftar melalui platform.

---

Status:

```
LOCKED
```

---

# 4. Provider Access To Guardian

Provider hanya boleh melihat guardian yang mempunyai relationship melalui:

```
Active / Historical Subscription
```

---

Example:

Provider A:

```
Guardian Ali

Subscription:

Route A
```

Provider boleh lihat:

```
Guardian Ali
```

---

Provider tidak boleh lihat:

```
Guardian Abu

(no relationship)
```

---

# 5. Guardian Information

Provider boleh melihat:

## Basic Information

- Name
- Contact Number
- Email
- Address

---

## Student Information

- Student name
- School
- Subscription status

---

# 6. Guardian Actions

Provider boleh:

- View guardian profile
- View student information
- View subscription history
- Communicate regarding service

---

Provider tidak boleh:

- Change guardian password
- Delete guardian account
- Modify unrelated guardian data

---

# 7. Guardian Subscription Relationship

Guardian menjadi customer melalui subscription.

Flow:

```
Guardian

        |

Route Finder

        |

Subscription Request

        |

Provider Approval

        |

Active Subscription
```

---

# 8. Provider View Perspective

Provider melihat:

```
My Customers
```

bukan:

```
All Guardians
```

---

# 9. Guardian Data Isolation

Guardian data mesti diasingkan.

Rule:

```
Provider A

Cannot access

Provider B customer
```

---

# 10. Business Rules

---

## BR-GUARDIAN-001

Guardian account dikawal oleh platform.

Status:

```
LOCKED
```

---

## BR-GUARDIAN-002

Provider hanya melihat guardian yang mempunyai subscription relationship.

Status:

```
LOCKED
```

---

## BR-GUARDIAN-003

Provider tidak boleh create subscription secara manual tanpa proses yang sah.

Status:

```
LOCKED
```

---

## BR-GUARDIAN-004

Guardian relationship berlaku melalui student subscription.

Status:

```
LOCKED
```

---

# 11. Current Phase Scope

Included:

- View guardian list
- View guardian profile
- View student relationship
- View subscription history

---

Not included:

- Guardian messaging system
- CRM automation
- Marketing tools

---

# 12. Future Enhancement

Potential features:

- Provider CRM
- Customer communication
- Announcement system
- Customer segmentation

Status:

```
FUTURE
```

---

# 13. Locked Decisions Summary

| Decision | Status |
|---|---|
| Guardian belongs to platform | LOCKED |
| Provider does not create guardian | LOCKED |
| Provider sees only related guardians | LOCKED |
| Subscription creates provider relationship | LOCKED |

---

**End of Document**