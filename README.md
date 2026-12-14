# Gadai-In — Sistem Operasional Gadai Outlet

**Gadai-In** adalah aplikasi web berbasis **Laravel** untuk proyek mata kuliah Web Framework. Aplikasi ini terdiri dari **Company Profile + Contact Us** untuk pengunjung/nasabah serta **Panel Admin** untuk operasional dan monitoring gadai di outlet.

> **Catatan Branch GitHub:**
> - `main` — Versi **Outlet Sederhana** (aktif dikerjakan saat ini).
> - `archive/full-portal` — Arsip versi lengkap (dengan Portal Nasabah & Simulasi mandiri).

---

## Alur Operasional

Nasabah tetap datang langsung ke outlet membawa KTP & barang jaminan serta mengisi formulir fisik. Web Laravel berperan sebagai sistem pencatatan, taksiran, penerbitan Surat Gadai, dan monitoring jatuh tempo oleh Admin.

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
    I -- Tidak lunas --> K[Siap Lelang / Blacklist] --> Z
```

---

## Tech Stack

- **Backend:** Laravel 13 (PHP 8.3+)
- **Frontend:** Laravel Blade + Alpine.js + Tailwind CSS v3 (Vite)
- **Grafik:** Chart.js (Dashboard Admin)
- **PDF (Rencana Backend):** `barryvdh/laravel-dompdf` (Surat Gadai, Bukti Pembayaran, Laporan)
- **Database:** SQLite / MySQL / PostgreSQL

---

## Cara Menjalankan di Lokal

```bash
# 1. Clone repo & masuk ke folder proyek
git clone https://github.com/Randevsss3/gadai-in.git
cd gadai-in

# 2. Install dependency PHP & Node.js
composer install
npm install

# 3. Setup environment
cp .env.example .env
php artisan key:generate

# 4. Build aset frontend (atau gunakan `npm run dev` saat ngoding)
npm run build

# 5. Jalankan server lokal
php artisan serve
```

Buka browser di `http://127.0.0.1:8000`.

> Saat ini seluruh halaman frontend sudah siap dan masih menggunakan **dummy data** di `routes/web.php` agar tim backend bisa langsung menyambungkannya ke Model, Controller, dan Database.

---

## Daftar Halaman yang Tersedia

### 1. Halaman Publik
| URL | Halaman | Keterangan |
|---|---|---|
| `/` | Landing Page | Company profile, keunggulan outlet, 4 langkah alur gadai, kategori barang, ringkasan bunga, FAQ, dan bagian **Contact Us** (WhatsApp & form pesan ke admin). Tautan Portal Admin tersedia di footer. |

### 2. Panel Admin
| URL | Halaman | Keterangan |
|---|---|---|
| `/admin/login` | Login Admin | Halaman masuk khusus admin (`/login` otomatis redirect ke sini). |
| `/admin/dashboard` | Dashboard Admin | Ringkasan total pelanggan, total transaksi, pendapatan, grafik tren 6 bulan, & tabel transaksi perlu perhatian (`pending` / `overdue`). |
| `/admin/pelanggan` | Manajemen Pelanggan | Cari, tambah, edit data nasabah, status **Blacklist**, dan soft delete. |
| `/admin/transaksi` | Manajemen Transaksi | Input transaksi gadai baru dari berkas outlet, filter status, dan pencarian. |
| `/admin/transaksi/{code}` | Detail & Taksiran | Form taksiran final + **kode brankas**, tombol Setujui/Tolak, cetak **Surat Gadai PDF**, dan tombol **Tandai Siap Lelang** untuk pinjaman jatuh tempo. |
| `/admin/pembayaran` | Pembayaran Angsuran | Catat pembayaran tunai/transfer, hitung sisa tagihan & denda berjalan, serta cetak bukti pembayaran PDF. |
| `/admin/laporan` | Laporan Transaksi | Filter berdasarkan tanggal & status, total kumulatif, dan tombol cetak laporan PDF. |

### 3. Preview PDF & UI Kit (Sementara / Dev)
| URL | Halaman |
|---|---|
| `/dev/pdf/pawn-letter` | Preview template PDF **Surat Bukti Gadai** |
| `/dev/pdf/receipt` | Preview template PDF **Bukti Pembayaran** |
| `/dev/pdf/report` | Preview template PDF **Laporan Transaksi** |
| `/dev/components` | Preview Blade Components & UI Kit |

---

## Daftar Endpoint / API yang Harus Dibuat Tim Backend

> **Catatan:** Karena frontend memakai **Laravel Blade**, tim backend cukup membuat **Controller Web Laravel** (`routes/web.php` + session auth). Jika dibutuhkan dalam bentuk **REST API JSON** (`routes/api.php`), struktur endpoint-nya sama persis dengan tabel di bawah ini.

### 1. Autentikasi Admin
| Method | Endpoint | Tugas Backend |
|---|---|---|
| `POST` | `/admin/login` | Validasi email & password terhadap tabel `users`, mulai session login |
| `POST` | `/admin/logout` | Akhiri session admin dan redirect ke `/admin/login` |

