<x-layouts.guest title="Lupa Kata Sandi">
    <div class="auth-card">
        <h2 class="auth-title">Lupa kata sandi</h2>
        <p class="muted">Masukkan email akunmu. Kami akan mengirim tautan untuk membuat kata sandi baru.</p>

        @if (session('success'))
            <div class="alert alert-success" role="alert">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger" role="alert">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('password.email') }}" class="auth-form">
            @csrf

            <div class="field">
                <label class="label" for="email">Email</label>
                <input id="email" class="input" type="email" name="email"
                       value="{{ old('email') }}" required autofocus autocomplete="username">
            </div>

            <button type="submit" class="btn btn-primary btn-block">Kirim tautan atur ulang</button>
        </form>

        <p class="hint">Belum menerima email? Hubungi admin untuk mengatur ulang kata sandi.</p>

        <p class="auth-alt">
            Ingat kata sandimu? <a href="{{ route('login') }}">Kembali ke halaman masuk</a>
        </p>
    </div>
</x-layouts.guest>
