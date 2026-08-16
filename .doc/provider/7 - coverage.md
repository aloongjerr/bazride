# Provider Coverage Management

**Document ID:** DOC-PROVIDER-007  
**Version:** 1.0  
**Status:** REQUIREMENT BASELINE  

---

# 1. Overview

Coverage Management ialah modul yang membolehkan Provider menentukan kawasan yang mereka sedia berkhidmat.

Coverage menjadi asas kepada proses discovery dalam BAZRide.

Guardian mencari servis berdasarkan lokasi, dan sistem akan memadankan permintaan tersebut dengan Provider yang mempunyai coverage berkaitan.

---

# 2. Coverage Concept

Coverage mewakili kawasan operasi Provider.

Contoh:

```
Provider:

ABC Transport

Coverage:

- Taman Maju
- Bandar Baru
- Postcode 32000
```

---

# 3. Coverage Data Model

Coverage berdasarkan lokasi.

Primary matching:

```
Postcode
```

Supporting information:

- State
- District
- Area Name
- Coordinates (optional)

---

# 4. Coverage Relationship

Relationship:

```
Provider

    |

    ▼

Coverage Area

    |

    ▼

Route
```

---

Coverage menentukan kawasan Provider boleh menerima permintaan.

Route pula menentukan perjalanan sebenar.

---

# 5. Coverage Creation Flow

Provider:

```
Create Coverage

        |

Select Location

        |

Save Coverage

        |

Available For Discovery
```

---

# 6. Guardian Discovery Flow

Guardian:

```
Enter Location / Postcode

        |

System Search Coverage

        |

Find Matching Provider

        |

Display Available Routes
```

---

# 7. No Coverage Flow

Jika tiada Provider dijumpai:

```
Guardian Search

        |

No Matching Coverage

        |

Create Coverage Request

        |

Provider Matching

        |

Provider Creates Route

        |

Guardian Can Subscribe
```

---

# 8. Coverage Request Relationship

Coverage Request bukan route.

Coverage Request bukan subscription.

Ia adalah permintaan pasaran daripada guardian.

Relationship:

```
Guardian

    |

Coverage Request

    |

Provider

    |

Route
```

---

# 9. Provider Coverage Matching

Provider boleh melihat request yang sepadan dengan coverage mereka.

Example:

Provider Coverage:

```
Postcode 32000
```

Guardian Request:

```
Postcode 32000
```

Result:

```
Provider can view request
```

---

# 10. Coverage Rules

---

## BR-COVERAGE-001

Coverage ditentukan berdasarkan lokasi.

Status:

```
LOCKED
```

---

## BR-COVERAGE-002

Postcode adalah matching utama.

Status:

```
LOCKED
```

---

## BR-COVERAGE-003

Coverage Request bukan subscription.

Status:

```
LOCKED
```

---

## BR-COVERAGE-004

Provider mesti mempunyai coverage sebelum boleh menerima matching request.

Status:

```
LOCKED
```

---

# 11. Coverage vs Route

Coverage:

```
Where Provider operates
```

Route:

```
How Provider operates
```

---

Example:

Coverage:

```
Taman Maju
```

Route:

```
Taman Maju

↓

SK Seri Maju
```

---

# 12. Current Phase Scope

Included:

- Create coverage
- Update coverage
- Delete coverage
- View matching requests

---

Not included:

- Automatic route optimisation
- AI demand prediction
- Dynamic pricing by area

---

# 13. Future Enhancement

Potential features:

- Heatmap demand
- Coverage recommendation
- Route suggestion
- Demand analytics

Status:

```
FUTURE
```

---

# 14. Locked Decisions Summary

| Decision | Status |
|---|---|
| Coverage based on postcode | LOCKED |
| Guardian discovery uses coverage | LOCKED |
| Coverage request before route creation | LOCKED |
| Coverage is different from route | LOCKED |

---

**End of Document**