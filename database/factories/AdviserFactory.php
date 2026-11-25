<?php

namespace Database\Factories;

use App\Models\Adviser;
use App\Models\User;
use Database\Factories\Support\FilipinoNames;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Adviser>
 */
class AdviserFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => FilipinoNames::facultyName(fake()),
            'email' => fake()->unique()->safeEmail(),
            'user_id' => null,
            'is_active' => true,
        ];
    }

    /**
     * Indicate that the adviser no longer advises theses.
     */
    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => false,
        ]);
    }

    /**
     * Link the adviser to a faculty user account.
     */
    public function withFacultyAccount(): static
    {
        return $this->state(fn (array $attributes) => [
            'user_id' => User::factory()->faculty(),
        ]);
    }
}
