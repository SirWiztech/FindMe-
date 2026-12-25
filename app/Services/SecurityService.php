<?php

namespace App\Services;

use App\Models\BlockedIp;
use App\Models\SecurityEvent;
use App\Support\DeviceInfo;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

class SecurityService
{
    private const PROBE_PATTERNS = [
        '/.env', '/.git', '/.svn', '/.htaccess', '/.aws', '/.ssh', '/.well-known/security',
        '/wp-admin', '/wp-login', '/wp-content', '/wp-includes', '/wordpress', '/xmlrpc.php',
        '/phpmyadmin', '/pma', '/adminer', '/cgi-bin', '/vendor/', '/config/', '/backup',
        '/etc/passwd', '/shell', '/eval', '/dump', '/db.sql', '/actuator', '/telescope',
        '/horizon', '/_ignition', '/phpunit', '/composer.json', '/package.json', '/server-status',
    ];

    private const INJECTION_PATTERN = '/union\s+select|<script|javascript:|information_schema|\bor\s+1\s*=\s*1|\.\.\/|etc\/passwd|base64_decode|benchmark\s*\(|sleep\s*\(/i';

    public function __construct(private GeoIpService $geo) {}

    /**
     * Decide if a response status should be stored as an attack.
     */
    public function shouldLog(Request $request, int $status, ?Throwable $exception = null): bool
    {
        if ($request->attributes->get('security_blocked')) {
            return false;
        }

        // An expired or tampered download link is not an attack.
        if ($exception instanceof \Illuminate\Routing\Exceptions\InvalidSignatureException) {
            return false;
        }

        if (in_array($status, [401, 403, 419, 429], true)) {
            return true;
        }

        if ($status === 404 && ($this->isProbePath($request) || $this->hasInjectionAttempt($request))) {
            return true;
        }

        return false;
    }

    public function handleResponse(Request $request, int $status, ?Throwable $exception = null): void
    {
        if (! $this->shouldLog($request, $status, $exception)) {
            return;
        }

        $this->log($request, $status, $exception);
    }

    public function log(Request $request, int $status, ?Throwable $exception = null, bool $blacklist = true): ?SecurityEvent
    {
        $ip = $request->ip();

        if (! filled($ip)) {
            return null;
        }

        $type = $this->typeFor($request, $status, $exception);
        $geo = $this->geo->lookup($ip, $request);
        $userAgent = $request->userAgent();

        $event = SecurityEvent::create([
            'ip' => $ip,
            'country' => $geo['country'],
            'region' => $geo['region'],
            'city' => $geo['city'],
            'isp' => $geo['isp'],
            'device' => DeviceInfo::describe($userAgent),
            'user_agent' => $userAgent ? Str::limit($userAgent, 1000, '') : null,
            'host' => $request->getHost(),
            'method' => $request->method(),
            'path' => '/'.ltrim($request->path(), '/'),
            'query' => ($query = $request->getQueryString()) ? Str::limit($query, 500, '') : null,
            'attack_type' => $type,
            'status_code' => $status,
            'created_at' => now(),
        ]);

        if ($blacklist) {
            $this->blacklist($ip, $type, $geo);
        }

        return $event;
    }

    /**
     * Store a request from an already blacklisted IP.
     */
    public function recordBlockedAttempt(Request $request, BlockedIp $blocked): void
    {
        $path = '/'.ltrim($request->path(), '/');

        $alreadyLogged = SecurityEvent::where('ip', $blocked->ip)
            ->where('path', $path)
            ->where('attack_type', 'Blocked IP request')
            ->where('created_at', '>=', now()->subMinute())
            ->exists();

        if (! $alreadyLogged) {
            $userAgent = $request->userAgent();

            SecurityEvent::create([
                'ip' => $blocked->ip,
                'country' => $blocked->country,
                'region' => $blocked->region,
                'city' => $blocked->city,
                'isp' => $blocked->isp,
                'device' => DeviceInfo::describe($userAgent),
                'user_agent' => $userAgent ? Str::limit($userAgent, 1000, '') : null,
                'host' => $request->getHost(),
                'method' => $request->method(),
                'path' => $path,
                'query' => ($query = $request->getQueryString()) ? Str::limit($query, 500, '') : null,
                'attack_type' => 'Blocked IP request',
                'status_code' => 403,
                'created_at' => now(),
            ]);
        }

        $blocked->increment('attempts');
        $blocked->forceFill(['last_attempt_at' => now()])->save();
    }

    public function blockedResponse(Request $request): Response
    {
        if ($request->expectsJson() || $request->is('api/*')) {
            return response()->json(['message' => 'Your access to FindMe has been blocked.'], 403);
        }

        return Inertia::render('Error', ['status' => 403])
            ->toResponse($request)
            ->setStatusCode(403);
    }

    private function blacklist(string $ip, string $reason, array $geo): void
    {
        // Private and loopback addresses cannot be blocked reliably.
        if (! GeoIpService::isPublic($ip)) {
            return;
        }

        $blocked = BlockedIp::firstOrNew(['ip' => $ip]);

        $blocked->fill([
            'country' => $geo['country'] ?? null,
            'region' => $geo['region'] ?? null,
            'city' => $geo['city'] ?? null,
            'isp' => $geo['isp'] ?? null,
            'reason' => $reason,
            'blocked_at' => $blocked->blocked_at ?? now(),
            'attempts' => ($blocked->attempts ?? 0) + 1,
            'last_attempt_at' => now(),
        ]);

        $blocked->save();
    }

    private function typeFor(Request $request, int $status, ?Throwable $exception = null): string
    {
        return match (true) {
            $status === 401 => 'Unauthorized access',
            $status === 403 && str_starts_with(ltrim($request->path(), '/'), 'admin') => 'Admin area breach attempt',
            $status === 403 => 'Forbidden access',
            $status === 419 => 'CSRF token mismatch',
            $status === 429 => 'Rate limit abuse',
            $status === 404 => 'Suspicious path probe',
            default => 'Security event',
        };
    }

    private function isProbePath(Request $request): bool
    {
        $path = '/'.Str::lower(ltrim(rawurldecode($request->path()), '/'));

        if (str_contains($path, '..') || str_ends_with($path, '.php')) {
            return true;
        }

        foreach (self::PROBE_PATTERNS as $pattern) {
            if (str_contains($path, $pattern)) {
                return true;
            }
        }

        return false;
    }

    private function hasInjectionAttempt(Request $request): bool
    {
        $input = Str::lower($request->getQueryString() ?? '');

        foreach ($request->all() as $value) {
            if (is_scalar($value)) {
                $input .= ' '.Str::lower((string) $value);
            }
        }

        return (bool) preg_match(self::INJECTION_PATTERN, $input);
    }
}
