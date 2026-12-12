<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Masuk' }}</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('nyumpuk-logo.svg') }}">
    <link rel="canonical" href="{{ url()->current() }}">

    {{-- Metadata untuk mesin pencari dan saat tautan dibagikan. --}}
    <meta name="description" content="Nyumpuk membantu mahasiswa mengelola tugas, mencatat waktu belajar, dan mendapatkan saran prioritas belajar dari AI.">
    <meta name="theme-color" content="#5b4ce0">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="Nyumpuk">
    <meta property="og:title" content="Nyumpuk, belajar lebih teratur">
    <meta property="og:description" content="Kelola tugas, catat waktu belajar, dan dapatkan saran prioritas dari AI.">
    <meta property="og:image" content="{{ asset('nyumpuk-logo.svg') }}">
    <meta name="twitter:card" content="summary">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="guest-body">
    {{--
        Layout khusus halaman tamu (login & register).
        Dipakai dari view biasa dengan: <x-layouts.guest title="Masuk"> ... </x-layouts.guest>
        Isi tag akan masuk ke $slot di bawah ini.
    --}}
    <div class="guest-shell">
        <section class="guest-hero">
            <a href="{{ route('login') }}" class="brand brand-light">
                <img src="{{ asset('nyumpuk-logo.svg') }}" alt="" width="44" height="44">
                <span class="brand-name">Nyumpuk</span>
            </a>
            <h1>A calmer,<br>brighter study life.</h1>
            <p>Kelola tugas, catat waktu belajar, dan dapatkan saran prioritas dari AI.
               Semua di satu tempat, bersama dosen walimu.</p>
            <ul class="guest-points">
                <li><x-app-icon name="kanban" /> Papan tugas visual</li>
                <li><x-app-icon name="clock" /> Catatan belajar harian</li>
                <li><x-app-icon name="spark" /> Rekomendasi belajar AI</li>
                <li><x-app-icon name="users" /> Deteksi dini bersama dosen</li>
            </ul>
        </section>

        <section class="guest-panel">
            {{ $slot }}
        </section>
    </div>

    {{-- Perilaku kecil: tombol lihat kata sandi, cegah klik ganda. --}}
    <script src="{{ asset('js/ui.js') }}" defer></script>
</body>
</html>
