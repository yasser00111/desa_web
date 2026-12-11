<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\AgricultureCommodity;
use App\Models\AgricultureGroup;
use App\Models\Bumdes;
use App\Models\PopulationStatistic;
use App\Models\VillageDataCategory;
use App\Models\VillageDataRecord;
use App\Models\VillageGroup;
use App\Models\VillageIndex;
use App\Models\VillageStatistic;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class DataController extends Controller
{
    public function statistics(Request $request): Response
    {
        $availableYears = PopulationStatistic::orderByDesc('year')->pluck('year')->values();
        $selectedYear = (int) $request->input('year', $availableYears->first() ?? 2026);
        $population = PopulationStatistic::where('year', $selectedYear)->first();
        $extraStats = VillageStatistic::where('year', $selectedYear)->orderBy('sort_order')->get();

        return Inertia::render('Statistics/Index', [
            'availableYears' => $availableYears,
            'selectedYear' => $selectedYear,
            'population' => $population,
            'extraStats' => $extraStats,
        ]);
    }

    public function agriculture(): Response
    {
        return Inertia::render('Statistics/Agriculture', [
            'groups' => AgricultureGroup::with('commodities')->get(),
            'commodities' => AgricultureCommodity::all(),
            'stats' => VillageStatistic::whereIn('category', ['pertanian', 'peternakan'])->get(),
        ]);
    }

    public function bumdes(): Response
    {
        return Inertia::render('Statistics/Bumdes', [
            'bumdes' => Bumdes::with('units')->first(),
        ]);
    }

    public function index(): Response
    {
        return Inertia::render('Statistics/VillageIndex', [
            'indexes' => VillageIndex::with('indicators')->orderByDesc('year')->get(),
        ]);
    }

    public function sidMonev(): Response
    {
        return Inertia::render('Statistics/SidMonev', [
            'categories' => VillageDataCategory::with('records')->orderBy('sort_order')->get(),
            'records' => VillageDataRecord::with('category')->orderByDesc('year')->get(),
            'groups' => VillageGroup::all(),
        ]);
    }
}
