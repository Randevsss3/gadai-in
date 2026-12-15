# PRD: Gadai-In — Sistem Operasional Gadai Outlet (Versi Sederhana)

> **Versi:** 0.2 (Revisi Outlet Sederhana) | **Terakhir diperbarui:** 13 Desember 2026
> **Arsip versi lengkap (dengan Portal Nasabah):** tersimpan di branch GitHub `archive/full-portal`.
> **Acuan desain:** `design.md` (token warna, font, dan aturan anti-pattern tetap berlaku).

---

## 1. Ringkasan Proyek

- **Nama produk:** Gadai-In
- **Jenis:** Web App Company Profile (Publik) + Sistem Operasional & Monitoring Gadai (Panel Admin)
- **Alasan penyederhanaan:** Mempermudah pengembangan backend/database untuk tim dengan tetap memenuhi alur nyata pegadaian outlet.
- **Konsep utama:**
  - **Publik / Nasabah** hanya mengakses halaman **Company Profile + Contact Us** (`/`). Tidak ada registrasi, login, simulasi mandiri, atau portal nasabah.
  - **Pengajuan gadai tetap dilakukan langsung di outlet** (nasabah membawa KTP & barang, mengisi formulir fisik).
  - **Web Laravel berperan sebagai sistem operasional Admin** untuk menginput data nasabah, menaksir barang, mencetak Surat Gadai, mencatat penyimpanan brankas, memantau jatuh tempo, mencatat pembayaran, menandai siap lelang/blacklist, dan mencetak laporan PDF.

---

## 2. Alur Operasional (Sesuai Diagram Tim)

```mermaid
flowchart TD
    A([Start]) --> B[Terima berkas dari nasabah di outlet]
    B --> C[Admin input data nasabah ke sistem]
    C --> D[Taksir barang]
    D --> E{Taksiran disetujui?}
    E -- Tidak --> Z([Selesai])
    E -- Ya --> F[Buat Surat Gadai PDF]
    F --> G[Cairkan dana]
    G --> H[Simpan barang di brankas]
    H --> I{Pantau jatuh tempo}
    I -- Lunas --> J[Kembalikan barang] --> Z
    I -- Tidak lunas --> K[Siap Lelang / Blacklist nasabah] --> Z
```

---

## 3. Target Pengguna

| Peran | Akses | Kebutuhan Utama |
|---|---|---|
| **Pengunjung / Nasabah** | Halaman publik (`/`) | Melihat informasi layanan, kategori barang, alur gadai di outlet, biaya, FAQ, dan menghubungi admin via Contact Us / WhatsApp. |
| **Admin** | Panel Admin (`/admin/*`) | Login, kelola data pelanggan, input & taksir transaksi, cetak Surat Gadai, catat pembayaran angsuran/pelunasan, pantau jatuh tempo, tandai siap lelang/blacklist, dan cetak laporan PDF. |

---

## 4. Tech Stack & Konvensi

| Bagian | Pilihan | Catatan |
|---|---|---|
| Frontend | Laravel Blade + Alpine.js | Semua view & komponen sudah siap |
| Styling | Tailwind CSS v3 (Vite) | Token warna & font di `tailwind.config.js` |
| Backend | Laravel 13 (PHP 8.3+) | Pola MVC sederhana (Controller + Model + Form Request) |
| Database | SQLite / MySQL / PostgreSQL | Cukup 5 tabel utama (+1 tabel opsional pesan kontak) |
| Autentikasi | Laravel Session Auth | Khusus Admin di `/admin/login` |
| Grafik | Chart.js | Grafik tren transaksi di Dashboard Admin |
| PDF | `barryvdh/laravel-dompdf` | Surat Gadai, Bukti Pembayaran, Laporan |

- Nominal uang disimpan sebagai **`BIGINT`** (Rupiah tanpa desimal).
- Parameter default sistem (bunga flat `1,2% / bulan`, biaya admin `Rp 50.000`, denda `0,1% / hari`, harga emas per gram `Rp 1.200.000`) cukup disimpan sebagai konstanta di `config/gadai.php` agar tidak perlu tabel & halaman Pengaturan.

---

## 5. Daftar Fitur & Halaman

