<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\VerifyEmailRequest;
use App\Services\EmailVerificationService;
use Illuminate\Http\RedirectResponse;

class VerifyEmailController extends Controller
{
    public function __construct(private EmailVerificationService $verification) {}

    /**
     * Check the 6-digit code and mark the authenticated user's email as verified.
     */
    public function __invoke(VerifyEmailRequest $request): RedirectResponse
    {
        if ($request->user()->hasVerifiedEmail()) {
            return redirect()->intended(route('dashboard', absolute: false).'?verified=1');
        }

        $data = $request->toData();

        $this->verification->verify($request->user(), $data->code);

        return redirect()->intended(route('dashboard', absolute: false).'?verified=1')
            ->with('toast', ['type' => 'success', 'title' => 'Email Verified Successfully', 'message' => 'Your email address has been verified.']);
    }
}
