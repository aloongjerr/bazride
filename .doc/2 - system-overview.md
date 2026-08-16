# BAZRide System Overview

**Document ID:** DOC-PROD-002  
**Version:** 1.0  
**Status:** LOCKED BASELINE  

---

# 1. Overview

BAZRide ialah platform multi-role SaaS yang menghubungkan tiga pihak utama:

1. Platform Operator (BAZRide Admin)
2. Service Provider (Pengusaha Van / Bas Sekolah)
3. Guardian (Penjaga Murid)

Sistem direka berdasarkan konsep:

```
Provider owns operation

Guardian owns subscription relationship

Platform manages ecosystem
```

---

# 2. System Actors

## 2.1 Platform Administrator

Platform administrator bertanggungjawab mengurus keseluruhan ekosistem BAZRide.

Responsibilities:

- Manage providers
- Manage guardians
- Manage platform settings
- Monitor transactions
- Manage financial configuration
- Generate platform reports
- Manage CMS content

---

## 2.2 Provider

Provider ialah pengusaha perkhidmatan pengangkutan sekolah.

Provider memiliki:

- Company profile
- Vehicles
- Drivers
- Routes
- Trips
- Schedules
- Students
- Subscriptions

Provider bertanggungjawab terhadap operasi sebenar pengangkutan.

---

## 2.3 Guardian

Guardian ialah penjaga murid yang menggunakan perkhidmatan pengangkutan sekolah.

Guardian bertanggungjawab untuk:

- Register account
- Manage children
- Search transportation service
- Request coverage
- Subscribe service
- Pay invoice

---

# 3. High Level System Architecture

```
                         BAZRide Platform

                               |

        ------------------------------------------------

        |                      |                       |

    Admin Panel          Provider Panel          Guardian Portal


        |                      |                       |

        ------------------------------------------------

                               |

                        Core Business Engine

                               |

        ------------------------------------------------

        |              |              |               |

    Route       Subscription     Billing        Accounting


                               |

                         External Services


                               |

                      Razorpay Curlec

```

---

# 4. Application Panels

BAZRide menggunakan beberapa panel berdasarkan role.

---

# 4.1 Admin Panel

Purpose:

Mengurus platform.

Main modules:

- Dashboard
- Provider Management
- Guardian Management
- Financial Management
- Reports
- CMS
- Settings

---

# 4.2 Provider Panel

Purpose:

Mengurus operasi pengangkutan.

Main modules:

- Dashboard
- Company
- Vehicles
- Drivers
- Schools
- Coverage
- Routes
- Trips
- Schedule
- Students
- Guardians
- Subscription
- Billing
- Reports
- Settings

---

# 4.3 Guardian Portal

Purpose:

Mengurus penggunaan perkhidmatan.

Main modules:

- Dashboard
- Profile
- Children
- Route Finder
- Coverage Request
- Subscription
- Invoice
- Payment
- Settings

---

# 5. Core Domain Modules

BAZRide dibahagikan kepada beberapa domain utama.

---

# 5.1 Identity Domain

Mengurus pengguna sistem.

Entities:

- User
- Role
- Permission
- Profile

---

# 5.2 Provider Domain

Mengurus pengusaha.

Entities:

- Provider
- Provider Staff
- Driver
- Assistant
- Vehicle
- School

---

# 5.3 Route Domain

Mengurus operasi perjalanan.

Entities:

- Route
- Route Trip
- Route Schedule Segment
- Route Schedule Stop
- Coverage Area

---

# 5.4 Subscription Domain

Mengurus hubungan antara guardian dan provider.

Entities:

- Student
- Student Route Subscription
- Subscription Snapshot

---

# 5.5 Billing Domain

Mengurus caj dan invoice.

Entities:

- Accounting Period
- Invoice
- Invoice Item
- Payment

---

# 5.6 Accounting Domain

Mengurus rekod kewangan.

Entities:

- Account
- Journal
- Ledger Entry

---

# 6. Core Business Flow

## 6.1 Provider Onboarding Flow

```
Provider Registration

        |

Company Setup

        |

Vehicle Setup

        |

Coverage Setup

        |

Route Creation

        |

Ready To Accept Subscription

```

---

# 6.2 Guardian Acquisition Flow

```
Guardian Registration

        |

Add Student

        |

Search Route

        |

Select Provider

        |

Request Subscription

        |

Provider Approval

        |

Subscription Active

```

---

# 6.3 No Coverage Flow

Apabila guardian tidak menemui provider:

```
Guardian Search

        |

No Provider Found

        |

Create Coverage Request

        |

Provider Matching

        |

Provider Creates Route

        |

Route Available

```

---

# 7. Route Lifecycle

Route lifecycle:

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

# 8. Subscription Lifecycle

Subscription lifecycle:

```
Requested

    |

Pending Approval

    |

Active

    |

Paused

    |

Cancelled

    |

Expired

```

---

# 9. Financial Lifecycle

```
Subscription Active

        |

Monthly Billing Cycle

        |

Invoice Generated

        |

Payment Requested

        |

Payment Completed

        |

Ledger Recorded

```

---

# 10. Monthly Operating Cycle

BAZRide menggunakan fixed 12-month cycle.

Month:

```
1 - 12
```

Year digunakan sebagai time dimension.

---

## Monthly Process

### Day 1

Accounting period opened.

---

### Day 24

Editing period closed.

---

### Day 25

Invoice generation process executed.

---

# 11. Integration Architecture

## Payment Gateway

Current:

```
Razorpay Curlec
```

Purpose:

- Process payment
- Receive payment status
- Provide transaction reference

---

# 12. Data Consistency Principles

BAZRide menggunakan prinsip:

## Immutable Historical Data

Historical records tidak boleh berubah secara destructive.

Contoh:

Subscription lama mesti kekal walaupun:

- Route berubah
- Harga berubah
- Vehicle berubah

---

## Event Driven Processing

Perubahan penting akan menggunakan event.

Contoh:

```
RouteScheduleSegmentCreated

        |

Create Subscription Snapshot
```

---

# 13. Security Principles

System menggunakan:

- Role Based Access Control
- Permission Management
- Tenant Scoped Access
- Audit Logging

---

# 14. Scalability Principles

Architecture direka untuk:

- Banyak provider
- Banyak guardian
- Banyak route
- Banyak transaksi
- Historical financial data

---

# 15. Locked Decisions

## System Architecture

Status:

```
LOCKED
```

Decisions:

- Multi-role application
- Provider owns operation
- Guardian owns subscription relationship
- Platform manages ecosystem
- Razorpay Curlec as payment gateway
- Double entry accounting
- Immutable subscription history
- Route based discovery model

---

**End of Document**