<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlockedIp;
use App\Models\SecurityEvent;
use Inertia\Inertia;

class SecurityController extends Controller
{
    public function index()
    {
        $events = SecurityEvent::query()
            ->latest('id')
            ->limit(200)
            ->get()
            ->map(fn (SecurityEvent $e) => [
                'id' => $e->id,
                'ip' => $e->ip,
                'country' => $e->country,
                'region' => $e->region,
                'city' => $e->city,
                'isp' => $e->isp,
                'device' => $e->device,
                'userAgent' => $e->user_agent,
                'host' => $e->host,
                'method' => $e->method,
                'path' => $e->path,
                'query' => $e->query,
                'attackType' => $e->attack_type,
                'statusCode' => $e->status_code,
                'createdAt' => $e->created_at?->toIso8601String(),
            ])->all();

        $blocked = BlockedIp::query()
            ->orderByDesc('blocked_at')
            ->get()
            ->map(fn (BlockedIp $b) => [
                'id' => $b->id,
                'ip' => $b->ip,
                'country' => $b->country,
                'region' => $b->region,
                'city' => $b->city,
                'isp' => $b->isp,
                'reason' => $b->reason,
                'attempts' => $b->attempts,
                'blockedAt' => $b->blocked_at?->toIso8601String(),
                'lastAttemptAt' => $b->last_attempt_at?->toIso8601String(),
            ])->all();

        return Inertia::render('Admin/Security', [
            'events' => $events,
            'blocked' => $blocked,
            'stats' => [
                'events' => SecurityEvent::count(),
                'blocked' => BlockedIp::count(),
                'today' => SecurityEvent::whereDate('created_at', today())->count(),
                'topCountry' => SecurityEvent::query()
                    ->whereNotNull('country')
                    ->selectRaw('country, count(*) as total')
                    ->groupBy('country')
                    ->orderByDesc('total')
                    ->value('country'),
            ],
        ]);
    }

    public function unblock(BlockedIp $blockedIp)
    {
        $blockedIp->delete();

        return back();
    }

    public function clearEvents()
    {
        SecurityEvent::query()->delete();

        return back();
    }
}
