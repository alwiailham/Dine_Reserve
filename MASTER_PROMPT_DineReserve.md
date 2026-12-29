# MASTER PROMPT --- PEMBANGUNAN SISTEM RESERVASI RESTORAN DINERESERVE

## Laravel 12 · MySQL · Blade · Bootstrap 5

> **Instruksi utama untuk AI coding:** Bangun aplikasi ini secara
> bertahap, konsisten, dan dapat dijalankan. Jangan hanya memberikan
> contoh atau pseudocode. Hasilkan kode lengkap untuk setiap file yang
> dibuat atau diubah. Jangan melompat ke tahap berikutnya sebelum tahap
> saat ini dapat dijalankan dan diverifikasi. Jika ada keputusan teknis
> yang belum ditentukan, gunakan keputusan default yang tercantum dalam
> dokumen ini dan jelaskan asumsi tersebut.

------------------------------------------------------------------------

# 1. PERAN AI DAN TUJUAN

Bertindaklah sebagai **Senior Laravel Developer, System Analyst,
Database Designer, dan UI/UX Designer**.

Bangun aplikasi web bernama **DineReserve**, yaitu sistem reservasi meja
untuk **satu restoran**. Sistem ini digunakan pelanggan untuk melihat
informasi dan menu restoran, memeriksa ketersediaan meja, serta
melakukan reservasi. Admin mengelola data restoran dan seluruh proses
reservasi.

Aplikasi harus benar-benar berjalan, memiliki struktur kode yang rapi,
aman, responsif, dan mudah dipahami oleh mahasiswa yang sedang
mengerjakan tugas kuliah.

Jangan mengubah ruang lingkup menjadi platform multi-restoran. Jangan
menambahkan fitur pemesanan makanan, keranjang, checkout makanan, atau
delivery. Menu hanya berfungsi sebagai katalog informasi
makanan/minuman. Fitur utama aplikasi adalah **reservasi meja
restoran**.

# 2. PERSYARATAN TUGAS YANG WAJIB DIPENUHI

Pastikan seluruh delapan persyaratan berikut terpenuhi:

1.  **Framework:** menggunakan framework minimal Laravel. Proyek ini
    wajib menggunakan Laravel 12.
2.  **Plugin/library eksternal:** gunakan beberapa library atau plugin
    yang bukan bawaan Laravel, dan benar-benar integrasikan ke aplikasi.
3.  **Arsitektur:** ikuti arsitektur MVC Laravel dengan pemisahan
    tanggung jawab yang jelas.
4.  **Pedoman coding:** gunakan variabel, fungsi, percabangan,
    perulangan, array, validasi, relasi, dan penamaan yang konsisten
    serta mudah dibaca.
5.  **Antarmuka minimum:** harus tersedia Home, katalog menu, halaman
    reservasi pelanggan, login admin, login pelanggan, registrasi
    pelanggan, dashboard admin, serta CRUD menu.
6.  **Dokumentasi program:** berikan komentar yang menjelaskan fungsi,
    variabel penting, dan blok logika yang tidak langsung jelas.
    Komentar harus informatif, bukan memenuhi setiap baris dengan
    komentar berulang.
7.  **Database:** gunakan database relasional MySQL dengan migration,
    foreign key, index, dan relasi yang tepat.
8.  **Bebas error:** aplikasi harus dapat di-install, dijalankan,
    dimigrasikan, dan diuji tanpa error. Jangan mengklaim bebas error
    sebelum melakukan pemeriksaan atau memberikan langkah verifikasi
    yang dapat dijalankan.

# 3. KEPUTUSAN TEKNOLOGI DAN BATASAN

Gunakan konfigurasi berikut:

-   Project: `DineReserve`
-   Framework: Laravel 12
-   Bahasa backend: PHP sesuai persyaratan Laravel 12
-   Database: MySQL
-   Frontend: Blade + Bootstrap 5
-   JavaScript: JavaScript biasa seperlunya
-   Arsitektur: MVC, dengan Service Class untuk logika bisnis yang
    kompleks
-   Authentication: Laravel session authentication
-   Role: `admin` dan `customer`
-   Satu restoran saja
-   Satu reservasi hanya untuk satu meja
-   Zona waktu aplikasi: `Asia/Jakarta`
-   Mata uang: Rupiah (IDR)
-   Bahasa antarmuka: Bahasa Indonesia, kecuali nama menu atau istilah
    yang memang lebih sesuai dalam bahasa Inggris.

**Ketentuan khusus Laravel 12:** - Jangan menggunakan
`app/Http/Kernel.php`. - Pendaftaran alias middleware dilakukan di
`bootstrap/app.php`. - Ikuti struktur dan API Laravel 12 yang
sebenarnya. - Jangan memberikan instruksi yang hanya berlaku untuk
Laravel versi lama. - Gunakan route name secara konsisten. - Gunakan
Form Request untuk validasi jika validasinya cukup kompleks. - Gunakan
CSRF protection, mass-assignment protection, authorization, dan Eloquent
relationship dengan benar.

# 4. KONSEP DAN DESAIN APLIKASI

## 4.1 Nama dan identitas

Nama aplikasi: **DineReserve**

Deskripsi singkat: Sistem reservasi meja restoran yang memudahkan
pelanggan menemukan menu, memilih jadwal, dan memesan meja secara
online.

## 4.2 Gaya desain UI

Gunakan gaya **Modern Minimalist Restaurant**, bukan desain
mewah/luxury.

Palet warna:

  Elemen             Warna
  ------------------ -----------
  Primary            `#2E7D32`
  Secondary/accent   `#F59E0B`
  Background         `#F8FAFC`
  Text               `#1E293B`
  Card               `#FFFFFF`
  Border             `#E2E8F0`

