<?php

namespace App\Filament\Pages;

use App\Services\CompetitionReadinessService;
use BackedEnum;
use Filament\Pages\Page;

class CompetitionReadiness extends Page
{
    protected string $view = 'filament.pages.competition-readiness';

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-trophy';

    protected static string|\UnitEnum|null $navigationGroup = 'Sistem & Evaluasi Lomba';

    protected static ?string $navigationLabel = 'Evaluasi Kesiapan Lomba';

    protected static ?int $navigationSort = 10;

    /** @var array<string, mixed> */
    public array $report = [];

    public static function canAccess(): bool
    {
        $user = auth()->user();

        return (bool) ($user?->hasRole('super_admin') || $user?->hasPermissionTo('manage_competition_evaluation'));
    }

    public function getTitle(): string
    {
        return 'Evaluasi Kesiapan Lomba Website Desa Kamiri';
    }

    public function mount(CompetitionReadinessService $service): void
    {
        $this->report = $service->evaluateAll();
    }

    public function refreshReport(CompetitionReadinessService $service): void
    {
        $this->report = $service->evaluateAll();
    }
}
