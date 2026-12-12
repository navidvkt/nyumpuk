<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\PasswordResetController;
use App\Livewire\Admin\MasterData;
use App\Livewire\Admin\UserManager;
use App\Livewire\Dosen\Monitoring;
use App\Livewire\Dosen\StudentDetail;
use App\Livewire\Shared\ProfileForm;
use App\Livewire\Student\AiAdvisor;
use App\Livewire\Student\Dashboard;
use App\Livewire\Student\KanbanBoard;
use App\Livewire\Student\MessageInbox;
use App\Livewire\Student\StudyLogbook;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Daftar Route (pintu masuk aplikasi)
|--------------------------------------------------------------------------
| Route::livewire(...) dipakai untuk komponen Livewire "satu halaman penuh".
| Middleware 'role:...' membatasi siapa yang boleh membuka halaman.
*/

// Halaman awal: arahkan ke login atau beranda sesuai status login.
Route::get('/', fn () => redirect()->route(auth()->check() ? 'home' : 'login'));

// --- Autentikasi (hanya untuk pengunjung yang belum login) ---
Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:6,1')->name('login.store');

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:6,1')->name('register.store');

    // Lupa kata sandi: minta tautan, lalu buat kata sandi baru.
    Route::get('/lupa-kata-sandi', [PasswordResetController::class, 'request'])->name('password.request');
    Route::post('/lupa-kata-sandi', [PasswordResetController::class, 'email'])->middleware('throttle:6,1')->name('password.email');
    Route::get('/reset-kata-sandi/{token}', [PasswordResetController::class, 'reset'])->name('password.reset');
    Route::post('/reset-kata-sandi', [PasswordResetController::class, 'update'])->middleware('throttle:6,1')->name('password.update');
});

// Logout (perlu login).
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// --- Setelah login ---
Route::middleware('auth')->group(function (): void {
    // Arahkan ke halaman utama sesuai peran.
    Route::get('/home', fn () => redirect()->route(auth()->user()->homeRoute()))->name('home');

    // Profil untuk semua peran.
    Route::livewire('/profil', ProfileForm::class)
        ->middleware('role:admin,dosen,mahasiswa')
        ->name('profile');
});

// --- Halaman khusus Mahasiswa ---
Route::middleware(['auth', 'role:mahasiswa'])->group(function (): void {
    Route::livewire('/belajar', Dashboard::class)->name('student.dashboard');
    Route::livewire('/tugas', KanbanBoard::class)->name('student.kanban');
    Route::livewire('/study-log', StudyLogbook::class)->name('student.study-log');
    Route::livewire('/ai-advisor', AiAdvisor::class)->name('student.ai');
    Route::livewire('/pesan', MessageInbox::class)->name('student.messages');
});

// --- Halaman khusus Dosen ---
Route::middleware(['auth', 'role:dosen'])->group(function (): void {
    Route::livewire('/pemantauan', Monitoring::class)->name('dosen.monitoring');
    // {user} diisi otomatis dengan model User (route model binding).
    Route::livewire('/pemantauan/{user}', StudentDetail::class)->name('dosen.student');
});

// --- Halaman khusus Admin ---
Route::middleware(['auth', 'role:admin'])->group(function (): void {
    Route::livewire('/pengguna', UserManager::class)->name('admin.users');
    Route::livewire('/master-data', MasterData::class)->name('admin.master');
});
