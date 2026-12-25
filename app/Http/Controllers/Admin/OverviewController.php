<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\AdminStatsService;
use Inertia\Inertia;

class OverviewController extends Controller
{
    public function __invoke(AdminStatsService $stats)
    {
        return Inertia::render('Admin/Overview', $stats->overview());
    }
}
