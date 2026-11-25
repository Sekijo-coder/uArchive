<?php

use App\Models\Thesis;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Sequence;

test('home page lists the six most recently approved theses', function () {
    Thesis::factory()->approved()->create(['title' => 'Oldest approved thesis', 'reviewed_at' => now()->subDays(30)]);
    Thesis::factory()
        ->count(6)
        ->approved()
        ->state(new Sequence(fn (Sequence $sequence) => [
            'title' => "Recent thesis number {$sequence->index}",
            'reviewed_at' => now()->subDays($sequence->index),
        ]))
        ->create();
    Thesis::factory()->create(['title' => 'Pending thesis title']);

    $response = $this->get(route('home'));

    $response->assertOk()
        ->assertSeeInOrder(['Recent thesis number 0', 'Recent thesis number 5'])
        ->assertDontSee('Oldest approved thesis')
        ->assertDontSee('Pending thesis title');
});

test('guests see log in and register links in the navbar', function () {
    $response = $this->get(route('home'));

    $response->assertOk()
        ->assertSee(route('login'))
        ->assertSee(route('register'))
        ->assertDontSee(route('dashboard'));
});

test('logged-in users see a dashboard link instead of log in and register', function () {
    $this->actingAs(User::factory()->create());

    $response = $this->get(route('home'));

    $response->assertOk()
        ->assertSee(route('dashboard'))
        ->assertDontSee(route('register'));
});
