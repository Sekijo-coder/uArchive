<?php

test('auth pages show the site header and footer', function (string $routeName) {
    $response = $this->get(route($routeName));

    $response->assertOk()
        ->assertSee(route('browse'))
        ->assertSee('Developed by the CCSS Research and Development Unit');
})->with(['login', 'register', 'password.request']);
