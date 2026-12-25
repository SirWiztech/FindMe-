<?php

namespace App\Services;

use App\Mail\VerificationCodeMail;
use App\Models\User;
use Illuminate\Auth\Events\Verified;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\ValidationException;

class EmailVerificationService
{
    public const CODE_LENGTH = 6;

    public const EXPIRES_IN_MINUTES = 10;

    public const MAX_ATTEMPTS = 5;

    /**
     * Create a new 6-digit code and email it to the user.
     */
    public function send(User $user): void
    {
        if ($user->hasVerifiedEmail()) {
            return;
        }

        $code = $this->generateCode();

        $user->forceFill([
            'email_verification_code' => Hash::make($code),
            'email_verification_expires_at' => now()->addMinutes(self::EXPIRES_IN_MINUTES),
            'email_verification_attempts' => 0,
        ])->save();

        Mail::to($user->email)->send(new VerificationCodeMail(
            name: $user->name,
            code: $code,
            expiresInMinutes: self::EXPIRES_IN_MINUTES,
        ));
    }

    /**
     * Check the code the user typed and verify the email address when it matches.
     *
     * @throws ValidationException
     */
    public function verify(User $user, string $code): void
    {
        if ($user->hasVerifiedEmail()) {
            return;
        }

        $stored = $user->email_verification_code;
        $expiresAt = $user->email_verification_expires_at;

        if (! $stored || ! $expiresAt || $expiresAt->isPast()) {
            throw ValidationException::withMessages([
                'code' => 'This verification code has expired. Request a new code and try again.',
            ]);
        }

        if ($user->email_verification_attempts >= self::MAX_ATTEMPTS) {
            throw ValidationException::withMessages([
                'code' => 'Too many wrong attempts. Request a new verification code.',
            ]);
        }

        if (! Hash::check($code, $stored)) {
            $user->increment('email_verification_attempts');

            throw ValidationException::withMessages([
                'code' => 'That code is not correct. Check the email and try again.',
            ]);
        }

        $user->forceFill([
            'email_verified_at' => now(),
            'email_verification_code' => null,
            'email_verification_expires_at' => null,
            'email_verification_attempts' => 0,
        ])->save();

        event(new Verified($user));
    }

    protected function generateCode(): string
    {
        return str_pad((string) random_int(0, 999999), self::CODE_LENGTH, '0', STR_PAD_LEFT);
    }
}
