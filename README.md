# Sportiva

Sportiva adalah aplikasi web pemesanan lapangan olahraga dan studio (Futsal, Badminton, dan Pilates) berbasis **Laravel 12** (arsitektur MVC murni dengan Controller, Blade View, dan FormRequest, tanpa Livewire dan tanpa Filament) serta **MySQL**.

Repository ini berisi fondasi proyek (**Orang 1**) yang siap digunakan seluruh anggota tim sebagai dasar pengembangan fitur lanjutan.

## Tech Stack

- Backend: Laravel 12 (PHP `>= 8.2`, teruji pada XAMPP PHP 8.2.12)
- Database: MySQL
- Authentication: Laravel Breeze (Blade stack)
- Frontend: Tailwind CSS, Alpine.js, Vite
- Notifikasi & Konfirmasi: SweetAlert2 (Toast dan dialog konfirmasi hapus)
- Multi-Bahasa: Laravel Localization (`ID` dan `EN`) berbasis `session('locale')`

## Status Modul & Rencana Fitur Proyek

### Fondasi Aktif (Orang 1)
- **Authentication**: registrasi publik (selalu menetapkan peran `customer` di sisi server), masuk dengan pengalihan otomatis ke dashboard sesuai peran, ubah profil (termasuk nomor telepon), reset kata sandi, dan keluar.
- **Custom Middleware `CheckRole` (`role`)**: terdaftar di `bootstrap/app.php`, mendukung pengecekan satu peran (`role:admin`) maupun banyak peran (`role:admin,staff`), lengkap dengan halaman `403` dalam dua bahasa.
- **CRUD Manajemen Pengguna (Admin)**: daftar pengguna dengan pencarian (nama, email, telepon), filter peran, tab Aktif & Arsip (`SoftDeletes` + pulihkan akun), tambah/ubah/arsipkan akun, validasi server lewat `StoreUserRequest` & `UpdateUserRequest`, serta proteksi agar Admin tidak dapat menurunkan peran atau mengarsipkan akun sendiri.
- **Middleware `SetLocale` (2 Bahasa: ID & EN)**: tombol switch `ID | EN` di navbar, terjemahan UI dan pesan validasi `FormRequest` di `lang/id/`, `lang/en/`, `lang/id.json`, dan `lang/en.json`.

### 4 Fitur CRUD Utama + 1 Fitur Transaksi (Pembagian Tim)

| Modul | Deskripsi Singkat | Penanggung Jawab | Status |
|---|---|---|---|
| CRUD 1: Kategori & Fasilitas Lapangan | Tambah, lihat, ubah, dan hapus data lapangan (jenis olahraga, tarif per jam, foto, deskripsi) | Orang 2 | Segera Hadir |
| CRUD 2: Jadwal & Slot Maintenance | Pengaturan jam operasional, harga khusus peak hour, dan blokir jadwal perbaikan | Orang 2 | Segera Hadir |
| CRUD 3: Booking / Reservasi | Pemesanan slot tanpa double booking, reschedule sebelum bayar, dan pembatalan | Orang 3 | Segera Hadir |
| CRUD 4: Ulasan & Feedback User | Rating dan saran dari customer beserta moderasi tampilan oleh Admin | Orang 4 | Segera Hadir |
| Fitur Transaksi (Pembayaran) | Integrasi Midtrans Snap Sandbox (QRIS & Virtual Account), webhook otomatis, dan E-Tiket QR | Orang 3 | Segera Hadir |
| QA, Localization Lanjutan & Dokumentasi | Kelengkapan terjemahan seluruh modul, pengujian peran & validasi, survei calon user, `/screenshots`, dan `/database/dump` | Orang 5 | Menunggu modul selesai |

## Panduan Instalasi Lokal

Pastikan di komputer lokal sudah terpasang PHP `>= 8.2`, Composer, Node.js `>= 20`, npm, dan MySQL (misalnya via XAMPP).

1. Clone repository dan masuk ke direktori proyek:
   ```bash
   git clone https://github.com/ferdinandsetyawan/Sportiva.git
   cd Sportiva
   ```
2. Pasang dependensi PHP dan JavaScript:
   ```bash
   composer install
   npm install
   ```
