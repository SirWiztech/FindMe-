<?php

namespace App\Http\Middleware;

use App\Models\BlockedIp;
use App\Services\SecurityService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class BlockBlacklistedIps
{
    public function __construct(private SecurityService $security) {}

    public function handle(Request $request, Closure $next): Response
    {
        $ip = $request->ip();

        if (! filled($ip)) {
            return $next($request);
        }

        // Admins can always reach the site so they can review and lift blocks.
        if ($request->user()?->is_admin) {
            return $next($request);
        }

        $blocked = BlockedIp::where('ip', $ip)->first();

        if (! $blocked) {
            return $next($request);
        }

        $this->security->recordBlockedAttempt($request, $blocked);

        $request->attributes->set('security_blocked', true);

        return $this->security->blockedResponse($request);
    }
}
