<?php

namespace App\Livewire\Admin;

use App\Models\Course;
use App\Models\ProgramStudy;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Title;
use Livewire\Component;

/**
 * MasterData = halaman Admin untuk mengelola data master:
 *  - Program Studi (mis. Teknik Informatika)
 *  - Mata Kuliah (mis. Basis Data)
 *
 * Data master dijaga di satu tempat agar penamaan konsisten di seluruh sistem.
 */
#[Title('Data Master')]
class MasterData extends Component
{
    /** Tab yang sedang aktif: "program" atau "courses". */
    public string $tab = 'program';

    // ------- Form Program Studi -------
    public ?int $editingProgramId = null;

    public string $programCode = '';

    public string $programName = '';

    public ?string $programDescription = null;

    // ------- Form Mata Kuliah -------
    public ?int $editingCourseId = null;

    public ?string $courseProgramId = null;

    public string $courseCode = '';

    public string $courseName = '';

    public int $courseCredits = 2;

    // ================= Program Studi =================

    public function saveProgram(): void
    {
        $validated = $this->validate([
            'programCode' => ['required', 'string', 'max:20', Rule::unique('program_studies', 'code')->ignore($this->editingProgramId)],
            'programName' => ['required', 'string', 'max:255'],
            'programDescription' => ['nullable', 'string', 'max:1000'],
        ]);

        $payload = [
            'code' => mb_strtoupper($validated['programCode']),
            'name' => $validated['programName'],
            'description' => $validated['programDescription'],
        ];

        if ($this->editingProgramId !== null) {
            ProgramStudy::findOrFail($this->editingProgramId)->update($payload);
            $message = 'Program studi diperbarui.';
        } else {
            ProgramStudy::create($payload);
            $message = 'Program studi ditambahkan.';
        }

        $this->resetProgram();
        $this->dispatch('notify', message: $message, type: 'success');
    }

    public function editProgram(int $id): void
    {
        $program = ProgramStudy::findOrFail($id);

        $this->editingProgramId = $program->id;
        $this->programCode = $program->code;
        $this->programName = $program->name;
        $this->programDescription = $program->description;
        $this->tab = 'program';
    }

    public function deleteProgram(int $id): void
    {
        ProgramStudy::findOrFail($id)->delete();
        $this->resetProgram();
        $this->dispatch('notify', message: 'Program studi dihapus.', type: 'success');
    }

    public function resetProgram(): void
    {
        $this->editingProgramId = null;
        $this->programCode = '';
        $this->programName = '';
        $this->programDescription = null;
        $this->resetErrorBag();
    }

    // ================= Mata Kuliah =================

    public function saveCourse(): void
    {
        $validated = $this->validate([
            'courseProgramId' => ['nullable', 'exists:program_studies,id'],
            'courseCode' => ['required', 'string', 'max:20', Rule::unique('courses', 'code')->ignore($this->editingCourseId)],
            'courseName' => ['required', 'string', 'max:255'],
            'courseCredits' => ['required', 'integer', 'min:1', 'max:10'],
        ]);

        $payload = [
            'program_study_id' => $validated['courseProgramId'],
            'code' => mb_strtoupper($validated['courseCode']),
            'name' => $validated['courseName'],
            'credits' => $validated['courseCredits'],
        ];

        if ($this->editingCourseId !== null) {
            Course::findOrFail($this->editingCourseId)->update($payload);
            $message = 'Mata kuliah diperbarui.';
        } else {
            Course::create($payload);
            $message = 'Mata kuliah ditambahkan.';
        }

        $this->resetCourse();
        $this->dispatch('notify', message: $message, type: 'success');
    }

    public function editCourse(int $id): void
    {
        $course = Course::findOrFail($id);

        $this->editingCourseId = $course->id;
        $this->courseProgramId = $course->program_study_id === null ? null : (string) $course->program_study_id;
        $this->courseCode = $course->code;
        $this->courseName = $course->name;
        $this->courseCredits = $course->credits;
        $this->tab = 'courses';
    }

    public function deleteCourse(int $id): void
    {
        Course::findOrFail($id)->delete();
        $this->resetCourse();
        $this->dispatch('notify', message: 'Mata kuliah dihapus.', type: 'success');
    }

    public function resetCourse(): void
    {
        $this->editingCourseId = null;
        $this->courseProgramId = null;
        $this->courseCode = '';
        $this->courseName = '';
        $this->courseCredits = 2;
        $this->resetErrorBag();
    }

    public function render()
    {
        return view('livewire.admin.master-data', [
            'programs' => ProgramStudy::withCount('courses')->orderBy('name')->get(),
            'courses' => Course::with('programStudy')->orderBy('name')->get(),
        ]);
    }
}
