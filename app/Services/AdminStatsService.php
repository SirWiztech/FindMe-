<?php

namespace App\Services;

use App\Models\Business;
use App\Models\City;
use App\Models\Contact;
use App\Models\ContactFile;
use App\Models\Report;

class AdminStatsService
{
    public function __construct(private CityFileService $files, private SettingsService $settings, private CategoryService $categories) {}

    public function overview(): array
    {
        $files = ContactFile::query()->withCount('contacts')->get()->groupBy('city_id');

        $cities = City::orderBy('id')->get()->map(function (City $city) use ($files) {
            $byBatch = $files->get($city->id, collect())->keyBy('number');
            $batch1 = (int) ($byBatch->get(1)?->contacts_count ?? 0);
            $batch2 = (int) ($byBatch->get(2)?->contacts_count ?? 0);
            $batch3 = (int) ($byBatch->get(3)?->contacts_count ?? 0);

            return [
                'name' => $city->name,
                'batch1' => $batch1,
                'batch2' => $batch2,
                'batch3' => $batch3,
                'total' => $batch1 + $batch2 + $batch3,
                'files' => $byBatch->count(),
            ];
        })->all();

        $listings = Business::count();
        $reports = Report::whereNull('resolved_at')->count();

        return [
            'cities' => $cities,
            'totals' => [
                'all' => Contact::count(),
                'batch1' => array_sum(array_column($cities, 'batch1')),
                'batch2' => array_sum(array_column($cities, 'batch2')),
                'batch3' => array_sum(array_column($cities, 'batch3')),
                'listings' => $listings,
                'reports' => $reports,
            ],
            'joined' => Contact::count(),
            'listings' => $listings,
            'reports' => $reports,
        ];
    }
}
