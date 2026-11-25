<?php

use App\Models\Thesis;
use App\Models\User;
use Illuminate\Support\Facades\Gate;

test('anyone can view an approved thesis and logged-in users can view its pdf', function () {
    $thesis = Thesis::factory()->approved()->create();
    $student = User::factory()->create();

    expect(Gate::forUser(null)->allows('view', $thesis))->toBeTrue();
    expect(Gate::forUser($student)->allows('view', $thesis))->toBeTrue();
    expect(Gate::forUser($student)->allows('viewPdf', $thesis))->toBeTrue();
});

test('guests cannot view the pdf of an approved thesis', function () {
    $thesis = Thesis::factory()->approved()->create();

    expect(Gate::forUser(null)->allows('viewPdf', $thesis))->toBeFalse();
});

test('only the submitter and admins can view an unapproved thesis and its pdf', function (Thesis $thesis) {
    $submitter = $thesis->submitter;
    $admin = User::factory()->admin()->create();
    $otherStudent = User::factory()->create();
    $faculty = User::factory()->faculty()->create();

    expect(Gate::forUser(null)->allows('view', $thesis))->toBeFalse();

    foreach (['view', 'viewPdf'] as $ability) {
        expect(Gate::forUser($submitter)->allows($ability, $thesis))->toBeTrue();
        expect(Gate::forUser($admin)->allows($ability, $thesis))->toBeTrue();
        expect(Gate::forUser($otherStudent)->allows($ability, $thesis))->toBeFalse();
        expect(Gate::forUser($faculty)->allows($ability, $thesis))->toBeFalse();
    }
})->with([
    'pending' => fn () => Thesis::factory()->create(),
    'rejected' => fn () => Thesis::factory()->rejected()->create(),
]);

test('denies an unapproved thesis as not found so its existence is not revealed', function () {
    $thesis = Thesis::factory()->create();

    expect(Gate::forUser(null)->inspect('view', $thesis)->status())->toBe(404);
});
