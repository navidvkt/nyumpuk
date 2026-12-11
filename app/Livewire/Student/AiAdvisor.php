<?php

namespace App\Livewire\Student;

use App\Services\AiAdvisorService;
use Livewire\Attributes\Title;
use Livewire\Component;

/**
 * AiAdvisor = halaman AI Study Advisor.
 *
 * Menekan tombol "Buat rekomendasi" akan:
 *  1. Memanggil AiAdvisorService (coba Gemini, jika tidak bisa pakai analisis lokal).
 *  2. Menyimpan hasilnya ke tabel ai_recommendations.
 *  3. Menampilkan ringkasan, daftar prioritas, dan tips.
 */
#[Title('AI Study Advisor')]
class AiAdvisor extends Component
{
    /** Apakah API key Gemini sudah diisi (menentukan pesan yang ditampilkan). */
    public bool $hasKey = false;

    /** Penanda proses (untuk menonaktifkan tombol saat AI sedang bekerja). */
    public bool $busy = false;

    public function mount(): void
    {
        $this->hasKey = filled(config('services.gemini.key'));
    }

    /** Buat rekomendasi baru. */
    public function generate(): void
    {
        $this->busy = true;

        $user = auth()->user();
        $result = app(AiAdvisorService::class)->suggest($user);

        $user->aiRecommendations()->create([
            'summary' => $result['summary'],
            'priorities' => $result['priorities'],
            'tips' => $result['tips'],
            'source' => $result['source'],
        ]);

        $this->busy = false;
        $this->hasKey = filled(config('services.gemini.key'));

        $this->dispatch('notify', message: $result['source'] === 'gemini'
            ? 'Rekomendasi dari Gemini berhasil dibuat.'
            : 'Rekomendasi dibuat dari data tugas dan belajarmu.', type: 'success');
    }

    /** Hapus seluruh riwayat rekomendasi milik mahasiswa ini. */
    public function clearHistory(): void
    {
        auth()->user()->aiRecommendations()->delete();
        $this->dispatch('notify', message: 'Riwayat rekomendasi dikosongkan.', type: 'success');
    }

    public function render()
    {
        $user = auth()->user();

        return view('livewire.student.ai-advisor', [
            'latest' => $user->aiRecommendations()->latest()->first(),
            'history' => $user->aiRecommendations()->latest()->take(6)->get(),
        ]);
    }
}
