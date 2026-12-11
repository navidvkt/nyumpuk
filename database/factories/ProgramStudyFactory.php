<?php

namespace Database\Factories;

use App\Models\ProgramStudy;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ProgramStudy>
 */
class ProgramStudyFactory extends Factory
{
    protected $model = ProgramStudy::class;

    public function definition(): array
    {
        return [
            'code' => mb_strtoupper(fake()->unique()->lexify('??')),
            'name' => fake()->unique()->words(2, true),
            'description' => fake()->sentence(),
        ];
    }
}
