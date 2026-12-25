<?php

use App\Mail\VerificationCodeMail;
use App\Models\User;
use App\Services\EmailVerificationService;
use Illuminate\Auth\Events\Verified;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Mail;

test('email verification screen can be rendered', function () {
    $user = User::factory()->unverified()->create();

    $response = $this->actingAs($user)->get('/verify-email');

    $response->assertStatus(200);
});

test('email can be verified with the 6-digit code', function () {
    $user = User::factory()->unverified()->create();

    Event::fake();
    Mail::fake();

    app(EmailVerificationService::class)->send($user);

    $code = null;
    Mail::assertSent(VerificationCodeMail::class, function (VerificationCodeMail $mail) use (&$code) {
        $code = $mail->code;

        return true;
    });

    expect($code)->toMatch('/^\d{6}$/');

    $response = $this->actingAs($user)->post('/verify-email', [
        'code' => $code,
    ]);

    Event::assertDispatched(Verified::class);
    expect($user->fresh()->hasVerifiedEmail())->toBeTrue();
    $response->assertRedirect(route('dashboard', absolute: false).'?verified=1');
});

test('email is not verified with a wrong code', function () {
    $user = User::factory()->unverified()->create();

    Mail::fake();
    app(EmailVerificationService::class)->send($user);

    $this->actingAs($user)->post('/verify-email', [
        'code' => '000000',
    ])->assertSessionHasErrors('code');

    expect($user->fresh()->hasVerifiedEmail())->toBeFalse();
});

test('email is not verified with an expired code', function () {
    $user = User::factory()->unverified()->create();

    Mail::fake();
    app(EmailVerificationService::class)->send($user);

    $user->forceFill(['email_verification_expires_at' => now()->subMinute()])->save();

    $this->actingAs($user)->post('/verify-email', [
        'code' => '123456',
    ])->assertSessionHasErrors('code');

    expect($user->fresh()->hasVerifiedEmail())->toBeFalse();
});
