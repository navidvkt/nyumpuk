<?php

namespace App\Livewire\Student;

use App\Models\Course;
use App\Models\StudyLog;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Title;
use Livewire\Component;

/**
 * StudyLogbook = halaman pencatatan belajar (Study Log) mahasiswa.
 *
 * Mahasiswa mencatat: mata kuliah, materi, durasi (menit), tingkat kesulitan,
 * tanggal, dan catatan. Data ini menjadi bahan grafik dan analisis AI.
 */
#[Title('Study Log')]
class StudyLogbook extends Component
{
    public ?string $courseId = null;

    public string $topic = '';

    public ?int $minutes = 60;

    public string $difficulty = StudyLog::DIFFICULTY_MEDIUM;

    public ?string $studiedAt = null;

    public ?string $notes = null;

    public ?int $editingId = null;

    public bool $showModal = false;

    protected function rules(): array
    {
        return [
            'courseId' => ['nullable', 'exists:courses,id'],
            'topic' => ['required', 'string', 'max:255'],
            'minutes' => ['required', 'integer', 'min:5', 'max:600'],
            'difficulty' => ['required', Rule::in(StudyLog::DIFFICULTIES)],
            'studiedAt' => ['required', 'date'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ];
    }

    /** Saat halaman dibuka, tanggal default = hari ini. */
    public function mount(): void
    {
        $this->studiedAt = now()->toDateString();
    }

    public function openCreate(): void
    {
        $this->resetForm();
        $this->studiedAt = now()->toDateString();
        $this->showModal = true;
    }

    public function editLog(int $id): void
    {
        $log = $this->ownLog($id);

        $this->editingId = $log->id;
        $this->courseId = $log->course_id === null ? null : (string) $log->course_id;
        $this->topic = $log->topic;
        $this->minutes = $log->minutes;
        $this->difficulty = $log->difficulty;
        $this->studiedAt = $log->studied_at->toDateString();
        $this->notes = $log->notes;
        $this->showModal = true;
    }

    public function saveLog(): void
    {
        $this->courseId = $this->courseId ?: null;
        $this->notes = $this->notes ?: null;

        $validated = $this->validate();

        $payload = [
            'course_id' => $validated['courseId'],
            'topic' => $validated['topic'],
            'minutes' => $validated['minutes'],
            'difficulty' => $validated['difficulty'],
            'studied_at' => $validated['studiedAt'],
            'notes' => $validated['notes'],
        ];

        if ($this->editingId !== null) {
            $this->ownLog($this->editingId)->update($payload);
            $message = 'Catatan belajar diperbarui.';
        } else {
            auth()->user()->studyLogs()->create($payload);
            $message = 'Catatan belajar disimpan. Terus jaga ritmenya!';
        }

        $this->closeModal();
        $this->dispatch('notify', message: $message, type: 'success');
    }

    public function deleteLog(int $id): void
    {
        $this->ownLog($id)->delete();
        $this->closeModal();
        $this->dispatch('notify', message: 'Catatan belajar dihapus.', type: 'success');
    }

    public function closeModal(): void
    {
        $this->showModal = false;
        $this->editingId = null;
        $this->resetForm();
        $this->resetErrorBag();
    }

    public function render()
    {
        $user = auth()->user();

        $logs = $user->studyLogs()
            ->with('course')
            ->orderByDesc('studied_at')
            ->orderByDesc('id')
            ->take(40)
            ->get();

        return view('livewire.student.study-logbook', [
            'logs' => $logs,
            'courses' => Course::orderBy('name')->get(),
            'todayMinutes' => (int) $user->studyLogs()->where('studied_at', now()->toDateString())->sum('minutes'),
            'weekMinutes' => (int) $user->studyLogs()
                ->studiedBetween(now()->subDays(6)->startOfDay(), now()->endOfDay())
                ->sum('minutes'),
        ]);
    }

    private function ownLog(int $id): StudyLog
    {
        return auth()->user()->studyLogs()->findOrFail($id);
    }

    private function resetForm(): void
    {
        $this->courseId = null;
        $this->topic = '';
        $this->minutes = 60;
        $this->difficulty = StudyLog::DIFFICULTY_MEDIUM;
        $this->studiedAt = now()->toDateString();
        $this->notes = null;
    }
}
