# DineReserve — Sistem Reservasi Meja Restoran

**DineReserve** adalah aplikasi web reservasi meja untuk **satu restoran** berbasis Laravel (PHP 8.3+, kompatibel dengan struktur Laravel 12/13), Blade, dan Bootstrap 5. Dilengkapi mekanisme **pembayaran DP (Down Payment) manual** dengan upload bukti transfer/QRIS serta verifikasi oleh Admin sebelum reservasi dikonfirmasi.

> Catatan: Aplikasi ini fokus pada **reservasi meja restoran**. Katalog menu hanya berfungsi sebagai informasi makanan/minuman (bukan keranjang belanja/checkout).

---

## Fitur Utama

### Pengunjung & Pelanggan
- **Halaman Publik:** Home, Katalog Menu (filter kategori & pencarian), Detail Menu, About Us, Contact.
- **Autentikasi:** Registrasi & Login pelanggan terpisah dari portal admin (role dikunci otomatis ke `customer`).
- **Reservasi Meja:** Cek ketersediaan meja sesuai tanggal, jam operasional, durasi, dan jumlah tamu.
- **Pembayaran DP:** Melihat nominal DP, nomor rekening/QRIS restoran, mengunggah bukti bayar (JPG/PNG/WEBP/PDF maks. 2 MB), serta upload ulang jika bukti ditolak.
- **Reservasi Saya & Profil:** Melihat daftar/detail reservasi, riwayat status, pembatalan sesuai batas jam sebelum kedatangan, serta pembaruan profil & password.

### Administrator
- **Portal Login Admin Terpisah:** Hanya dapat diakses akun dengan role `admin`.
- **Dashboard Admin:** Ringkasan statistik, grafik reservasi 7 hari terakhir & distribusi status (Chart.js), daftar reservasi terbaru.
- **Master Data (CRUD):** Kategori Menu (toggle aktif/nonaktif), Katalog Menu (dengan upload gambar), Meja Restoran, dan Fitur Meja.
- **Manajemen Reservasi & Verifikasi DP:** Filter/pencarian, verifikasi atau tolak bukti DP, ubah status (`confirmed`, `seated`, `completed`, `cancelled`, `rejected`) dengan validasi transisi & audit trail.
- **Manajemen Pelanggan & Laporan:** Daftar pelanggan + riwayat reservasi, laporan berdasarkan rentang tanggal/status, meja populer, total DP terverifikasi, dan cetak laporan.
- **Pengaturan Restoran:** Nama, deskripsi, kontak, jam operasional, durasi reservasi standar, nominal DP, data rekening bank, upload gambar QRIS, dan kebijakan pembatalan.

---

## Teknologi & Library Eksternal

| Komponen | Kegunaan | Cara Pemuatan |
| --- | --- | --- |
| **Laravel 13.17 / PHP 8.3+** | Framework backend MVC (`bootstrap/app.php` style Laravel 13) | Composer |
| **MySQL / SQLite** | Database relasional | Konfigurasi `.env` |
| **Bootstrap 5.3.3** | Layout & komponen UI responsif | CDN |
| **Font Awesome 6.5.2** | Ikon antarmuka | CDN |
| **SweetAlert2 v11** | Alert sukses/error dan konfirmasi aksi | CDN |
| **Flatpickr** | Date picker pada form reservasi | CDN |
| **DataTables 1.13.8** | Pencarian, sorting, pagination tabel admin | CDN |
| **Chart.js 4.4.3** | Grafik tren & distribusi status di dashboard admin | CDN |

*Catatan: Karena library frontend dimuat via CDN, koneksi internet diperlukan saat membuka halaman.*

---

## Akun Demo Development

Ganti seluruh password ini sebelum digunakan di lingkungan produksi.

- **Admin:** `admin@dinereserve.test` / `Admin12345!` (Login di `/admin/login`)
- **Customer 1:** `budi@example.com` / `Customer123!` (Login di `/customer/login`)
- **Customer 2:** `siti@example.com` / `Customer123!` (Login di `/customer/login`)

---

## Cara Instalasi & Menjalankan

