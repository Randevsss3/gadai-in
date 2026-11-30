# PRD: Gadai-In — Platform Web Gadai Online

> Versi: 0.1 | Terakhir diperbarui: 30 November 2026 | Penulis: [nama]
>
> Acuan desain: `design.md` (spesifikasi visual GadaiKita, diadaptasi untuk brand **Gadai-In**). Semua token warna, font, dan aturan anti-pattern di dokumen desain tersebut **wajib** diikuti.

---

## 0. Instruksi untuk AI

- Baca seluruh dokumen ini sebelum menulis kode.
- Jelaskan dulu rencana implementasi, lalu tunggu persetujuan.
- Kerjakan per vertical slice sesuai urutan di bagian 11. Jangan membangun semuanya sekaligus.
- Di akhir setiap sesi, perbarui bagian 16 (Catatan Status) sebelum berhenti.
- Di awal setiap sesi, baca bagian 16 dulu untuk melanjutkan dari posisi terakhir.
- Jangan menambah fitur, library, atau perubahan di luar yang tertulis di dokumen ini.
- Jika ada yang ambigu, tanyakan dulu, jangan menebak.
- Setelah selesai tiap fitur, cek ulang terhadap kriteria penerimaan.
- Setiap kali membuat UI, cek ulang terhadap bagian 10 (Tampilan & UX) dan daftar **Anti-Pattern** di bagian 10.4.

## 1. Ringkasan

- **Nama produk:** Gadai-In
- **Jenis:** Web app (Portal Pelanggan + Panel Admin/Petugas)
- **Deskripsi singkat:** Gadai-In adalah platform gadai online yang memungkinkan nasabah menyimulasikan nilai taksiran barang, mengajukan gadai, dan memantau pinjaman serta angsuran secara daring. Petugas/admin mengelola nasabah, memverifikasi pengajuan, mencatat pembayaran, dan mencetak laporan dari satu panel.
- **Masalah yang diselesaikan:**
  - Nasabah harus datang ke kantor hanya untuk mengetahui perkiraan nilai pinjaman barangnya.
  - Status pinjaman, jatuh tempo, dan sisa tagihan sulit dipantau sehingga nasabah sering terlambat membayar.
  - Pencatatan transaksi di pegadaian kecil masih manual (buku/spreadsheet), rawan salah hitung dan sulit direkap.
- **Solusi:**
  - Kalkulator simulasi gadai transparan yang bisa diakses publik.
  - Formulir pengajuan gadai multi-step dengan unggah foto barang.
  - Dashboard nasabah untuk memantau pinjaman aktif, jatuh tempo, dan riwayat angsuran.
  - Panel admin untuk verifikasi pengajuan, manajemen data, pencatatan angsuran, dan laporan PDF.

## 2. Tujuan

- **Tujuan utama:** Mendigitalkan alur gadai end-to-end: simulasi → pengajuan → verifikasi → pencairan → angsuran/pelunasan → laporan.
- **Tujuan sekunder:**
  - Membangun citra tepercaya dan transparan (bunga, biaya, dan jatuh tempo ditampilkan jelas).
  - Mengurangi kesalahan perhitungan dengan kalkulasi otomatis di sisi server.
- **Bukan tujuan (non-goals):** Lihat bagian 13.
- **Indikator keberhasilan:**
  - Pengunjung bisa mendapatkan hasil simulasi dalam ≤ 3 interaksi (pilih barang → isi nilai → Hitung).
  - Nasabah bisa menyelesaikan pengajuan gadai dalam ≤ 4 langkah form.
  - Admin bisa memverifikasi satu pengajuan dalam ≤ 2 menit.
  - Laporan periode tertentu dapat diekspor ke PDF dalam 1 klik.

## 3. Target Pengguna

| Peran | Deskripsi | Kebutuhan utama |
|-------|-----------|-----------------|
| Pengunjung (Publik) | Calon nasabah yang belum login | Informasi layanan, simulasi taksiran, registrasi |
| Nasabah (Pelanggan) | Pengguna terdaftar yang menggadaikan barang | Ajukan gadai, pantau status, lihat jatuh tempo & riwayat angsuran |
| Petugas | Staf operasional pegadaian | Verifikasi & taksir pengajuan, catat pembayaran angsuran |
| Admin | Pengelola/pemilik usaha | Semua akses petugas + kelola data master (jenis barang, harga emas, bunga), kelola petugas, laporan |

### Skenario penggunaan utama
1. Sebagai **pengunjung**, saya ingin menghitung perkiraan pinjaman dari emas 10 gram saya supaya tahu berapa dana yang bisa saya dapat sebelum datang/mendaftar.
2. Sebagai **nasabah**, saya ingin mengajukan gadai secara online beserta foto barang supaya prosesnya lebih cepat saat barang diserahkan.
3. Sebagai **nasabah**, saya ingin melihat sisa tagihan dan tanggal jatuh tempo supaya tidak terlambat membayar.
4. Sebagai **petugas**, saya ingin menyetujui/menolak pengajuan dan menetapkan nilai taksiran final supaya pinjaman bisa dicairkan.
5. Sebagai **petugas**, saya ingin mencatat pembayaran angsuran nasabah supaya sisa tagihan dan status pinjaman otomatis terbarui.
6. Sebagai **admin**, saya ingin mencetak laporan transaksi per periode ke PDF supaya bisa direkap untuk pembukuan.

## 4. Tech Stack & Batasan

