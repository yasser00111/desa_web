<?php

namespace App\Http\Middleware;

use App\Models\Village;
use App\Models\WebsiteSetting;
use Illuminate\Http\Request;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    protected $rootView = 'app';

    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    public function share(Request $request): array
    {
        $village = Village::first();
        $settings = WebsiteSetting::where('is_public', true)->pluck('value', 'key');

        return [
            ...parent::share($request),
            'village' => $village ? [
                'name' => $village->name,
                'district' => $village->district,
                'regency' => $village->regency,
                'province' => $village->province,
                'office_address' => $village->office_address,
                'postal_code' => $village->postal_code,
                'email' => $village->email,
                'phone' => $village->phone,
                'whatsapp' => $village->whatsapp,
                'tagline' => $village->tagline,
                'logo_path' => $village->logo_path,
                'latitude' => $village->latitude,
                'longitude' => $village->longitude,
                'is_demo' => $village->is_demo,
            ] : null,
            'settings' => $settings,
            'flash' => [
                'success' => fn () => $request->session()->get('success'),
                'error' => fn () => $request->session()->get('error'),
                'receipt' => fn () => $request->session()->get('receipt'),
            ],
        ];
    }
}
