<?php

namespace Database\Seeders;

use App\Models\Building;
use App\Models\Mahasiswa;
use App\Models\Room;
use App\Models\Staff;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Seeder dibuat idempoten: tidak menghapus laporan, fasilitas, penugasan,
        // riwayat, atau akun yang sudah ada.
        $admin = User::firstOrCreate(
            ['email' => 'admin@campuscare.test'],
            ['name' => 'Admin CampusCare', 'password' => 'password', 'role' => 'admin']
        );

        // Buat/sinkronkan akun resmi 26 mahasiswa TMJ 3C.
        $this->call(TMJ3CSeeder::class);

        // Nama petugas mengikuti data yang diberikan pengguna. Keahlian belum ditentukan.
        $staffMembers = ['Agam', 'Luthfi', 'Angga'];
        foreach ($staffMembers as $i => $nama) {
            $email = 'petugas'.($i + 1).'@campuscare.test';
            $user = User::firstOrCreate(
                ['email' => $email],
                ['name' => $nama, 'password' => 'password', 'role' => 'petugas']
            );
            Staff::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'nip' => 'DEMO-'.strtoupper($nama),
                    'nama_petugas' => $nama,
                    'keahlian' => 'Lainnya',
                    'nomor_telepon' => null,
                    'status_aktif' => true,
                ]
            );
        }

        // PDF hanya mencantumkan kode ruang, bukan nama gedung resmi.
        // Karena itu kode dikelompokkan berdasarkan awalan tanpa mengarang nama gedung.
        $roomCodes = [
            'AA' => ['AA204', 'AA205', 'AA301', 'AA302', 'AA303', 'AA304'],
            'GSG' => ['GSG202', 'GSG203', 'GSG204', 'GSG205', 'GSG206', 'GSG207', 'GSG208', 'GSG209', 'GSG210', 'GSG211', 'GSG212'],
            'PUT' => ['PUT310', 'PUT311', 'PUT312'],
            'PUTTIK' => ['PUTTIK1', 'PUTTIK2', 'PUTTIK3', 'PUTTIK4', 'PUTTIK5'],
            'Perpus' => ['Perpus1', 'Perpus2', 'Perpus3', 'Perpus4', 'Perpus5', 'Perpus6', 'Perpus7', 'Perpus8'],
            'VIR' => ['VIR10', 'VIR11', 'VIR12'],
        ];

        foreach ($roomCodes as $prefix => $codes) {
            $building = Building::updateOrCreate(
                ['kode_gedung' => 'KELOMPOK-'.$prefix],
                [
                    'nama_gedung' => 'Kelompok Kode '.$prefix,
                    'lokasi' => 'Belum dirinci pada PDF jadwal',
                    'deskripsi' => 'Pengelompokan administratif kode ruangan berdasarkan awalan kode pada PDF jadwal perkuliahan.',
                ]
            );

            foreach ($codes as $code) {
                Room::updateOrCreate(
                    ['kode_ruangan' => $code],
                    [
                        'building_id' => $building->id,
                        'nama_ruangan' => $code,
                        'lantai' => 1,
                        'keterangan' => 'Kode ruangan sesuai PDF jadwal perkuliahan Semester Ganjil 2026/2027.',
                    ]
                );
            }
        }

    }
}
