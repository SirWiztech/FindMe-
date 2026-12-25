<?php

use Illuminate\Support\Facades\Mail;
use Inertia\Testing\AssertableInertia as Assert;

test('privacy policy and terms pages render with their versions', function () {
    $this->withoutVite();

    $this->get('/privacy')->assertInertia(fn (Assert $page) => $page
        ->component('Legal/Privacy')
        ->where('version', '2026-12-23'));

    $this->get('/terms')->assertInertia(fn (Assert $page) => $page
        ->component('Legal/Terms')
        ->where('version', '2026-12-23'));
});

test('joining requires privacy policy and terms acceptance', function () {
    Mail::fake();

    $this->post('/join', [
        'city' => 'Onitsha',
        'business_name' => 'Ada Fabrics',
        'whatsapp' => '0803 000 0000',
        'email' => 'ada@example.com',
        'consent' => true,
    ])->assertSessionHasErrors(['privacy_policy', 'terms']);

    Mail::assertNothingSent();
    $this->assertDatabaseMissing('contacts', ['business_name' => 'Ada Fabrics']);
});
