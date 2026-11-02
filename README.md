# Temu Janji - AI Wedding Planner Platform

> **Menyatukan Hati, Menjaga Janji.**  
> Platform cerdas kurasi vendor pernikahan terpercaya berbasis AI sesuai anggaran impian calon pengantin dengan garansi proteksi escrow.

Implementasi desain dari **Google Stitch** (Project: *Temu Janji Wedding Planner* - ID: `18298776614424144306`) menggunakan arsitektur **Laravel 12 + Livewire 4 + Tailwind CSS**.

---

## 📸 5 Halaman Utama (Google Stitch UI Screens)

1. **Beranda (`/`)**
   - Hero banner dengan input kalkulasi cepat & preset anggaran (50 Jt, 80 Jt, 150 Jt).
   - Architectural floral arch frame dengan kartu rekomendasi unggulan.
   - *Trust strip*: 100+ Vendor Terverifikasi, 100% Sesuai Budget, Pembayaran Aman.
   - Panduan 3 langkah menuju hari impian.
   - Kurasi vendor mingguan terpopuler.
   - Eksplorasi 6 kategori layanan pernikahan.
   - *Brand statement* & *final call to action*.

2. **AI Wedding Planner (`/ai-planner`)**
   - Slider anggaran interaktif real-time (Rp 40 Jt - Rp 250 Jt+).
   - Pilihan jumlah tamu, kota lokasi (Jakarta, Bandung, Bali, Yogyakarta), tanggal pernikahan, dan konsep nuansa (*Rustic, Outdoor Garden, Modern Minimalist, Tradisional, Classic*).
   - Kalkulasi otomatis 3 skenario paket:
     - **Paket Hemat**: Esensi pernikahan dengan sisa cadangan dana untuk honeymoon.
     - **Paket Rekomendasi (Best Value)**: Paling direkomendasikan dengan vendor rating 4.9+.
     - **Paket Premium**: Sentuhan kemewahan ekstra dengan live carving station dan dokumentasi drone 4K.
   - Matriks perbandingan rinci (*side-by-side comparison table*).
   - Asisten konsultasi cerdas tanya jawab AI langsung di halaman planner.

3. **Katalog Vendor (`/vendor`)**
   - Pencarian real-time (nama vendor, kategori, atau kota).
   - Filter multi-parameter: Kategori, Rentang Anggaran, Kota, dan Rating Minimum (4.5+, 4.8+, 5.0).
   - Pengurutan: Paling Relevan, Rating Tertinggi, Harga Termurah, Harga Termahal.
   - Tombol favorit / bookmark interaktif.
   - Kartu profil vendor lengkap dengan tag garansi terverifikasi dan harga mulai.

4. **Detail Layanan - Harmoni Gourmet Banquet (`/vendor/{slug}`)**
   - Galeri foto editorial dengan *interactive thumbnail switcher*.
   - Detail spesifikasi kapasitas tamu, konsep menu, dan sesi free food tasting.
   - Pilihan tingkatan paket: *Paket Silver Elegance (300 Pax)*, *Paket Signature Gourmet (500 Pax)*, dan *Paket Royal Grandeur (800 Pax)*.
   - Kalender interaktif pengecekan ketersediaan tanggal acara.
   - *Stepper* penyesuaian jumlah tamu dan catatan khusus.
   - Ulasan terverifikasi dari pasangan pengantin.
   - Tombol pemesanan langsung terhubung ke proses checkout.

5. **Konfirmasi Pesanan & Checkout (`/checkout`)**
   - Indikator tahapan langkah (*Pilih Paket → Detail & Pembayaran → Escrow → Kunci Jadwal*).
   - Formulir data pemesan & kedua mempelai untuk kontrak digital resmi.
   - Detail acara pernikahan tersinkronisasi.
   - Pilihan metode pembayaran DP:
     - *Virtual Account (BCA, Mandiri, BNI, BRI)*
     - *QRIS Instant (GoPay, OVO, ShopeePay)*
     - *Transfer Bank Manual (BCA Giro Escrow)*
     - *Kartu Kredit & Cicilan 0%*
   - Input voucher / kode promo (`TEMUJANJI` diskon Rp 2.500.000).
   - Rincian kalkulasi: Total Paket, Diskon, Biaya Layanan Gratis, DP 30% Terkunci, dan Sisa Pelunasan 70%.
   - Ringkasan edukasi proteksi rekening escrow berlisensi.
   - Modal konfirmasi transaksi sukses dengan nomor registrasi unik (*#TJ-YYYYMMDD-XXXX*).

---

## 🛠️ Tech Stack & Desain

- **Backend**: Laravel 12 (PHP 8.2+)
- **Reaktivitas UI**: Livewire v4
- **Styling**: Tailwind CSS dengan custom tokens dari Google Stitch
- **Tipografi**: Playfair Display (Headlines) & Plus Jakarta Sans (Body)
- **Icons**: Google Material Symbols Outlined
- **Database**: MySQL (XAMPP / MariaDB)

---

## 💻 Panduan Instalasi Lokal

1. **Clone Repository**
   ```bash
   git clone https://github.com/skylark1894/temu_janji.git
   cd temu_janji
   ```

2. **Install Dependensi Composer**
   ```bash
   composer install
   ```

3. **Konfigurasi Environment**
   Salin file konfigurasi:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

   Pastikan database MySQL pada XAMPP telah aktif, kemudian sesuaikan file `.env`:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=temu_janji
   DB_USERNAME=root
   DB_PASSWORD=
   ```

4. **Migrasi & Seeding Data Awal**
   ```bash
   php artisan migrate --seed
   ```

5. **Jalankan Server Pengembangan**
   ```bash
   php artisan serve
   ```
   Aplikasi dapat diakses melalui browser pada: **http://127.0.0.1:8000**

---

## 📝 Lisensi
Proyek ini dibuat untuk keperluan demonstrasi dan implementasi UI/UX wedding planner. Seluruh aset grafis dan desain bersumber dari Google Stitch.
