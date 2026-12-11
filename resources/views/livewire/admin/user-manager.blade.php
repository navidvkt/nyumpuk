<div>
    <div class="page-head">
        <div>
            <h1 class="page-title">Kelola Pengguna</h1>
            <p class="muted">Buat akun dosen/admin, atur status, dan tetapkan dosen wali.</p>
        </div>
        <button type="button" class="btn btn-primary" wire:click="openCreate">
            <x-app-icon name="plus" /> Tambah akun
        </button>
    </div>

    <div class="toolbar">
        <div class="search-box">
            <x-app-icon name="search" />
            <input class="input" type="text" placeholder="Cari nama, email, atau NIM…"
                   wire:model.live.debounce.300ms="search">
        </div>

        <select class="select" wire:model.live="roleFilter">
            <option value="">Semua peran</option>
            <option value="admin">Admin</option>
            <option value="dosen">Dosen</option>
            <option value="mahasiswa">Mahasiswa</option>
        </select>
    </div>

    <div class="card">
        <h2 class="card-title">Daftar akun ({{ $users->count() }})</h2>

        @php
            $roleMeta = [
                'admin' => ['primary', 'Admin'],
                'dosen' => ['accent', 'Dosen'],
                'mahasiswa' => ['teal', 'Mahasiswa'],
            ];
        @endphp

        @forelse ($users as $user)
            @php [$roleTone, $roleLabel] = $roleMeta[$user->role] ?? ['muted', $user->role]; @endphp
            <div class="user-row" wire:key="user-{{ $user->id }}">
                <div class="user-cell">
                    <span class="avatar sm">{{ $user->initials() }}</span>
                    <div>
                        <strong>{{ $user->name }}</strong>
                        <span class="muted">{{ $user->email }}{{ $user->nim ? ', '.$user->nim : '' }}</span>
                    </div>
                </div>

                <div class="user-cell-tags">
                    <x-badge :tone="$roleTone">{{ $roleLabel }}</x-badge>
                    <x-badge :tone="$user->is_active ? 'success' : 'danger'">
                        {{ $user->is_active ? 'Aktif' : 'Nonaktif' }}
                    </x-badge>
                </div>

                <div class="row-actions">
                    @if ($user->role === 'mahasiswa')
                        <button type="button" class="btn btn-sm btn-ghost" wire:click="openMentor({{ $user->id }})">
                            <x-app-icon name="users" /> Dosen wali
                        </button>
                    @endif
                    <button type="button" class="btn btn-sm btn-ghost" wire:click="resetPassword({{ $user->id }})"
                            wire:confirm="Reset kata sandi {{ $user->name }} menjadi 'password'?">
                        Reset sandi
                    </button>
                    <button type="button" class="btn btn-sm {{ $user->is_active ? 'danger' : '' }}"
                            wire:click="toggleActive({{ $user->id }})">
                        {{ $user->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                    </button>
                </div>
            </div>
        @empty
            <x-empty-state title="Tidak ada akun ditemukan" icon="users" />
        @endforelse
    </div>

    {{-- Modal tambah akun --}}
    @if ($showCreateModal)
        <x-modal title="Tambah akun">
            <form wire:submit="createUser">
                <div class="modal-body">
                    <div class="field">
                        <label class="label">Nama lengkap</label>
                        <input class="input" type="text" wire:model="name" autofocus>
                        @error('name') <span class="error-text">{{ $message }}</span> @enderror
                    </div>

                    <div class="field">
                        <label class="label">Email</label>
                        <input class="input" type="email" wire:model="email">
                        @error('email') <span class="error-text">{{ $message }}</span> @enderror
                    </div>

                    <div class="field">
                        <label class="label">Peran</label>
                        <select class="select" wire:model="role">
                            <option value="dosen">Dosen</option>
                            <option value="admin">Admin</option>
                        </select>
                        <span class="hint">Mahasiswa mendaftar sendiri lewat halaman registrasi.</span>
                    </div>

                    <div class="field">
                        <label class="label">Kata sandi awal</label>
                        <input class="input" type="text" wire:model="password">
                        @error('password') <span class="error-text">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="modal-foot">
                    <span class="spacer"></span>
                    <button type="button" class="btn btn-ghost" wire:click="$set('showCreateModal', false)">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </x-modal>
    @endif

    {{-- Modal atur dosen wali --}}
    @if ($showMentorModal)
        <x-modal title="Atur dosen wali">
            <form wire:submit="saveMentor">
                <div class="modal-body">
                    <div class="field">
                        <label class="label">Pilih dosen wali</label>
                        <select class="select" wire:model="mentorDosenId">
                            <option value="">Pilih dosen</option>
                            @foreach ($dosenList as $dosen)
                                <option value="{{ $dosen->id }}">{{ $dosen->name }}</option>
                            @endforeach
                        </select>
                        @error('mentorDosenId') <span class="error-text">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="modal-foot">
                    <span class="spacer"></span>
                    <button type="button" class="btn btn-ghost" wire:click="$set('showMentorModal', false)">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </x-modal>
    @endif
</div>
