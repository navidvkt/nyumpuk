<?php

namespace App\Livewire\Shared;

use Illuminate\Validation\Rule;
use Livewire\Attributes\Title;
use Livewire\Component;

/**
 * ProfileForm = halaman "Profil Saya" untuk SEMUA peran.
 * Ada dua form: ubah data profil, dan ubah kata sandi.
 *
 * Ini contoh komponen Livewire penuh (full-page): dibuka lewat route
 * Route::livewire('/profil', ProfileForm::class), lihat routes/web.php.
 */
#[Title('Profil Saya')]
class ProfileForm extends Component
{
    // Bidang data profil
    public string $name = '';

    public string $email = '';

    public ?string $phone = '';

    // Bidang kata sandi
    public string $current_password = '';

    public string $new_password = '';

    public string $new_password_confirmation = '';

    /** Diisi sekali saat halaman dibuka: muat data user yang sedang login. */
    public function mount(): void
    {
        $user = auth()->user();
        $this->name = $user->name;
        $this->email = $user->email;
        $this->phone = $user->phone;
    }

    /** Simpan perubahan data profil. */
    public function updateProfile(): void
    {
        $user = auth()->user();

        $validated = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            // Email harus unik, kecuali milik user ini sendiri.
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'phone' => ['nullable', 'string', 'max:20'],
        ]);

        $user->update($validated);

        $this->dispatch('notify', message: 'Profil berhasil diperbarui.', type: 'success');
    }

    /** Ganti kata sandi (wajib memasukkan kata sandi lama). */
    public function updatePassword(): void
    {
        $this->validate([
            'current_password' => ['required', 'current_password'],
            'new_password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        auth()->user()->update(['password' => $this->new_password]);

        $this->reset('current_password', 'new_password', 'new_password_confirmation');
        $this->dispatch('notify', message: 'Kata sandi berhasil diubah.', type: 'success');
    }

    public function render()
    {
        return view('livewire.shared.profile-form');
    }
}
