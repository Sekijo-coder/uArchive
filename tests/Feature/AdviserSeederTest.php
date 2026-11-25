<?php

use App\Models\Adviser;
use Database\Seeders\AdviserSeeder;

test('seeds the ccss advisers without duplicating them when run again', function () {
    $this->seed(AdviserSeeder::class);
    $this->seed(AdviserSeeder::class);

    expect(Adviser::count())->toBe(count(AdviserSeeder::ADVISERS));
    expect(Adviser::where('email', 'rex.bringula@ue.edu.ph')->value('name'))->toBe('Dr. Rex P. Bringula');
});
