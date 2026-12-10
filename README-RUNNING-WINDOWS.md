# CampusCare - Panduan Menjalankan di Windows + XAMPP

## 1. Persiapan
- Install XAMPP dengan Apache dan MySQL/MariaDB.
- Install Composer.
- Install PHP 8.3+ dan pastikan perintah `php` dikenali PowerShell.
- Buka XAMPP Control Panel, jalankan **MySQL**. Apache tidak wajib untuk cara `php artisan serve`.

## 2. Letakkan folder proyek
Ekstrak folder `CampusCare` ke lokasi sederhana, contoh:
`D:\Pemrograman Web\CampusCare`

Buka folder tersebut di VS Code.

## 3. Buat database
1. Buka `http://localhost/phpmyadmin`.
2. Pilih **New**.
3. Buat database bernama `campuscare`.
4. Collation boleh `utf8mb4_unicode_ci`.

Tidak perlu membuat tabel secara manual.

## 4. Siapkan file environment
Di folder proyek, salin `.env.example` menjadi `.env`.
Pastikan konfigurasi database seperti berikut:
```
APP_NAME=CampusCare
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=campuscare
DB_USERNAME=root
DB_PASSWORD=
```
Jika MySQL XAMPP Anda memakai password, isi `DB_PASSWORD` sesuai password MySQL tersebut.

## 5. Install dependency dan buat key
Buka Terminal PowerShell di folder proyek:
```
composer install
php artisan key:generate
php artisan optimize:clear
```
Jika folder `vendor` sudah tersedia, `composer install` tetap aman untuk memastikan dependency sesuai lock file.

## 6. Buat tabel dan data awal
Pastikan database `campuscare` masih kosong atau baru dibuat. Lalu jalankan:
```
php artisan migrate
php artisan db:seed
php artisan storage:link
```
Jangan jalankan `php artisan migrate:fresh` pada database yang berisi data penting karena perintah itu menghapus tabel.

Seeder membuat akun demo dan kode ruangan dari PDF. Fasilitas belum diisi karena PDF hanya menyediakan kode ruangan, bukan inventaris fasilitas. Admin perlu menambahkan fasilitas melalui menu **Fasilitas** sebelum mahasiswa dapat memilih fasilitas saat membuat laporan.

## 7. Jalankan aplikasi
```
php artisan serve
```
Buka:
`http://127.0.0.1:8000`

Untuk akses dari HP yang terhubung ke Wi-Fi yang sama:
1. Cari IPv4 PC dengan `ipconfig`.
2. Jalankan `php artisan serve --host=0.0.0.0 --port=8000`.
3. Buka `http://IP-PC:8000` dari browser HP.
4. Pastikan Windows Firewall mengizinkan koneksi pada port 8000.

## 8. Akun demo
Semua password demo: `password`.

| Peran | Email |
|---|---|
| Admin | admin@campuscare.test |
| Mahasiswa | mahasiswa1@campuscare.test |
| Mahasiswa | mahasiswa2@campuscare.test |
| Mahasiswa | mahasiswa3@campuscare.test |
| Petugas Agam | petugas2@campuscare.test |
| Petugas Luthfi | petugas3@campuscare.test |
| Petugas Angga | petugas4@campuscare.test |

## 9. Apakah XAMPP perlu diubah?
Tidak perlu mengubah konfigurasi Apache atau mengedit file XAMPP untuk menjalankan dengan `php artisan serve`. Cukup nyalakan MySQL dan buat database `campuscare`.
Apache hanya perlu dinyalakan jika Anda memilih menjalankan proyek melalui Virtual Host/htdocs. Cara paling sederhana untuk UAS adalah `php artisan serve`.


Catatan revisi UAS: akun petugas Mas/petugas1 dihapus. Akun petugas aktif demo adalah Agam (petugas2), Luthfi (petugas3), dan Angga (petugas4). Pada form laporan mahasiswa, nama fasilitas yang rusak diketik langsung dan kategori dipilih; data fasilitas akan dibuat otomatis saat laporan dikirim. Menjalankan `php artisan db:seed` akan mengosongkan laporan, riwayat laporan, penugasan, dan data fasilitas agar database kembali bersih.
