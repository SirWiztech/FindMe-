<?php

namespace App\Services;

use App\DTOs\BusinessData;
use App\Models\Business;
use App\Models\Category;
use App\Models\City;
use App\Models\User;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class BusinessService
{
    private const GROUPS = [
        'Food' => ['food', 'cater', 'kitchen', 'bak', 'restaurant'],
        'Fashion' => ['fashion', 'tailor', 'fabric', 'shoe', 'hair', 'beauty'],
        'Repairs' => ['repair', 'electric', 'plumb', 'mechanic', 'solar'],
    ];

    public function create(User $user, BusinessData $data): Business
    {
        $category = Category::where('name', $data->category)->first();

        return Business::create([
            'user_id' => $user->id,
            'city_id' => $this->cityId($data->city),
            'name' => $data->name,
            'category' => $category?->name ?? $data->category,
            'category_id' => $category?->id,
            'group' => $category?->name ?? $this->groupFor($data->category),
            'services' => $data->services, 'address' => $data->address, 'phone' => $data->phone,
            'photo_path' => $data->photo?->store('businesses', 'public'),
            'gallery' => collect($data->products)->filter(fn ($row) => ! empty($row['image']))->map(fn ($row) => [
                'path' => $row['image']->store('businesses', 'public'),
                'amount' => trim((string) ($row['amount'] ?? '')) ?: null,
            ])->values()->all() ?: null,
            'ip_address' => $data->ipAddress,
            'host_device' => $data->hostDevice,
            'timezone' => $data->timezone,
        ]);
    }

    public function update(Business $business, BusinessData $data): Business
    {
        $category = Category::where('name', $data->category)->first();
        $oldGallery = collect($business->gallery ?? []);
        $oldPaths = $oldGallery
            ->map(fn ($item) => is_string($item) ? $item : ($item['path'] ?? null))
            ->filter()->values()->all();

        $photoPath = $business->photo_path;
        if ($data->photo) {
            if ($business->photo_path) {
                Storage::disk('public')->delete($business->photo_path);
            }
            $photoPath = $data->photo->store('businesses', 'public');
        }

        $keptPaths = [];
        $gallery = collect($data->products)
            ->map(function ($row) use ($oldGallery, &$keptPaths) {
                $amount = trim((string) ($row['amount'] ?? '')) ?: null;

                if (! empty($row['image'])) {
                    return ['path' => $row['image']->store('businesses', 'public'), 'amount' => $amount];
                }

                $path = $row['path'] ?? null;
                $exists = $path && $oldGallery->contains(
                    fn ($item) => (is_string($item) ? $item : ($item['path'] ?? null)) === $path,
                );

                if (! $exists) {
                    return null;
                }

                $keptPaths[] = $path;

                return ['path' => $path, 'amount' => $amount];
            })
            ->filter()
            ->values()
            ->all();

        foreach (array_diff($oldPaths, $keptPaths) as $removed) {
            Storage::disk('public')->delete($removed);
        }

        $business->update([
            'city_id' => $this->cityId($data->city),
            'name' => $data->name,
            'category' => $category?->name ?? $data->category,
            'category_id' => $category?->id,
            'group' => $category?->name ?? $this->groupFor($data->category),
            'services' => $data->services,
            'address' => $data->address,
            'phone' => $data->phone,
            'photo_path' => $photoPath,
            'gallery' => $gallery ?: null,
        ]);

        return $business;
    }

    public function delete(Business $business): void
    {
        $paths = collect([$business->photo_path])
            ->merge(collect($business->gallery ?? [])->map(fn ($item) => is_string($item) ? $item : ($item['path'] ?? null)))
            ->filter()
            ->values()
            ->all();

        if ($paths) {
            Storage::disk('public')->delete($paths);
        }

        $business->delete();
    }

    public function formData(Business $business): array
    {
        $business->loadMissing(['city', 'categoryRecord']);

        return [
            'id' => $business->id,
            'name' => $business->name,
            'category' => $business->categoryRecord?->name ?? $business->category,
            'services' => $business->services,
            'address' => trim(($business->city?->name ?? '').', '.$business->address, ', '),
            'whatsapp' => $business->phone,
            'photo' => $this->photoUrl($business),
            'gallery' => collect($business->gallery ?? [])
                ->map(fn ($item) => [
                    'path' => is_string($item) ? $item : ($item['path'] ?? null),
                    'url' => '/storage/'.ltrim(is_string($item) ? $item : ($item['path'] ?? ''), '/'),
                    'amount' => is_string($item) ? null : ($item['amount'] ?? null),
                ])
                ->filter(fn ($item) => $item['path'])
                ->values()
                ->all(),
        ];
    }

    public function forUser(User $user): array
    {
        return Business::with(['city', 'categoryRecord'])
            ->where('user_id', $user->id)
            ->latest()
            ->get()
            ->map(fn (Business $b) => [
                'id' => $b->id,
                'name' => $b->name,
                'category' => $b->categoryRecord?->name ?? $b->category,
                'area' => $b->address,
                'city' => $b->city?->name,
                'photo' => $this->photoUrl($b),
            ])->all();
    }

    public function directory(string $city): array
    {
        return Business::with('categoryRecord')->whereRelation('city', 'name', $city)->latest()->limit(200)->get()
            ->map(fn (Business $b) => [
                'id' => $b->id, 'name' => $b->name, 'type' => $b->category,
                'category' => $b->categoryRecord?->name ?? $b->category,
                'group' => $b->categoryRecord?->name ?? $b->group,
                'about' => $b->services, 'area' => $b->address, 'phone' => $b->phone,
                'photo' => $this->photoUrl($b), 'photo_path' => $b->photo_path,
                'gallery' => $this->galleryUrls($b),
            ])->all();
    }

    public function details(Business $b): array
    {
        return [
            'id' => $b->id, 'name' => $b->name, 'type' => $b->category, 'area' => $b->address,
            'city' => $b->city->name, 'about' => $b->services, 'address' => $b->address, 'phone' => '+'.$b->phone,
            'photo' => $this->photoUrl($b),
            'photo_path' => $b->photo_path,
            'gallery' => $this->galleryUrls($b),
        ];
    }

    private function photoUrl(Business $business): ?string
    {
        return $business->photo_path ? '/storage/'.ltrim($business->photo_path, '/') : null;
    }

    private function galleryUrls(Business $business): array
    {
        return collect($business->gallery ?? [])
            ->map(function ($item) {
                if (is_string($item)) {
                    return ['url' => '/storage/'.ltrim($item, '/'), 'amount' => null];
                }
                $path = $item['path'] ?? null;

                return $path ? ['url' => '/storage/'.ltrim($path, '/'), 'amount' => $this->withNairaSymbol($item['amount'] ?? null)] : null;
            })
            ->filter()
            ->values()
            ->all();
    }

    /** Any place name a user enters is accepted; new cities are created on the fly. */
    private function cityId(string $name): ?int
    {
        $name = trim($name);

        if ($name === '') {
            return null;
        }

        $city = City::whereRaw('LOWER(name) = ?', [Str::lower($name)])->first();

        return $city?->id ?? City::create(['name' => $name])->id;
    }

    /** Amounts are displayed with the Naira sign, e.g. "₦5,000". */
    private function withNairaSymbol(?string $amount): ?string
    {
        $amount = trim((string) $amount);

        if ($amount === '') {
            return null;
        }

        return str_starts_with($amount, '₦') ? $amount : '₦'.$amount;
    }

    public function report(Business $business, string $ip): void
    {
        $business->reports()->firstOrCreate(['ip' => $ip]);
    }
}
