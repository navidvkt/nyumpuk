<?php

namespace App\Http\Controllers;

use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;

/**
 * PasswordResetController menangani alur "lupa kata sandi":
 *  1) pengunjung mengisi email,
 *  2) sistem mengirim tautan reset,
 *  3) pengunjung membuka tautan dan membuat kata sandi baru.
 *
 * Memakai fitur bawaan Laravel (Password broker + tabel password_reset_tokens),
 * jadi aman dan sesuai standar.
 *
 * Catatan: pengiriman email memakai konfigurasi MAIL_*. Saat ini defaultnya
 * "log", sehingga tautan hanya tercatat di log. Isi kunci SMTP untuk
 * mengaktifkan pengiriman email sungguhan.
 */
class PasswordResetController extends Controller
{
    /** Tampilkan form minta tautan reset. */
    public function request(): View
    {
        return view('auth.forgot-password');
    }

    /** Kirim tautan reset ke email. */
    public function email(Request $request): RedirectResponse
    {
        $request->validate(['email' => ['required', 'email']]);

        $status = Password::sendResetLink($request->only('email'));

        if ($status === Password::RESET_LINK_SENT) {
            return back()->with('success', 'Tautan atur ulang sudah dikirim. Silakan periksa emailmu.');
        }

        return back()->withErrors([
            'email' => 'Email tidak ditemukan atau permintaan terlalu sering. Coba lagi.',
        ]);
    }

    /** Tampilkan form membuat kata sandi baru. */
    public function reset(Request $request, string $token): View
    {
        return view('auth.reset-password', [
            'token' => $token,
            'email' => $request->query('email'),
        ]);
    }

    /** Simpan kata sandi baru. */
    public function update(Request $request): RedirectResponse
    {
        $request->validate([
            'token' => ['required'],
            'email' => ['required', 'email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function ($user, string $password): void {
                $user->forceFill(['password' => $password])
                    ->setRememberToken(Str::random(60));
                $user->save();

                event(new PasswordReset($user));
            }
        );

        if ($status === Password::PASSWORD_RESET) {
            return redirect()->route('login')
                ->with('success', 'Kata sandi berhasil diubah. Silakan masuk dengan kata sandi baru.');
        }

        return back()->withErrors([
            'email' => 'Tautan tidak berlaku atau sudah kedaluwarsa. Minta tautan baru.',
        ]);
    }
}
