<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Mahasiswa;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'identity' => ['required', 'string', 'max:255'],
            'password' => ['required', 'string'],
        ]);

        $identity = trim($credentials['identity']);
        $authenticated = false;

        if (filter_var($identity, FILTER_VALIDATE_EMAIL)) {
            $staffOrAdmin = User::where('email', $identity)
                ->whereIn('role', ['admin', 'petugas'])
                ->exists();

            if ($staffOrAdmin) {
                $authenticated = Auth::attempt([
                    'email' => $identity,
                    'password' => $credentials['password'],
                ], $request->boolean('remember'));
            }
        } else {
            $student = Mahasiswa::with('user')
                ->where('nim', $identity)
                ->where('kelas', 'TMJ 3C')
                ->first();

            if ($student && $student->user && $student->user->role === 'mahasiswa') {
                $authenticated = Auth::attempt([
                    'email' => $student->user->email,
                    'password' => $credentials['password'],
                ], $request->boolean('remember'));
            }
        }

        if (! $authenticated) {
            return back()
                ->withErrors(['identity' => 'NIM/email atau password salah, atau akun belum terdaftar di kelas TMJ 3C.'])
                ->onlyInput('identity');
        }

        $request->session()->regenerate();

        return redirect()->intended(route('dashboard'));
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
