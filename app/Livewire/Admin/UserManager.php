<?php

namespace App\Livewire\Admin;

use App\Models\User;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Title;
use Livewire\Component;

/**
 * UserManager = halaman Admin untuk mengelola akun pengguna.
 *
 * Kemampuan:
 *  - Membuat akun Dosen (dan Admin). Mahasiswa mendaftar sendiri lewat halaman registrasi.
 *  - Mengaktifkan / menonaktifkan akun (blokir tanpa menghapus).
 *  - Mengatur ulang kata sandi (reset ke "password").
 *  - Menentukan dosen wali (mentor) untuk tiap mahasiswa.
 */
#[Title('Kelola Pengguna')]
class UserManager extends Component
{
    public string $search = '';

    public string $roleFilter = '';

    // Form buat akun baru
    public bool $showCreateModal = false;

    public string $name = '';

    public string $email = '';

    public string $role = User::ROLE_DOSEN;

    public string $password = 'password';

    // Modal atur dosen wali
    public bool $showMentorModal = false;

    public ?int $mentorMahasiswaId = null;

    public ?int $mentorDosenId = null;

    public function openCreate(): void
    {
        $this->reset(['name', 'email', 'role', 'password']);
        $this->role = User::ROLE_DOSEN;
        $this->password = 'password';
        $this->showCreateModal = true;
        $this->resetErrorBag();
    }

    /** Buat akun dosen/admin baru. */
    public function createUser(): void
    {
        $validated = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')],
            // Admin hanya membuat akun Dosen/Admin (mahasiswa daftar sendiri).
            'role' => ['required', Rule::in([User::ROLE_DOSEN, User::ROLE_ADMIN])],
            'password' => ['required', 'string', 'min:8'],
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => $validated['role'],
            'password' => $validated['password'],
            'is_active' => true,
        ]);

        $this->showCreateModal = false;
        $this->dispatch('notify', message: 'Akun '.$validated['name'].' berhasil dibuat.', type: 'success');
    }

    /** Aktif / nonaktifkan akun. */
    public function toggleActive(int $userId): void
    {
        $user = User::findOrFail($userId);

        // Cegah admin menonaktifkan akun dirinya sendiri.
        if ($user->id === auth()->id()) {
            $this->dispatch('notify', message: 'Kamu tidak bisa menonaktifkan akun sendiri.', type: 'warning');

            return;
        }

        $user->update(['is_active' => ! $user->is_active]);

        $this->dispatch('notify', message: $user->name.($user->is_active ? ' diaktifkan.' : ' dinonaktifkan.'), type: 'success');
    }

    /** Reset kata sandi user ke "password". */
    public function resetPassword(int $userId): void
    {
        $user = User::findOrFail($userId);
        $user->update(['password' => 'password']);

        $this->dispatch('notify', message: 'Kata sandi '.$user->name.' direset menjadi "password".', type: 'success');
    }

    /** Buka modal atur dosen wali untuk mahasiswa. */
    public function openMentor(int $studentId): void
    {
        $student = User::where('role', User::ROLE_MAHASISWA)->findOrFail($studentId);

        $this->mentorMahasiswaId = $student->id;
        $this->mentorDosenId = $student->mentors()->value('users.id');
        $this->showMentorModal = true;
    }

    /** Simpan dosen wali (mengganti yang lama). */
    public function saveMentor(): void
    {
        // Pastikan yang dipilih benar-benar akun berperan dosen (bukan admin/mahasiswa).
        $validated = $this->validate([
            'mentorMahasiswaId' => ['required', Rule::exists('users', 'id')->where('role', User::ROLE_MAHASISWA)],
            'mentorDosenId' => ['required', Rule::exists('users', 'id')->where('role', User::ROLE_DOSEN)],
        ], [
            'mentorDosenId.required' => 'Pilih dosen wali terlebih dahulu.',
            'mentorDosenId.exists' => 'Akun yang dipilih bukan dosen.',
        ]);

        $student = User::where('role', User::ROLE_MAHASISWA)->findOrFail($validated['mentorMahasiswaId']);
        $student->mentors()->sync([$validated['mentorDosenId']]);

        $this->showMentorModal = false;
        $this->dispatch('notify', message: 'Dosen wali '.$student->name.' diperbarui.', type: 'success');
    }

    public function render()
    {
        $users = User::query()
            ->when($this->search !== '', fn ($query) => $query->where(fn ($q) => $q
                ->where('name', 'like', '%'.$this->search.'%')
                ->orWhere('email', 'like', '%'.$this->search.'%')
                ->orWhere('nim', 'like', '%'.$this->search.'%')))
            ->when($this->roleFilter !== '', fn ($query) => $query->where('role', $this->roleFilter))
            ->with('programStudy')
            ->orderBy('role')
            ->orderBy('name')
            ->get();

        return view('livewire.admin.user-manager', [
            'users' => $users,
            'dosenList' => User::where('role', User::ROLE_DOSEN)->orderBy('name')->get(),
        ]);
    }
}