| Bagian      | Pilihan                                  | Catatan                                                |
| ----------- | ---------------------------------------- | ------------------------------------------------------ |
| Frontend    | Laravel Blade + Alpine.js                | Blade components untuk UI berulang                     |
| Styling     | Tailwind CSS v3 (via Vite)               | Token warna & font didaftarkan di `tailwind.config.js` |
| Backend     | Laravel 13 (PHP 8.5)                     | Pola MVC + Service class untuk logika bisnis           |
| Database    | PostgreSQL 17                            | Migrasi & seeder Laravel                               |
| Autentikasi | Session (Laravel Breeze, stack Blade)    | Guard terpisah per peran via kolom `role` + middleware |
| Grafik      | Chart.js                                 | Hanya di Dashboard Admin                               |
| PDF         | barryvdh/laravel-dompdf                  | Laporan & bukti transaksi                              |
| Deployment  | Lokal (Laragon/XAMPP) untuk tugas kuliah | Opsional: shared hosting/VPS                           |

- **Library yang boleh dipakai:** Laravel Breeze, Alpine.js, Tailwind CSS (+ `@tailwindcss/forms`), Chart.js, barryvdh/laravel-dompdf, Lucide/Heroicons (SVG ikon).
- **Library/pendekatan yang dihindari:** jQuery, Bootstrap, framework SPA (React/Vue), UI kit siap pakai (Flowbite/DaisyUI) yang mengubah identitas visual, logika perhitungan di JavaScript saja tanpa validasi server.
- **Konvensi kode:**
  - PSR-12, penamaan model PascalCase singular (`Transaction`), tabel snake_case plural (`transactions`).
  - Logika bisnis (perhitungan taksiran, bunga, denda, status) wajib di `app/Services`, bukan di controller/view.
  - Validasi memakai Form Request (`app/Http/Requests`).
  - Uang disimpan sebagai `BIGINT` (Rupiah, tanpa desimal).
  - Bahasa kode: Inggris; teks antarmuka: Indonesia.
- **Struktur folder yang diinginkan:**
  ```
  app/
    Http/
      Controllers/
        Customer/        # portal nasabah
        Admin/           # panel admin & petugas
      Middleware/        # RoleMiddleware
      Requests/
    Models/
    Services/            # PawnCalculatorService, InstallmentService, ReportService
    Enums/               # TransactionStatus, UserRole, ItemCategory
  database/
    migrations/
    seeders/
  resources/
    views/
      components/        # button, card, badge, input, table, stepper, sidebar
      layouts/           # public.blade.php, customer.blade.php, admin.blade.php
      public/            # beranda, simulasi
      auth/
      customer/
      admin/
      pdf/
    css/app.css
    js/app.js
  routes/web.php
  tests/Feature, tests/Unit
  ```

## 5. Fitur

Tandai prioritas: **[P0]** wajib, **[P1]** penting, **[P2]** opsional.

### 5.1 Autentikasi Nasabah (Registrasi & Login) [P0]
- **Deskripsi:** Nasabah mendaftar dan masuk untuk mengakses portal pelanggan.
- **Alur pengguna:** Klik "Daftar" → isi form registrasi → otomatis login → diarahkan ke Dashboard Pelanggan. Login: isi email & password → Dashboard Pelanggan.
- **Input (registrasi):**
  - Nama lengkap (string, wajib, maks 100)
  - NIK (16 digit angka, wajib, unik)
  - Email (wajib, unik, format email)
  - No. HP (wajib, 10–14 digit, diawali `08`)
  - Alamat (text, wajib)
  - Password + konfirmasi (wajib, min 8 karakter)
- **Output / hasil:** Akun nasabah dibuat dengan `role = customer`, sesi aktif.
- **Kasus khusus:** Email/NIK sudah terdaftar; password salah 5x → throttle 1 menit; nasabah mencoba membuka `/admin` → 403.
- **Kriteria penerimaan:**
  - [ ] Registrasi valid membuat akun dan login otomatis.
  - [ ] Pesan error tampil di bawah field yang salah (Bahasa Indonesia).
  - [ ] Login gagal menampilkan "Email atau password salah."
  - [ ] Logout menghapus sesi dan kembali ke Beranda.
  - [ ] Tampilan split layout sesuai bagian 10 (modul 2 & 3).

### 5.2 Simulasi Gadai (Kalkulator Taksiran) [P0]
- **Deskripsi:** Kalkulator publik untuk memperkirakan nilai taksiran, uang pinjaman maksimal, bunga, dan total pengembalian.
- **Alur pengguna:** Buka `/simulasi` → pilih kategori barang → isi parameter → klik "Hitung" → kartu hasil menampilkan estimasi → tombol "Ajukan Gadai Sekarang →".
- **Input:**
  - Kategori barang (dropdown, wajib): Emas Perhiasan, Logam Mulia (Emas Batangan), Elektronik, Kendaraan.
  - Untuk Emas/Logam Mulia: berat (gram, desimal, wajib, 0.1–1000) & kadar karat (dropdown: 24K, 22K, 18K, 16K).
  - Untuk Elektronik/Kendaraan: perkiraan harga pasar (Rp, wajib, min 500.000).
  - Tenor (dropdown, wajib): 1, 2, 3, 4, 5 atau 6 bulan.
- **Output / hasil:** Nilai taksiran, uang pinjaman maksimal, sewa modal (bunga) per bulan, biaya admin, total pengembalian, tanggal jatuh tempo perkiraan. Rumus di bagian 9.
- **Kasus khusus:** Input kosong/di luar rentang → error inline; harga emas belum diatur admin → tampilkan "Simulasi sementara tidak tersedia."
- **Kriteria penerimaan:**
  - [ ] Perhitungan dilakukan di server (`PawnCalculatorService`) dan sama dengan rumus bagian 9.
  - [ ] Field berat/karat hanya muncul untuk kategori emas; field harga pasar hanya untuk non-emas (Alpine.js).
  - [ ] Semua nominal tampil dengan `font-mono tabular-nums` format `Rp 8.500.000`.
  - [ ] Tombol "Ajukan Gadai Sekarang →" membawa data simulasi ke form pengajuan (jika belum login, diarahkan ke login lalu kembali).

