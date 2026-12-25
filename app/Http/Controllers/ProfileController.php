<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use App\Services\BusinessService;
use App\Services\EmailVerificationService;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Inertia\Inertia;
use Inertia\Response;

class ProfileController extends Controller
{
    public function __construct(private EmailVerificationService $verification, private BusinessService $businesses) {}

    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): Response
    {
        return Inertia::render('Profile/Edit', [
            'mustVerifyEmail' => $request->user() instanceof MustVerifyEmail,
            'status' => session('status'),
            'listings' => $this->businesses->forUser($request->user()),
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $request->user()->fill($request->validated());

        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        $request->user()->save();

        if ($request->user()->wasChanged('email')) {
            $this->verification->send($request->user());

            return Redirect::route('verification.notice')
                ->with('toast', ['type' => 'success', 'title' => 'OTP Sent Successfully', 'message' => 'A 6-digit code was sent to your new email address. Enter it to verify your new email.']);
        }

        return Redirect::route('profile.edit')
            ->with('toast', ['type' => 'success', 'title' => 'Edited Successfully', 'message' => 'Your profile information has been updated.']);
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validate([
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/')->with('toast', ['type' => 'success', 'title' => 'Account Deleted Successfully', 'message' => 'Your account and its data have been removed.']);
    }
}
