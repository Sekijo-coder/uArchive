<?php

namespace Database\Factories;

use App\Models\Thesis;
use App\Models\ThesisAuthor;
use Database\Factories\Support\FilipinoNames;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ThesisAuthor>
 */
class ThesisAuthorFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'thesis_id' => Thesis::factory(),
            'name' => FilipinoNames::fullName(fake()),
            'student_number' => fake()->numerify('20#########'),
            'order' => 1,
        ];
    }
}