### 5.3 Pengajuan Gadai (Multi-step Form) [P0]
- **Deskripsi:** Nasabah mengajukan gadai barang secara online untuk diverifikasi petugas.
- **Alur pengguna:** Step 1 **Data Barang** → Step 2 **Foto Barang** → Step 3 **Pinjaman & Tenor** → Step 4 **Konfirmasi** → Submit → status "Menunggu Verifikasi".
- **Input:**
  - Step 1: kategori, nama/merek barang (wajib), deskripsi kondisi (wajib, maks 500), berat & karat (emas) atau harga pasar (non-emas).
  - Step 2: foto barang (wajib 1–3 file, JPG/PNG/WEBP, maks 2 MB per file) via dropzone.
  - Step 3: tenor (1–6 bulan), nominal pinjaman yang diminta (≤ pinjaman maksimal hasil hitung).
  - Step 4: ringkasan + centang persetujuan syarat & ketentuan (wajib).
- **Output / hasil:** Record `transactions` baru berstatus `pending` dengan kode `GDI-YYYYMMDD-XXXX`, notifikasi sukses, diarahkan ke detail transaksi.
- **Kasus khusus:** Pinjaman diminta > maksimal; file terlalu besar/format salah; navigasi kembali antar step tidak menghapus isian; nasabah memiliki ≥ 3 pengajuan `pending` → tolak dengan pesan.
- **Kriteria penerimaan:**
  - [ ] Stepper menampilkan step aktif (bulatan Navy, bar Kuning) sesuai desain.
  - [ ] Validasi per step di sisi klien + validasi penuh di server saat submit.
  - [ ] Foto tersimpan di `storage/app/public/items` dan tampil di detail.
  - [ ] Kode transaksi unik terbentuk otomatis.

### 5.4 Dashboard Pelanggan [P0]
- **Deskripsi:** Ringkasan pinjaman milik nasabah yang login.
- **Alur pengguna:** Login → Dashboard → klik kartu/baris transaksi → halaman detail (status, rincian biaya, foto, riwayat angsuran, jatuh tempo).
- **Input:** Tidak ada (filter status opsional pada daftar transaksi).
- **Output / hasil:**
  - Sapaan "Halo, {nama}!".
  - Metric cards: Pinjaman Aktif (jumlah), Total Sisa Tagihan (Rp), Jatuh Tempo Terdekat (tanggal).
  - Tabel "Transaksi Saya": kode, barang, pinjaman, jatuh tempo, status badge.
  - Detail transaksi + riwayat pembayaran angsuran.
- **Kasus khusus:** Belum ada transaksi → empty state dengan CTA "Ajukan Gadai"; jatuh tempo ≤ 7 hari → banner peringatan amber; terlambat → badge merah "Jatuh Tempo".
- **Kriteria penerimaan:**
  - [ ] Nasabah hanya bisa melihat transaksinya sendiri (akses ID milik orang lain → 403/404).
  - [ ] Angka metric sesuai data di database.
  - [ ] Sidebar Navy dengan menu aktif `#1B4977` + border kiri Oren.

### 5.5 Login Admin & Petugas [P0]
- **Deskripsi:** Halaman login terpisah untuk staf di `/admin/login`.
- **Alur pengguna:** Isi email & password → Dashboard Admin. Pengguna ber-role `customer` ditolak.
- **Input:** Email (wajib), password (wajib).
- **Output / hasil:** Sesi admin/petugas aktif.
- **Kriteria penerimaan:**
  - [ ] Hanya role `admin` atau `officer` yang bisa masuk.
  - [ ] Kartu terpusat dengan strip atas Kuning 4px, tombol Navy.
  - [ ] Semua rute `/admin/*` dilindungi middleware role.

### 5.6 Manajemen Transaksi Gadai & Verifikasi [P0]
- **Deskripsi:** Petugas/admin melihat, memverifikasi, dan mengelola transaksi gadai.
- **Alur pengguna:** Menu Transaksi → filter status "Menunggu Verifikasi" → buka detail → periksa foto & data → isi taksiran final → **Setujui** (status `active`, tanggal cair & jatuh tempo terisi) atau **Tolak** (wajib isi alasan, status `rejected`). Petugas juga bisa **+ Tambah Data** untuk transaksi walk-in (nasabah datang langsung).
- **Input (verifikasi):** Nilai taksiran final (Rp, wajib), nominal pinjaman disetujui (≤ batas LTV), catatan petugas (opsional), alasan penolakan (wajib jika ditolak).
- **Output / hasil:** Status berubah, perhitungan bunga & total tagihan dikunci di record transaksi, tercatat `verified_by`.
- **Kasus khusus:** Transaksi sudah diverifikasi tidak bisa diverifikasi ulang; pinjaman > batas LTV ditolak validasi.
- **Kriteria penerimaan:**
  - [ ] Tabel memiliki search (kode/nama nasabah), filter status, dan paginasi 10 baris.
  - [ ] Kode transaksi & nominal pakai `font-mono tabular-nums`.
  - [ ] Status `active` yang melewati jatuh tempo otomatis ditampilkan sebagai `overdue` (dihitung saat query atau via scheduler harian).

