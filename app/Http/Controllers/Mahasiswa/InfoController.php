<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\Building;

class InfoController extends Controller
{
    public function profil()
    {
        $mhs = auth()->user()->mahasiswa;
        abort_if(! $mhs, 403, 'Akun ini belum terhubung ke data mahasiswa.');

        return view('mahasiswa.profil', ['mahasiswa' => $mhs->loadCount('reports')]);
    }

    /** Daftar gedung, ruangan, dan fasilitas (hanya baca). */
    public function fasilitas()
    {
        $buildings = Building::with(['rooms' => fn ($q) => $q->orderBy('kode_ruangan'), 'rooms.facilities'])
            ->orderBy('nama_gedung')->get();

        return view('mahasiswa.fasilitas', compact('buildings'));
    }
}
