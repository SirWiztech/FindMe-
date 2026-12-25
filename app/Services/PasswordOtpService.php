<?php

namespace App\Services;

use App\Mail\PasswordResetCodeMail;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\ValidationException;

class PasswordOtpService
{
    public const CODE_LENGTH = 6;

    public const EXPIRES_IN_MINUTES = 10;

    public const MAX_ATTEMPTS = 5;

    /**
     * Create a new 6-digit code and email it to the user for a password reset.
     */
    public function send(User $user): void
    {
        $code = str_pad((string) random_int(0, 999999), self::CODE_LENGTH, '0', STR_PAD_LEFT);

        $user->forceFill([
            'password_otp_code' => Hash::make($code),
            'password_otp_expires_at' => now()->addMinutes(self::EXPIRES_IN_MINUTES),
            'password_otp_attempts' => 0,
        ])->save();

        Mail::to($user->email)->send(new PasswordResetCodeMail(
            name: $user->name,
            code: $code,
            expiresInMinutes: self::EXPIRES_IN_MINUTES,
        ));
    }

    /**
     * Check the code the user typed, clearing it when it matches.
     *
     * @throws ValidationException
     */
    public function verify(User $user, string $code): void
    {
        $stored = $user->password_otp_code;
        $expiresAt = $user->password_otp_expires_at;

        if (! $stored || ! $expiresAt || $expiresAt->isPast()) {
            throw ValidationException::withMessages([
                'code' => 'This code has expired. Request a new code and try again.',
            ]);
        }

        if ($user->password_otp_attempts >= self::MAX_ATTEMPTS) {
            throw ValidationException::withMessages([
                'code' => 'Too many wrong attempts. Request a new code.',
            ]);
        }

        if (! Hash::check($code, $stored)) {
            $user->increment('password_otp_attempts');

            throw ValidationException::withMessages([
                'code' => 'That code is not correct. Check the email and try again.',
            ]);
        }

        $this->clear($user);
    }

    public function clear(User $user): void
    {
        $user->forceFill([
            'password_otp_code' => null,
            'password_otp_expires_at' => null,
            'password_otp_attempts' => 0,
        ])->save();
    }
}
