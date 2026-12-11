<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Masuk' }}</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('nyumpuk-logo.svg') }}">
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
</body>
</html>
