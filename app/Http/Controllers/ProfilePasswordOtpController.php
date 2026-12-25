<?php

namespace App\Http\Controllers;

use App\Services\PasswordOtpService;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

class ProfilePasswordOtpController extends Controller
{
    private const SESSION_KEY = 'password_otp_verified_at';

    public function __construct(private PasswordOtpService $otp) {}

    /**
     * Email a fresh 6-digit code to the signed-in user and send them to the OTP page.
     */
    public function send(Request $request): RedirectResponse
    {
        $this->otp->send($request->user());

        $request->session()->forget(self::SESSION_KEY);

        return redirect()->route('profile.password-verify')
            ->with('toast', ['type' => 'success', 'title' => 'OTP Sent Successfully', 'message' => 'Enter the 6-digit code sent to your email to continue.']);
    }

    /**
     * Display the OTP page (code entry first, then the new-password form).
     */
    public function show(Request $request): Response
    {
        return Inertia::render('Profile/VerifyPasswordOtp', [
            'verified' => $this->isVerified($request),
        ]);
    }

    /**
     * Check the typed code; on success unlock the new-password step for this session.
     */
    public function verify(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'digits:6'],
        ]);

        $this->otp->verify($request->user(), $validated['code']);

        $request->session()->put(self::SESSION_KEY, now()->toDateTimeString());

        return redirect()->route('profile.password-verify')
            ->with('toast', ['type' => 'success', 'title' => 'OTP Verified Successfully', 'message' => 'Now choose your new password.']);
    }

    /**
     * Set the new password after a successful OTP check in this session.
     */
    public function reset(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'password' => ['required', Password::defaults(), 'confirmed'],
        ]);

        if (! $this->isVerified($request)) {
            throw ValidationException::withMessages([
                'password' => 'Please enter the OTP sent to your email first, then set your new password.',
            ]);
        }

        $request->user()->forceFill([
            'password' => Hash::make($validated['password']),
        ])->save();

        $this->otp->clear($request->user());
        $request->session()->forget(self::SESSION_KEY);

        return redirect()->route('profile.edit')
            ->with('toast', ['type' => 'success', 'title' => 'Password Updated Successfully', 'message' => 'Your password has been changed.']);
    }

    private function isVerified(Request $request): bool
    {
        $verifiedAt = $request->session()->get(self::SESSION_KEY);

        return $verifiedAt && Carbon::parse($verifiedAt)->addMinutes(PasswordOtpService::EXPIRES_IN_MINUTES)->isFuture();
    }
}
