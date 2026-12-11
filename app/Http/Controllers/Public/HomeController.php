<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Agenda;
use App\Models\Bumdes;
use App\Models\DevelopmentProject;
use App\Models\Gallery;
use App\Models\MapBoundary;
use App\Models\MapCategory;
use App\Models\MapLocation;
use App\Models\News;
use App\Models\PopulationStatistic;
use App\Models\Potential;
use App\Models\Service;
use App\Models\Umkm;
use App\Models\Village;
use App\Models\VillageOfficial;
use App\Services\BudgetCalculationService;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class HomeController extends Controller
{
    public function index(BudgetCalculationService $budgetService): Response
    {
        $village = Village::with('profile')->first();
        $latestPopulation = PopulationStatistic::orderByDesc('year')->first();
        $officials = VillageOfficial::where('is_active', true)->orderBy('display_order')->take(6)->get();
        $potentials = Potential::with('category')->where('is_featured', true)->take(6)->get();
        $budgetSummary = $budgetService->getSummaryForYear(2026);
        $projects = DevelopmentProject::with('photos')->orderByDesc('execution_year')->take(4)->get();
        $latestNews = News::with('category')->where('status', 'published')->orderByDesc('published_at')->take(4)->get();
        $upcomingAgendas = Agenda::where('event_date', '>=', now()->toDateString())->orderBy('event_date')->take(4)->get();
        $galleries = Gallery::where('is_published', true)->orderByDesc('captured_at')->take(6)->get();
        $mapLocations = MapLocation::with('category')->where('is_active', true)->get();
        $mapCategories = MapCategory::orderBy('sort_order')->get();
        $mapBoundaries = MapBoundary::where('is_active', true)->get();
        $services = Service::where('is_active', true)->orderBy('sort_order')->take(6)->get();
        $umkms = Umkm::with('products')->where('is_active', true)->take(4)->get();
        $bumdes = Bumdes::with('units')->first();

        return Inertia::render('Home/Index', [
            'profile' => $village?->profile,
            'population' => $latestPopulation,
            'officials' => $officials,
            'potentials' => $potentials,
            'budgetSummary' => $budgetSummary,
            'projects' => $projects,
            'latestNews' => $latestNews,
            'upcomingAgendas' => $upcomingAgendas,
            'galleries' => $galleries,
            'mapLocations' => $mapLocations,
            'mapCategories' => $mapCategories,
            'mapBoundaries' => $mapBoundaries,
            'services' => $services,
            'umkms' => $umkms,
            'bumdes' => $bumdes,
        ]);
    }

    public function search(Request $request): Response
    {
        $q = trim((string) $request->input('q', ''));
        $results = [
            'news' => [],
            'services' => [],
            'potentials' => [],
            'umkms' => [],
            'documents' => [],
        ];

        if ($q !== '') {
            $results['news'] = News::where('status', 'published')
                ->where(fn ($query) => $query->where('title', 'like', "%{$q}%")->orWhere('excerpt', 'like', "%{$q}%"))
                ->take(8)->get(['id', 'title', 'slug', 'published_at']);

            $results['services'] = Service::where('is_active', true)
                ->where(fn ($query) => $query->where('name', 'like', "%{$q}%")->orWhere('summary', 'like', "%{$q}%"))
                ->take(8)->get(['id', 'name', 'slug', 'category', 'official_fee']);

            $results['potentials'] = Potential::where('title', 'like', "%{$q}%")
                ->orWhere('summary', 'like', "%{$q}%")
                ->take(8)->get(['id', 'title', 'slug', 'summary']);

            $results['umkms'] = Umkm::where('is_active', true)
                ->where(fn ($query) => $query->where('business_name', 'like', "%{$q}%")->orWhere('description', 'like', "%{$q}%"))
                ->take(8)->get(['id', 'business_name', 'slug', 'category']);
        }

        return Inertia::render('Home/Search', [
            'query' => $q,
            'results' => $results,
        ]);
    }
}