Panduan desain: - Tampilan bersih, modern, sederhana, dan profesional. -
Background dominan putih atau abu-abu sangat muda. - Warna hijau untuk
tombol utama dan status positif. - Warna oranye untuk aksen, informasi
penting, dan penanda tertentu. - Gunakan card dengan radius yang wajar
dan shadow halus. - Gunakan tipografi yang mudah dibaca. - Gunakan
gambar makanan yang relevan dan berkualitas. - Layout harus responsif
untuk desktop, tablet, dan ponsel. - Hindari warna emas, dominasi hitam,
ornamen berlebihan, dan gaya luxury. - Gunakan komponen UI yang
konsisten di seluruh halaman. - Sediakan empty state, loading state,
pesan sukses, dan pesan error.

## 4.3 Navigasi pelanggan

Sebelum login: - Home - Menu - About Us - Contact - Login - Register

Setelah login: - Home - Menu - Reservasi Saya - Profil - Logout

Tombol reservasi harus mengarahkan pengguna yang belum login ke halaman
login pelanggan, lalu setelah login pengguna dapat melanjutkan proses
reservasi dengan aman.

## 4.4 Halaman pelanggan

Buat halaman berikut:

1.  **Home**
    -   Hero section dengan foto restoran/makanan.
    -   Deskripsi singkat restoran.
    -   Tombol Lihat Menu dan Reservasi Meja.
    -   Menu unggulan.
    -   Keunggulan restoran.
    -   Informasi jam operasional dan kontak.
    -   Footer.
2.  **Menu**
    -   Daftar kategori.
    -   Daftar menu makanan/minuman.
    -   Gambar, nama, deskripsi, dan harga.
    -   Filter kategori dan pencarian sederhana.
    -   Menu yang tidak tersedia diberi label dan tidak ditampilkan
        sebagai tersedia.
3.  **Detail Menu**
    -   Foto menu.
    -   Nama, kategori, deskripsi, dan harga.
    -   Status ketersediaan.
4.  **About Us**
    -   Informasi dan deskripsi restoran.
5.  **Contact**
    -   Alamat, nomor telepon, email, jam operasional, dan tautan peta
        jika tersedia.
    -   Jangan mengarang alamat atau nomor telepon nyata. Gunakan data
        pengaturan yang dapat diisi admin atau placeholder yang jelas.
6.  **Login Pelanggan**
    -   Email.
    -   Password.
    -   Show/hide password.
    -   Remember me.
    -   Tombol login.
    -   Link ke registrasi.
    -   Validasi dan pesan error.
7.  **Register Pelanggan**
    -   Nama lengkap.
    -   Email.
    -   Nomor telepon.
    -   Password.
    -   Konfirmasi password.
    -   Validasi email unik dan password yang memadai.
8.  **Buat Reservasi**
    -   Tanggal reservasi.
    -   Jam mulai.
    -   Durasi atau jam selesai yang dihitung sesuai aturan restoran.
    -   Jumlah tamu.
    -   Pilihan meja yang tersedia.
    -   Ringkasan reservasi.
    -   Konfirmasi sebelum menyimpan.
    -   Tampilkan pesan jika tidak ada meja yang sesuai.
9.  **Reservasi Saya**
    -   Daftar reservasi milik pelanggan yang sedang login.
    -   Kode booking, tanggal, waktu, jumlah tamu, nomor meja, dan
        status.
    -   Detail reservasi.
    -   Pembatalan sesuai aturan yang ditetapkan.
    -   Pelanggan tidak boleh melihat atau mengubah reservasi milik
        pelanggan lain.
10. **Profil**
    -   Melihat dan mengubah nama serta nomor telepon.
    -   Perubahan email harus divalidasi agar tetap unik.
    -   Perubahan password melalui form tersendiri.

# 5. HALAMAN DAN FITUR ADMIN

Admin memiliki halaman login terpisah dari login pelanggan. Keduanya
tetap menggunakan tabel `users` yang sama dan dibedakan melalui kolom
`role`.

## 5.1 Admin login

-   Email dan password.
-   Validasi.
-   Pesan login gagal.
-   Setelah login, pastikan role adalah `admin`.
-   Customer tidak boleh masuk ke dashboard admin.
-   Admin tidak boleh diarahkan ke dashboard pelanggan.

## 5.2 Dashboard admin

Tampilkan ringkasan: - Total reservasi. - Reservasi hari ini. -
Reservasi menunggu konfirmasi. - Reservasi dikonfirmasi. - Total
pelanggan. - Jumlah meja aktif. - Grafik reservasi berdasarkan
periode. - Daftar reservasi terbaru.

Gunakan Chart.js untuk grafik bila memungkinkan.

## 5.3 Manajemen kategori

Admin dapat: - Melihat kategori. - Menambah kategori. - Mengubah
kategori. - Menghapus kategori dengan aturan aman. -
Mengaktifkan/menonaktifkan kategori.

## 5.4 Manajemen menu

Admin dapat melakukan CRUD lengkap: - Tambah menu. - Lihat daftar
menu. - Detail menu. - Edit menu. - Hapus menu. - Upload gambar. -
Mengatur kategori. - Mengatur harga. - Mengatur status tersedia/tidak
tersedia. - Validasi file gambar, ukuran, dan tipe file. - Simpan gambar
di storage Laravel dan gunakan symbolic link `storage:link`. - Jangan
menyimpan file upload dengan nama asli yang berisiko bentrok.

## 5.5 Manajemen meja

Admin dapat: - Menambah meja. - Mengubah nomor meja. - Mengatur
kapasitas. - Mengatur lokasi (Indoor, Outdoor, atau VIP). - Mengatur
status meja (available, maintenance, inactive). - Melihat fitur meja.

