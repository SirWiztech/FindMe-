<?php

use App\Mail\PasswordResetCodeMail;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Inertia\Testing\AssertableInertia as Assert;

test('requesting a password reset emails an OTP and redirects to the OTP page', function () {
    Mail::fake();
    $user = User::factory()->create();

    $this->actingAs($user)
        ->post('/profile/password/send-otp')
        ->assertRedirect('/profile/password/verify-otp')
        ->assertSessionHas('toast.title', 'OTP Sent Successfully');

    Mail::assertSent(PasswordResetCodeMail::class);
    expect($user->fresh()->password_otp_code)->not->toBeNull();
});

test('user can reset their password with the emailed OTP', function () {
    Mail::fake();
    $user = User::factory()->create();

    $this->actingAs($user)->post('/profile/password/send-otp');
    $code = Mail::sent(PasswordResetCodeMail::class)->first()->code;

    $this->actingAs($user)
        ->post('/profile/password/verify-otp', ['code' => $code])
        ->assertRedirect('/profile/password/verify-otp')
        ->assertSessionHas('toast.title', 'OTP Verified Successfully');

    $this->withoutVite();
    $this->actingAs($user)
        ->get('/profile/password/verify-otp')
        ->assertInertia(fn (Assert $page) => $page
            ->component('Profile/VerifyPasswordOtp')
            ->where('verified', true));

    $this->actingAs($user)
        ->post('/profile/password/reset-otp', [
            'password' => 'new-password',
            'password_confirmation' => 'new-password',
        ])
        ->assertRedirect('/profile')
        ->assertSessionHas('toast.title', 'Password Updated Successfully');

    expect(Hash::check('new-password', $user->fresh()->password))->toBeTrue()
        ->and($user->fresh()->password_otp_code)->toBeNull();
});

test('wrong OTP code is rejected', function () {
    Mail::fake();
    $user = User::factory()->create();

    $this->actingAs($user)->post('/profile/password/send-otp');
    $code = Mail::sent(PasswordResetCodeMail::class)->first()->code;

    $this->actingAs($user)
        ->post('/profile/password/verify-otp', ['code' => $code === '000000' ? '111111' : '000000'])
        ->assertSessionHasErrors('code');
});

test('password cannot be reset without verifying the OTP first', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->from('/profile/password/verify-otp')
        ->post('/profile/password/reset-otp', [
            'password' => 'new-password',
            'password_confirmation' => 'new-password',
        ])
        ->assertSessionHasErrors('password');

    expect(Hash::check('password', $user->fresh()->password))->toBeTrue();
});
