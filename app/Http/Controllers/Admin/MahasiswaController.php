<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Mahasiswa;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class MahasiswaController extends Controller
{
    public function index(Request $request)
    {
        $items = Mahasiswa::with('user')->withCount('reports')
            ->when($request->q, fn ($q, $s) => $q->where(fn ($w) => $w->where('nama', 'like', "%$s%")->orWhere('nim', 'like', "%$s%")))
            ->orderBy('nama')->paginate(10)->withQueryString();

        return view('admin.mahasiswa.index', compact('items'));
    }

    public function create()
    {
        return view('admin.mahasiswa.form', ['item' => null]);
    }

    public function store(Request $request)
    {
        $data = $this->rules($request);

        DB::transaction(function () use ($data) {
            $user = User::create([
                'name' => $data['nama'], 'email' => $data['email'],
                'password' => $data['password'], 'role' => 'mahasiswa',
            ]);
            Mahasiswa::create(['user_id' => $user->id] + collect($data)->only(['nim', 'nama', 'program_studi', 'kelas', 'fakultas', 'nomor_telepon'])->all());
        });

        return redirect()->route('admin.mahasiswa.index')->with('success', 'Data mahasiswa berhasil ditambahkan.');
    }

    public function edit(Mahasiswa $mahasiswa)
    {
        return view('admin.mahasiswa.form', ['item' => $mahasiswa->load('user')]);
    }

    public function update(Request $request, Mahasiswa $mahasiswa)
    {
        $data = $this->rules($request, $mahasiswa);

        DB::transaction(function () use ($data, $mahasiswa) {
            $mahasiswa->update(collect($data)->only(['nim', 'nama', 'program_studi', 'kelas', 'fakultas', 'nomor_telepon'])->all());
            $user = ['name' => $data['nama'], 'email' => $data['email']];
            if (! empty($data['password'])) {
                $user['password'] = $data['password'];
            }
            $mahasiswa->user->update($user);
        });

        return redirect()->route('admin.mahasiswa.index')->with('success', 'Data mahasiswa berhasil diperbarui.');
    }

    public function destroy(Mahasiswa $mahasiswa)
    {
        if ($mahasiswa->reports()->exists()) {
            return back()->with('error', 'Mahasiswa tidak bisa dihapus karena sudah memiliki laporan.');
        }
        $mahasiswa->user->delete(); // baris mahasiswa ikut terhapus (cascade)

        return back()->with('success', 'Data mahasiswa berhasil dihapus.');
    }

    private function rules(Request $request, ?Mahasiswa $mahasiswa = null): array
    {
        return $request->validate([
            'nim' => ['required', 'string', 'max:20', Rule::unique('mahasiswa', 'nim')->ignore($mahasiswa)],
            'nama' => ['required', 'string', 'max:255'],
            'program_studi' => ['required', 'string', 'max:255'],
            'kelas' => ['required', 'string', 'max:30'],
            'fakultas' => ['nullable', 'string', 'max:255'],
            'nomor_telepon' => ['nullable', 'string', 'max:20'],
            'email' => ['required', 'email', Rule::unique('users', 'email')->ignore($mahasiswa?->user_id)],
            'password' => [$mahasiswa ? 'nullable' : 'required', 'string', 'min:6'],
        ]);
    }
}