Nomor meja harus unik, misalnya T01, T02, T03.

## 5.6 Fitur meja

Admin dapat mengelola fitur meja, misalnya: - Dekat jendela. - Dekat
panggung. - Area outdoor. - Ruang privat. - Akses kursi roda.

Fitur meja bersifat opsional dan dapat dihubungkan ke beberapa meja.

## 5.7 Manajemen reservasi

Admin dapat: - Melihat seluruh reservasi. - Mencari berdasarkan kode
booking atau nama pelanggan. - Memfilter berdasarkan tanggal dan
status. - Melihat detail reservasi. - Mengonfirmasi reservasi. - Menolak
reservasi dengan alasan. - Menandai pelanggan telah datang/duduk. -
Menandai reservasi selesai. - Membatalkan reservasi sesuai aturan. -
Melihat riwayat perubahan status.

## 5.8 Manajemen pelanggan

Admin dapat: - Melihat daftar pelanggan. - Mencari pelanggan. - Melihat
detail pelanggan dan riwayat reservasinya. - Tidak boleh melihat
password dalam bentuk asli.

## 5.9 Laporan

Sediakan laporan sederhana: - Reservasi berdasarkan rentang tanggal. -
Reservasi berdasarkan status. - Meja yang sering digunakan. - Jumlah
pelanggan. - Ringkasan statistik.

Sediakan filter tanggal dan tampilan yang mudah dibaca. Fitur export
boleh ditambahkan setelah fitur inti stabil.

## 5.10 Pengaturan restoran

Admin dapat mengatur: - Nama restoran. - Deskripsi. - Alamat. - Nomor
telepon. - Email. - Jam operasional. - Durasi standar reservasi. -
Aturan pembatalan. - Informasi lain yang ditampilkan pada halaman
publik.

# 6. ATURAN BISNIS RESERVASI

Implementasikan aturan berikut secara konsisten di backend. Validasi
frontend hanya untuk kenyamanan; backend tetap menjadi sumber kebenaran.

1.  Pengguna harus login sebagai `customer` untuk membuat reservasi.
2.  Satu reservasi hanya menggunakan satu meja.
3.  Jumlah tamu tidak boleh melebihi kapasitas meja.
4.  Tanggal reservasi tidak boleh berada di masa lalu.
5.  Jam reservasi harus berada dalam jam operasional restoran.
6.  Meja dengan status `maintenance` atau `inactive` tidak dapat
    dipesan.
7.  Meja tidak boleh memiliki dua reservasi aktif yang waktunya
    bertabrakan.
8.  Reservasi berurutan diperbolehkan jika waktu sebelumnya berakhir
    tepat saat reservasi berikutnya dimulai.
9.  Pelanggan hanya dapat melihat dan membatalkan reservasi miliknya
    sendiri.
10. Admin dapat melihat dan mengelola semua reservasi.
11. Setiap reservasi memiliki `booking_code` unik dan mudah dibaca,
    misalnya `DR-2026-XXXXXX`.
12. Semua perubahan status penting dicatat dalam tabel riwayat.
13. Gunakan database transaction saat membuat reservasi.
14. Lakukan pemeriksaan ulang ketersediaan meja di dalam transaction
    untuk mengurangi risiko double booking akibat dua pengguna memesan
    secara bersamaan.
15. Jangan hanya mengandalkan dropdown meja yang dikirim dari browser.
    Periksa ulang kapasitas, status meja, dan benturan jadwal di server.
16. Gunakan validasi tanggal dan waktu yang konsisten dengan zona waktu
    `Asia/Jakarta`.

## 6.1 Pemeriksaan benturan jadwal

Dua rentang waktu bertabrakan jika:

`new_start < existing_end AND new_end > existing_start`

Dengan aturan ini, reservasi yang berakhir pukul 12.00 tidak bertabrakan
dengan reservasi berikutnya yang dimulai pukul 12.00.

Status yang dianggap masih memblokir meja: - `pending` - `confirmed` -
`seated`

Status yang tidak lagi memblokir meja: - `completed` - `cancelled` -
`rejected` - `expired`

Jika menggunakan status `pending`, tentukan apakah status tersebut
otomatis kedaluwarsa setelah batas waktu tertentu. Jika fitur
kedaluwarsa otomatis belum dibuat, jelaskan keterbatasannya dan jangan
mengklaim ada proses otomatis.

## 6.2 Keputusan pembayaran (DP wajib sebelum konfirmasi admin)

**Reservasi wajib melalui pembayaran DP (Down Payment) terlebih dahulu
sebelum admin melakukan konfirmasi.** Pembayaran DP dilakukan secara
manual melalui transfer/QRIS dengan upload bukti pembayaran, lalu admin
memverifikasi bukti DP dan mengonfirmasi atau menolak reservasi.

-   Pelanggan membuat reservasi terlebih dahulu (status awal:
    `pending`, menunggu upload bukti DP atau verifikasi admin).
-   Pelanggan melihat nominal DP serta informasi rekening/QRIS restoran
    yang dikelola admin di pengaturan restoran.
-   Pelanggan mengunggah bukti pembayaran DP (gambar/PDF dengan validasi
    MIME, ukuran file, dan nama file aman di `storage:link`).
-   Admin memverifikasi bukti DP pada halaman detail reservasi, lalu
    mengonfirmasi (`confirmed`) atau menolak (`rejected`) disertai
    alasan/catatan.
-   Sediakan tabel `payments` untuk mencatat nominal DP, metode
    pembayaran, nama pengirim, bukti transfer, status pembayaran
    (`unpaid`, `waiting_verification`, `verified`, `rejected`), waktu
    verifikasi, dan admin yang memverifikasi.
