<?php

use App\Models\Thesis;
use App\Models\User;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    Storage::fake('local');
});

test('guests are redirected to log in', function () {
    $thesis = Thesis::factory()->approved()->create();

    $response = $this->get(route('theses.pdf', $thesis));

    $response->assertRedirect(route('login'));
});

test('unverified users are redirected to verify their email', function () {
    $thesis = Thesis::factory()->approved()->create();
    $this->actingAs(User::factory()->unverified()->create());

    $response = $this->get(route('theses.pdf', $thesis));

    $response->assertRedirect(route('verification.notice'));
});

test('logged-in users receive the pdf of an approved thesis inline', function () {
    $thesis = Thesis::factory()->approved()->create();
    Storage::disk('local')->put($thesis->file_path, '%PDF-1.4 sample');
    $this->actingAs(User::factory()->create());

    $response = $this->get(route('theses.pdf', $thesis));

    $response->assertOk()
        ->assertHeader('Content-Type', 'application/pdf')
        ->assertHeaderContains('Content-Disposition', 'inline');
    expect($response->streamedContent())->toBe('%PDF-1.4 sample');
});

test('returns 404 for another student\'s pending thesis', function () {
    $thesis = Thesis::factory()->create();
    Storage::disk('local')->put($thesis->file_path, '%PDF-1.4 sample');
    $this->actingAs(User::factory()->create());

    $response = $this->get(route('theses.pdf', $thesis));

    $response->assertNotFound();
});

test('returns 404 when the pdf file is missing', function () {
    $thesis = Thesis::factory()->approved()->create();
    $this->actingAs(User::factory()->create());

    $response = $this->get(route('theses.pdf', $thesis));

    $response->assertNotFound();
});
