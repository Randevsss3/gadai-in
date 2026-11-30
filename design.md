# Design Specification: GadaiKita (Web Platform)

Dokumen ini adalah acuan arsitektur visual dan pengalaman antarmuka (UI/UX) untuk platform **GadaiKita** (Portal Pelanggan & Panel Admin). Panduan ini disusun agar kode UI yang dihasilkan oleh AI memiliki kontras yang tepat, identitas brand yang konsisten, dan terhindar dari tata letak generik.

---

## 1. Brand Identity & Design Archetype

- **Archetype:** *Modern Pawnshop & High-Trust Collateral Lending*
- **Karakter Visual:** Tepercaya, transparan, berbobot finansial, dan modern.
- **Karakter Palet Pilihan:**
  - **Navy (`#10375C`):** Otoritas, kepastian hukum, dan rasa aman bagi nasabah.
  - **Oren (`#EB8317`):** Tombol aksi fokal (Call-to-Action) berenergi tinggi yang memandu interaksi nasabah.
  - **Kuning (`#F3C623`):** Kilau logam mulia/emas, taksiran bernilai tinggi, dan aksen badge premium.
  - **Putih Bersih Berona (`#F4F6FF`):** Kanvas modern dengan rona dingin lembut, menggantikan putih flat polos agar mata tidak lelah.

---

## 2. Color System & Design Tokens

### A. Palet Inti (Core Palette)
| Nama Token | Hex Code | Peran Utama | Implementasi Tailwind / CSS |
| :--- | :--- | :--- | :--- |
| **Brand Navy** | `#10375C` | Hero background, sidebar navigasi admin, header card, brand text | `bg-[#10375C]`, `text-[#10375C]` |
| **Brand Oren** | `#EB8317` | Tombol CTA utama (Ajukan Gadai, Hitung, Login, Submit), active state | `bg-[#EB8317]`, `hover:bg-[#d47413]` |
| **Brand Kuning** | `#F3C623` | Aksen logo cincin, highlight teks hero, ikon logam mulia, badge bintang | `text-[#F3C623]`, `bg-[#F3C623]` |
| **Soft Canvas** | `#F4F6FF` | Latar belakang seluruh halaman / body background (dashboard & portal) | `bg-[#F4F6FF]` |
| **Surface Card** | `#FFFFFF` | Kontainer kartu, form modul, container tabel putih murni di atas canvas | `bg-white` |

### B. Warna Penyeimbang & Fungsional (Extended Semantic)
- **Teks Utama (High Contrast):** `#0B192C` (Navy sangat pekat, bukan hitam mentah).
- **Teks Sekunder (Muted):** `#596A80` (Slate navy lembut untuk label & deskripsi).
- **Border & Pembatas:** `#DDE3F0` (Garis pemisah tipis 1px berona navy, serasi dengan `#F4F6FF`).
- **Semantic Status Badges:**
  - *Aktif / Disetujui / Selesai:* Emerald (`bg-emerald-50 text-emerald-700 border-emerald-200`)
  - *Diproses / Pending:* Amber (`bg-amber-50 text-amber-800 border-amber-200`)
  - *Ditolak / Laporan PDF:* Coral Red (`bg-red-50 text-red-700 border-red-200`)

---

## 3. Typography System & Font Pairing Rules

Kombinasi tipografi dirancang untuk menyelaraskan karakter logo dengan keterbacaan data finansial yang tajam:

```html
<!-- Import Google Fonts di index.html atau layout root -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Readex+Pro:wght@500;600;700&display=swap" rel="stylesheet">
```

### A. Pembagian Peran Tipografi (The 3-Font Hierarchy)

1. **Brand & Display Font: `Readex Pro` (Weights: 500, 600, 700)**
   - **Karakter:** Geometris modern dengan sudut lembut yang ramah namun tepercaya (senada dengan logo GadaiKita).
   - **Area Penggunaan Wajib:**
     - Teks logo & nama brand (*"GadaiKita"*).
     - Headline utama Hero Section (`text-4xl` hingga `text-5xl font-bold tracking-tight`).
     - Judul seksi halaman & judul modal dialog (`h1`, `h2`, `h3`).
     - Judul halaman dashboard (*"Dashboard Pelanggan"*, *"Dashboard Admin"*, *"Simulasi Gadai"*).

