<?php

namespace Database\Seeders;

use App\Models\Mahasiswa;
use App\Models\User;
use Illuminate\Database\Seeder;

class TMJ3CSeeder extends Seeder
{
    public function run(): void
    {
        $students = [
            ['nama' => 'Ade Kurnia Ramadhan', 'nim' => '2507421058'],
            ['nama' => 'Athar Fawwaz Fazlul Haq', 'nim' => '2507421084'],
            ['nama' => 'Daniel Pratama Gultom', 'nim' => '2507421065'],
            ['nama' => 'Dava Albani', 'nim' => '2507421026'],
            ['nama' => 'Dearka Iqbal F Purba', 'nim' => '2507421088'],
            ['nama' => 'Eugene Jadesya Danisfazil', 'nim' => '2507421062'],
            ['nama' => 'Fairuzahlam Qolbiah', 'nim' => '2507421064'],
            ['nama' => 'Febriansyah Pedro Witono', 'nim' => '2507421056'],
            ['nama' => 'Harsya Ihza Syahbana', 'nim' => '2507421021'],
            ['nama' => 'Herry Hartawan Putra Setiawan', 'nim' => '2507421089'],
            ['nama' => 'Juan Carlos Gea', 'nim' => '2507421024'],
            ['nama' => 'Khalif Aysel Rashad', 'nim' => '2507421060'],
            ['nama' => 'Latisya Azhaar Launia Maritza', 'nim' => '2507421066'],
            ['nama' => 'Muhammad Fajrul Falah', 'nim' => '2507421063'],
            ['nama' => 'Muhammad Hamdani', 'nim' => '2507421023'],
            ['nama' => 'Muhammad Ramdan Aftalkinsyah', 'nim' => '2507421020'],
            ['nama' => 'Muhammad Rasyad Fauzan', 'nim' => '2507421083'],
            ['nama' => 'Muthia Risty Adzkiyya', 'nim' => '2507421067'],
            ['nama' => 'Radza Evandyakbar Siwy', 'nim' => '2507421022'],
            ['nama' => 'Rasendriya Rizki Indraprakoso', 'nim' => '2507421057'],
            ['nama' => 'Reva Azzahra', 'nim' => '2507421019'],
            ['nama' => 'Ruzain Zahwan Haikal', 'nim' => '2507421061'],
            ['nama' => 'Salim Nizar', 'nim' => '2507421086'],
            ['nama' => 'Salsabila Khairiya', 'nim' => '2507421068'],
            ['nama' => 'Viddo Eka Raditya Putra', 'nim' => '2507421085'],
            ['nama' => 'Zahwa Ahmada', 'nim' => '2507421025'],
        ];

        foreach ($students as $student) {
            $email = $student['nim'].'@mahasiswa.campuscare.test';

            // firstOrCreate menjaga password akun yang sudah pernah diubah agar tidak di-reset
            $user = User::firstOrCreate(
                ['email' => $email],
                [
                    'name' => $student['nama'],
                    'password' => $student['nim'],
                    'role' => 'mahasiswa',
                ]
            );

            // Sinkronkan nama dan role tanpa menimpa password yang sudah diubah
            $user->update([
                'name' => $student['nama'],
                'role' => 'mahasiswa',
            ]);

            Mahasiswa::updateOrCreate(
                ['nim' => $student['nim']],
                [
                    'user_id' => $user->id,
                    'nama' => $student['nama'],
                    'program_studi' => 'Teknologi Multimedia dan Jaringan',
                    'kelas' => 'TMJ 3C',
                    'fakultas' => null,
                    'nomor_telepon' => null,
                ]
            );
        }
    }
}
