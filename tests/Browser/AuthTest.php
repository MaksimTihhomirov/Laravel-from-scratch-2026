<?php

use App\Models\User;

it('registers a user', function () {
    visit('/register')
        ->fill('name', 'Jane Doe')
        ->fill('email', 'jane@example.com')
        ->fill('password', 'Password123!')
        ->press('#register-button')
        ->assertPathIs('/ideas');

    expect(User::where('email', 'jane@example.com')->exists())
        ->toBeTrue();

    $this->assertAuthenticated();
});