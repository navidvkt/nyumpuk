<x-layouts.guest title="Masuk">
    <div class="auth-card">
        <h2 class="auth-title">Masuk</h2>
        <p class="muted">Selamat datang kembali! Masuk untuk melanjutkan.</p>

        @if (session('success'))
            <div class="alert alert-success" role="alert">{{ session('success') }}</div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger" role="alert">{{ session('error') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger" role="alert">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('login.store') }}" class="auth-form">
            @csrf

            <div class="field">
                <label class="label" for="email">Email</label>
                <input id="email" class="input" type="email" name="email"
                       value="{{ old('email') }}" required autofocus autocomplete="username">
            </div>

            <div class="field">
                <label class="label" for="password">Kata sandi</label>
                <div class="input-wrap">
                    <input id="password" class="input" type="password" name="password"
                           required autocomplete="current-password">
                    <button type="button" class="pw-toggle" data-password-toggle="#password"
                            aria-label="Tampilkan kata sandi" aria-pressed="false">
                        <x-app-icon name="eye" class="icon-on" />
                        <x-app-icon name="eye-off" class="icon-off" />
                    </button>
                </div>
            </div>

            <div class="auth-row">
                <label class="check">
                    <input type="checkbox" name="remember" value="1"> Ingat saya
                </label>
                <a class="auth-link" href="{{ route('password.request') }}">Lupa kata sandi?</a>
            </div>

            <button type="submit" class="btn btn-primary btn-block">Masuk</button>
        </form>

        <p class="auth-alt">
            Belum punya akun?
            <a href="{{ route('register') }}">Daftar sebagai mahasiswa</a>
        </p>

        <div class="demo-box">
            <strong>Akun demo</strong>
            <span class="muted">Kata sandi semuanya: <code>password</code></span>
            <ul>
                <li><b>Admin</b>: admin@nyumpuk.test</li>
                <li><b>Dosen</b>: dosen@nyumpuk.test</li>
                <li><b>Mahasiswa</b>: andi@nyumpuk.test (berisiko) atau bella@nyumpuk.test</li>
            </ul>
        </div>
    </div>
</x-layouts.guest>
