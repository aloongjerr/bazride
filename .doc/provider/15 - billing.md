# Provider Billing Management

**Document ID:** DOC-PROVIDER-015  
**Version:** 1.0  
**Status:** LOCKED BASELINE  

---

# 1. Overview

Billing Management ialah modul yang mengurus proses invoicing dan kutipan bayaran daripada Guardian kepada Provider melalui platform BAZRide.

Billing berkait rapat dengan:

- Subscription
- Accounting Period
- Invoice
- Payment
- Ledger

---

# 2. Financial Principle

## Locked Decision

BAZRide tidak memegang duit pelanggan.

Payment flow:

```
Guardian

    |

    ▼

Provider
```

---

BAZRide hanya:

- Mengurus invoice
- Mengurus payment request
- Merekod status bayaran
- Mengira platform fee
- Menyimpan accounting record

---

# 3. Monthly Billing Cycle

BAZRide menggunakan model kitaran 12 bulan.

---

## Accounting Month

Sistem menggunakan:

```
Month 1

Month 2

...

Month 12
```

---

Tahun digunakan sebagai dimensi masa.

Contoh:

```
2026 Month 1

2026 Month 2
```

---

# 4. Accounting Period Lifecycle

Setiap bulan mempunyai period sendiri.

Lifecycle:

```
Open

    |

Closed

    |

Archived
```

---

# 4.1 Open

Provider boleh membuat perubahan berkaitan billing.

---

# 4.2 Closed

Perubahan billing tidak lagi dibenarkan.

---

# 4.3 Archived

Period telah selesai dan hanya untuk rujukan sejarah.

---

# 5. Monthly Timeline

## Day 25 (example: 25 Mac)

Invoice generation process dijalankan (invoice for April).
Accounting period (untuk next month: May) dibuka.

---

## Day 24 (current month) (example: 24 April)

Billing edit window ditutup (Edit for May invoice items).

---

## Day 25 (current month) (example: 25 April)

Invoice generation process dijalankan (invoice for May).

---

# 6. Invoice Concept

Invoice mewakili tuntutan bayaran kepada Guardian.

Relationship:

```
Guardian

    |

    ▼

Invoice

    |

    ▼

Subscription
```

---

# 7. Invoice Generation

Invoice dijana berdasarkan:

- Active subscription
- Billing period
- Subscription pricing

---

Flow:

```
Accounting Period

        |

        ▼

Find Active Subscription

        |

        ▼

Generate Invoice

        |

        ▼

Send Payment Request
```

---

# 8. Invoice Lifecycle

Invoice mempunyai status:

```
Draft

    |

Issued

    |

Payment Pending

    |

Paid

    |

Overdue

    |

Cancelled
```

---

# 8.1 Draft

Invoice telah dijana tetapi belum dihantar.

---

# 8.2 Issued

Invoice tersedia untuk Guardian.

---

# 8.3 Payment Pending

Menunggu pembayaran.

---

# 8.4 Paid

Payment berjaya diterima.

---

# 8.5 Overdue

Melebihi tempoh bayaran.

---

# 8.6 Cancelled

Invoice tidak lagi sah.

---

# 9. Payment Flow

Flow:

```
Invoice Created

        |

        ▼

Guardian Pays

        |

        ▼

Provider update Payment Status
```

---

# 10. Razorpay Curlec Integration

## Locked Decision

Payment gateway:

```
Razorpay Curlec
```

---

Integration responsibilities:

BAZRide:

- Create payment request
- Store payment reference
- Receive callback
- Update payment status

---

Razorpay Curlec:

- Process payment
- Handle transaction execution

---

# 11. Platform Fee

BAZRide mengenakan platform fee terhadap transaksi.

---

Example:

Invoice:

```
RM200
```

Platform Fee:

```
4.5%

atau

minimum RM4
```

---

Fee calculation dikawal melalui:

```
Platform Settings
```

---

# 12. Payment Recording

Payment record menyimpan:

- Invoice reference
- Gateway reference
- Amount
- Status
- Payment date

---

# 13. Ledger Relationship

Payment yang berjaya akan menghasilkan accounting entries.

Example:

```
Payment Received

        |

        ▼

Ledger Entries
```

---

# 14. Double Entry Accounting

## Locked Decision

Semua transaksi kewangan menggunakan double-entry accounting.

---

Contoh:

Payment:

```
Debit:

Cash / Payment Clearing


Credit:

Provider Payable
```

---

# 15. Ledger Principle

Ledger adalah:

```
Append Only
```

---

Tidak dibenarkan:

- Edit entry lama
- Delete entry lama

---

Correction:

Menggunakan:

- Adjustment entry
- Reversal entry

---

# 16. Provider View

Provider boleh melihat:

- Invoice
- Payment status
- Revenue summary
- Transaction history

---

Provider tidak boleh:

- Modify ledger
- Change payment record
- Override gateway result

---

# 17. Business Rules

---

## BR-BILL-001

Platform tidak memegang dana.

Status:

```
LOCKED
```

---

## BR-BILL-002

Razorpay Curlec ialah payment gateway untuk platform fee kepada provider.

Status:

```
LOCKED
```

---

## BR-BILL-003

Invoice dijana berdasarkan subscription aktif.

Status:

```
LOCKED
```

---

## BR-BILL-004

Billing menggunakan 12-month cycle.

Status:

```
LOCKED
```

---

## BR-BILL-005

Ledger adalah append-only.

Status:

```
LOCKED
```

---

## BR-BILL-006

Money disimpan dalam sen.

Status:

```
LOCKED
```

---

# 18. Current Phase Scope

Included:

- Accounting period
- Invoice generation
- Payment request
- Razorpay Curlec integration
- Payment status
- Financial reporting

---

Not included:

- Refund automation
- Wallet
- Credit system
- Provider payout management

---

# 19. Future Enhancement

Potential features:

- Automated reminders
- Payment retry
- Refund workflow
- Financial analytics

Status:

```
FUTURE
```

---

# 20. Locked Decisions Summary

| Decision | Status |
|---|---|
| No fund holding | LOCKED |
| Razorpay Curlec | LOCKED |
| Platform fee revenue | LOCKED |
| 12-month billing cycle | LOCKED |
| Invoice based on subscription | LOCKED |
| Double entry ledger | LOCKED |
| Append-only ledger | LOCKED |

---

**End of Document**