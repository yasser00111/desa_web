<?php

use App\Http\Controllers\Public\AssistantController;
use App\Models\MapBoundary;
use App\Models\MapLocation;
use App\Models\PopulationStatistic;
use App\Services\BudgetCalculationService;
use Illuminate\Support\Facades\Route;

Route::get('/health', fn () => response()->json(['status' => 'ok', 'village' => 'Desa Kamiri']));

Route::get('/map/data', function () {
    return response()->json([
        'locations' => MapLocation::with('category')->where('is_active', true)->get(),
        'boundaries' => MapBoundary::where('is_active', true)->get(),
    ]);
});

Route::get('/statistics/{year}', function (int $year) {
    return response()->json([
        'population' => PopulationStatistic::where('year', $year)->first(),
    ]);
});

Route::get('/apbdes/{year}', function (int $year, BudgetCalculationService $service) {
    return response()->json($service->getSummaryForYear($year));
});

Route::post('/assistant/ask', [AssistantController::class, 'ask'])->middleware('throttle:30,1');
