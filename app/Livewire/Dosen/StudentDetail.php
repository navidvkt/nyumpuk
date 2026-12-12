<?php

namespace App\Livewire\Dosen;

use App\Models\GuidanceMessage;
use App\Models\User;
use App\Services\StudentAnalytics;
use Livewire\Attributes\Title;
use Livewire\Component;

/**
 * StudentDetail = halaman detail satu mahasiswa bimbingan.
 *
 * Dipakai saat sesi bimbingan/perwalian: dosen melihat "bukti nyata" —
 * daftar tugas (Kanban), riwayat Study Log, grafik tren belajar, dan
 * status risiko — supaya arahan tepat sasaran, bukan sekadar menebak.
 *
 * Dibuka lewat route /dosen/mahasiswa/{user}; {user} otomatis diisi
 * model User (route model binding).
 *
 * REALTIME: view memakai "wire:poll.15s".
 */
#[Title('Detail Mahasiswa')]
class StudentDetail extends Component
{
    /** Mahasiswa yang sedang dilihat. */
    public User $student;

    // Data modal kirim pesan
    public bool $showModal = false;

    public string $subject = '';

    public string $body = '';

    /**
     * $user diisi otomatis dari URL. Kita cek dulu bahwa mahasiswa ini
     * benar bimbingannya; kalau bukan, akses ditolak (404).
     */
    public function mount(User $user): void
    {
        $this->student = auth()->user()->mentoredStudents()->findOrFail($user->id);
    }

    public function openMessage(): void
    {
        $this->subject = 'Bimbingan belajar';
        $this->body = '';
        $this->showModal = true;
    }

    public function sendMessage(): void
    {
        $validated = $this->validate([
            'subject' => ['required', 'string', 'max:255'],
            'body' => ['required', 'string', 'max:2000'],
        ]);

        GuidanceMessage::create([
            'dosen_id' => auth()->id(),
            'mahasiswa_id' => $this->student->id,
            'subject' => $validated['subject'],
            'body' => $validated['body'],
        ]);

        $this->student->notifications()->create([
            'type' => 'info',
            'title' => 'Pesan baru dari '.auth()->user()->name,
            'body' => $validated['subject'],
            'link' => route('student.messages'),
        ]);

        $this->closeModal();
        $this->dispatch('notify', message: 'Pesan terkirim ke '.$this->student->name.'.', type: 'success');
    }

    public function closeModal(): void
    {
        $this->showModal = false;
        $this->subject = '';
        $this->body = '';
        $this->resetErrorBag();
    }

    public function render()
    {
        $analytics = app(StudentAnalytics::class);

        return view('livewire.dosen.student-detail', [
            'summary' => $analytics->taskSummary($this->student),
            'risk' => $analytics->risk($this->student),
            'weeklyHours' => round($analytics->weeklyMinutes($this->student) / 60, 1),
            'streak' => $analytics->streak($this->student),
            'series' => $analytics->dailyHours($this->student, 7),
            'tasks' => $this->student->tasks()->with('course')->orderByRaw('due_date IS NULL, due_date')->get(),
            'logs' => $this->student->studyLogs()->with('course')->orderByDesc('studied_at')->take(15)->get(),
        ]);
    }
}
