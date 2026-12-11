<?php

namespace Database\Factories;

use App\Models\Course;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Course>
 */
class CourseFactory extends Factory
{
    protected $model = Course::class;

    public function definition(): array
    {
        return [
            'program_study_id' => null,
            'code' => mb_strtoupper(fake()->unique()->bothify('??###')),
            'name' => fake()->unique()->words(2, true),
            'credits' => fake()->numberBetween(2, 4),
        ];
    }
}
