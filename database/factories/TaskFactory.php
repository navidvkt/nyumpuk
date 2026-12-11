<?php

namespace Database\Factories;

use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Task>
 */
class TaskFactory extends Factory
{
    protected $model = Task::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory()->mahasiswa(),
            'course_id' => null,
            'title' => fake()->sentence(3),
            'description' => fake()->sentence(),
            'difficulty' => fake()->randomElement(Task::DIFFICULTIES),
            'status' => Task::STATUS_TODO,
            'due_date' => now()->addDays(fake()->numberBetween(1, 14))->toDateString(),
            'position' => 0,
        ];
    }
}
