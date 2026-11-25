<?php

namespace Database\Seeders;

use App\Models\Program;
use Illuminate\Database\Seeder;

class ProgramSeeder extends Seeder
{
    /**
     * Placeholder CCSS programs, keyed by program code.
     *
     * @var array<string, string>
     */
    private const array PROGRAMS = [
        'BSCS' => 'Bachelor of Science in Computer Science',
        'BSIT' => 'Bachelor of Science in Information Technology',
        'BSIS' => 'Bachelor of Science in Information Systems',
        'BSEMC' => 'Bachelor of Science in Entertainment and Multimedia Computing',
    ];

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach (self::PROGRAMS as $code => $name) {
            Program::updateOrCreate(['code' => $code], ['name' => $name]);
        }
    }
}
