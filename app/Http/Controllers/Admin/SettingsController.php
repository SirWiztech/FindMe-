<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateWhatsAppGroupLinkRequest;
use App\Services\SettingsService;

class SettingsController extends Controller
{
    public function whatsapp(UpdateWhatsAppGroupLinkRequest $request, SettingsService $settings)
    {
        $settings->updateWhatsappGroupUrl($request->toData());

        return back();
    }
}
