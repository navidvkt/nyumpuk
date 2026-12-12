<div>
    <div class="page-head">
        <div>
            <h1 class="page-title">Profil Saya</h1>
            <p class="muted">Kelola data akun dan kata sandimu.</p>
        </div>
    </div>

    <div class="grid grid-2">
        {{-- Form 1: data profil --}}
        <form wire:submit="updateProfile" class="card">
            <h2 class="card-title">Data Profil</h2>

            <div class="field">
                <label class="label" for="name">Nama lengkap</label>
                <input id="name" class="input" type="text" wire:model="name">
                @error('name') <span class="error-text">{{ $message }}</span> @enderror
            </div>

            <div class="field">
                <label class="label" for="email">Email</label>
                <input id="email" class="input" type="email" wire:model="email">
                @error('email') <span class="error-text">{{ $message }}</span> @enderror
            </div>

            <div class="field">
                <label class="label" for="phone">Nomor HP</label>
                <input id="phone" class="input" type="text" wire:model="phone" placeholder="Opsional">
                @error('phone') <span class="error-text">{{ $message }}</span> @enderror
            </div>

            <button type="submit" class="btn btn-primary" wire:loading.attr="disabled">
                <span wire:loading.remove>Simpan profil</span>
                <span wire:loading>Menyimpan…</span>
            </button>
        </form>

        {{-- Form 2: ganti kata sandi --}}
        <form wire:submit="updatePassword" class="card">
            <h2 class="card-title">Ganti Kata Sandi</h2>

            <div class="field">
                <label class="label" for="current_password">Kata sandi saat ini</label>
                <div class="input-wrap">
                    <input id="current_password" class="input" type="password" wire:model="current_password">
                    <button type="button" class="pw-toggle" data-password-toggle="#current_password"
                            aria-label="Tampilkan kata sandi" aria-pressed="false">
                        <x-app-icon name="eye" class="icon-on" />
                        <x-app-icon name="eye-off" class="icon-off" />
                    </button>
                </div>
                @error('current_password') <span class="error-text">{{ $message }}</span> @enderror
            </div>

            <div class="field">
                <label class="label" for="new_password">Kata sandi baru</label>
                <div class="input-wrap">
                    <input id="new_password" class="input" type="password" wire:model="new_password">
                    <button type="button" class="pw-toggle" data-password-toggle="#new_password"
                            aria-label="Tampilkan kata sandi" aria-pressed="false">
                        <x-app-icon name="eye" class="icon-on" />
                        <x-app-icon name="eye-off" class="icon-off" />
                    </button>
                </div>
                <span class="hint">Minimal 8 karakter.</span>
                @error('new_password') <span class="error-text">{{ $message }}</span> @enderror
            </div>

            <div class="field">
                <label class="label" for="new_password_confirmation">Ulangi kata sandi baru</label>
                <div class="input-wrap">
                    <input id="new_password_confirmation" class="input" type="password" wire:model="new_password_confirmation">
                    <button type="button" class="pw-toggle" data-password-toggle="#new_password_confirmation"
                            aria-label="Tampilkan kata sandi" aria-pressed="false">
                        <x-app-icon name="eye" class="icon-on" />
                        <x-app-icon name="eye-off" class="icon-off" />
                    </button>
                </div>
            </div>

            <button type="submit" class="btn btn-primary" wire:loading.attr="disabled">
                <span wire:loading.remove>Ubah kata sandi</span>
                <span wire:loading>Menyimpan…</span>
            </button>
        </form>
    </div>
</div>
