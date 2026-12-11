<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\AgricultureCommodity;
use App\Models\AgricultureGroup;
use App\Models\Bumdes;
use App\Models\CommunityGroup;
use App\Models\CulturalActivity;
use App\Models\MapBoundary;
use App\Models\MapCategory;
use App\Models\MapLocation;
use App\Models\Potential;
use App\Models\PotentialCategory;
use App\Models\Tourism;
use App\Models\Umkm;
use App\Models\UmkmProduct;
use Inertia\Inertia;
use Inertia\Response;

class PotentialController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Potential/Index', [
            'categories' => PotentialCategory::with('potentials')->orderBy('sort_order')->get(),
            'commodities' => AgricultureCommodity::all(),
            'umkms' => Umkm::with('products')->where('is_active', true)->take(6)->get(),
            'bumdes' => Bumdes::with('units')->first(),
        ]);
    }

    public function agriculture(): Response
    {
        return Inertia::render('Potential/Agriculture', [
            'groups' => AgricultureGroup::with('commodities')->get(),
            'commodities' => AgricultureCommodity::all(),
            'communityGroups' => CommunityGroup::where('is_active', true)->get(),
        ]);
    }

    public function umkm(): Response
    {
        return Inertia::render('Potential/Umkm', [
            'umkms' => Umkm::with('products')->where('is_active', true)->get(),
        ]);
    }

    public function umkmProduct(string $slug): Response
    {
        $product = UmkmProduct::with('umkm')->where('slug', $slug)->firstOrFail();
        $related = UmkmProduct::with('umkm')
            ->where('id', '!=', $product->id)
            ->where('is_available', true)
            ->take(4)
            ->get();

        return Inertia::render('Potential/UmkmProductDetail', [
            'product' => $product,
            'relatedProducts' => $related,
        ]);
    }

    public function bumdes(): Response
    {
        return Inertia::render('Potential/Bumdes', [
            'bumdes' => Bumdes::with('units')->first(),
        ]);
    }

    public function tourismCulture(): Response
    {
        return Inertia::render('Potential/TourismCulture', [
            'tourismList' => Tourism::all(),
            'culturalActivities' => CulturalActivity::all(),
        ]);
    }

    public function map(): Response
    {
        return Inertia::render('Maps/Index', [
            'categories' => MapCategory::orderBy('sort_order')->get(),
            'locations' => MapLocation::with('category')->where('is_active', true)->get(),
            'boundaries' => MapBoundary::where('is_active', true)->get(),
        ]);
    }
}