### 5.1 Publik (1 Halaman)
- **Landing Page Company Profile + Contact Us (`/`)** — `resources/views/public/home.blade.php`
  - Hero, keunggulan outlet, 4 langkah alur gadai, kategori barang (Emas Perhiasan, Logam Mulia, Elektronik, Kendaraan), contoh perhitungan bunga, FAQ, dan bagian **Contact Us** (WhatsApp, alamat outlet, form pesan ke admin).

### 5.2 Panel Admin (Login + 5 Menu Inti)
1. **Login Admin (`/admin/login`)** — `admin/auth/login.blade.php`
   - Login session khusus admin (`users` table).
2. **Dashboard (`/admin/dashboard`)** — `admin/dashboard.blade.php`
   - 3 kartu ringkasan: Total Pelanggan, Total Transaksi, Total Pendapatan.
   - Grafik tren transaksi 6 bulan terakhir (Chart.js).
   - Tabel **Perlu Perhatian Admin** (transaksi `pending` & `overdue`).
3. **Pelanggan (`/admin/pelanggan`)** — `admin/customers/index.blade.php`
   - Cari pelanggan (nama, NIK, no. HP), tambah pelanggan baru, edit data, tandai **Blacklist** (`is_blacklisted`), dan soft delete (ditolak jika masih punya transaksi aktif/jatuh tempo).
4. **Transaksi (`/admin/transaksi` & `/admin/transaksi/{code}`)** — `admin/transactions/index.blade.php`, `show.blade.php`
   - Input transaksi gadai baru dari berkas nasabah (pilih nasabah non-blacklist, kategori, detail barang, berat/karat atau harga pasar, tenor, nominal pinjaman).
   - Filter berdasarkan status: `pending`, `active`, `overdue`, `auction` (Siap Lelang), `completed` (Lunas), `rejected` (Ditolak).
   - Halaman detail:
     - **Taksiran Final:** Setujui (isi nilai taksiran final, nominal disetujui, **kode brankas** → status jadi `active`, isi `disbursed_at` & `due_date`) atau Tolak (isi alasan → status jadi `rejected`).
     - **Cetak Surat Gadai PDF** (`pdf/pawn-letter.blade.php`).
     - **Tindak Lanjut Jatuh Tempo:** Jika `overdue` dan tidak dilunasi, admin bisa klik **Tandai Siap Lelang** (`status = auction`, opsional tandai nasabah blacklist).
5. **Pembayaran (`/admin/pembayaran`)** — `admin/payments/index.blade.php`
   - Catat pembayaran angsuran/pelunasan (tunai/transfer) untuk transaksi `active` atau `overdue`.
   - Jika total dibayar >= `total_due + denda`, status transaksi otomatis berubah menjadi `completed` (Lunas — barang dikembalikan).
   - Cetak **Bukti Pembayaran PDF** (`pdf/receipt.blade.php`).
6. **Laporan (`/admin/laporan`)** — `admin/reports/index.blade.php`
   - Filter berdasarkan rentang tanggal dan status, tampilkan total kumulatif, dan ekspor **Laporan PDF** (`pdf/report.blade.php`).

---

## 6. Skema Database (Sederhana — 5 Tabel Utama)

### 6.1 `users` (Khusus Admin)
- `id`, `name`, `email` (unique), `password`, `remember_token`, `timestamps`

### 6.2 `customers` (Data Nasabah — Tanpa Login)
- `id`
- `name` (string)
- `nik` (string 16, unique)
- `phone` (string 15)
- `email` (string, nullable)
- `address` (text)
- `is_active` (boolean, default `true`)
- `is_blacklisted` (boolean, default `false`)
- `timestamps`, `softDeletes`

### 6.3 `item_categories` (Seeder Statis 4 Kategori)
- `id`
- `name` (string: Emas Perhiasan, Logam Mulia, Elektronik, Kendaraan)
- `type` (enum/string: `gold` | `general`)
- `ltv_percent` (integer: 90, 92, 70, 75)
- `timestamps`

