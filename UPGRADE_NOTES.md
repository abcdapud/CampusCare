# Catatan Upgrade CampusCare UAS

## Perubahan pada revisi ini
- Login mahasiswa menggunakan NIM yang terdaftar pada kelas `TMJ 3C`.
- Login admin dan petugas menggunakan email.
- Menambahkan kolom `kelas` pada data mahasiswa melalui migration baru (tanpa mengubah migration lama).
- Form dan tabel admin mahasiswa menampilkan serta mengelola kelas.
- Halaman login diperbarui dengan identitas TMJ 3C dan tampilan responsif.
- Dashboard admin memiliki grafik distribusi status dan laporan per gedung.
- Tampilan dasar aplikasi diperhalus untuk konsistensi, keterbacaan, dan aksesibilitas.
- Seeder tidak lagi membuat identitas mahasiswa fiktif dan tidak menghapus laporan/fasilitas/penugasan yang sudah ada.
- README diganti dengan dokumentasi instalasi dan penggunaan CampusCare.
- Menambahkan pengujian fitur login NIM, batas kelas, dan login email admin.
- `.env` dan database SQLite lokal tidak disertakan dalam arsip untuk melindungi kredensial dan data lokal. Gunakan `.env.example`.

## Data roster TMJ 3C
PDF jadwal Semester Ganjil 2026/2027 menunjukkan kelas TMJ 3C, tetapi tidak memuat daftar nama/NIM mahasiswa. Masukkan data resmi melalui menu Admin > Mahasiswa. Tidak ada NIM yang dibuat-buat.

## Pemeriksaan
- File PHP yang diubah lolos `php -l`.
- `php artisan test` dan `php artisan view:cache` belum dapat dijalankan di lingkungan pemeriksaan karena ekstensi PHP DOM (`DOMDocument`) tidak tersedia.
- Jalankan pengujian di lingkungan PHP lengkap setelah `composer install`, termasuk ekstensi `dom`, `pdo_sqlite` atau driver database yang dipakai.
