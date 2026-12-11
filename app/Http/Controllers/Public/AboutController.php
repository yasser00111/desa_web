<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Village;
use App\Models\WebsiteSetting;
use Inertia\Inertia;
use Inertia\Response;

class AboutController extends Controller
{
    public function editorial(): Response
    {
        return Inertia::render('About/Editorial', [
            'editorialTeam' => WebsiteSetting::where('key', 'editorial_team')->value('value'),
            'villageInfo' => Village::first(),
        ]);
    }

    public function privacy(): Response
    {
        return Inertia::render('About/Privacy', [
            'privacyPolicy' => WebsiteSetting::where('key', 'privacy_policy')->value('value'),
            'villageInfo' => Village::first(),
        ]);
    }
}
