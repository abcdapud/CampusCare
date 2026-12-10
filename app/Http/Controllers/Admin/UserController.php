<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Assignment;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/** Mengelola akun Admin (akun mahasiswa/petugas dikelola lewat menu masing-masing). */
class UserController extends Controller
{
    private const ROLES = ['admin'];

    public function index(Request $request)
    {
        $items = User::whereIn('role', self::ROLES)
            ->when($request->q, fn ($q, $s) => $q->where(fn ($w) => $w->where('name', 'like', "%$s%")->orWhere('email', 'like', "%$s%")))
            ->orderBy('role')->orderBy('name')->paginate(10)->withQueryString();

        return view('admin.users.index', compact('items'));
    }

    public function create()
    {
        return view('admin.users.form', ['item' => null]);
    }

    public function store(Request $request)
    {
        User::create($this->rules($request));

        return redirect()->route('admin.users.index')->with('success', 'Akun berhasil ditambahkan.');
    }

    public function edit(User $user)
    {
        abort_unless(in_array($user->role, self::ROLES), 404);

        return view('admin.users.form', ['item' => $user]);
    }

    public function update(Request $request, User $user)
    {
        abort_unless(in_array($user->role, self::ROLES), 404);
        $data = $this->rules($request, $user);
        if (empty($data['password'])) {
            unset($data['password']);
        }
        $user->update($data);

        return redirect()->route('admin.users.index')->with('success', 'Akun berhasil diperbarui.');
    }

    public function destroy(User $user)
    {
        abort_unless(in_array($user->role, self::ROLES), 404);

        if ($user->id === auth()->id()) {
            return back()->with('error', 'Anda tidak bisa menghapus akun yang sedang dipakai.');
        }
        if (Assignment::where('coordinator_id', $user->id)->exists()) {
            return back()->with('error', 'Akun tidak bisa dihapus karena tercatat pada riwayat penugasan.');
        }
        $user->delete();

        return back()->with('success', 'Akun berhasil dihapus.');
    }

    private function rules(Request $request, ?User $user = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', Rule::unique('users', 'email')->ignore($user)],
            'role' => ['required', Rule::in(self::ROLES)],
            'password' => [$user ? 'nullable' : 'required', 'string', 'min:6'],
        ]);
    }
}
