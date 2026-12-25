<?php

namespace App\Providers;

use App\Support\PhoneNumber;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;

class RateLimitServiceProvider extends ServiceProvider
{
    /**
     * Register the services for the application.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap the application's rate limiters.
     *
     * These named limiters protect the public and authenticated surfaces
     * that are most likely to be probed by bots or unauthorised clients:
     * city joins, VCF downloads, account forms, business publishing,
     * listing reports, and the role-protected admin area.
     */
    public function boot(): void
    {
        RateLimiter::for('join', function (Request $request) {
            return [
                Limit::perMinutes(10, 10)->by($this->ip($request)),
                Limit::perMinutes(10, 3)->by('join-phone:'.$this->normalizedPhone($request)),
                Limit::perMinutes(10, 3)->by('join-email:'.$this->normalizedEmail($request)),
            ];
        });

        RateLimiter::for('vcf-downloads', function (Request $request) {
            return [
                Limit::perMinute(20)->by($this->ip($request).'|'.$request->path()),
                Limit::perHour(120)->by($this->ip($request)),
            ];
        });

        RateLimiter::for('admin', function (Request $request) {
            return [
                Limit::perMinute(30)->by($this->userKey($request)),
                Limit::perMinutes(10, 60)->by($this->ip($request)),
            ];
        });

        RateLimiter::for('listings', function (Request $request) {
            return [
                Limit::perHour(10)->by($this->userKey($request)),
                Limit::perHour(30)->by($this->ip($request)),
            ];
        });

        RateLimiter::for('reports', function (Request $request) {
            return [
                Limit::perMinutes(10, 5)->by($this->ip($request)),
                Limit::perHour(20)->by($this->ip($request)),
            ];
        });

        RateLimiter::for('login', function (Request $request) {
            return [
                Limit::perMinute(20)->by($this->ip($request)),
            ];
        });

        RateLimiter::for('register', function (Request $request) {
            return [
                Limit::perMinutes(10, 5)->by($this->ip($request)),
                Limit::perHour(20)->by($this->ip($request)),
                Limit::perMinutes(10, 3)->by('register-email:'.$this->normalizedEmail($request)),
            ];
        });

        RateLimiter::for('password-reset', function (Request $request) {
            return [
                Limit::perMinutes(10, 3)->by($this->ip($request)),
                Limit::perMinutes(10, 3)->by('password-reset-email:'.$this->normalizedEmail($request)),
            ];
        });
    }

    private function ip(Request $request): string
    {
        return $request->ip() ?? 'unknown';
    }

    private function userKey(Request $request): string
    {
        $user = $request->user();

        return $user ? 'user:'.$user->getAuthIdentifier() : 'ip:'.$this->ip($request);
    }

    private function normalizedPhone(Request $request): string
    {
        $phone = $request->input('whatsapp');

        return PhoneNumber::normalize(is_scalar($phone) ? (string) $phone : '');
    }

    private function normalizedEmail(Request $request): string
    {
        $email = $request->input('email');

        return Str::lower(trim(is_scalar($email) ? (string) $email : ''));
    }
}
