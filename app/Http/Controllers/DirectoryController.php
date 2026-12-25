<?php

namespace App\Http\Controllers;

use App\Services\BusinessService;
use App\Services\CategoryService;
use Illuminate\Http\Request;
use Inertia\Inertia;

class DirectoryController extends Controller
{
    public function __invoke(Request $request, BusinessService $businesses, CategoryService $categories)
    {
        $city = $request->string('city', 'Onitsha')->toString();

        return Inertia::render('Directory', [
            'city' => $city,
            'businesses' => $businesses->directory($city),
            'categories' => $categories->list(),
        ]);
    }
}