### 5.7 Pembayaran Angsuran & Pelunasan [P0]
- **Deskripsi:** Petugas mencatat pembayaran (cicilan sebagian atau pelunasan) dari nasabah.
- **Alur pengguna:** Menu Pembayaran → **+ Tambah Data** → cari transaksi aktif (kode/nama) → sistem menampilkan sisa tagihan + denda (jika telat) → isi nominal & metode → Simpan → sisa tagihan terbarui; jika lunas, status transaksi `completed` (barang dapat diambil).
- **Input:** Transaksi (wajib, status `active`/`overdue`), tanggal bayar (wajib, default hari ini, tidak boleh di masa depan), nominal (wajib, > 0, ≤ sisa tagihan), metode (Tunai/Transfer), catatan (opsional).
- **Output / hasil:** Record `payments` dengan kode `PAY-YYYYMMDD-XXXX`, bukti pembayaran PDF dapat dicetak.
- **Kasus khusus:** Nominal melebihi sisa → error; transaksi `completed`/`rejected` tidak bisa dibayar.
- **Kriteria penerimaan:**
  - [ ] Sisa tagihan = total tagihan + denda − total pembayaran (bagian 9).
  - [ ] Pembayaran yang membuat sisa = 0 mengubah status ke `completed`.
  - [ ] Riwayat pembayaran tampil di detail transaksi (admin & nasabah).

### 5.8 Dashboard Admin [P1]
- **Deskripsi:** Ringkasan kinerja usaha.
- **Output / hasil:**
  - 3 metric cards: Total Pelanggan (aksen emerald), Total Transaksi (aksen Oren), Total Pendapatan dari bunga + admin + denda (aksen Kuning).
  - Line chart tren jumlah transaksi 6 bulan terakhir (kurva Navy, titik Kuning) — Chart.js.
  - Tabel 5 pengajuan terbaru yang menunggu verifikasi.
- **Kriteria penerimaan:**
  - [ ] Angka sesuai agregasi database.
  - [ ] Grafik menampilkan 6 bulan terakhir, bulan kosong bernilai 0.

### 5.9 Manajemen Data Pelanggan [P1]
- **Deskripsi:** CRUD data nasabah oleh admin/petugas.
- **Input:** Sama dengan registrasi (password opsional saat edit).
- **Kasus khusus:** Nasabah dengan transaksi `active`/`overdue` tidak bisa dihapus (tampilkan pesan).
- **Kriteria penerimaan:**
  - [ ] Search nama/NIK/No. HP, paginasi, tombol "+ Tambah Data" Navy.
  - [ ] NIK & No. HP tampil `font-mono`.
  - [ ] Hapus memakai soft delete + modal konfirmasi.

### 5.10 Laporan Transaksi [P1]
- **Deskripsi:** Rekap transaksi dan pendapatan per periode.
- **Alur pengguna:** Menu Laporan → pilih rentang tanggal (+ filter status opsional) → tabel tampil → klik "+ Cetak Laporan" → unduh PDF.
- **Output / hasil:** Tabel: tanggal, kode, nasabah, barang, pinjaman, bunga, denda, dibayar, status; baris total kumulatif sticky di bawah.
- **Kasus khusus:** Rentang tanggal terbalik → error; tidak ada data → empty state.
- **Kriteria penerimaan:**
  - [ ] Total di tabel = total di PDF.
  - [ ] PDF memuat header brand Gadai-In, periode, dan tanggal cetak.

### 5.11 Data Master: Jenis Barang, Harga Emas & Pengaturan Bunga [P1]
- **Deskripsi:** Admin mengatur parameter perhitungan.
- **Input:** Harga emas 24K per gram (Rp), persentase LTV per kategori, bunga per bulan (%), biaya admin (Rp), denda per hari (%).
- **Kriteria penerimaan:**
  - [ ] Hanya role `admin` yang bisa mengubah.
  - [ ] Perubahan hanya berlaku untuk simulasi/transaksi baru (transaksi lama tetap memakai nilai yang tersimpan).

### 5.12 Manajemen Petugas [P2]
- **Deskripsi:** Admin menambah/menonaktifkan akun petugas.
- **Kriteria penerimaan:**
  - [ ] Petugas nonaktif tidak bisa login.

### 5.13 Halaman Beranda (Landing) [P0]
- **Deskripsi:** Halaman publik yang memperkenalkan Gadai-In.
- **Isi:** Navbar (logo, Beranda, Simulasi, Cara Kerja, Masuk/Daftar), Hero Navy dengan headline "Solusi Cepat, Aman dan Terpercaya" + CTA Oren "Ajukan Gadai Sekarang →", Trust Strip (Proses Cepat, Aman & Terpercaya, Bunga Kompetitif), Cara Kerja 4 langkah, kategori barang yang diterima, ringkasan bunga, FAQ, footer.
- **Kriteria penerimaan:**
  - [ ] Sesuai modul 1 di bagian 10.
  - [ ] Responsif pada lebar 360px–1440px.

## 6. Halaman / Layar

| # | Rute / Layar | Tujuan | Isi utama | Akses |
|---|--------------|--------|-----------|-------|
| 1 | `/` | Beranda | Hero, trust strip, cara kerja, FAQ | Publik |
| 2 | `/login` | Login nasabah | Split layout, form email/password | Publik (guest) |
| 3 | `/register` | Registrasi nasabah | Split layout, form data diri | Publik (guest) |
| 4 | `/simulasi` | Simulasi gadai | Form input + kartu hasil taksiran | Publik |
| 5 | `/pengajuan/baru` | Pengajuan gadai | Stepper 4 langkah, dropzone foto | Nasabah |
| 6 | `/dashboard` | Dashboard pelanggan | Metric cards, tabel transaksi saya | Nasabah |
| 6a | `/transaksi/{code}` | Detail transaksi nasabah | Rincian, foto, riwayat angsuran | Nasabah (pemilik) |
| 6b | `/profil` | Profil nasabah | Edit data & password | Nasabah |
| 7 | `/admin/login` | Login admin/petugas | Kartu terpusat strip Kuning | Publik (guest) |
| 8 | `/admin/dashboard` | Dashboard admin | 3 metric, chart, pengajuan terbaru | Admin, Petugas |
| 9 | `/admin/pelanggan` | Manajemen pelanggan | Tabel + search + CRUD | Admin, Petugas |
| 10 | `/admin/transaksi` | Manajemen transaksi gadai | Tabel, filter status, verifikasi | Admin, Petugas |
| 10a | `/admin/transaksi/{code}` | Detail & verifikasi | Data barang, foto, form taksiran | Admin, Petugas |
| 11 | `/admin/pembayaran` | Pembayaran angsuran | Tabel pembayaran + form tambah | Admin, Petugas |
| 12 | `/admin/laporan` | Laporan transaksi | Filter tanggal, tabel, cetak PDF | Admin, Petugas |
| 13 | `/admin/pengaturan` | Data master | Harga emas, LTV, bunga, admin, denda | Admin |
| 14 | `/admin/petugas` | Manajemen petugas | CRUD petugas | Admin |

