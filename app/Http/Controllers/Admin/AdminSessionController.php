<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\TurnstileService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

class AdminSessionController extends Controller
{
    public function __construct(private TurnstileService $turnstile) {}

    public function create(Request $request): Response|RedirectResponse
    {
        if ($request->user()?->is_admin) {
            return redirect()->route('admin.overview');
        }

        return Inertia::render('Admin/Login', [
            'status' => session('status'),
            'turnstileSiteKey' => $this->turnstile->siteKey(),
            'turnstileEnabled' => $this->turnstile->enabled(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
            'turnstile' => ['required', 'string'],
        ], [
            'turnstile.required' => 'Please complete the human verification check.',
        ]);

        if (! $this->turnstile->verify($credentials['turnstile'], $request->ip())) {
            throw ValidationException::withMessages([
                'turnstile' => 'Cloudflare verification failed. Please try again.',
            ]);
        }

        $throttleKey = 'admin-login:'.$request->ip();

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);

            throw ValidationException::withMessages([
                'email' => "Too many sign-in attempts. Try again in {$seconds} seconds.",
            ]);
        }

        $user = User::where('email', $credentials['email'])->first();

        $envEmail = config('findme.admin_email');
        $envPassword = config('findme.admin_password');

        if (filled($envEmail) && filled($envPassword)
            && strcasecmp($credentials['email'], (string) $envEmail) === 0
            && hash_equals((string) $envPassword, $credentials['password'])) {
            // The FINDME_ADMIN_* credentials from .env always work: provision/promote on first use.
            $user = User::firstOrNew(['email' => $envEmail]);
            $user->forceFill([
                'name' => $user->name ?: (config('findme.admin_name') ?: 'FindMe Admin'),
                'password' => $envPassword,
                'is_admin' => true,
                'email_verified_at' => $user->email_verified_at ?? now(),
            ])->save();
        } elseif (! $user || ! $user->is_admin || ! Hash::check($credentials['password'], $user->password)) {
            RateLimiter::hit($throttleKey, 60);

            throw ValidationException::withMessages([
                'email' => 'These details do not match an admin account.',
            ]);
        }

        RateLimiter::clear($throttleKey);

        Auth::login($user, $request->boolean('remember'));

        $request->session()->regenerate();

        return redirect()->intended(route('admin.overview', absolute: false))
            ->with('toast', ['type' => 'success', 'title' => 'Login Successful', 'message' => 'Welcome back, admin.']);
    }
}
