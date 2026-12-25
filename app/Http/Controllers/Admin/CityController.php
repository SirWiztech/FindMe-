<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCityRequest;
use App\Http\Requests\UpdateCityWhatsappRequest;
use App\Services\CityFileService;

class CityController extends Controller
{
    public function store(StoreCityRequest $request, CityFileService $files)
    {
        $files->addCity($request->toData());

        return back();
    }

    public function whatsapp(UpdateCityWhatsappRequest $request, CityFileService $files)
    {
        $files->updateCityWhatsapp($request->validated('city'), $request->validated('whatsapp_group_url'));

        return back();
    }
}