## 7. Model Data

### users
| Field | Tipe | Aturan |
|-------|------|--------|
| id | bigint | primary key |
| name | string(100) | wajib |
| nik | char(16) | unik, wajib untuk customer, nullable untuk staf |
| email | string | wajib, unik |
| phone | string(14) | wajib |
| address | text | nullable (wajib untuk customer) |
| role | enum(`customer`,`officer`,`admin`) | default `customer` |
| is_active | boolean | default true |
| password | string | hash bcrypt |
| created_at / updated_at / deleted_at | datetime | otomatis, soft delete |

### item_categories
| Field | Tipe | Aturan |
|-------|------|--------|
| id | bigint | primary key |
| name | string | wajib, unik (Emas Perhiasan, Logam Mulia, Elektronik, Kendaraan) |
| type | enum(`gold`,`general`) | menentukan field input |
| ltv_percent | decimal(5,2) | wajib, 1–95 |
| is_active | boolean | default true |

### settings
| Field | Tipe | Aturan |
|-------|------|--------|
| id | bigint | primary key |
| key | string | unik (`gold_price_per_gram`, `interest_rate_monthly`, `admin_fee`, `late_fee_daily`) |
| value | string | wajib |
| updated_at | datetime | otomatis |

### transactions
| Field | Tipe | Aturan                                                |
|-------|------|--------|
| id | bigint | primary key                                           |
| code | string(20) | unik, format `GDI-YYYYMMDD-XXXX`                      |
| user_id | FK users | wajib (nasabah)                                       |
| item_category_id | FK item_categories | wajib                                                 |
| item_name | string | wajib                                                 |
| item_description | text | wajib                                                 |
| weight_gram | decimal(8,2) | nullable (emas)                                       |
| karat | tinyint | nullable (24/22/18/16)                                |
| market_value | bigint | nullable (non-emas)                                   |
| appraisal_value | bigint | taksiran (estimasi saat ajuan, final saat verifikasi) |
| loan_amount | bigint | wajib                                                 |
| tenor_months | tinyint | 1–6                                                   |
| interest_rate | decimal(5,2) | disalin dari settings saat verifikasi                 |
| interest_amount | bigint | dihitung                                              |
| admin_fee | bigint | disalin dari settings                                 |
| late_fee_daily | decimal(5,3) | disalin dari settings                                 |
| total_due | bigint | pinjaman + bunga                                      |
| disbursed_at | date | nullable, terisi saat disetujui                       |
| due_date | date | nullable                                              |
| status | enum(`pending`,`active`,`overdue`,`completed`,`rejected`) | default `pending`                                     |
| officer_note | text | nullable                                              |
| rejection_reason | text | nullable                                              |
| verified_by | FK users | nullable                                              |
| verified_at | datetime | nullable                                              |
| created_at / updated_at | datetime | otomatis                                              |

### item_photos
| Field | Tipe | Aturan |
|-------|------|--------|
| id | bigint | primary key |
| transaction_id | FK transactions | wajib, cascade delete |
| path | string | wajib |

### payments
| Field | Tipe | Aturan |
|-------|------|--------|
| id | bigint | primary key |
| code | string(20) | unik, format `PAY-YYYYMMDD-XXXX` |
| transaction_id | FK transactions | wajib |
| paid_at | date | wajib, ≤ hari ini |
| amount | bigint | wajib, > 0 |
| late_fee | bigint | default 0, denda yang tercakup |
| method | enum(`cash`,`transfer`) | wajib |
| note | text | nullable |
| recorded_by | FK users | wajib (petugas) |
| created_at | datetime | otomatis |

### Relasi
- User (customer) 1 — N Transaction
- User (officer/admin) 1 — N Transaction (sebagai `verified_by`)
- ItemCategory 1 — N Transaction
- Transaction 1 — N ItemPhoto
- Transaction 1 — N Payment
- User (officer/admin) 1 — N Payment (sebagai `recorded_by`)

## 8. API / Endpoint

Aplikasi berbasis server-rendered (Blade), sehingga endpoint berupa rute web. Satu endpoint JSON dipakai untuk kalkulasi simulasi tanpa reload.

| Method | Endpoint | Deskripsi | Auth |
|--------|----------|-----------|------|
| GET/POST | `/login`, `/register`, `/logout` | Autentikasi nasabah | Tidak / Ya |
| GET | `/simulasi` | Halaman simulasi | Tidak |
| POST | `/api/simulasi` | Hitung taksiran (JSON) | Tidak (rate limit 30/menit) |
| GET/POST | `/pengajuan/baru` | Form & submit pengajuan | Nasabah |
| GET | `/dashboard` | Dashboard pelanggan | Nasabah |
| GET | `/transaksi/{code}` | Detail transaksi milik sendiri | Nasabah |
| GET/POST | `/admin/login` | Login staf | Tidak |
| GET | `/admin/dashboard` | Dashboard admin | Staf |
| Resource | `/admin/pelanggan` | CRUD pelanggan | Staf |
| GET | `/admin/transaksi` | Daftar transaksi | Staf |
| POST | `/admin/transaksi` | Transaksi walk-in | Staf |
| POST | `/admin/transaksi/{code}/approve` | Setujui pengajuan | Staf |
| POST | `/admin/transaksi/{code}/reject` | Tolak pengajuan | Staf |
| GET/POST | `/admin/pembayaran` | Daftar & catat pembayaran | Staf |
| GET | `/admin/pembayaran/{code}/bukti` | Unduh bukti PDF | Staf |
| GET | `/admin/laporan` | Laporan (query `from`, `to`, `status`) | Staf |
| GET | `/admin/laporan/pdf` | Ekspor PDF | Staf |
| GET/PUT | `/admin/pengaturan` | Data master | Admin |
| Resource | `/admin/petugas` | CRUD petugas | Admin |

