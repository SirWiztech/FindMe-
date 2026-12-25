<?php

namespace App\Http\Controllers;

use Inertia\Inertia;
use Inertia\Response;

class LegalController extends Controller
{
    public function privacy(): Response
    {
        return Inertia::render('Legal/Privacy', [
            'version' => config('findme.privacy_policy_version'),
            'contactEmail' => config('findme.privacy_contact_email'),
        ]);
    }

    public function terms(): Response
    {
        return Inertia::render('Legal/Terms', [
            'version' => config('findme.terms_version'),
            'contactEmail' => config('findme.privacy_contact_email'),
        ]);
    }
}