```powershell
# 1. Install dependency (jika baru clone)
composer install

# 2. Salin .env jika belum ada & generate key
cp .env.example .env
php artisan key:generate

# 3. Konfigurasi database di .env
# Untuk SQLite (default cepat):
#   DB_CONNECTION=sqlite
# Untuk MySQL (Laragon):
#   DB_CONNECTION=mysql
#   DB_HOST=127.0.0.1
#   DB_PORT=3306
#   DB_DATABASE=dinereserve
#   DB_USERNAME=root
#   DB_PASSWORD=

# 4. Jalankan migration & seeder
php artisan migrate:fresh --seed

# 5. Buat symbolic link storage untuk upload gambar menu, QRIS, & bukti DP
php artisan storage:link

# 6. Jalankan server development
php artisan serve
```

---

## Aturan Bisnis Reservasi & Anti Double Booking

1. Tanggal/jam reservasi tidak boleh di masa lalu dan wajib berada di dalam jam operasional restoran (zona waktu `Asia/Jakarta`).
2. Meja dengan status `maintenance` atau `inactive` tidak dapat dipesan.
3. Jumlah tamu tidak boleh melebihi kapasitas meja.
4. Rumus benturan waktu (*overlap*): `new_start < existing_end AND new_end > existing_start`.
   - Status yang memblokir meja: `pending`, `confirmed`, `seated`.
   - Reservasi berurutan tepat saat reservasi sebelumnya selesai (mis. selesai 14:00, berikutnya mulai 14:00) diperbolehkan.
5. Pembuatan reservasi dijalankan di dalam `DB::transaction()` dengan `lockForUpdate()` pada baris meja untuk mencegah *race condition / double booking*.
6. Reservasi tidak dapat dikonfirmasi (`confirmed`) sebelum bukti DP diverifikasi admin (`verified`).

---

## ERD (Entity Relationship Diagram)

```mermaid
erDiagram
    USERS ||--o{ RESERVATIONS : "membuat"
    USERS ||--o{ PAYMENTS : "memverifikasi"
    USERS ||--o{ RESERVATION_STATUS_HISTORIES : "mengubah"
    CATEGORIES ||--o{ MENUS : "memiliki"
    DINING_TABLES ||--o{ RESERVATIONS : "digunakan"
    DINING_TABLES }o--o{ TABLE_FEATURES : "memiliki"
    RESERVATIONS ||--o{ PAYMENTS : "membayar_dp"
    RESERVATIONS ||--o{ RESERVATION_STATUS_HISTORIES : "mencatat_riwayat"
```

---

## Menjalankan Automated Test

```powershell
php artisan test
```

Test mencakup halaman publik, registrasi/login, pembatasan role admin vs customer, CRUD menu & validasi harga negatif, pembuatan reservasi, upload bukti DP, verifikasi admin, pencegahan overlap, batas kapasitas, meja maintenance, pembatasan kepemilikan, dan transisi status tidak valid.

---

## Checklist Delapan Persyaratan Tugas

| No | Persyaratan | Bukti Implementasi | Status |
| --- | --- | --- | --- |
| 1 | Framework minimal Laravel | Laravel 13.17 (`composer.json`, struktur `bootstrap/app.php`) | Terpenuhi |
| 2 | Plugin/library eksternal | Bootstrap 5, SweetAlert2, DataTables, Flatpickr, Chart.js, Font Awesome | Terpenuhi |
| 3 | Arsitektur MVC | `app/Models`, `app/Http/Controllers`, `resources/views`, `app/Services/ReservationService.php` | Terpenuhi |
| 4 | Coding guidelines | Validasi server-side, relasi Eloquent, konvensi penamaan & komentar jelas | Terpenuhi |
| 5 | UI minimum | Home, Menu, Reservasi (+DP), Login/Register Customer, Login Admin, Dashboard, CRUD Menu | Terpenuhi |
| 6 | Dokumentasi program | `README.md`, ERD Mermaid, PHPDoc & komentar blok logika penting | Terpenuhi |
| 7 | Database | 10 migration relasional, FK, index, unique constraint, seeder lengkap | Terpenuhi |
| 8 | Tidak ada error | Diverifikasi dengan `php artisan migrate:fresh --seed`, `route:list`, dan `php artisan test` | Terverifikasi |
