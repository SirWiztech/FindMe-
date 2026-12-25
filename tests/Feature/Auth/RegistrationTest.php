<?php

use App\Models\User;

test('registration screen can be rendered', function () {
    $response = $this->get('/register');

    $response->assertStatus(200);
});

test('new users can register', function () {
    $response = $this->post('/register', [
        'name' => 'Test User',
        'email' => 'test@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
        'privacy_policy' => true,
        'terms' => true,
        'turnstile' => 'checkbox',
    ]);

    $this->assertAuthenticated();
    $response->assertRedirect(route('verification.notice', absolute: false))
        ->assertSessionHas('toast.title', 'Registration Successful');
    $this->assertDatabaseHas('users', ['email' => 'test@example.com']);
    expect(User::where('email', 'test@example.com')->first()->email_verification_code)->not->toBeNull();
});
