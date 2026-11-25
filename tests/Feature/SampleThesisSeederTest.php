<?php

use App\Enums\ThesisStatus;
use App\Models\Thesis;
use Database\Seeders\AdviserSeeder;
use Database\Seeders\ProgramSeeder;
use Database\Seeders\SampleThesisSeeder;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    Storage::fake('local');
});

test('seeds mostly approved theses with a few pending and rejected ones', function () {
    $this->seed([ProgramSeeder::class, SampleThesisSeeder::class]);

    expect(Thesis::approved()->count())->toBeGreaterThan(Thesis::where('status', '!=', ThesisStatus::Approved)->count());
    expect(Thesis::pending()->count())->toBeGreaterThanOrEqual(1);
    expect(Thesis::where('status', ThesisStatus::Rejected)->whereNull('remarks')->count())->toBe(0);
    expect(Thesis::where('status', ThesisStatus::Rejected)->count())->toBeGreaterThanOrEqual(1);
});

test('gives every sample thesis two to five authors, a full abstract and a placeholder pdf', function () {
    $this->seed([ProgramSeeder::class, SampleThesisSeeder::class]);

    Thesis::with('authors')->get()->each(function (Thesis $thesis) {
        expect($thesis->authors->count())->toBeBetween(2, 5)
            ->and(str_word_count($thesis->abstract))->toBeBetween(150, 250)
            ->and(count(explode(', ', $thesis->keywords)))->toBeBetween(4, 6)
            ->and(Storage::disk('local')->get($thesis->file_path))->toStartWith('%PDF-');
    });
});

test('credits each sample thesis to an adviser from the program\'s department', function () {
    $this->seed([ProgramSeeder::class, AdviserSeeder::class, SampleThesisSeeder::class]);
    $departmentByEmail = collect(AdviserSeeder::ADVISERS)->pluck('department', 'email');
    $expectedDepartment = ['BSCS' => 'DCS', 'BSIT' => 'DIT', 'BSIS' => 'DIT', 'BSEMC' => 'DEMC'];

    Thesis::with(['program', 'adviser'])->get()->each(function (Thesis $thesis) use ($departmentByEmail, $expectedDepartment) {
        expect($departmentByEmail->get($thesis->adviser->email))->toBe($expectedDepartment[$thesis->program->code]);
    });
});
