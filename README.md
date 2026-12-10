# CampusCare — Campus Facility Management System

Aplikasi web untuk pelaporan kerusakan fasilitas kampus, verifikasi laporan, penugasan petugas, pemantauan perbaikan, dan rekapitulasi.

**Konteks UAS:** Teknik Multimedia Jaringan (TMJ) 3C, Politeknik Negeri Jakarta, Semester Ganjil 2026/2027.

## Teknologi
- Laravel 13 / PHP 8.3+
- MySQL atau SQLite
- Bootstrap 5.3 dan Bootstrap Icons

## Fitur utama
- Autentikasi dan pembatasan akses berdasarkan role (Admin, Mahasiswa, Petugas).
- Login mahasiswa menggunakan NIM; admin dan petugas menggunakan email.
- Pengelolaan gedung, ruangan, fasilitas, data mahasiswa, dan petugas.
- Pelaporan kerusakan dengan foto, verifikasi, prioritas, penugasan, dan riwayat status.
- Petugas mengirim catatan serta foto hasil perbaikan.
- Dashboard ringkasan dan monitoring laporan.

## Instalasi lokal
1. Pastikan PHP 8.3+, Composer, Node.js, dan database tersedia.
2. Salin `.env.example` menjadi `.env`, lalu sesuaikan koneksi database.
3. Jalankan:
   ```bash
   composer install
   php artisan key:generate
   php artisan migrate --seed
   php artisan storage:link
   npm install
   npm run build
   php artisan serve
   ```
4. Buka `http://127.0.0.1:8000`.

## Akun awal
Seeder menyediakan akun admin dan petugas demo:
- Admin: `admin@campuscare.test` / `password`
- Petugas: `petugas1@campuscare.test`, `petugas2@campuscare.test`, `petugas3@campuscare.test` / `password`

**Segera ganti password akun demo sebelum deployment.** Akun mahasiswa tidak dibuat secara fiktif oleh seeder. Admin harus memasukkan daftar resmi mahasiswa TMJ 3C melalui menu **Master Data → Mahasiswa**. Isikan NIM, nama, program studi, kelas `TMJ 3C`, email akun, dan password awal. Setelah itu mahasiswa masuk memakai NIM dan password.

## Catatan data kelas
PDF jadwal Semester Ganjil 2026/2027 yang menjadi referensi proyek memuat jadwal kelas TMJ 3C, bukan daftar NIM/nama mahasiswa. Karena itu aplikasi tidak mengarang identitas mahasiswa. Data roster resmi perlu dimasukkan oleh admin.

## Pengujian
Jalankan `php artisan test`. Pastikan juga melakukan uji manual untuk login tiap role, pelaporan, verifikasi, penugasan, pengiriman hasil perbaikan, dan pembatasan akses.

## Keamanan sebelum publikasi
- Jangan membagikan `.env`, APP_KEY, kredensial database, atau password akun demo.
- Gunakan HTTPS dan password unik.
- Pastikan `APP_DEBUG=false` pada server publik.
- Simpan foto melalui disk `public` dan buat symbolic link dengan `php artisan storage:link`.