### 2. Dashboard (`DashboardController`)
| Method | Endpoint | Tugas Backend |
|---|---|---|
| `GET` | `/admin/dashboard` | Hitung total pelanggan, total transaksi, total pendapatan (bunga + biaya admin + denda), data tren transaksi 6 bulan terakhir, & daftar transaksi `pending` / `overdue` |

### 3. Manajemen Pelanggan (`CustomerController`)
| Method | Endpoint | Tugas Backend |
|---|---|---|
| `GET` | `/admin/pelanggan` | Ambil daftar pelanggan + pencarian (nama, NIK, no. HP) & paginasi |
| `POST` | `/admin/pelanggan` | Simpan data pelanggan baru (validasi NIK 16 digit unik) |
| `PUT` | `/admin/pelanggan/{id}` | Perbarui data pelanggan & status `is_blacklisted` |
| `DELETE` | `/admin/pelanggan/{id}` | Soft delete pelanggan *(tolak jika masih memiliki transaksi `active` atau `overdue`)* |

### 4. Transaksi & Taksiran (`TransactionController`)
| Method | Endpoint | Tugas Backend |
|---|---|---|
| `GET` | `/admin/transaksi` | Ambil daftar transaksi + pencarian & filter status (`pending`, `active`, `overdue`, `auction`, `completed`, `rejected`) |
| `POST` | `/admin/transaksi` | Simpan transaksi gadai baru *(tolak jika nasabah berstatus blacklist)*, generate kode `GDI-YYYYMMDD-XXXX` |
| `GET` | `/admin/transaksi/{code}` | Tampilkan detail transaksi, foto barang, total dibayar, denda berjalan, dan sisa tagihan |
| `POST` | `/admin/transaksi/{code}/approve` | **Setujui Taksiran:** simpan taksiran final, nominal pinjaman, **kode brankas (`vault_code`)**, hitung bunga & jatuh tempo, ubah status menjadi `active` |
| `POST` | `/admin/transaksi/{code}/reject` | **Tolak Taksiran:** simpan `rejection_reason`, ubah status menjadi `rejected` |
| `POST` | `/admin/transaksi/{code}/auction` | **Tindak Lanjut Tidak Lunas:** ubah status `overdue` menjadi `auction` (**Siap Lelang**) + opsional tandai nasabah blacklist |
| `GET` | `/admin/transaksi/{code}/surat-gadai` | Generate & download PDF **Surat Bukti Gadai** (`resources/views/pdf/pawn-letter.blade.php`) |

### 5. Pembayaran & Pelunasan (`PaymentController`)
| Method | Endpoint | Tugas Backend |
|---|---|---|
| `GET` | `/admin/pembayaran` | Ambil riwayat pembayaran + daftar transaksi `active` / `overdue` yang masih memiliki sisa tagihan |
| `POST` | `/admin/pembayaran` | Catat pembayaran (`PAY-YYYYMMDD-XXXX`), hitung denda jika telat, & **otomatis ubah status transaksi menjadi `completed` (Lunas)** jika sisa tagihan = 0 |
| `GET` | `/admin/pembayaran/{code}/receipt` | Generate & download PDF **Bukti Pembayaran** (`resources/views/pdf/receipt.blade.php`) |

### 6. Laporan (`ReportController`)
| Method | Endpoint | Tugas Backend |
|---|---|---|
| `GET` | `/admin/laporan` | Ambil rekap transaksi berdasarkan filter tanggal (`from`, `to`) & `status` beserta total kumulatif |
| `GET` | `/admin/laporan/pdf` | Generate & download PDF **Laporan Transaksi** (`resources/views/pdf/report.blade.php`) sesuai filter |

### 7. Contact Us *(Opsional)*
| Method | Endpoint | Tugas Backend |
|---|---|---|
| `POST` | `/contact` | Simpan pesan dari form Contact Us di landing page ke tabel `contact_messages` *(opsional, bisa langsung lewat tombol WhatsApp saja)* |

---

## Ringkasan Database & Dokumen Acuan

Cukup **5 tabel utama** untuk backend:
1. `users` — akun login Admin.
2. `customers` — data nasabah outlet (tanpa login, memiliki flag `is_blacklisted` & soft delete).
3. `item_categories` — 4 kategori barang statis (`Emas Perhiasan`, `Logam Mulia`, `Elektronik`, `Kendaraan`) beserta batas LTV.
4. `transactions` — data gadai, taksiran, nominal, bunga, `vault_code` (brankas), jatuh tempo, & status.
5. `payments` — catatan angsuran/pelunasan dan denda keterlambatan.

Untuk detail skema kolom, rumus perhitungan bunga/denda, dan urutan milestone pengerjaan backend, baca **[PRD-Gadai-In.md](PRD-Gadai-In.md)**.
Untuk acuan warna, tipografi, dan gaya UI, baca **[design.md](design.md)**.
