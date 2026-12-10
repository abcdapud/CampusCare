<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Staff;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class StaffController extends Controller
{
    public function index(Request $request)
    {
        $items = Staff::with('user')
            ->withCount(['assignments as aktif' => fn ($q) => $q->where('status_penugasan', 'Aktif')])
            ->when($request->q, fn ($q, $s) => $q->where(fn ($w) => $w->where('nama_petugas', 'like', "%$s%")->orWhere('nip', 'like', "%$s%")))
            ->when($request->keahlian, fn ($q, $k) => $q->where('keahlian', $k))
            ->orderBy('nama_petugas')->paginate(10)->withQueryString();

        return view('admin.staff.index', compact('items'));
    }

    public function create()
    {
        return view('admin.staff.form', ['item' => null]);
    }

    public function store(Request $request)
    {
        $data = $this->rules($request);

        DB::transaction(function () use ($data, $request) {
            $user = User::create([
                'name' => $data['nama_petugas'], 'email' => $data['email'],
                'password' => $data['password'], 'role' => 'petugas',
            ]);
            Staff::create(['user_id' => $user->id, 'status_aktif' => $request->boolean('status_aktif')]
                + collect($data)->only(['nip', 'nama_petugas', 'keahlian', 'nomor_telepon'])->all());
        });

        return redirect()->route('admin.staff.index')->with('success', 'Data petugas berhasil ditambahkan.');
    }

    public function edit(Staff $staff)
    {
        return view('admin.staff.form', ['item' => $staff->load('user')]);
    }

    public function update(Request $request, Staff $staff)
    {
        $data = $this->rules($request, $staff);

        DB::transaction(function () use ($data, $request, $staff) {
            $staff->update(['status_aktif' => $request->boolean('status_aktif')]
                + collect($data)->only(['nip', 'nama_petugas', 'keahlian', 'nomor_telepon'])->all());
            $user = ['name' => $data['nama_petugas'], 'email' => $data['email']];
            if (! empty($data['password'])) {
                $user['password'] = $data['password'];
            }
            $staff->user->update($user);
        });

        return redirect()->route('admin.staff.index')->with('success', 'Data petugas berhasil diperbarui.');
    }

    public function destroy(Staff $staff)
    {
        if ($staff->assignments()->exists()) {
            return back()->with('error', 'Petugas tidak bisa dihapus karena memiliki riwayat penugasan. Nonaktifkan saja.');
        }
        $staff->user->delete();

        return back()->with('success', 'Data petugas berhasil dihapus.');
    }

    private function rules(Request $request, ?Staff $staff = null): array
    {
        return $request->validate([
            'nip' => ['required', 'string', 'max:30', Rule::unique('staff', 'nip')->ignore($staff)],
            'nama_petugas' => ['required', 'string', 'max:255'],
            'keahlian' => ['required', Rule::in(Staff::KEAHLIAN)],
            'nomor_telepon' => ['nullable', 'string', 'max:20'],
            'email' => ['required', 'email', Rule::unique('users', 'email')->ignore($staff?->user_id)],
            'password' => [$staff ? 'nullable' : 'required', 'string', 'min:6'],
        ]);
    }
}