2. **Body & Interface Font: `Plus Jakarta Sans` (Weights: 400, 500, 600, 700)**
   - **Karakter:** Humanis sans-serif dengan aperture lebar, sangat nyaman dibaca pada teks kecil, formulir, dan tabel.
   - **Area Penggunaan Wajib:**
     - Body paragraph, deskripsi, subteks, panduan alur.
     - Label form input, placeholder, error text.
     - Menu navigasi navbar dan sidebar item.
     - Teks tombol (CTA button) dan tooltip.
     - Isi sel tabel reguler (nama nasabah, alamat, status).

3. **Data & Monetary Font: `JetBrains Mono` / `font-mono` (Weights: 500, 600, 700)**
   - **Karakter:** Monospace dengan fitur *tabular numbers* (`tabular-nums`) agar digit angka tersusun lurus vertikal.
   - **Area Penggunaan Wajib:**
     - Nominal uang Rupiah (`Rp 8.500.000`, `Rp 250.000.000`).
     - Kode dan nomor transaksi (`TG001`, `TRX-98213`).
     - Nomor HP dan NIK nasabah.
     - Nilai persentase bunga (`1.2% / bulan`) dan bobot gramatur (`10 gram`).
     - Tanggal & timestamp transaksi (`02 Nov 2026`).

---

## 4. Penerapan Visual pada 12 Modul Layar

### Bagian 1: UI Frontend (Portal Pelanggan)

#### 1. Beranda (Home)
- **Hero Section:**
  - Latar penuh **Brand Navy (`#10375C`)** dengan aksen gelombang emas **Kuning (`#F3C623`)** dan **Oren (`#EB8317`)**.
  - Headline utama `Readex Pro` putih `#F4F6FF` dengan aksen Kuning `#F3C623` (*"Solusi Cepat, Aman dan Terpercaya"*).
  - Tombol CTA: **Brand Oren (`#EB8317`)** font `Plus Jakarta Sans` tebal bertuliskan *"Ajukan Gadai Sekarang →"*.
- **Trust Strip (Proses Cepat, Aman & Terpercaya, Bunga Kompetitif):**
  - Kartu putih di atas canvas `#F4F6FF`.
  - Judul fitur `Readex Pro font-semibold text-[#10375C]`, deskripsi `Plus Jakarta Sans`.

#### 2 & 3. Otentikasi (Login & Registrasi Pelanggan)
- **Split Layout:**
  - Sisi brand (kiri): Navy `#10375C` dengan teks brand `Readex Pro` Kuning `#F3C623`.
  - Sisi form (kanan): Kartu putih `#FFFFFF`, input ber-border `#DDE3F0` font `Plus Jakarta Sans`.
  - Fokus input: `focus:border-[#EB8317] focus:ring-[#EB8317]/20`.
  - Tombol submit: Full-width Oren `#EB8317`.

#### 4. Simulasi Gadai (Interactive Calculator)
- Layout 2 kolom sejajar di atas background `#F4F6FF`:
  - **Kolom Input:** Judul `Readex Pro`, dropdown jenis barang dan input berat `Plus Jakarta Sans`, tombol *"Hitung"* Navy `#10375C` atau Oren `#EB8317`.
  - **Kartu Hasil Taksiran:** Background Navy `#10375C` dengan teks label `Plus Jakarta Sans text-white/80` dan estimasi pinjaman besar `Readex Pro / font-mono text-3xl font-bold text-[#F3C623] tabular-nums`.

