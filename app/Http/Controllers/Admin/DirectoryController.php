<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Business;
use App\Support\DeviceInfo;
use Inertia\Inertia;

class DirectoryController extends Controller
{
    public function index()
    {
        $businesses = Business::with(['city', 'categoryRecord', 'user'])
            ->latest()
            ->get()
            ->map(fn (Business $b) => [
                'id' => $b->id,
                'name' => $b->name,
                'photo' => $b->photo_path ? '/storage/'.ltrim($b->photo_path, '/') : null,
                'gallery' => collect($b->gallery ?? [])->map(function ($item) {
                    if (is_string($item)) {
                        return ['url' => '/storage/'.ltrim($item, '/'), 'amount' => null];
                    }
                    $path = $item['path'] ?? null;

                    return $path ? ['url' => '/storage/'.ltrim($path, '/'), 'amount' => $item['amount'] ?? null] : null;
                })->filter()->values()->all(),
                'address' => $b->address,
                'city' => $b->city?->name,
                'category' => $b->categoryRecord?->name ?? $b->category,
                'phone' => '+'.$b->phone,
                'owner' => $b->user?->name,
                'email' => $b->user?->email,
                'ipAddress' => $b->ip_address,
                'device' => $b->host_device ? DeviceInfo::describe($b->host_device) : null,
                'hostDevice' => $b->host_device,
                'timezone' => $b->timezone,
                'createdAt' => $b->created_at?->toIso8601String(),
            ])->all();

        return Inertia::render('Admin/Directory', [
            'businesses' => $businesses,
            'total' => count($businesses),
            'cities' => Business::query()->distinct()->count('city_id'),
        ]);
    }
}