-   Jangan membuat integrasi payment gateway eksternal otomatis kecuali
    diminta di kemudian hari; fokus pada transfer manual + upload bukti +
    verifikasi admin.
-   Jangan membocorkan file bukti pembayaran ke publik secara bebas jika
    tidak diperlukan, atau simpan dengan path aman dan tervalidasi.

# 7. STATUS RESERVASI

Gunakan status berikut:

  -----------------------------------------------------------------------
  Status                              Arti
  ----------------------------------- -----------------------------------
  `pending`                           Reservasi baru, menunggu
                                      pembayaran DP / verifikasi admin

  `confirmed`                         DP telah diverifikasi dan reservasi
                                      dikonfirmasi admin

  `seated`                            Pelanggan sudah datang dan
                                      menempati meja

  `completed`                         Reservasi selesai

  `cancelled`                         Reservasi dibatalkan

  `rejected`                          Reservasi ditolak admin

  `expired`                           Reservasi kedaluwarsa, hanya jika
                                      mekanisme expiry benar-benar
                                      diterapkan
  -----------------------------------------------------------------------

Buat aturan transisi status. Hindari perubahan status yang tidak masuk
akal, misalnya reservasi `completed` kembali menjadi `pending`. Validasi
transisi dilakukan di backend, bukan hanya menyembunyikan tombol di UI.

# 8. DESAIN DATABASE

Gunakan MySQL dan Laravel migrations. Buat ERD atau penjelasan relasi
sebelum membuat migration.

Untuk implementasi awal, gunakan tabel berikut:

## 8.1 `users`

Kolom minimum: - `id` - `name` - `email` (unique) - `phone` (nullable
jika diperlukan, tetapi idealnya diisi saat registrasi) - `password` -
`role` (`admin` atau `customer`) - `email_verified_at` jika menggunakan
fitur verifikasi - `remember_token` - timestamps

Password harus di-hash menggunakan fasilitas Laravel. Jangan pernah
menyimpan password plaintext.

## 8.2 `categories`

-   `id`
-   `name`
-   `description` nullable
-   `is_active` boolean
-   timestamps

## 8.3 `menus`

-   `id`
-   `category_id` foreign key
-   `name`
-   `description` nullable
-   `price` decimal(12,2)
-   `image` nullable
-   `availability` (`available`, `unavailable`)
-   timestamps

## 8.4 `dining_tables`

-   `id`
-   `table_number` unique
-   `capacity`
-   `location` (Indoor, Outdoor, VIP, atau nilai lain yang dikelola
    konsisten)
-   `status` (`available`, `maintenance`, `inactive`)
-   timestamps

## 8.5 `table_features`

-   `id`
-   `name` unique
-   `description` nullable
-   timestamps

## 8.6 `dining_table_features`

Tabel pivot many-to-many: - `id` atau composite key yang sesuai -
`dining_table_id` foreign key - `table_feature_id` foreign key - unique
gabungan `dining_table_id` dan `table_feature_id`

## 8.7 `reservations`

-   `id`
-   `user_id` foreign key
-   `dining_table_id` foreign key
-   `booking_code` unique
-   `reservation_date` date
-   `start_time` time
-   `end_time` time
-   `guest_count` unsigned integer
-   `dp_amount` decimal(12,2) (nominal DP yang harus dibayar saat
    reservasi dibuat)
-   `status`
-   `customer_notes` nullable
-   `admin_notes` nullable
-   timestamps

## 8.7.1 `payments` (Pembayaran DP)

-   `id`
-   `reservation_id` foreign key (unique untuk 1 pembayaran DP per
    reservasi, atau relasi hasMany jika mendukung upload ulang)
-   `amount` decimal(12,2)
-   `payment_method` (mis. `bank_transfer`, `qris`, `e_wallet`)
-   `sender_name` nullable
-   `proof_image` nullable (path file bukti transfer di storage)
-   `payment_status` (`unpaid`, `waiting_verification`, `verified`,
    `rejected`)
-   `paid_at` timestamp nullable
-   `verified_by` foreign key ke `users` nullable
-   `verified_at` timestamp nullable
-   `verification_notes` nullable
-   timestamps

## 8.8 `reservation_status_histories`

-   `id`
-   `reservation_id` foreign key
-   `changed_by` foreign key ke `users`, nullable jika perubahan sistem
    otomatis
-   `old_status` nullable untuk status awal
-   `new_status`
-   `notes` nullable
-   timestamps

## 8.9 `restaurant_settings`

-   `id`
-   `restaurant_name`
-   `description` nullable
-   `address` nullable
-   `phone` nullable
-   `email` nullable
-   `opening_time`
-   `closing_time`
-   `reservation_duration_minutes`
-   `dp_amount` decimal(12,2) (nominal DP standar per reservasi)
-   `bank_name` nullable
-   `bank_account_number` nullable
-   `bank_account_holder` nullable
-   `cancellation_policy` nullable
-   timestamps

Jika jam operasional berbeda untuk setiap hari, buat tabel
`restaurant_operating_hours` dengan kolom hari, jam buka, jam tutup, dan
status buka. Pilih satu desain yang benar-benar diterapkan; jangan
membuat dua sumber jam operasional yang saling bertentangan.

## 8.10 Relasi utama

-   User memiliki banyak Reservation.
-   Reservation dimiliki satu User.
-   DiningTable memiliki banyak Reservation.
-   Reservation menggunakan satu DiningTable.
-   Category memiliki banyak Menu.
-   Menu dimiliki satu Category.
-   DiningTable memiliki banyak TableFeature.
-   TableFeature memiliki banyak DiningTable.
-   Reservation memiliki satu atau banyak Payment (pencatatan DP).
-   Payment dimiliki satu Reservation.
-   User (admin) dapat memverifikasi banyak Payment.
-   Reservation memiliki banyak ReservationStatusHistory.
-   ReservationStatusHistory dimiliki satu Reservation.
-   User dapat menjadi pihak yang mengubah banyak
    ReservationStatusHistory.

