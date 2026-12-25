<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\CityFileRequest;
use App\Http\Requests\SetContactFileTargetRequest;
use App\Http\Requests\StartContactFileRequest;
use App\Models\City;
use App\Services\CityFileService;
use App\Services\SettingsService;
use Illuminate\Support\Facades\URL;
use Inertia\Inertia;

class CityFileController extends Controller
{
    public function index(CityFileService $files, SettingsService $settings)
    {
        return Inertia::render('Admin/Files', [
            'cities' => $files->summaries(),
            'fallbackWhatsappUrl' => $settings->whatsappGroupUrl(),
        ]);
    }

    public function store(StartContactFileRequest $request, CityFileService $files)
    {
        $files->startNewFile($request->toData());
        return back();
    }

    public function target(SetContactFileTargetRequest $request, CityFileService $files)
    {
        $files->setTarget($request->toData());
        return back();
    }

    public function release(CityFileRequest $request, CityFileService $files)
    {
        $files->release($request->validated('city'), $request->user());
        return back();
    }

    public function export(CityFileRequest $request)
    {
        $file = City::where('name', $request->validated('city'))->firstOrFail()->currentFile()->firstOrFail();
        // Inertia posts by XHR, so send the browser to a real URL to download
        return Inertia::location(URL::temporarySignedRoute('admin.files.vcf', now()->addMinutes(5), $file));
    }
}
