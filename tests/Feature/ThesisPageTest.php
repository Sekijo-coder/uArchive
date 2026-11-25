<?php

use App\Models\Thesis;
use App\Models\ThesisAuthor;
use App\Models\User;

test('guests see an approved thesis with its details and a log in prompt', function () {
    $thesis = Thesis::factory()->approved()->create([
        'title' => 'Approved thesis title',
        'keywords' => 'machine learning, natural language processing',
        'abstract' => 'This is the full abstract of the thesis.',
    ]);
    ThesisAuthor::factory()->for($thesis)->create(['name' => 'Second Author', 'order' => 2]);
    ThesisAuthor::factory()->for($thesis)->create(['name' => 'First Author', 'order' => 1]);

    $response = $this->get(route('theses.show', $thesis));

    $response->assertOk()
        ->assertSee('Approved thesis title')
        ->assertSeeInOrder(['First Author', 'Second Author'])
        ->assertSee('machine learning')
        ->assertSee('natural language processing')
        ->assertSee('This is the full abstract of the thesis.')
        ->assertSee('Log in to view the full thesis')
        ->assertDontSee('View Full PDF');
});

test('logged-in users see a link to the full pdf', function () {
    $thesis = Thesis::factory()->approved()->create();
    $this->actingAs(User::factory()->create());

    $response = $this->get(route('theses.show', $thesis));

    $response->assertOk()
        ->assertSee('View Full PDF')
        ->assertSee(route('theses.pdf', $thesis))
        ->assertDontSee('Log in to view the full thesis');
});

test('returns 404 to guests for a pending thesis', function () {
    $thesis = Thesis::factory()->create();

    $response = $this->get(route('theses.show', $thesis));

    $response->assertNotFound();
});

test('the submitter can view their own pending thesis', function () {
    $thesis = Thesis::factory()->create(['title' => 'My pending thesis']);
    $this->actingAs($thesis->submitter);

    $response = $this->get(route('theses.show', $thesis));

    $response->assertOk()->assertSee('My pending thesis');
});
