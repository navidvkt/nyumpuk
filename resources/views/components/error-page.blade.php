@props([
    'code' => '500',
    'title' => 'Terjadi kesalahan',
    'message' => 'Ada gangguan kecil. Coba muat ulang halaman sebentar lagi.',
])

{{--
    error-page = kerangka halaman kesalahan (404, 403, 419, 500, 503).
    Dipanggil dari resources/views/errors/*.blade.php.

    Halaman ini berdiri sendiri (tanpa layout aplikasi) supaya tetap aman
    ditampilkan walau sesi/login sedang bermasalah.
--}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>{{ $code }} - {{ $title }}</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('nyumpuk-logo.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@600;800&family=Plus+Jakarta+Sans:wght@500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <main class="error-page">
        <section class="error-card">
            <a href="{{ url('/') }}" class="error-logo">
                <img src="{{ asset('nyumpuk-logo.svg') }}" alt="" width="40" height="40"> Nyumpuk
            </a>
            <p class="error-code">{{ $code }}</p>
            <h1>{{ $title }}</h1>
            <p class="muted">{{ $message }}</p>
            <a href="{{ url('/') }}" class="btn btn-primary">Kembali ke beranda</a>
        </section>
    </main>
</body>
</html>
