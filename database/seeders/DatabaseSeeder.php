<?php

namespace Database\Seeders;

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
            AdviserSeeder::class,
        ]);

        // Sample theses are fictional but credit real advisers, so keep them out of production.
        if (! app()->isProduction()) {
            $this->call(SampleThesisSeeder::class);
        }
    }
}