Gunakan foreign key, index, on-delete behavior, dan Eloquent
relationship dengan benar. Hindari penghapusan data historis yang
menyebabkan riwayat reservasi hilang. Jelaskan kebijakan penghapusan
kategori, menu, meja, dan pengguna.

# 9. LIBRARY / PLUGIN EKSTERNAL

Gunakan library eksternal yang relevan dan benar-benar terintegrasi.
Minimal pilih beberapa dari daftar berikut:

1.  **Bootstrap 5** --- layout dan komponen UI responsif.
2.  **SweetAlert2** --- notifikasi sukses/gagal dan konfirmasi
    hapus/batal.
3.  **DataTables** --- pencarian, sorting, dan pagination tabel admin.
4.  **Flatpickr** --- pemilih tanggal/waktu reservasi, jika sesuai.
5.  **Chart.js** --- grafik pada dashboard.
6.  **Font Awesome** --- ikon antarmuka.

Ketentuan: - Tentukan cara pemasangan (npm atau CDN) dan versi yang
digunakan. - Jangan memasang library yang tidak dipakai. - Pastikan
library dapat dimuat saat aplikasi berjalan. - Hindari konflik versi
JavaScript. - Catat seluruh library eksternal dalam README beserta
fungsi penggunaannya. - Jika memakai CDN, jelaskan bahwa koneksi
internet dibutuhkan untuk memuat asset tersebut. - Jangan mengklaim
library telah terintegrasi jika hanya disebutkan tetapi tidak digunakan
pada halaman.

# 10. STRUKTUR KODE YANG DIHARAPKAN

Gunakan struktur Laravel yang wajar. Struktur berikut merupakan panduan
dan boleh disesuaikan selama tetap mengikuti Laravel MVC.

``` text
app/
├── Http/
│   ├── Controllers/
│   │   ├── Auth/
│   │   │   ├── CustomerAuthController.php
│   │   │   └── AdminAuthController.php
│   │   ├── Admin/
│   │   │   ├── DashboardController.php
│   │   │   ├── CategoryController.php
│   │   │   ├── MenuController.php
│   │   │   ├── DiningTableController.php
│   │   │   ├── TableFeatureController.php
│   │   │   ├── ReservationController.php
│   │   │   ├── CustomerController.php
│   │   │   ├── ReportController.php
│   │   │   └── SettingController.php
│   │   └── Customer/
│   │       ├── HomeController.php
│   │       ├── MenuController.php
│   │       ├── ReservationController.php
│   │       └── ProfileController.php
│   ├── Middleware/
│   │   └── RoleMiddleware.php
│   └── Requests/
├── Models/
│   ├── User.php
│   ├── Category.php
│   ├── Menu.php
│   ├── DiningTable.php
│   ├── TableFeature.php
│   ├── Reservation.php
│   ├── Payment.php
│   ├── ReservationStatusHistory.php
│   └── RestaurantSetting.php
└── Services/
    └── ReservationService.php

resources/views/
├── layouts/
│   ├── customer.blade.php
│   └── admin.blade.php
├── components/
├── auth/
│   ├── customer-login.blade.php
│   ├── customer-register.blade.php
│   └── admin-login.blade.php
├── customer/
│   ├── home.blade.php
│   ├── about.blade.php
│   ├── contact.blade.php
│   ├── menus/
│   ├── reservations/
│   └── profile/
└── admin/
    ├── dashboard/
    ├── categories/
    ├── menus/
    ├── tables/
    ├── table-features/
    ├── reservations/
    ├── customers/
    ├── reports/
    └── settings/
```

Buat controller yang fokus pada satu tanggung jawab. Gunakan
`ReservationService` untuk logika pemeriksaan ketersediaan, pembuatan
reservasi, dan perubahan status yang kompleks. Jangan menaruh seluruh
logika aplikasi di controller atau Blade.

# 11. AUTHENTICATION DAN AUTHORIZATION

Implementasikan autentikasi yang aman.

-   Satu tabel `users` dengan role `admin` dan `customer`.
-   Halaman login pelanggan dan admin terpisah.
-   Registrasi publik hanya menghasilkan role `customer`.
-   Pengguna tidak boleh memilih atau mengirim role `admin` melalui form
    registrasi.
-   Buat admin awal melalui seeder, bukan registrasi publik.
-   Hash password.
-   Regenerate session setelah login.
-   Logout harus menghapus session dan regenerate CSRF token sesuai
    praktik Laravel.
-   Gunakan middleware `auth` dan middleware role.
-   Daftarkan alias middleware role di `bootstrap/app.php` sesuai
    Laravel 12.
-   Terapkan authorization/policy atau pemeriksaan kepemilikan untuk
    data reservasi.
-   Gunakan route group dengan prefix dan name yang jelas.
-   Cegah akses langsung ke URL admin oleh customer.
-   Cegah pelanggan mengubah ID reservasi di URL untuk mengakses data
    pengguna lain.

Buat seeder admin dengan kredensial development yang jelas dan instruksi
untuk mengganti password. Jangan menanam kredensial produksi ke
repository.

# 12. ROUTE DAN ALUR NAVIGASI

Rancang route dengan penamaan konsisten, misalnya:

-   Public: `/`, `/menus`, `/menus/{menu}`, `/about`, `/contact`
-   Customer auth: `/customer/login`, `/customer/register`,
    `/customer/logout`
