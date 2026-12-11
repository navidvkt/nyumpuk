<x-layouts.guest title="Daftar">
    <div class="auth-card">
        <h2 class="auth-title">Daftar akun mahasiswa</h2>
        <p class="muted">Isi data di bawah untuk mulai menggunakan Nyumpuk.</p>

        @if ($errors->any())
            <div class="alert alert-danger">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('register.store') }}" class="auth-form">
            @csrf

            <div class="field">
                <label class="label" for="name">Nama lengkap</label>
                <input id="name" class="input" type="text" name="name"
                       value="{{ old('name') }}" required autofocus>
            </div>

            <div class="field">
                <label class="label" for="nim">NIM</label>
                <input id="nim" class="input" type="text" name="nim" value="{{ old('nim') }}" required>
            </div>

            <div class="field">
                <label class="label" for="email">Email</label>
                <input id="email" class="input" type="email" name="email" value="{{ old('email') }}" required>
            </div>

            <div class="field">
                <label class="label" for="program_study_id">Program studi</label>
                <select id="program_study_id" class="select" name="program_study_id">
                    <option value="">Pilih program studi</option>
                    @foreach ($programStudies as $program)
                        <option value="{{ $program->id }}" @selected(old('program_study_id') == $program->id)>
                            {{ $program->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="field">
                <label class="label" for="password">Kata sandi</label>
                <input id="password" class="input" type="password" name="password" required autocomplete="new-password">
                <span class="hint">Minimal 8 karakter.</span>
            </div>

            <div class="field">
                <label class="label" for="password_confirmation">Ulangi kata sandi</label>
                <input id="password_confirmation" class="input" type="password" name="password_confirmation" required>
            </div>

            <button type="submit" class="btn btn-primary btn-block">Daftar &amp; masuk</button>
        </form>

        <p class="auth-alt">
            Sudah punya akun? <a href="{{ route('login') }}">Masuk di sini</a>
        </p>
    </div>
</x-layouts.guest>