Contoh request/response `/api/simulasi`:
```json
{
  "request": {
    "category_id": 1,
    "weight_gram": 10,
    "karat": 24,
    "tenor_months": 6
  },
  "response": {
    "appraisal_value": 12000000,
    "max_loan": 10800000,
    "interest_rate_monthly": 1.2,
    "interest_amount": 777600,
    "admin_fee": 50000,
    "net_received": 10750000,
    "total_due": 11577600,
    "estimated_due_date": "2027-05-29"
  }
}
```
*(Contoh di atas memakai harga emas 24K Rp 1.200.000/gram, LTV 90%, bunga 1,2%/bulan, biaya admin Rp 50.000.)*

## 9. Aturan Bisnis & Validasi

**Perhitungan (wajib di `PawnCalculatorService`, semua hasil dibulatkan ke Rupiah terdekat):**
- **Taksiran emas** = `berat_gram × harga_emas_24K_per_gram × (karat / 24)`.
- **Taksiran non-emas** = `harga_pasar × 70%` (faktor penyusutan tetap).
- **Pinjaman maksimal** = `taksiran × LTV kategori`. Default LTV: Emas Perhiasan 90%, Logam Mulia 92%, Elektronik 70%, Kendaraan 75%.
- **Bunga (sewa modal)** = `pinjaman × bunga_per_bulan × tenor_bulan`. Default bunga 1,2% per bulan (flat).
- **Biaya admin** = nominal tetap (default Rp 50.000), dipotong saat pencairan.
- **Uang diterima** = `pinjaman − biaya admin`.
- **Total tagihan** = `pinjaman + bunga`.
- **Jatuh tempo** = `tanggal cair + (tenor × 30 hari)`.
- **Denda keterlambatan** = `sisa_pokok_tagihan × denda_harian × jumlah_hari_terlambat`, default 0,1% per hari, maksimal 30 hari.
- **Sisa tagihan** = `total tagihan + denda berjalan − total pembayaran`.

**Status transaksi:**
- `pending` → (`active` | `rejected`) oleh petugas.
- `active` → `overdue` otomatis jika hari ini > `due_date` dan sisa > 0.
- `active`/`overdue` → `completed` saat sisa tagihan = 0.
- Transaksi `overdue` > 30 hari ditandai "Siap Lelang" (label saja; proses lelang di luar scope).

**Validasi:**
- Email unik dan berformat valid; NIK 16 digit angka dan unik.
- No. HP 10–14 digit, diawali `08`.
- Password minimal 8 karakter.
- Pinjaman diminta tidak boleh melebihi pinjaman maksimal.
- Nominal pembayaran > 0 dan ≤ sisa tagihan.
- Foto barang: 1–3 file, JPG/PNG/WEBP, maks 2 MB per file.
- Nasabah maksimal 3 pengajuan berstatus `pending` sekaligus.

**Pesan error yang ditampilkan:**
- "Email sudah terdaftar."
- "NIK harus terdiri dari 16 digit angka."
- "Email atau password salah."
- "Nominal pinjaman melebihi batas maksimal Rp {max}."
- "Nominal pembayaran melebihi sisa tagihan."
- "Ukuran foto maksimal 2 MB."
- "Anda masih memiliki 3 pengajuan yang menunggu verifikasi."
- "Pelanggan masih memiliki transaksi aktif dan tidak dapat dihapus."

**Format tampilan:**
- Uang: `Rp 8.500.000` (titik pemisah ribuan, tanpa desimal).
- Tanggal: `02 Nov 2026`.
- Persentase: `1.2% / bulan`. Berat: `10 gram`.

## 10. Tampilan & UX

> Sumber kebenaran: `design.md`. Nama brand pada dokumen desain ("GadaiKita") diganti menjadi **"Gadai-In"** di seluruh antarmuka.

- **Gaya visual:** *Modern Pawnshop & High-Trust Collateral Lending* — tepercaya, transparan, berbobot finansial, modern.
- **Responsif:** Mobile-first untuk portal pelanggan; panel admin dioptimalkan desktop (≥ 1024px) namun tetap bisa dipakai di tablet (sidebar collapsible).
- **Bahasa antarmuka:** Indonesia.
- **Keadaan yang harus ditangani:** loading (skeleton/spinner pada tombol), kosong (empty state + CTA), error (alert merah coral + pesan inline), sukses (toast/alert emerald).
- **Aksesibilitas:** kontras minimal WCAG AA, setiap input memiliki `<label>`, fokus terlihat (ring Oren), navigasi keyboard pada stepper/modal, `alt` pada foto barang.

### 10.1 Token Warna (daftarkan di `tailwind.config.js`)

| Token | Hex | Peran |
|-------|-----|-------|
| `brand-navy` | `#10375C` | Hero, sidebar, header card, tombol struktural admin |
| `brand-navy-active` | `#1B4977` | Menu sidebar aktif |
| `brand-orange` | `#EB8317` (hover `#D47413`) | CTA konversi nasabah (Ajukan Gadai, Hitung, Login, Submit) |
| `brand-yellow` | `#F3C623` | Aksen logo, highlight hero, angka taksiran, badge premium |
| `canvas` | `#F4F6FF` | Background seluruh halaman |
| `surface` | `#FFFFFF` | Kartu, modal, tabel |
| `ink` | `#0B192C` | Teks utama |
| `muted` | `#596A80` | Teks sekunder, label |
| `line` | `#DDE3F0` | Border 1px |

