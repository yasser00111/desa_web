<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\PopulationStatistic;
use App\Models\Village;
use App\Models\VillageBoundary;
use App\Models\VillageGroup;
use App\Models\VillageHistory;
use App\Models\VillageInstitution;
use App\Models\VillageMission;
use App\Models\VillageOfficial;
use App\Models\VillageVision;
use Inertia\Inertia;
use Inertia\Response;

class ProfileController extends Controller
{
    public function history(): Response
    {
        return Inertia::render('Profile/History', [
            'histories' => VillageHistory::orderBy('sort_order')->get(),
        ]);
    }

    public function visionMission(): Response
    {
        return Inertia::render('Profile/VisionMission', [
            'vision' => VillageVision::where('is_active', true)->first(),
            'missions' => VillageMission::where('is_active', true)->orderBy('sequence_number')->get(),
        ]);
    }

    public function geography(): Response
    {
        return Inertia::render('Profile/Geography', [
            'villageData' => Village::with('profile')->first(),
            'boundaries' => VillageBoundary::all(),
            'hamlets' => VillageGroup::orderBy('code')->get(),
            'population' => PopulationStatistic::orderByDesc('year')->first(),
        ]);
    }

    public function governance(): Response
    {
        return Inertia::render('Profile/Governance', [
            'officials' => VillageOfficial::where('is_active', true)
                ->orderBy('display_order')
                ->get()
                ->makeHidden(['nip_nik_internal']),
        ]);
    }

    public function institutions(): Response
    {
        return Inertia::render('Profile/Institutions', [
            'institutions' => VillageInstitution::where('is_active', true)->get(),
        ]);
    }
}
