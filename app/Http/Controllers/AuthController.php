<?php

namespace App\Http\Controllers;

use App\Models\ProgramStudy;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * AuthController menangani login, pendaftaran (registrasi), dan logout.
 *
 * Kenapa pakai controller biasa, bukan Livewire? Karena proses login hanya
 * sekali kirim lalu pindah halaman, sehingga pola controller Laravel klasik
 * paling sederhana dan sesuai standar.
 */
class AuthController extends Controller
{
    /** Tampilkan halaman login. */
    public function showLogin(): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->route('home');
        }

        return view('auth.login');
    }

    /** Proses login. */
    public function login(Request $request): RedirectResponse
    {
        // 1) Validasi input.
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        // 2) Cek apakah akunnya dinonaktifkan admin.
        $user = User::where('email', $credentials['email'])->first();
        if ($user !== null && ! $user->is_active) {
            return back()
                ->withErrors(['email' => 'Akun ini dinonaktifkan. Hubungi administrator.'])
                ->onlyInput('email');
        }

        // 3) Coba login dengan email + password.
        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()
                ->withErrors(['email' => 'Email atau kata sandi salah.'])
                ->onlyInput('email');
        }

        // 4) Amankan sesi lalu arahkan ke halaman utama sesuai peran.
        $request->session()->regenerate();

        return redirect()->intended(route('home'));
    }

    /** Tampilkan halaman pendaftaran (khusus calon mahasiswa). */
    public function showRegister(): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->route('home');
        }

        return view('auth.register', [
            'programStudies' => ProgramStudy::orderBy('name')->get(),
        ]);
    }

    /** Proses pendaftaran akun mahasiswa baru (langsung login). */
    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'nim' => ['required', 'string', 'max:30', 'unique:users,nim'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'program_study_id' => ['nullable', 'exists:program_studies,id'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'nim' => $validated['nim'],
            'email' => $validated['email'],
            'program_study_id' => $validated['program_study_id'] ?? null,
            'password' => $validated['password'],
            'role' => User::ROLE_MAHASISWA,
            'is_active' => true,
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route($user->homeRoute())
            ->with('success', 'Selamat datang di Nyumpuk, '.$user->name.'!');
    }

    /** Proses logout. */
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
