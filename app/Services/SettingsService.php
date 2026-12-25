<?php

namespace App\Services;

use App\DTOs\UpdateWhatsAppGroupLinkData;
use App\Models\City;
use App\Models\Setting;

class SettingsService
{
    public function whatsappGroupUrl(): ?string
    {
        $setting = Setting::where('key', 'whatsapp_group_url')->first();

        if ($setting) {
            return $setting->value;
        }

        return config('findme.whatsapp_waitlist_url');
    }

    /**
     * Each city has its own WhatsApp group. The global setting is only a fallback.
     */
    public function whatsappGroupUrlForCity(?City $city): ?string
    {
        if ($city && filled($city->whatsapp_group_url)) {
            return $city->whatsapp_group_url;
        }

        return $this->whatsappGroupUrl();
    }

    public function updateWhatsappGroupUrl(UpdateWhatsAppGroupLinkData $data): void
    {
        Setting::updateOrCreate(
            ['key' => 'whatsapp_group_url'],
            ['value' => $data->url],
        );
    }
}
