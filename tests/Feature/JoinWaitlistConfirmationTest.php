<?php

use App\Mail\CityVcfWaitlistConfirmation;
use App\Models\Contact;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\URL;
use Inertia\Testing\AssertableInertia as Assert;

beforeEach(function () {
    Mail::fake();
    config(['findme.whatsapp_waitlist_url' => 'https://chat.whatsapp.com/test-invite']);
});

test('joining stores the email, queues the waitlist confirmation mail and flags the success modal', function () {
    $response = $this->post('/join', [
        'city' => 'Onitsha',
        'business_name' => 'Ada Fabrics',
        'whatsapp' => '0803 000 0000',
        'email' => 'Ada@Example.COM',
        'consent' => true,
        'privacy_policy' => true,
        'terms' => true,
    ]);

    $response->assertRedirect();
    $response->assertSessionHas('just_joined', true);

    $this->assertDatabaseHas('contacts', [
        'business_name' => 'Ada Fabrics',
        'phone' => '2348030000000',
        'email' => 'ada@example.com',
        'privacy_policy_version' => '2026-12-23',
        'terms_version' => '2026-12-23',
    ]);

    $contact = Contact::firstOrFail();
    expect($contact->privacy_policy_accepted_at)->not->toBeNull()
        ->and($contact->terms_accepted_at)->not->toBeNull();

    Mail::assertQueued(CityVcfWaitlistConfirmation::class, function (CityVcfWaitlistConfirmation $mail) {
        return $mail->hasTo('ada@example.com')
            && $mail->city === 'Onitsha'
            && $mail->businessName === 'Ada Fabrics'
            && $mail->whatsappUrl === 'https://chat.whatsapp.com/test-invite';
    });

    $contact = Contact::firstOrFail();

    $this->withoutVite();

    $signed = URL::temporarySignedRoute('files.show', now()->addMinutes(5), $contact);
    $show = $this->withSession(['just_joined' => true])->get($signed);

    $show->assertInertia(fn (Assert $page) => $page
        ->component('Download')
        ->where('justJoined', true)
        ->where('businessName', 'Ada Fabrics')
        ->where('email', 'ada@example.com')
        ->where('whatsappUrl', 'https://chat.whatsapp.com/test-invite'));
});

test('joining requires a valid email address', function () {
    $this->post('/join', [
        'city' => 'Onitsha',
        'business_name' => 'Ada Fabrics',
        'whatsapp' => '0803 000 0000',
        'email' => 'not-an-email',
        'consent' => true,
        'privacy_policy' => true,
        'terms' => true,
    ])->assertSessionHasErrors('email');

    Mail::assertNothingSent();
    Mail::assertNothingQueued();
    $this->assertDatabaseMissing('contacts', ['business_name' => 'Ada Fabrics']);
});
