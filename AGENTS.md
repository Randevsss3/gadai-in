# Aturan Khusus Tim Frontend (Gadai-In)

## 1. Override Instruksi PRD (Bagian 0 & 11)
- **ABAIKAN** aturan vertical slice ke database di `prd.md` Bagian 0 & Bagian 11.
- Saya hanya bertanggung jawab pada **Frontend (UI/UX & Interaktivitas)** untuk tugas kelompok ini.
- **DILARANG KERAS** membuat atau mengubah file di:
  - `database/migrations/`
  - `database/seeders/`
  - `app/Models/`
  - `app/Services/`
  - `app/Http/Requests/`
  - `.env`

## 2. Area Kerja yang Diizinkan
Hanya buat atau modifikasi file di dalam:
- `tailwind.config.js` & `resources/css/app.css`
- `resources/js/app.js` (Alpine.js & Chart.js)
- `resources/views/**` (layouts, components, public, auth, customer, admin, pdf)
- `routes/web.php` (hanya rute GET sementara yang me-return view beserta dummy data)

## 3. Aturan Dummy Data (Wajib Sesuai Model Data PRD Bagian 7)
- Bungkus dummy data menggunakan `(object) [...]` atau `collect([...])` di `routes/web.php` agar di file Blade bisa dipanggil dengan sintaks objek (`$transaction->code`, `$user->name`) yang siap diintegrasikan tim Backend.
- Ikuti nama atribut persis seperti di Bagian 7 `prd.md` (contoh: `code`, `item_name`, `appraisal_value`, `loan_amount`, `total_due`, `due_date`, `status`).

## 4. Aturan Desain & Anti-Pattern (PRD Bagian 10 & design.md)
- **Warna:** Canvas `#F4F6FF` (jangan `#FFFFFF` untuk background halaman), Navy `#10375C`, Orange `#EB8317` (tombol CTA nasabah), Yellow `#F3C623`.
- **Font:** `font-display` (Readex Pro) hanya untuk judul/logo, `font-sans` (Plus Jakarta Sans) untuk teks/label/tabel, `font-mono tabular-nums` (JetBrains Mono) **WAJIB** untuk semua nominal Rupiah, kode transaksi, NIK, No. HP, dan tanggal.
- **Bahasa:** Semua teks antarmuka dalam Bahasa Indonesia.