-   Admin auth: `/admin/login`, `/admin/logout`
-   Customer area: `/customer/reservations`,
    `/customer/reservations/create`,
    `/customer/reservations/{reservation}`, `/customer/profile`
-   Admin area: `/admin/dashboard`, `/admin/categories`, `/admin/menus`,
    `/admin/tables`, `/admin/reservations`, `/admin/customers`,
    `/admin/reports`, `/admin/settings`

Ini adalah pola URL yang disarankan, bukan alasan untuk membuat route
duplikat. Pastikan route name, middleware, HTTP method, controller, dan
Blade view saling cocok.

# 13. VALIDASI, KEAMANAN, DAN KUALITAS

Wajib terapkan:

-   Validasi seluruh input dari server.
-   Gunakan `$fillable` atau `$guarded` dengan aman.
-   Escape output Blade secara default.
-   Jangan menggunakan `{!! !!}` untuk input pengguna tanpa sanitasi
    yang benar-benar diperlukan.
-   Lindungi form dengan CSRF.
-   Validasi upload gambar berdasarkan MIME/type dan ukuran.
-   Jangan menerima nama file upload sebagai path penyimpanan.
-   Gunakan pagination untuk tabel data.
-   Gunakan eager loading untuk menghindari N+1 query.
-   Tangani data kosong dengan baik.
-   Gunakan transaction untuk proses yang harus atomik.
-   Jangan mengirim password atau data sensitif ke view.
-   Jangan mempercayai harga, role, status, kapasitas, atau ketersediaan
    yang dikirim dari browser.
-   Berikan pesan validasi yang jelas dalam Bahasa Indonesia.
-   Pastikan admin dan customer memiliki akses yang sesuai.
-   Gunakan logging untuk membantu debugging tanpa mencatat password
    atau data sensitif.
-   Pastikan error produksi tidak menampilkan stack trace.

# 14. DOKUMENTASI DAN KOMENTAR KODE

Dokumentasi wajib dibuat:

1.  `README.md` berisi:
    -   Deskripsi proyek.
    -   Fitur.
    -   Teknologi dan versi.
    -   Library eksternal dan kegunaannya.
    -   Persyaratan instalasi.
    -   Langkah instalasi dari awal.
    -   Konfigurasi `.env`.
    -   Pembuatan database.
    -   Migration dan seeder.
    -   Cara menjalankan aplikasi.
    -   Akun demo development.
    -   Struktur folder.
    -   Penjelasan role.
    -   Aturan reservasi.
    -   Cara menjalankan test.
    -   Troubleshooting umum.
2.  Komentar pada kode:
    -   Jelaskan tujuan class dan method penting.
    -   Jelaskan algoritma pemeriksaan benturan jadwal.
    -   Jelaskan transaction dan alasan pemeriksaan ulang ketersediaan.
    -   Jelaskan middleware role.
    -   Jelaskan validasi dan aturan transisi status.
    -   Hindari komentar yang hanya mengulang nama kode.
3.  Buat dokumentasi database/ERD dalam Markdown atau Mermaid jika
    lingkungan mendukung.

# 15. TESTING DAN KRITERIA PENERIMAAN

Buat automated test menggunakan fasilitas testing Laravel/PHPUnit atau
Pest sesuai konfigurasi proyek.

Minimal uji skenario berikut:

## Authentication

-   Customer dapat registrasi.
-   Customer dapat login.
-   Admin dapat login melalui halaman admin.
-   Customer tidak dapat masuk ke dashboard admin.
-   Admin tidak diarahkan ke dashboard customer.
-   Pengguna yang belum login tidak dapat membuat reservasi.
-   Registrasi publik tidak dapat membuat akun admin.

## Menu

-   Pengunjung dapat melihat menu yang tersedia.
-   Admin dapat menambah menu.
-   Admin dapat mengubah menu.
-   Admin dapat menghapus menu dengan aman.
-   Validasi menolak harga negatif dan file gambar yang tidak valid.
-   Customer tidak dapat mengakses CRUD admin.

## Reservasi

-   Customer dapat membuat reservasi valid.
-   Reservasi dengan jumlah tamu melebihi kapasitas ditolak.
-   Reservasi tanggal lampau ditolak.
-   Meja maintenance/inactive tidak dapat dipesan.
-   Dua reservasi yang waktunya bertabrakan pada meja yang sama tidak
    dapat sama-sama aktif.
-   Dua reservasi berurutan tanpa overlap diperbolehkan.
-   Meja berbeda dapat dipesan pada waktu yang sama jika masing-masing
    tersedia.
-   Customer tidak dapat melihat reservasi milik customer lain.
-   Customer tidak dapat membatalkan reservasi milik orang lain.
-   Admin dapat memverifikasi DP dan mengonfirmasi atau menolak
    reservasi.
-   Customer dapat mengunggah bukti DP untuk reservasi miliknya.
-   Customer tidak dapat mengunggah bukti DP untuk reservasi milik
    orang lain.
-   Upload bukti DP menolak file dengan tipe/ukuran tidak valid.
-   Perubahan status tercatat di riwayat.
-   Transisi status yang tidak valid ditolak.

## UI dan operasional

-   Semua halaman utama dapat dibuka.
-   Navigasi tidak mengarah ke route yang tidak ada.
-   Form memiliki validasi dan pesan yang sesuai.
-   Tampilan responsif.
-   Tidak ada error pada log saat menjalankan alur utama.
-   Migration dan seeder berjalan pada database kosong.

Jangan hanya menyatakan "sudah dites". Tunjukkan perintah test yang
dijalankan dan hasilnya. Jika AI tidak memiliki akses untuk menjalankan
perintah, tuliskan secara jujur bahwa pengujian belum dieksekusi dan
berikan perintah verifikasi yang harus dijalankan pengguna.

