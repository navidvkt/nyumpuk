<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Factory = pencetak data palsu untuk pengujian (testing).
 * Contoh: User::factory()->create() membuat 1 user acak.
 *
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    protected $model = User::class;

    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'password' => 'password', // otomatis di-hash oleh cast di model
            'role' => User::ROLE_MAHASISWA,
            'nim' => fake()->unique()->numerify('########'),
            'phone' => fake()->numerify('08##########'),
            'is_active' => true,
        ];
    }

    public function admin(): static
    {
        return $this->state(fn (): array => ['role' => User::ROLE_ADMIN, 'nim' => null]);
    }

    public function dosen(): static
    {
        return $this->state(fn (): array => ['role' => User::ROLE_DOSEN, 'nim' => null]);
    }

    public function mahasiswa(): static
    {
        return $this->state(fn (): array => ['role' => User::ROLE_MAHASISWA]);
    }
}
