# Provider Assistant Management

**Document ID:** DOC-PROVIDER-004  
**Version:** 1.0  
**Status:** REQUIREMENT BASELINE  

---

# 1. Overview

Assistant Management ialah modul untuk mengurus pembantu operasi yang membantu perjalanan pengangkutan sekolah.

Assistant boleh digunakan oleh Provider untuk mengurus:

- Bantuan naik/turun murid
- Pemantauan perjalanan
- Sokongan driver
- Pengurusan operasi harian

---

# 2. Assistant Entity

Assistant ialah business entity di bawah Provider.

Assistant bukan User utama sistem.

Relationship:

```
Provider

    |

    ▼

Assistant

    |

    ▼

Route Trip Assignment
```

---

# 3. Assistant Information

Setiap Assistant mempunyai maklumat:

## Personal Information

- Full Name
- Contact Number
- Email (optional)
- Photo

---

## Employment Information

- Join Date
- Status
- Notes

---

# 4. Assistant Status Lifecycle

Assistant mempunyai status:

```
Active

   |

Inactive

   |

Archived
```

---

# 4.1 Active

Assistant boleh digunakan untuk assignment.

---

# 4.2 Inactive

Assistant masih dalam rekod tetapi tidak boleh digunakan untuk assignment baharu.

---

# 4.3 Archived

Assistant tidak lagi digunakan.

Historical assignment dikekalkan.

---

# 5. Assistant Assignment

Assistant boleh ditugaskan kepada:

```
Route Trip
```

Contoh:

```
Morning Trip

Vehicle A

Driver Ahmad

Assistant Siti
```

---

# 6. Relationship With Driver

Driver dan Assistant adalah dua role berbeza.

Relationship:

```
Route Trip

    |

    +---- Driver

    |

    +---- Assistant
```

---

Driver bertanggungjawab terhadap pemanduan.

Assistant membantu operasi murid.

---

# 7. Assignment Rules

## RULE-ASSISTANT-001

Assistant hanya boleh digunakan oleh Provider yang sama.

Status:

```
LOCKED
```

---

## RULE-ASSISTANT-002

Assistant assignment adalah optional.

Tidak semua Route Trip memerlukan Assistant.

Status:

```
LOCKED
```

---

# 8. Assistant Documents

Provider boleh menyimpan dokumen berkaitan assistant.

Contoh:

- Identification document
- Supporting documents
- Photo

---

## Storage

Menggunakan:

```
Spatie Media Library
```

---

# 9. Current Phase Scope

Current phase:

Assistant digunakan sebagai rekod operasi.

Included:

- CRUD Assistant
- Status management
- Trip assignment

---

Not included:

- Payroll
- Attendance
- Performance tracking

---

# 10. Future Enhancement

Potential features:

- Assistant mobile access
- Attendance tracking
- Staff scheduling
- Payroll integration

Status:

```
FUTURE
```

---

# 11. Business Rules

---

## BR-ASSISTANT-001

Assistant dimiliki oleh Provider.

Status:

```
LOCKED
```

---

## BR-ASSISTANT-002

Assistant tidak boleh dikongsi antara Provider.

Status:

```
LOCKED
```

---

## BR-ASSISTANT-003

Assistant assignment tidak wajib.

Status:

```
LOCKED
```

---

**End of Document**