3. Salin file konfigurasi environment dan buat application key:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
4. Buat database MySQL bernama `sportiva`, lalu sesuaikan nilai `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD` di `.env` bila berbeda dari default XAMPP (`root` tanpa kata sandi).
5. Jalankan migrasi database dan seeder akun awal:
   ```bash
   php artisan migrate --seed
   ```
6. Build aset frontend dan jalankan server lokal:
   ```bash
   npm run build
   php artisan serve
   ```
   Untuk mode pengembangan dengan hot-reload CSS/JS, jalankan `npm run dev` pada terminal terpisah.

## Panduan Penggunaan per Role

`UserSeeder` menyediakan tiga akun uji lokal dengan kata sandi `password`:

| Role | Email | Kata Sandi | Rute Awal | Akses Saat Ini |
|---|---|---|---|---|
| Admin | `admin@sportiva.test` | `password` | `/admin/dashboard` | Dashboard ringkasan pengguna nyata, CRUD Manajemen Pengguna (`/admin/users`), ubah profil, dan status modul tim |
| Pengelola / Staff | `staff@sportiva.test` | `password` | `/staff/dashboard` | Dashboard operasional staff, ubah profil, dan status modul jadwal/check-in |
| Customer | `customer@sportiva.test` | `password` | `/customer/dashboard` | Dashboard akun customer, ubah profil, dan status modul cari lapangan/booking/ulasan |

Pengguna baru yang mendaftar lewat halaman `/register` otomatis dibuat dengan peran `customer`. Pergantian bahasa (`ID` / `EN`) dan tema (`Terang` / `Gelap`) tersedia di bagian atas setiap halaman.

## Panduan Kolaborasi Tim (Git & Integrasi)

### Strategi Branching
- `main`: branch stabil untuk demo dan pengumpulan.
- `dev`: branch integrasi fitur seluruh anggota sebelum digabung ke `main`.
- Branch fitur per anggota (dibuat dari `dev`):
  - `feature/orang2-facilities-schedules`
  - `feature/orang3-bookings-midtrans`
  - `feature/orang4-feedback-ui`
  - `feature/orang5-i18n-qa-docs`

Jangan pernah melakukan commit terhadap file `.env`. Gunakan `.env.example` bila ada variabel baru (misalnya kredensial Midtrans Sandbox dari Orang 3).

### Integrasi Route, Navigasi, Notifikasi & Tema
1. **Menambahkan route baru**: pasang route sesuai pembagian grup middleware (`role:admin`, `role:staff`, `role:admin,staff`, atau `role:customer`) di `routes/web.php`.
2. **Mengganti menu "Segera Hadir"**: ubah entri modul di `config/sportiva_nav.php` dari `'route' => 'modules.show'` ke nama route asli dan set `'coming_soon' => false`.
3. **Menampilkan Toast otomatis**: kembalikan redirect dengan `->with('success', __('...'))` (mendukung kunci `success`, `error`, `warning`, dan `info`); komponen `toast-bridge` akan menampilkannya lewat SweetAlert2.
4. **Penyesuaian tampilan (Orang 4)**: variabel warna terang/gelap terpusat di `resources/css/app.css` (`:root` dan `.dark`), sedangkan wordmark berada di `resources/views/components/sportiva-brand.blade.php`.

## Pengujian Otomatis

Konfigurasi `phpunit.xml` memakai SQLite in-memory sehingga menjalankan test tidak mengubah data di database MySQL `sportiva`.

```bash
php artisan test
```

## Kelengkapan Pengumpulan Akhir (Tahap Finalisasi)

Sebelum pengumpulan akhir AOL ke GitHub, tim (bersama Orang 5) melengkapi:
- File export database MySQL (`.sql`) di folder `/database/dump/`
- Tangkapan layar tampilan desktop dan mobile di folder `/screenshots/`
- Lampiran rekap feedback calon pengguna dari survei tim

## Catatan Deployment

Saat mendeploy aplikasi ke hosting atau cloud:
1. Pasang dependensi produksi: `composer install --no-dev --optimize-autoloader`
2. Build aset frontend: `npm ci && npm run build`
3. Atur `.env` produksi (`APP_ENV=production`, `APP_DEBUG=false`, `APP_URL`, kredensial MySQL, serta `TRUSTED_PROXIES=*` jika berada di balik reverse proxy HTTPS)
4. Jalankan perintah berikut di server:
   ```bash
   php artisan migrate --force
   php artisan storage:link
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   ```
