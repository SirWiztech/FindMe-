<?php

namespace App\Services;

use App\DTOs\AddCityData;
use App\DTOs\JoinFileData;
use App\DTOs\SetContactFileTargetData;
use App\DTOs\StartContactFileData;
use App\Models\City;
use App\Models\Contact;
use App\Models\ContactFile;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CityFileService
{
    public function summaries(): array
    {
        return City::with(['currentFile' => fn ($q) => $q->withCount('contacts')])->orderBy('id')->get()
            ->map(function (City $c) {
                $file = $c->currentFile;
                $count = $file?->contacts_count ?? 0;
                $target = $file?->target_count ?? ContactFile::DEFAULT_TARGET;

                return [
                    'name' => $c->name,
                    'count' => $count,
                    'fileId' => $file?->id,
                    'fileNumber' => $file?->number,
                    'target' => $target,
                    'releasedAt' => $file?->released_at?->toIso8601String(),
                    'whatsappGroupUrl' => $c->whatsapp_group_url,
                    'downloadUrl' => $file && $file->released_at ? route('files.released', $file) : null,
                ];
            })->all();
    }

    public function addCity(AddCityData $data): City
    {
        return City::create(['name' => $data->name]);
    }

    public function updateCityWhatsapp(string $city, ?string $url): void
    {
        City::where('name', $city)->firstOrFail()->update(['whatsapp_group_url' => $url]);
    }

    public function join(JoinFileData $data): Contact
    {
        return DB::transaction(function () use ($data) {
            if (! $data->privacyPolicyAccepted) {
                $this->fail('privacy_policy', 'Please accept the Privacy Policy to join.');
            }
            if (! $data->termsAccepted) {
                $this->fail('terms', 'Please accept the Terms of Use to join.');
            }

            // lock the city so two people cannot take the last spot
            $city = City::where('name', $data->city)->lockForUpdate()->firstOrFail();
            $file = $this->currentFileLocked($city)
                ?? $city->files()->create(['number' => 1, 'target_count' => ContactFile::DEFAULT_TARGET]);

            if ($file->contacts()->where('phone', $data->phone)->exists()) {
                $this->fail('whatsapp', 'This number is already in this file.');
            }
            if ($file->released_at || $file->contacts()->count() >= $file->target_count) {
                $this->fail('city', "The {$city->name} file is full.");
            }

            $now = now();

            return $file->contacts()->create([
                'business_name' => $data->businessName,
                'phone' => $data->phone,
                'email' => $data->email,
                'consented_at' => $now,
                'privacy_policy_version' => config('findme.privacy_policy_version'),
                'terms_version' => config('findme.terms_version'),
                'privacy_policy_accepted_at' => $now,
                'terms_accepted_at' => $now,
            ]);
        });
    }

    public function setTarget(SetContactFileTargetData $data): void
    {
        DB::transaction(function () use ($data) {
            $city = City::where('name', $data->city)->lockForUpdate()->firstOrFail();
            $file = $this->currentFileLocked($city);

            if (! $file) {
                $city->files()->create(['number' => 1, 'target_count' => $data->target]);

                return;
            }

            if ($file->released_at) {
                $this->fail('city', 'This file has already been released and its target can no longer be changed.');
            }

            $file->update(['target_count' => $data->target]);
        });
    }

    public function release(string $cityName, User $admin): void
    {
        DB::transaction(function () use ($cityName, $admin) {
            $city = City::where('name', $cityName)->lockForUpdate()->firstOrFail();
            $file = $this->currentFileLocked($city);

            if (! $file) {
                $this->fail('city', 'No contact file exists for this city yet.');
            }
            if ($file->released_at) {
                $this->fail('city', 'This file has already been released.');
            }
            if ($file->contacts()->count() < $file->target_count) {
                $this->fail('city', 'This file has not reached its target yet.');
            }

            $file->update(['released_at' => now(), 'released_by' => $admin->id]);
        });
    }

    public function startNewFile(StartContactFileData $data): void
    {
        DB::transaction(function () use ($data) {
            $city = City::where('name', $data->city)->lockForUpdate()->firstOrFail();
            $file = $this->currentFileLocked($city);

            if (! $file) {
                $city->files()->create([
                    'number' => 1,
                    'target_count' => $data->target ?? ContactFile::DEFAULT_TARGET,
                ]);

                return;
            }

            if ($file->contacts()->count() < $file->target_count) {
                $this->fail('city', 'The current file has not reached its target yet.');
            }
            if (! $file->released_at) {
                $this->fail('city', 'Release the current file before starting a new file.');
            }

            $city->files()->create([
                'number' => $file->number + 1,
                'target_count' => $data->target ?? $file->target_count,
            ]);
        });
    }

    private function currentFileLocked(City $city): ?ContactFile
    {
        return $city->currentFile()->lockForUpdate()->first();
    }

    private function fail(string $field, string $message): never
    {
        throw ValidationException::withMessages([$field => $message]);
    }
}
