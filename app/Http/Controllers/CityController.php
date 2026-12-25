<?php

namespace App\Http\Controllers;

use App\Http\Requests\JoinFileRequest;
use App\Mail\CityVcfWaitlistConfirmation;
use App\Services\CityFileService;
use App\Services\SettingsService;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\URL;
use Inertia\Inertia;

class CityController extends Controller
{
    public function __construct(private CityFileService $files, private SettingsService $settings) {}

    public function index()
    {
        return Inertia::render('Cities', ['cities' => $this->files->summaries()]);
    }

    public function join(JoinFileRequest $request)
    {
        $data = $request->toData();
        $contact = $this->files->join($data);

        if ($contact->email) {
            Mail::to($contact->email)->queue(new CityVcfWaitlistConfirmation(
                $data->city,
                $data->businessName,
                $this->settings->whatsappGroupUrlForCity($contact->file->city),
                $contact->file->contacts()->count(),
                $contact->email,
                $contact->file->target_count,
            ));
        }

        return redirect(URL::temporarySignedRoute('files.show', now()->addDays(30), $contact))
            ->with('just_joined', true);
    }
}
