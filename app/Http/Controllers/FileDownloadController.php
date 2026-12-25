<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use App\Models\ContactFile;
use App\Services\SettingsService;
use App\Services\VcfService;
use Illuminate\Support\Facades\URL;
use Inertia\Inertia;

class FileDownloadController extends Controller
{
    public function __construct(private SettingsService $settings) {}

    public function show(Contact $contact)
    {
        $file = $contact->file;

        return Inertia::render('Download', [
            'city' => $file->city->name,
            'count' => $file->contacts()->count(),
            'target' => $file->target_count,
            'isReleased' => (bool) $file->released_at,
            'releasedAt' => $file->released_at?->toIso8601String(),
            'url' => $file->released_at ? URL::temporarySignedRoute('files.vcf', now()->addHour(), $contact) : '',
            'justJoined' => (bool) session('just_joined', false),
            'businessName' => $contact->business_name,
            'email' => $contact->email,
            'whatsappUrl' => $this->settings->whatsappGroupUrlForCity($file->city),
        ]);
    }

    public function member(Contact $contact, VcfService $vcf)
    {
        abort_unless($contact->file->released_at, 404);

        return $vcf->download($contact->file);
    }

    public function released(ContactFile $file, VcfService $vcf)
    {
        abort_unless($file->released_at, 404);

        return $vcf->download($file);
    }

    public function admin(ContactFile $file, VcfService $vcf)
    {
        return $vcf->download($file);
    }
}
