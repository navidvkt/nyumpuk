<?php

namespace App\Livewire\Dosen;

use App\Models\GuidanceMessage;
use App\Services\StudentAnalytics;
use Livewire\Attributes\Title;
use Livewire\Component;

/**
 * Monitoring = dasbor dosen untuk memantau SEMUA mahasiswa bimbingannya
 * dalam satu tampilan (tidak perlu tanya satu-satu).
 *
 * Menampilkan: rata-rata jam belajar kelas, jumlah mahasiswa berisiko,
 * daftar mahasiswa beserta ringkasan tugas & tingkat risikonya (deteksi dini).
 *
 * REALTIME: view memakai "wire:poll.10s" sehingga data ter-update sendiri.
 */
#[Title('Pemantauan Mahasiswa')]
class Monitoring extends Component
{
    public string $search = '';

    // Data modal "kirim pesan bimbingan"
    public bool $showModal = false;

    public ?int $messageToId = null;

    public string $subject = '';

    public string $body = '';

    /** Buka modal kirim pesan untuk mahasiswa tertentu. */
    public function openMessage(int $studentId): void
    {
        $student = $this->mentoredStudent($studentId);

        $this->messageToId = $student->id;
        $this->subject = 'Bimbingan belajar';
        $this->body = '';
        $this->showModal = true;
    }

    /** Kirim pesan bimbingan + notifikasi (lonceng) ke mahasiswa. */
    public function sendMessage(): void
    {
        $validated = $this->validate([
            'subject' => ['required', 'string', 'max:255'],
            'body' => ['required', 'string', 'max:2000'],
        ]);

        $student = $this->mentoredStudent($this->messageToId);

        GuidanceMessage::create([
            'dosen_id' => auth()->id(),
            'mahasiswa_id' => $student->id,
            'subject' => $validated['subject'],
            'body' => $validated['body'],
        ]);

        // Buat notifikasi untuk mahasiswa. Karena lonceng memakai polling,
        // notifikasi ini muncul otomatis di layar mahasiswa.
        $student->notifications()->create([
            'type' => 'info',
            'title' => 'Pesan baru dari '.auth()->user()->name,
            'body' => $validated['subject'],
            'link' => route('student.messages'),
        ]);

        $this->closeModal();
        $this->dispatch('notify', message: 'Pesan terkirim ke '.$student->name.'.', type: 'success');
    }

    public function closeModal(): void
    {
        $this->showModal = false;
        $this->messageToId = null;
        $this->subject = '';
        $this->body = '';
        $this->resetErrorBag();
    }

    public function render()
    {
        $analytics = app(StudentAnalytics::class);

        $students = auth()->user()->mentoredStudents()
            ->with('programStudy')
            ->when($this->search !== '', fn ($query) => $query->where('name', 'like', '%'.$this->search.'%'))
            ->orderBy('name')
            ->get();

        // Susun baris data: mahasiswa + metriknya.
        $rows = $students->map(fn ($student) => [
            'student' => $student,
            'summary' => $analytics->taskSummary($student),
            'risk' => $analytics->risk($student),
            'weekly_hours' => round($analytics->weeklyMinutes($student) / 60, 1),
            'streak' => $analytics->streak($student),
        ]);

        return view('livewire.dosen.monitoring', [
            'rows' => $rows,
            'averageHours' => round($rows->avg('weekly_hours') ?? 0, 1),
            'highRiskCount' => $rows->where('risk.level', 'tinggi')->count(),
            'totalStudents' => $rows->count(),
        ]);
    }

    /** Pastikan mahasiswa ini benar-benar bimbingan dosen yang login. */
    private function mentoredStudent(?int $studentId)
    {
        return auth()->user()->mentoredStudents()->findOrFail($studentId);
    }
}
