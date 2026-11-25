<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\Adviser;
use App\Models\Program;
use App\Models\Thesis;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            ProgramSeeder::class,
            AdminSeeder::class,
        ]);

        $this->seedSampleTheses();
    }

    /**
     * Create sample advisers, students and theses (with authors) for local testing.
     */
    private function seedSampleTheses(): void
    {
        $programs = Program::all();

        $advisers = Adviser::factory()->count(4)->create()
            ->push(Adviser::factory()->withFacultyAccount()->create())
            ->push(Adviser::factory()->inactive()->create());

        $students = User::factory()
            ->count(6)
            ->state(fn (): array => [
                'program_id' => $programs->random()->id,
                'student_number' => fake()->unique()->numerify('20#########'),
            ])
            ->create();

        $reviewer = User::where('role', UserRole::Admin)->first()
            ?? User::factory()->admin()->create(['name' => 'Sample Admin']);

        $sampleThesis = fn (): array => [
            'program_id' => $programs->random()->id,
            'adviser_id' => $advisers->random()->id,
            'submitted_by' => $students->random()->id,
        ];

        Thesis::factory()->count(12)->approved()->withAuthors()
            ->state($sampleThesis)
            ->state(['reviewed_by' => $reviewer->id])
            ->create();

        Thesis::factory()->count(4)->withAuthors()
            ->state($sampleThesis)
            ->create();

        Thesis::factory()->count(2)->rejected()->withAuthors()
            ->state($sampleThesis)
            ->state(['reviewed_by' => $reviewer->id])
            ->create();
    }
}