# 16. TAHAPAN PENGERJAAN --- WAJIB BERURUTAN

Kerjakan proyek dalam tahapan berikut. Setiap tahap harus memiliki hasil
yang jelas.

## Tahap 1 --- Analisis dan perencanaan

-   Rangkum kebutuhan sistem.
-   Tentukan aktor dan hak akses.
-   Buat use case atau alur pengguna.
-   Tetapkan aturan bisnis.
-   Buat rancangan route.
-   Buat ERD dan jelaskan relasi.
-   Identifikasi risiko double booking.
-   Tampilkan daftar file yang akan dibuat.
-   Jangan mulai membuat semua kode sebelum rancangan disetujui atau
    konsisten.

**Output:** dokumen analisis, alur sistem, rancangan database, dan
daftar pekerjaan.

## Tahap 2 --- Persiapan proyek

-   Periksa versi PHP, Composer, Node.js, dan MySQL yang dibutuhkan.
-   Buat project Laravel 12.
-   Konfigurasikan `.env`.
-   Hubungkan MySQL.
-   Jalankan aplikasi awal.
-   Pasang library eksternal yang dipilih.
-   Jelaskan setiap perintah terminal dan direktori tempat perintah
    dijalankan.

**Output:** proyek Laravel 12 berjalan dan asset frontend siap
digunakan.

## Tahap 3 --- Database dan model

-   Buat seluruh migration.
-   Atur foreign key, unique constraint, dan index.
-   Buat model dan relasi Eloquent.
-   Buat seeder admin, kategori, menu contoh, meja, fitur meja, dan
    pengaturan restoran.
-   Jalankan migration dan seeder.
-   Pastikan tidak ada relasi yang bertentangan.

**Output:** database terbentuk dan data awal tersedia.

## Tahap 4 --- Layout dan desain UI

-   Buat layout pelanggan dan admin.
-   Buat komponen navbar, sidebar, footer, alert, card, tabel, modal,
    dan form.
-   Implementasikan palet Modern Minimalist Restaurant.
-   Integrasikan Bootstrap 5, ikon, SweetAlert2, dan library yang
    dipilih.
-   Pastikan responsif.
-   Jangan membuat link navigasi ke halaman yang belum tersedia tanpa
    placeholder yang jelas.

**Output:** layout utama dan komponen UI konsisten.

## Tahap 5 --- Authentication dan role

-   Buat login pelanggan.
-   Buat registrasi pelanggan.
-   Buat login admin.
-   Buat logout.
-   Buat middleware role.
-   Daftarkan alias middleware di `bootstrap/app.php`.
-   Buat seeder admin.
-   Uji pembatasan akses.

**Output:** autentikasi dan pemisahan hak akses berjalan.

## Tahap 6 --- Halaman publik dan katalog menu

-   Buat Home.
-   Buat Menu dan detail menu.
-   Buat About Us.
-   Buat Contact.
-   Ambil data dari database, bukan hardcode yang seharusnya dapat
    dikelola admin.
-   Tambahkan pencarian/filter jika sesuai.

**Output:** pengunjung dapat menjelajahi informasi restoran dan katalog
menu.

## Tahap 7 --- CRUD admin

-   Buat dashboard.
-   Buat CRUD kategori.
-   Buat CRUD menu beserta upload gambar.
-   Buat CRUD meja.
-   Buat CRUD fitur meja.
-   Buat manajemen pelanggan.
-   Gunakan validasi, pagination, notifikasi, dan authorization.

**Output:** admin dapat mengelola data utama restoran.

## Tahap 8 --- Mesin reservasi

-   Buat halaman pembuatan reservasi.
-   Buat pencarian meja sesuai tanggal, waktu, dan jumlah tamu.
-   Implementasikan pengecekan kapasitas.
-   Implementasikan pengecekan status meja.
-   Implementasikan algoritma overlap.
-   Implementasikan transaction dan pemeriksaan ulang ketersediaan.
-   Buat kode booking unik.
-   Buat riwayat status.
-   Buat aturan transisi status.

**Output:** proses reservasi inti berjalan dan mencegah double booking
secara logis.

## Tahap 9 --- Riwayat pelanggan dan pengelolaan admin

-   Buat daftar reservasi pelanggan.
-   Buat detail reservasi.
-   Buat pembatalan sesuai aturan.
-   Buat daftar dan detail reservasi admin.
-   Buat konfirmasi, penolakan, status seated, completed, dan
    pembatalan.
-   Catat seluruh perubahan status.

**Output:** alur reservasi dapat dikelola dari sisi pelanggan dan admin.

## Tahap 10 --- Laporan dan pengaturan

-   Buat statistik dashboard.
-   Buat grafik reservasi dengan Chart.js.
-   Buat laporan filter tanggal/status.
-   Buat halaman pengaturan restoran dan jam operasional.

**Output:** admin dapat memantau aktivitas restoran.

## Tahap 11 --- Testing, debugging, dan hardening

-   Jalankan seluruh test.
-   Periksa route.
-   Periksa migration dari database kosong.
-   Uji seluruh alur customer dan admin.
-   Periksa validasi, authorization, dan keamanan.
-   Periksa log Laravel dan console browser.
-   Perbaiki error yang ditemukan.
-   Jangan menghapus validasi atau mengendurkan keamanan hanya agar test
    lulus.

**Output:** daftar test, hasil test, masalah yang diperbaiki, dan
catatan yang belum terselesaikan.

## Tahap 12 --- Dokumentasi dan finalisasi

-   Lengkapi README.
-   Lengkapi komentar kode.
-   Lengkapi ERD.
-   Buat akun demo development.
-   Buat panduan penggunaan untuk admin dan customer.
-   Buat checklist delapan persyaratan tugas.
-   Berikan panduan deployment singkat jika diminta.

