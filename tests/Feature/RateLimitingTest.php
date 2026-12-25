<?php

use App\Providers\RateLimitServiceProvider;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;

test('rate limit service provider is registered with named limiters', function () {
    expect(app()->getProvider(RateLimitServiceProvider::class))->not->toBeNull();

    foreach (['join', 'vcf-downloads', 'admin', 'listings', 'reports', 'login', 'register', 'password-reset'] as $name) {
        expect(RateLimiter::limiter($name))->not->toBeNull();
    }
});

test('repeated joins from the same phone and email are throttled', function () {
    Mail::fake();

    $payload = [
        'city' => 'Onitsha',
        'business_name' => 'Ada Fabrics',
        'whatsapp' => '0803 000 0000',
        'email' => 'ada@example.com',
        'consent' => true,
        'privacy_policy' => true,
        'terms' => true,
    ];

    $this->post('/join', $payload)->assertRedirect();
    $this->post('/join', $payload)->assertSessionHasErrors('whatsapp');
    $this->post('/join', $payload)->assertSessionHasErrors('whatsapp');
    $this->post('/join', $payload)->assertStatus(429);
});

test('repeated registration attempts are throttled', function () {
    $payload = [
        'name' => 'Bot',
        'email' => 'bot@example.com',
        'password' => 'password',
    ];

    $this->post('/register', $payload)->assertSessionHasErrors('password');
    $this->post('/register', $payload)->assertSessionHasErrors('password');
    $this->post('/register', $payload)->assertSessionHasErrors('password');
    $this->post('/register', $payload)->assertStatus(429);
});
