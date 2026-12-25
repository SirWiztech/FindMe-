<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\User;
use App\Services\EmailVerificationService;
use App\Services\TurnstileService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

class RegisteredUserController extends Controller
{
    public function __construct(
        private TurnstileService $turnstile,
        private EmailVerificationService $verification,
    ) {}

    /**
     * Display the registration view.
     */
    public function create(): Response
    {
        return Inertia::render('Auth/Register', [
            'turnstileSiteKey' => $this->turnstile->siteKey(),
            'turnstileEnabled' => $this->turnstile->enabled(),
        ]);
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws ValidationException
     */
    public function store(RegisterRequest $request): RedirectResponse
    {
        $data = $request->toData();

        if (! $this->turnstile->verify($data->turnstileToken, $data->ipAddress)) {
            throw ValidationException::withMessages([
                'turnstile' => 'Cloudflare verification failed. Please try again.',
            ]);
        }

        $user = User::create([
            'name' => $data->name,
            'email' => $data->email,
            'password' => Hash::make($data->password),
        ]);

        $this->verification->send($user);

        Auth::login($user);

        return redirect(route('verification.notice', absolute: false))
            ->with('toast', ['type' => 'success', 'title' => 'Registration Successful', 'message' => 'Welcome to FindMe! Please verify your email to continue.']);
    }
}
