<?php

namespace Tests\Feature;

use App\Livewire\Student\KanbanBoard;
use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

/**
 * Test fitur papan Kanban: membuat tugas, memindahkannya, dan keamanan data.
 */
class KanbanTest extends TestCase
{
    use RefreshDatabase;

    public function test_mahasiswa_bisa_membuat_tugas(): void
    {
        $student = User::factory()->mahasiswa()->create();

        Livewire::actingAs($student)
            ->test(KanbanBoard::class)
            ->call('openCreate')
            ->set('title', 'Tugas Basis Data')
            ->set('difficulty', 'sulit')
            ->call('saveTask')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('tasks', [
            'user_id' => $student->id,
            'title' => 'Tugas Basis Data',
            'difficulty' => 'sulit',
            'status' => 'todo',
        ]);
    }

    public function test_mahasiswa_bisa_memindahkan_tugas_antar_kolom(): void
    {
        $student = User::factory()->mahasiswa()->create();
        $task = Task::factory()->create(['user_id' => $student->id, 'status' => Task::STATUS_TODO]);

        Livewire::actingAs($student)
            ->test(KanbanBoard::class)
            ->call('moveTask', $task->id, Task::STATUS_DONE);

        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'status' => Task::STATUS_DONE,
        ]);
        $this->assertNotNull($task->fresh()->completed_at);
    }

    public function test_mahasiswa_bisa_memindahkan_tugas_ke_urutan_tertentu(): void
    {
        $student = User::factory()->mahasiswa()->create();
        $first = Task::factory()->create(['user_id' => $student->id, 'status' => Task::STATUS_TODO, 'position' => 0]);
        $second = Task::factory()->create(['user_id' => $student->id, 'status' => Task::STATUS_TODO, 'position' => 1]);
        $moved = Task::factory()->create(['user_id' => $student->id, 'status' => Task::STATUS_IN_PROGRESS, 'position' => 0]);

        // Jatuhkan "moved" di paling atas kolom "todo" (indeks 0).
        Livewire::actingAs($student)
            ->test(KanbanBoard::class)
            ->call('moveTask', $moved->id, Task::STATUS_TODO, 0);

        $this->assertSame(0, $moved->fresh()->position);
        $this->assertSame(1, $first->fresh()->position);
        $this->assertSame(2, $second->fresh()->position);
    }

    public function test_mahasiswa_tidak_bisa_mengubah_tugas_orang_lain(): void
    {
        $student = User::factory()->mahasiswa()->create();
        $lain = User::factory()->mahasiswa()->create();
        $task = Task::factory()->create(['user_id' => $lain->id, 'status' => Task::STATUS_TODO]);

        // Memindahkan tugas milik orang lain harus gagal (404).
        Livewire::actingAs($student)
            ->test(KanbanBoard::class)
            ->call('moveTask', $task->id, Task::STATUS_DONE)
            ->assertStatus(404);
    }
}