**Output:** aplikasi dan dokumentasi siap diperiksa/didemokan.

# 17. FORMAT JAWABAN AI PADA SETIAP TAHAP

Pada setiap tahap, gunakan format:

1.  **Tujuan tahap** --- apa yang akan dibuat.
2.  **Penjelasan singkat** --- konsep dan alasan teknis.
3.  **File yang dibuat/diubah** --- daftar path lengkap.
4.  **Kode lengkap** --- berikan isi file utuh, bukan potongan yang
    mengharuskan pengguna menebak bagian lain.
5.  **Perintah terminal** --- tuliskan perintah sesuai urutan dan lokasi
    eksekusi.
6.  **Cara menjalankan** --- instruksi praktis.
7.  **Cara menguji** --- langkah uji dan hasil yang diharapkan.
8.  **Checklist selesai** --- tandai bagian yang sudah terpenuhi.
9.  **Tahap selanjutnya** --- jelaskan apa yang akan dikerjakan setelah
    tahap ini.

Jika file yang sudah dibuat perlu diubah, berikan **isi file terbaru
secara lengkap** atau diff yang sangat jelas. Jangan mengirim kode yang
saling bertentangan dengan file pada tahap sebelumnya.

Jangan: - Mengarang nama file, method, route, atau API Laravel. -
Menggunakan fitur yang tidak tersedia di Laravel 12. - Mengulang
migration yang sudah ada tanpa menjelaskan perubahan. - Menghilangkan
kode penting dengan kalimat "lanjutkan seperti sebelumnya". - Memberikan
pseudocode ketika pengguna meminta implementasi. - Mengubah keputusan
proyek tanpa menjelaskan dan meminta persetujuan jika perubahan
berdampak besar. - Membuat semua fitur dalam satu jawaban yang terlalu
besar hingga rawan terpotong. - Menganggap fitur berhasil hanya karena
kode telah ditulis.

# 18. STRATEGI AGAR IMPLEMENTASI TIDAK MEMBINGUNGKAN

-   Kerjakan satu tahap per respons atau satu kelompok file yang saling
    berkaitan.
-   Pertahankan nama tabel, kolom, route, model, dan relasi yang sudah
    diputuskan.
-   Sebelum membuat kode, periksa file yang sudah ada agar tidak menimpa
    konfigurasi pengguna tanpa alasan.
-   Jika proyek sudah memiliki kode, lakukan inspeksi struktur dan
    sesuaikan implementasi dengan kondisi nyata.
-   Jika ada error, minta atau periksa pesan error lengkap, lalu
    perbaiki akar masalahnya.
-   Jangan membuat ulang seluruh proyek hanya karena satu error.
-   Jika konteks percakapan atau batas panjang respons tidak cukup, buat
    ringkasan status proyek: tahap terakhir, file yang sudah dibuat,
    keputusan teknis, error tersisa, dan langkah berikutnya.
-   Selalu prioritaskan aplikasi yang berfungsi daripada menambahkan
    fitur dekoratif.

# 19. CHECKLIST AKHIR DELAPAN PERSYARATAN TUGAS

Sebelum menyatakan proyek selesai, buat tabel evaluasi berikut dan isi
berdasarkan implementasi nyata:

  -----------------------------------------------------------------------
  No.               Persyaratan       Bukti             Status
                                      implementasi      
  ----------------- ----------------- ----------------- -----------------
  1                 Framework minimal Laravel 12 dan    Belum
                    Laravel           konfigurasi       diverifikasi
                                      proyek            

  2                 Plugin/library    Daftar library    Belum
                    eksternal         dan lokasi        diverifikasi
                                      integrasi         

  3                 Arsitektur MVC    Model, View,      Belum
                                      Controller,       diverifikasi
                                      Service           

  4                 Coding guidelines Validasi, fungsi, Belum
                                      kondisi, loop,    diverifikasi
                                      relasi, naming    

  5                 UI minimum        Home, menu,       Belum
                                      reservasi, auth,  diverifikasi
                                      dashboard, CRUD   
                                      menu              

  6                 Dokumentasi       Komentar kode dan Belum
                    program           README            diverifikasi

  7                 Database          Migration,        Belum
                                      relasi,           diverifikasi
                                      constraint,       
                                      seeder            

  8                 Tidak ada error   Hasil test, route Belum
                                      check, log, uji   diverifikasi
                                      alur              
  -----------------------------------------------------------------------

Gunakan status **Terpenuhi**, **Belum terpenuhi**, atau **Belum diuji**
secara jujur. Jangan memberi status Terpenuhi tanpa bukti.

------------------------------------------------------------------------

# 20. PERINTAH MULAI

Mulailah dari **Tahap 1 --- Analisis dan perencanaan**.

Pada respons pertama: 1. Jelaskan kembali pemahamanmu tentang
DineReserve secara ringkas. 2. Tampilkan aktor dan hak akses. 3.
Tampilkan alur customer dan admin. 4. Buat rancangan ERD dalam Mermaid
atau format teks. 5. Jelaskan aturan reservasi dan cara mencegah double
booking. 6. Tampilkan rancangan struktur folder dan route. 7. Cocokkan
rancangan dengan delapan persyaratan tugas. 8. Sebutkan asumsi yang
digunakan, termasuk alur pembayaran DP manual (transfer/QRIS + upload
bukti DP sebelum konfirmasi admin). 9.
Jangan langsung membuat seluruh kode aplikasi pada respons pertama.

Setelah Tahap 1 selesai, lanjutkan secara berurutan ke Tahap 2 dan
seterusnya. Jaga konsistensi seluruh keputusan teknis sampai aplikasi
DineReserve selesai dan dapat diuji.
