<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Nyumpuk' }}</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('nyumpuk-logo.svg') }}">
    <link rel="canonical" href="{{ url()->current() }}">

    {{-- Metadata untuk mesin pencari dan saat tautan dibagikan. --}}
    <meta name="description" content="Nyumpuk membantu mengelola tugas, mencatat waktu belajar, dan memberi saran prioritas belajar bersama dosen wali.">
    <meta name="theme-color" content="#5b4ce0">
    <meta name="robots" content="noindex, nofollow">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="Nyumpuk">
    <meta property="og:title" content="{{ $title ?? 'Nyumpuk' }}">
    <meta property="og:description" content="Kelola tugas, catat waktu belajar, dan dapatkan saran prioritas dari AI.">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ asset('nyumpuk-logo.svg') }}">
    <meta name="twitter:card" content="summary">

    {{-- Font dari Google Fonts (satu-satunya koneksi internet saat memakai aplikasi). --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    {{-- CSS utama aplikasi (ditulis manual di public/css/app.css, tanpa proses build). --}}
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
@php
    $user = auth()->user();

    // Daftar menu di sidebar, disesuaikan dengan peran yang login.
    $menu = match (true) {
        $user->isMahasiswa() => [
            ['route' => 'student.dashboard', 'label' => 'Beranda', 'icon' => 'home'],
            ['route' => 'student.kanban', 'label' => 'Papan Tugas', 'icon' => 'kanban'],
            ['route' => 'student.study-log', 'label' => 'Study Log', 'icon' => 'clock'],
            ['route' => 'student.ai', 'label' => 'AI Advisor', 'icon' => 'spark'],
            ['route' => 'student.messages', 'label' => 'Pesan Dosen', 'icon' => 'mail'],
        ],
        $user->isDosen() => [
            ['route' => 'dosen.monitoring', 'label' => 'Pemantauan', 'icon' => 'users'],
        ],
        default => [
            ['route' => 'admin.users', 'label' => 'Kelola Pengguna', 'icon' => 'users'],
            ['route' => 'admin.master', 'label' => 'Data Master', 'icon' => 'layers'],
        ],
    };

    $roleLabel = match ($user->role) {
        'admin' => 'Administrator',
        'dosen' => 'Dosen Wali',
        default => 'Mahasiswa',
    };
@endphp

<div class="app-shell">
    <aside class="sidebar">
        <a href="{{ route('home') }}" class="brand" wire:navigate>
            <img src="{{ asset('nyumpuk-logo.svg') }}" alt="" width="44" height="44">
            <span>
                <span class="brand-name">Nyumpuk</span>
                <span class="brand-tag">Belajar lebih teratur</span>
            </span>
        </a>

        <nav class="nav-list">
            @foreach ($menu as $item)
                <a href="{{ route($item['route']) }}" wire:navigate
                   class="nav-item {{ request()->routeIs($item['route'].'*') ? 'active' : '' }}">
                    <x-app-icon :name="$item['icon']" />
                    <span>{{ $item['label'] }}</span>
                </a>
            @endforeach

            <a href="{{ route('profile') }}" wire:navigate
               class="nav-item {{ request()->routeIs('profile') ? 'active' : '' }}">
                <x-app-icon name="user" />
                <span>Profil Saya</span>
            </a>
        </nav>

        <div class="sidebar-foot">
            <span class="role-pill">{{ $roleLabel }}</span>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="nav-item nav-logout">
                    <x-app-icon name="logout" />
                    <span>Keluar</span>
                </button>
            </form>
        </div>
    </aside>

    <div class="main">
        <header class="topbar">
            <a href="{{ route('home') }}" class="topbar-brand" wire:navigate>
                <img src="{{ asset('nyumpuk-logo.svg') }}" alt="" width="32" height="32"> Nyumpuk
            </a>

            <div class="topbar-actions">
                <livewire:shared.notification-bell />

                <a href="{{ route('profile') }}" class="user-chip" wire:navigate>
                    <span class="avatar">{{ $user->initials() }}</span>
                    <span class="user-chip-name">{{ $user->name }}</span>
                </a>

                <form method="POST" action="{{ route('logout') }}" class="topbar-logout">
                    @csrf
                    <button type="submit" class="icon-btn" aria-label="Keluar">
                        <x-app-icon name="logout" />
                    </button>
                </form>
            </div>
        </header>

        {{-- Pesan sukses/gagal dari proses biasa (redirect) --}}
        @if (session('success'))
            <div class="alert alert-success" role="alert">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger" role="alert">{{ session('error') }}</div>
        @endif

        <main class="page">
            {{ $slot }}
        </main>
    </div>
</div>

{{-- Komponen toast global: menampilkan pesan singkat dari event 'notify'. --}}
<livewire:shared.toast />

{{-- Perilaku kecil: tombol lihat kata sandi, cegah klik ganda. --}}
<script src="{{ asset('js/ui.js') }}" defer></script>
</body>
</html>