#### 5. Pengajuan Gadai (Multi-step Form)
- **Stepper Progress:** Step aktif ditandai bulatan Navy `#10375C` dan bar progres Kuning `#F3C623`.
- **Dropzone Foto Barang:** Garis putus-putus `border-2 border-dashed border-[#DDE3F0] hover:border-[#EB8317]` dengan latar `#F4F6FF`.

#### 6. Dashboard Pelanggan
- **Header:** Sapaan *"Halo, Ana!"* menggunakan `Readex Pro text-xl text-[#0B192C]`.
- **Sidebar:** Latar Navy `#10375C`, menu aktif berlatar `#1B4977` dengan border kiri aksen Oren `#EB8317`.
- **Metric Cards:** Kartu putih ber-border tipis `#DDE3F0`, angka ringkasan menggunakan `font-mono font-bold text-2xl`.

---

### Bagian 2: UI Backend (Panel Admin & Petugas)

#### 7. Login Admin
- Tampilan kartu terpusat (*centered card*) dengan strip aksen atas Kuning `#F3C623` (4px).
- Judul *"Login Admin"* menggunakan `Readex Pro`, tombol login menggunakan Navy `#10375C`.

#### 8. Dashboard Admin
- **Sidebar Admin:** Full Navy `#10375C` vertikal dengan logo brand `Readex Pro` Kuning `#F3C623`.
- **3 Top Metric Cards:**
  - *Total Pelanggan:* Aksen emerald lembut.
  - *Total Transaksi:* Aksen `#EB8317`.
  - *Total Pendapatan:* Aksen `#F3C623` dengan nominal `font-mono font-bold text-[#0B192C]`.
- **Grafik Tren Transaksi:** Line chart dengan kurva Navy `#10375C` dan titik koordinat Kuning `#F3C623`.

#### 9, 10, 11. Manajemen Data (Pelanggan, Transaksi Gadai, Pembayaran Angsuran)
- **Header Actions:** Search bar `Plus Jakarta Sans` dengan border `#DDE3F0` dan tombol aksi `+ Tambah Data` (Navy `#10375C`).
- **Tabel Data:**
  - Header tabel: `bg-[#F4F6FF]` dengan label `Plus Jakarta Sans text-[#596A80] font-semibold uppercase text-xs`.
  - Sel Data: Teks nama memakai `Plus Jakarta Sans`, kode transaksi dan nominal rupiah wajib `font-mono tabular-nums`.

#### 12. Laporan Penjualan & Transaksi
- Filter kalender terintegrasi dengan tombol `+ Cetak Laporan` (Navy `#10375C`) dan badge export `PDF` merah coral.
- Baris total kumulatif paling bawah (*sticky summary*) berlatar `#F4F6FF` dengan angka nominal berfont `font-mono font-bold`.

---

## 5. STRICT ANTI-PATTERNS (Larangan Desain untuk AI)

1. **JANGAN mencampur font display ke dalam body text:** Dilarang memakai `Readex Pro` untuk paragraf panjang, label form kecil, atau teks isi tabel karena akan membuat antarmuka terasa kekanak-kanakan/terlalu bulat. Gunakan selalu `Plus Jakarta Sans` untuk kebutuhan fungsional tersebut.
2. **JANGAN merender angka nominal dengan font sans biasa:** Semua angka uang (`Rp ...`), nomor tiket, dan ID transaksi harus menggunakan `font-mono` dengan `tabular-nums` agar lebar karakter seragam dan mudah dibandingkan antarisian.
3. **JANGAN menggunakan background putih mentah `#FFFFFF` untuk seluruh halaman:** Jadikan kanvas `#F4F6FF` sebagai background dasar viewport, dan gunakan `#FFFFFF` hanya untuk permukaan kartu, modal, dan tabel.
4. **JANGAN membalik peran tombol konversi:** Tombol konversi nasabah (*Ajukan Gadai*, *Hitung*) harus memakai Oren `#EB8317`. Tombol manajemen struktural admin memakai Navy `#10375C`. Jangan gunakan Kuning `#F3C623` untuk teks tombol di atas latar putih karena kontrasnya tidak terbaca.
