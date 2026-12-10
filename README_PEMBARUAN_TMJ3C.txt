CAMPUSCARE - PEMBARUAN AKUN TMJ 3C

ISI PEMBARUAN
- Seeder untuk 26 akun mahasiswa TMJ 3C.
- Login mahasiswa menggunakan NIM.
- Login admin/petugas tetap menggunakan email.
- File DAFTAR_AKUN_TMJ3C.csv berisi password awal. Jangan unggah file ini ke hosting publik atau repositori publik.

CARA MENERAPKAN PADA PROJECT LOKAL
1. Cadangkan folder project dan database terlebih dahulu.
2. Ekstrak folder CampusCare_UAS_Full_Upgrade_TMJ3C/CampusCare, lalu salin/perbarui file project ke folder project lokal.
3. Pertahankan file .env lokal milikmu. ZIP ini sengaja tidak menyertakan .env karena berisi konfigurasi rahasia.
4. Pastikan konfigurasi database di .env benar.
5. Dari folder yang berisi composer.json jalankan:
   php artisan optimize:clear
   php artisan migrate --force
   php artisan db:seed
6. Jalankan aplikasi dan uji beberapa akun mahasiswa, admin, dan petugas.

PENTING
- Jangan jalankan migrate:fresh pada database yang berisi data penting karena perintah itu menghapus tabel/data.
- Password awal setiap mahasiswa sama dengan NIM masing-masing.
- Mahasiswa sebaiknya segera mengganti password setelah login pertama. Pastikan fitur ganti password tersedia/diaktifkan sebelum penggunaan publik.
- Seeder menggunakan firstOrCreate untuk akun user sehingga password akun yang sudah ada tidak di-reset saat db:seed dijalankan ulang.
- Data kelas TMJ 3C disimpan pada kolom kelas; migrasi penambahan kolom kelas sudah disertakan dalam project.
- Untuk hosting, ubah APP_ENV=production, APP_DEBUG=false, isi APP_KEY dan kredensial database hosting, lalu jalankan migrasi dan seeder sesuai prosedur deployment.
