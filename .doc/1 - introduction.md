# BAZRide Introduction

**Document ID:** DOC-PROD-001  
**Version:** 1.0  
**Status:** LOCKED BASELINE  

---

# 1. Introduction

## 1.1 Overview

BAZRide ialah platform SaaS untuk mengurus operasi perkhidmatan pengangkutan sekolah seperti van sekolah dan bas sekolah.

Platform ini direka untuk membantu pengusaha pengangkutan sekolah (**Provider**) mengurus keseluruhan operasi perkhidmatan mereka, manakala penjaga murid (**Guardian**) boleh mencari, memilih dan melanggan perkhidmatan pengangkutan yang sesuai untuk anak mereka.

BAZRide menggabungkan:

- Provider Management
- Route Management
- Student Management
- Subscription Management
- Billing
- Payment Processing
- Accounting
- Reporting

dalam satu platform berpusat.

---

# 2. Product Vision

## 2.1 Vision Statement

Mewujudkan ekosistem digital yang menghubungkan pengusaha pengangkutan sekolah dan penjaga murid melalui sistem pengurusan perjalanan, langganan dan pembayaran yang lebih tersusun, telus dan scalable.

---

# 3. Problem Statement

## 3.1 Current Problems

Operasi pengangkutan sekolah biasanya menghadapi masalah seperti:

- Pengurusan pelanggan secara manual
- Rekod pelajar tidak tersusun
- Sukar mengurus perubahan route
- Sukar mengetahui kapasiti sebenar kenderaan
- Kutipan bayaran secara manual
- Tiada rekod kewangan yang jelas
- Sukar mengurus subscription bulanan
- Tiada sejarah perubahan route dan harga

BAZRide menyelesaikan masalah ini dengan menyediakan satu sistem operasi lengkap untuk provider.

---

# 4. Product Goals

## 4.1 Primary Goals

BAZRide bertujuan untuk:

### Provider

Membantu provider:

- Mengurus syarikat pengangkutan
- Mengurus kenderaan
- Mengurus driver
- Membina route
- Mengurus kapasiti perjalanan
- Mengurus student subscription
- Menjana invoice
- Merekod pembayaran
- Melihat laporan operasi

---

### Guardian

Membantu guardian:

- Mencari provider berdasarkan lokasi
- Meminta coverage baharu jika tiada provider
- Memilih route sesuai
- Mengurus anak
- Melihat subscription
- Membayar invoice

---

### Platform

Membantu BAZRide:

- Mengurus keseluruhan ekosistem
- Menjana platform revenue melalui fee
- Menyediakan reporting
- Memastikan rekod transaksi lengkap

---

# 5. Product Scope

## 5.1 Included Features

BAZRide Phase 1 merangkumi:

## Provider Operations

- Provider profile
- Vehicle management
- Driver management
- School management
- Coverage management
- Route management
- Trip management
- Schedule management
- Student management
- Subscription management

---

## Guardian Operations

- Guardian profile
- Student management
- Route Finder
- Coverage Request
- Subscription management
- Invoice viewing
- Payment

---

## Financial Operations

- Accounting Period
- Invoice Generation
- Payment Tracking
- Ledger
- Platform Fee Calculation
- Financial Reports

---

# 6. Out of Scope / Deferred Features

Feature berikut tidak termasuk dalam current phase:

## Provider Reputation System

Status:

```
DEFERRED
```

Includes:

- Verified Provider Badge
- Trusted Provider Badge
- Provider Rating
- Review System

---

# 7. Business Model

## 7.1 Revenue Model

BAZRide menjana pendapatan melalui:

```
Platform Fee
```

Platform Fee dikenakan berdasarkan transaksi pembayaran.

Contoh:

```
Transaction Amount
        |
        ▼
Platform Fee Calculation
        |
        ▼
Provider Settlement
```

---

# 8. Money Handling Principle

## 8.1 Platform Does Not Hold Funds

BAZRide tidak bertindak sebagai wallet atau payment holder.

Payment flow:

```
Guardian

    |
    ▼

Razorpay Curlec

    |
    ▼

Provider
```

BAZRide hanya:

- Menghasilkan invoice
- Memulakan payment request
- Menerima payment status
- Merekod transaksi
- Mengira platform fee
- Menjana laporan

---

# 9. Payment Gateway

## Current Payment Gateway

Status:

```
LOCKED
```

Gateway:

```
Razorpay Curlec
```

---

## Payment Responsibilities

### Razorpay Curlec

Mengurus:

- Payment processing
- Transaction processing
- Payment security
- Settlement

---

### BAZRide

Mengurus:

- Invoice lifecycle
- Payment record
- Transaction reference
- Platform fee
- Reporting

---

# 10. Core Architecture Principles

## 10.1 Subscription First Through Discovery

Semua subscription bermula daripada:

```
Route Finder
```

Guardian tidak create subscription secara terus.

Flow:

```
Search Route

↓

Select Route

↓

Select Student

↓

Request Subscription

↓

Provider Approval

↓

Subscription Created
```

---

# 10.2 Coverage Driven Model

Jika guardian tidak menemui provider:

```
Guardian

↓

Coverage Request

↓

Provider Discovery

↓

Provider Creates Route

↓

Subscription Available
```

Coverage Request bukan subscription.

---

# 10.3 Historical Data Preservation

BAZRide menggunakan konsep immutable history untuk memastikan:

- Harga lama kekal
- Route lama kekal
- Subscription lama kekal
- Rekod kewangan tepat

---

# 11. Technology Foundation

## Backend

- Laravel 12
- PHP 8.2+

---

## Admin Framework

- Filament 4

---

## Database

- MySQL

---

## Libraries

- Spatie Media Library
- Spatie Settings
- Filament Shield

---

# 12. Document Status

Dokumen ini adalah asas kepada semua dokumentasi BAZRide.

Sebarang perubahan architecture atau business rule perlu:

1. Dikemaskini dalam dokumentasi.
2. Ditandakan sebagai decision change.
3. Tidak bercanggah dengan locked decisions sedia ada.

---

**End of Document**