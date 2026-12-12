<x-layouts.guest title="Atur Ulang Kata Sandi">
    <div class="auth-card">
        <h2 class="auth-title">Atur ulang kata sandi</h2>
        <p class="muted">Buat kata sandi baru untuk akunmu.</p>

        @if ($errors->any())
            <div class="alert alert-danger" role="alert">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('password.update') }}" class="auth-form">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">

            <div class="field">
                <label class="label" for="email">Email</label>
                <input id="email" class="input" type="email" name="email"
                       value="{{ old('email', $email) }}" required autocomplete="username">
            </div>

            <div class="field">
                <label class="label" for="password">Kata sandi baru</label>
                <div class="input-wrap">
                    <input id="password" class="input" type="password" name="password"
                           required autocomplete="new-password">
                    <button type="button" class="pw-toggle" data-password-toggle="#password"
                            aria-label="Tampilkan kata sandi" aria-pressed="false">
                        <x-app-icon name="eye" class="icon-on" />
                        <x-app-icon name="eye-off" class="icon-off" />
                    </button>
                </div>
                <span class="hint">Minimal 8 karakter.</span>
            </div>

            <div class="field">
                <label class="label" for="password_confirmation">Ulangi kata sandi baru</label>
                <div class="input-wrap">
                    <input id="password_confirmation" class="input" type="password"
                           name="password_confirmation" required autocomplete="new-password">
                    <button type="button" class="pw-toggle" data-password-toggle="#password_confirmation"
                            aria-label="Tampilkan kata sandi" aria-pressed="false">
                        <x-app-icon name="eye" class="icon-on" />
                        <x-app-icon name="eye-off" class="icon-off" />
                    </button>
                </div>
            </div>

            <button type="submit" class="btn btn-primary btn-block">Simpan kata sandi</button>
        </form>
    </div>
</x-layouts.guest>