**Badge status:**
- `active` / `completed` → Emerald (`bg-emerald-50 text-emerald-700 border-emerald-200`) — label "Aktif" / "Lunas"
- `pending` → Amber (`bg-amber-50 text-amber-800 border-amber-200`) — label "Menunggu Verifikasi"
- `rejected` / `overdue` / badge PDF → Coral Red (`bg-red-50 text-red-700 border-red-200`) — label "Ditolak" / "Jatuh Tempo"

### 10.2 Tipografi (3 font)

| Peran | Font | Bobot | Dipakai untuk |
|-------|------|-------|---------------|
| Display (`font-display`) | Readex Pro | 500–700 | Logo "Gadai-In", headline hero, h1–h3, judul modal, judul halaman dashboard |
| Body (`font-sans`) | Plus Jakarta Sans | 400–700 | Paragraf, label & input form, navigasi, tombol, isi tabel |
| Data (`font-mono`) | JetBrains Mono + `tabular-nums` | 500–700 | Nominal Rupiah, kode transaksi, NIK, No. HP, persen bunga, gram, tanggal |

Import Google Fonts sesuai potongan `<link>` di `design.md` bagian 3 pada layout root.

### 10.3 Penerapan per Modul (ringkas)

1. **Beranda:** Hero full Navy dengan aksen gelombang Kuning & Oren; headline Readex Pro `#F4F6FF` dengan kata kunci Kuning; CTA Oren "Ajukan Gadai Sekarang →"; trust strip kartu putih di atas canvas, judul Readex Pro semibold Navy.
2–3. **Login & Registrasi Nasabah:** Split layout — kiri Navy dengan brand Readex Pro Kuning, kanan kartu putih; input border `#DDE3F0`, fokus `focus:border-[#EB8317] focus:ring-[#EB8317]/20`; tombol submit full-width Oren.
4. **Simulasi:** 2 kolom di atas canvas — kolom input (tombol "Hitung" Oren) & kartu hasil Navy dengan label `text-white/80` dan estimasi `font-mono text-3xl font-bold text-[#F3C623] tabular-nums`.
5. **Pengajuan:** Stepper — bulatan aktif Navy, bar progres Kuning; dropzone `border-2 border-dashed border-[#DDE3F0] hover:border-[#EB8317]` berlatar canvas.
6. **Dashboard Pelanggan:** Sapaan Readex Pro `text-xl text-[#0B192C]`; sidebar Navy, menu aktif `#1B4977` + border kiri Oren; metric cards putih border `#DDE3F0`, angka `font-mono font-bold text-2xl`.
7. **Login Admin:** Kartu terpusat, strip atas Kuning 4px, judul Readex Pro, tombol Navy.
8. **Dashboard Admin:** Sidebar full Navy, logo Readex Pro Kuning; 3 metric cards (emerald / Oren / Kuning); line chart kurva Navy titik Kuning.
9–11. **Manajemen Data:** Search bar border `#DDE3F0`, tombol "+ Tambah Data" Navy; header tabel `bg-[#F4F6FF]` label `text-[#596A80] font-semibold uppercase text-xs`; kode & nominal `font-mono tabular-nums`.
12. **Laporan:** Filter kalender, tombol "+ Cetak Laporan" Navy, badge PDF coral; baris total sticky berlatar canvas dengan angka `font-mono font-bold`.

### 10.4 Anti-Pattern (DILARANG)

1. Memakai Readex Pro untuk paragraf, label form kecil, atau isi tabel.
2. Merender nominal uang, kode tiket, atau ID transaksi tanpa `font-mono tabular-nums`.
3. Memakai `#FFFFFF` sebagai background seluruh halaman — background dasar selalu `#F4F6FF`.
4. Membalik peran tombol: konversi nasabah = Oren, manajemen struktural admin = Navy. Jangan pakai teks Kuning di atas latar putih.

## 11. Rencana Pengerjaan (Milestone)

Kerjakan per **vertical slice**: satu fitur dikerjakan dari halaman, API, sampai database, lalu diuji sebelum lanjut ke fitur berikutnya. Jangan membuat semua frontend dulu lalu semua backend.

1. **Setup proyek:** `laravel new gadai-in`, install Breeze (Blade), konfigurasi Tailwind (token warna & font bagian 10), Alpine.js, koneksi PostgreSQL (driver `pgsql`), migrasi semua tabel bagian 7, seeder (admin, petugas, kategori barang, settings default, 5 nasabah dummy), Blade components dasar (button, card, badge, input, table), 3 layout (public, customer, admin). Checkpoint: `php artisan migrate --seed` sukses & halaman kosong tampil dengan font/warna benar.
2. **Slice 1 – Beranda & Autentikasi Nasabah (5.13, 5.1):** halaman → controller → database → tes. Checkpoint: kriteria 5.13 & 5.1 terpenuhi.
3. **Slice 2 – Simulasi Gadai (5.2):** `PawnCalculatorService` + unit test rumus → endpoint `/api/simulasi` → halaman. Checkpoint: kriteria 5.2.
4. **Slice 3 – Pengajuan Gadai (5.3):** stepper, upload foto, simpan transaksi `pending`. Checkpoint: kriteria 5.3.
5. **Slice 4 – Login Admin & Verifikasi Transaksi (5.5, 5.6):** middleware role, daftar & detail transaksi, approve/reject, transaksi walk-in. Checkpoint: kriteria 5.5 & 5.6.
6. **Slice 5 – Pembayaran Angsuran (5.7):** `InstallmentService` (denda, sisa, status) + unit test → form & bukti PDF. Checkpoint: kriteria 5.7.
7. **Slice 6 – Dashboard Pelanggan (5.4):** metric, tabel, detail + riwayat angsuran. Checkpoint: kriteria 5.4.
8. **Slice 7 – Dashboard Admin & Manajemen Pelanggan (5.8, 5.9).** Checkpoint: kriteria 5.8 & 5.9.
9. **Slice 8 – Laporan & Data Master (5.10, 5.11).** Checkpoint: kriteria 5.10 & 5.11.
10. **Slice 9 (opsional) – Manajemen Petugas (5.12).**
11. **Pengujian menyeluruh & perapihan:** feature test alur utama, cek responsif 360px/768px/1440px, cek anti-pattern desain, cek non-functional requirements, tulis README.

