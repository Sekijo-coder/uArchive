<?php

namespace Database\Factories;

use App\Enums\ThesisStatus;
use App\Models\Adviser;
use App\Models\Program;
use App\Models\Thesis;
use App\Models\ThesisAuthor;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Factories\Sequence;

/**
 * @extends Factory<Thesis>
 */
class ThesisFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => rtrim(fake()->sentence(8), '.'),
            'abstract' => fake()->paragraphs(3, true),
            'keywords' => implode(', ', fake()->words(4)),
            'year' => fake()->numberBetween(2015, (int) now()->format('Y')),
            'program_id' => Program::factory(),
            'adviser_id' => Adviser::factory(),
            'file_path' => 'theses/'.fake()->uuid().'.pdf',
            'submitted_by' => User::factory(),
            'status' => ThesisStatus::Pending,
            'remarks' => null,
            'reviewed_by' => null,
            'reviewed_at' => null,
        ];
    }

    /**
     * Indicate that an admin approved the thesis.
     */
    public function approved(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => ThesisStatus::Approved,
            'reviewed_by' => User::factory()->admin(),
            'reviewed_at' => now(),
        ]);
    }

    /**
     * Indicate that an admin rejected the thesis with remarks.
     */
    public function rejected(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => ThesisStatus::Rejected,
            'remarks' => fake()->sentence(),
            'reviewed_by' => User::factory()->admin(),
            'reviewed_at' => now(),
        ]);
    }

    /**
     * Create authors for the thesis, numbered from 1. Picks 1-3 authors when no count is given.
     */
    public function withAuthors(?int $count = null): static
    {
        return $this->afterCreating(function (Thesis $thesis) use ($count): void {
            ThesisAuthor::factory()
                ->count($count ?? fake()->numberBetween(1, 3))
                ->sequence(fn (Sequence $sequence) => ['order' => $sequence->index + 1])
                ->for($thesis)
                ->create();
        });
    }
}