### 6.4 `transactions`
- `id`
- `code` (string, unique — format `GDI-YYYYMMDD-XXXX`)
- `customer_id` (foreignId -> `customers`)
- `item_category_id` (foreignId -> `item_categories`)
- `item_name` (string)
- `item_description` (text)
- `weight_gram` (decimal 8,2, nullable — untuk emas)
- `karat` (integer, nullable — 16/18/22/24)
- `market_value` (bigInteger, nullable — untuk non-emas)
- `appraisal_value` (bigInteger — nilai taksiran)
- `loan_amount` (bigInteger — pokok pinjaman)
- `tenor_months` (integer — 1..6)
- `interest_rate` (decimal 5,2, default `1.20`)
- `interest_amount` (bigInteger — `round(loan_amount * interest_rate / 100 * tenor_months)`)
- `admin_fee` (bigInteger, default `50000`)
- `late_fee_daily` (decimal 5,3, default `0.100`)
- `total_due` (bigInteger — `loan_amount + interest_amount`)
- `vault_code` (string 30, nullable — kode brankas, mis. `BRK-A01`)
- `disbursed_at` (date, nullable)
- `due_date` (date, nullable — `disbursed_at + tenor_months`)
- `status` (string: `pending`, `active`, `overdue`, `auction`, `completed`, `rejected`)
- `officer_note` (text, nullable)
- `rejection_reason` (text, nullable)
- `verified_by` (foreignId -> `users`, nullable)
- `verified_at` (timestamp, nullable)
- `timestamps`

### 6.5 `payments`
- `id`
- `code` (string, unique — format `PAY-YYYYMMDD-XXXX`)
- `transaction_id` (foreignId -> `transactions`)
- `paid_at` (date)
- `amount` (bigInteger)
- `late_fee` (bigInteger, default `0`)
- `method` (string: `cash` | `transfer`)
- `note` (text, nullable)
- `recorded_by` (foreignId -> `users`, nullable)
- `timestamps`

*(Opsional)* `contact_messages`: `id`, `name`, `phone`, `category`, `message`, `timestamps` jika pesan dari form Contact Us ingin disimpan di database.

---

## 7. Rencana Pengerjaan Backend (Ramah Pemula)

Urutan kerja yang disarankan untuk tim backend:
1. **Milestone 1 — Database & Seeder:** Buat 5 migrasi + 5 Model + `DatabaseSeeder` (1 akun admin, 4 kategori barang, 5 pelanggan dummy, beberapa transaksi & pembayaran dummy).
2. **Milestone 2 — Auth Admin:** Sambungkan `/admin/login` & logout dengan Laravel Session Auth + middleware `auth` pada seluruh grup `/admin/*`.
3. **Milestone 3 — CRUD Pelanggan:** `CustomerController` (index, store, update + blacklist, destroy).
4. **Milestone 4 — Transaksi & Taksiran:** `TransactionController` (index, store, show, approve + kode brankas, reject, markAuction).
5. **Milestone 5 — Pembayaran & Pelunasan:** `PaymentController` (index, store, hitung sisa & auto-lunas).
6. **Milestone 6 — Dashboard, Laporan & PDF:** `DashboardController`, `ReportController`, dan install `barryvdh/laravel-dompdf` untuk cetak Surat Gadai, Kwitansi, dan Laporan.

---

## 8. Catatan Status

- **Terakhir diperbarui:** 13 Desember 2026
- **Branch arsip versi lengkap:** `archive/full-portal` (tersimpan di GitHub)
- **Yang sudah selesai (Frontend di `main`):**
  - Halaman publik disederhanakan menjadi Company Profile + Contact Us (`public/home.blade.php`, `layouts/public.blade.php`).
  - Portal nasabah, simulasi, pengaturan, dan petugas telah dihapus dari `main`.
  - Panel Admin dirapikan menjadi 5 menu inti (Dashboard, Pelanggan + Blacklist, Transaksi + Brankas & Siap Lelang, Pembayaran, Laporan).
  - Template PDF lengkap: Surat Gadai (`pdf/pawn-letter.blade.php`), Bukti Pembayaran (`pdf/receipt.blade.php`), Laporan (`pdf/report.blade.php`).
  - `routes/web.php` sudah dibersihkan dan siap disambungkan ke Controller & Database.
- **Langkah berikutnya:** Mulai **Milestone 1 Backend** (Migrasi, Model, dan Seeder sesuai Bagian 6).