Batas per sesi: satu sesi kerja hanya menyelesaikan satu slice. Di akhir sesi, perbarui catatan status di bagian 16.

## 16. Catatan Status (diperbarui AI di akhir setiap sesi)

> Bagian ini adalah memori proyek. AI membacanya di awal sesi berikutnya.

- **Sesi terakhir:** -
- **Slice yang selesai:** -
- **Slice yang sedang dikerjakan:** -
- **Yang belum dikerjakan:** Setup proyek, Slice 1–9, pengujian menyeluruh
- **Keputusan teknis yang sudah diambil:** Laravel 13 + Blade + Tailwind + Alpine.js, PostgreSQL, autentikasi session (Breeze), uang disimpan BIGINT Rupiah, nilai bunga/biaya disalin ke transaksi saat verifikasi.
- **Masalah yang diketahui / belum terselesaikan:** -
- **Langkah berikutnya:** Jalankan milestone 1 (Setup proyek).

## 12. Non-Functional Requirements

- **Performa:** Halaman utama dimuat < 2 detik di jaringan lokal; tabel admin memakai paginasi server-side (10 baris); eager loading untuk mencegah N+1 query.
- **Keamanan:** Password di-hash bcrypt; CSRF token pada semua form (bawaan Laravel); escape output Blade (`{{ }}`) untuk mencegah XSS; validasi seluruh input di server; rate limit login (5/menit) dan `/api/simulasi` (30/menit); otorisasi via Policy sehingga nasabah hanya mengakses datanya sendiri; validasi MIME file upload; file upload disimpan dengan nama acak.
- **Kompatibilitas:** Chrome, Edge, Firefox versi terbaru; Safari iOS 16+; lebar layar 360px–1920px.
- **Pengujian:** PHPUnit/Pest — unit test untuk `PawnCalculatorService` dan `InstallmentService` (taksiran, LTV, bunga, denda, sisa tagihan, perubahan status); feature test untuk registrasi, pengajuan, verifikasi, dan pembayaran.

## 13. Di Luar Scope (Non-Goals)

- Tidak ada pembayaran online/payment gateway (pembayaran dicatat manual oleh petugas).
- Tidak ada proses lelang barang (hanya label "Siap Lelang").
- Tidak ada perpanjangan (gadai ulang) otomatis di versi ini.
- Tidak ada notifikasi email/SMS/WhatsApp.
- Tidak ada aplikasi mobile native.
- Tidak ada multi-bahasa dan multi-cabang.
- Tidak ada verifikasi identitas otomatis (e-KYC) atau integrasi API harga emas real-time (harga diinput admin).

## 14. Asumsi, Risiko & Pertanyaan Terbuka

- **Asumsi:**
  - Proyek untuk tugas mata kuliah Web Framework, berjalan lokal (Laragon/XAMPP) dengan PHP 8.5 dan PostgreSQL.
  - Barang fisik tetap diserahkan ke kantor; pengajuan online adalah pra-verifikasi.
  - Satu transaksi = satu barang.
  - Bunga flat per bulan, tenor maksimal 6 bulan (180 hari).
- **Risiko:**
  - Rumus taksiran/bunga berbeda dengan praktik pegadaian nyata → parameter dibuat dapat diatur di Data Master.
  - Upload foto memperbesar storage → batasi ukuran & jumlah file.
  - dompdf terbatas dalam dukungan CSS/font → buat template PDF sederhana dan embed font jika perlu.
- **Pertanyaan yang belum terjawab:**
  - Apakah tech stack (Laravel) sesuai dengan ketentuan dosen/mata kuliah, atau harus framework lain (CodeIgniter, Express, dll.)?
  - Apakah nasabah boleh membayar angsuran sebagian, atau hanya pelunasan penuh? (PRD ini mengasumsikan boleh sebagian.)
  - Apakah perlu fitur perpanjangan gadai di versi berikutnya?
  - Berapa nilai default harga emas, bunga, dan denda yang ingin dipakai untuk demo?

## 15. Kriteria Keberhasilan (Definition of Done)

- [ ] Aplikasi berjalan lokal dengan `composer install && npm install && php artisan migrate --seed && npm run dev && php artisan serve`
- [ ] Semua fitur P0 di bagian 5 memenuhi kriteria penerimaan
- [ ] Seluruh 12 modul layar sesuai `design.md` dan tidak melanggar anti-pattern bagian 10.4
- [ ] Unit test perhitungan dan feature test alur utama lulus (`php artisan test`)
- [ ] Tidak ada error di konsol browser / `storage/logs/laravel.log`
- [ ] README berisi cara instalasi, menjalankan, dan akun demo (admin, petugas, nasabah)

---

## Riwayat Perubahan

| Tanggal | Versi | Perubahan |
|---------|-------|-----------|
| 30 Nov 2026 | 0.1 | Draf awal PRD Gadai-In berdasarkan `prd-template.md` dan `design.md` |
