<?php

use App\Models\Adviser;
use App\Models\Program;
use App\Models\Thesis;
use Livewire\Livewire;

test('browse page is displayed to guests', function () {
    $response = $this->get(route('browse'));

    $response->assertOk();
});

test('browse lists only approved theses', function () {
    Thesis::factory()->approved()->create(['title' => 'Approved thesis title']);
    Thesis::factory()->create(['title' => 'Pending thesis title']);
    Thesis::factory()->rejected()->create(['title' => 'Rejected thesis title']);

    Livewire::test('pages::browse')
        ->assertSee('Approved thesis title')
        ->assertDontSee('Pending thesis title')
        ->assertDontSee('Rejected thesis title');
});

test('browse reads the program filter from the query string', function () {
    $program = Program::factory()->create(['code' => 'BSCS']);
    Thesis::factory()->approved()->for($program)->create(['title' => 'Thesis in the chosen program']);
    Thesis::factory()->approved()->create(['title' => 'Thesis in another program']);

    Livewire::withQueryParams(['program' => 'BSCS'])
        ->test('pages::browse')
        ->assertSet('program', 'BSCS')
        ->assertSee('Thesis in the chosen program')
        ->assertDontSee('Thesis in another program');
});

test('browse filters by year', function () {
    Thesis::factory()->approved()->create(['title' => 'Thesis from the chosen year', 'year' => 2020]);
    Thesis::factory()->approved()->create(['title' => 'Thesis from another year', 'year' => 2023]);

    Livewire::test('pages::browse')
        ->set('year', '2020')
        ->assertSee('Thesis from the chosen year')
        ->assertDontSee('Thesis from another year');
});

test('browse filters by adviser', function () {
    $adviser = Adviser::factory()->create();
    Thesis::factory()->approved()->for($adviser)->create(['title' => 'Thesis with the chosen adviser']);
    Thesis::factory()->approved()->create(['title' => 'Thesis with another adviser']);

    Livewire::test('pages::browse')
        ->set('adviser', (string) $adviser->id)
        ->assertSee('Thesis with the chosen adviser')
        ->assertDontSee('Thesis with another adviser');
});

test('browse shows an empty state when no theses match', function () {
    Thesis::factory()->approved()->create(['year' => 2023]);

    Livewire::test('pages::browse')
        ->set('year', '1999')
        ->assertSee('No theses found')
        ->assertSee('Try different keywords or remove some filters.');
});

test('clearing filters shows all approved theses again', function () {
    Thesis::factory()->approved()->create(['title' => 'Thesis from the chosen year', 'year' => 2020]);
    Thesis::factory()->approved()->create(['title' => 'Thesis from another year', 'year' => 2023]);

    Livewire::test('pages::browse')
        ->set('year', '2020')
        ->call('clearFilters')
        ->assertSet('year', '')
        ->assertSee('Thesis from the chosen year')
        ->assertSee('Thesis from another year');
});
