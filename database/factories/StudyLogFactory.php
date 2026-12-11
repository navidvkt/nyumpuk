<?php

namespace Database\Factories;

use App\Models\StudyLog;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<StudyLog>
 */
class StudyLogFactory extends Factory
{
    protected $model = StudyLog::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory()->mahasiswa(),
            'course_id' => null,
            'topic' => fake()->words(2, true),
            'minutes' => fake()->numberBetween(20, 120),
            'difficulty' => fake()->randomElement(StudyLog::DIFFICULTIES),
            'studied_at' => now()->toDateString(),
            'notes' => fake()->sentence(),
        ];
    }
}
