<?php

namespace App\Filament\Widgets;

use App\Services\CompetitionReadinessService;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class CompetitionReadinessOverview extends StatsOverviewWidget
{
    protected static ?int $sort = 4;

    protected ?string $heading = 'Kesiapan Lomba (Evaluasi Internal)';

    protected ?string $description = 'Bukan nilai resmi juri. Gunakan sebagai daftar periksa internal.';

    public static function canView(): bool
    {
        $user = auth()->user();

        return (bool) ($user?->hasRole('super_admin') || $user?->hasPermissionTo('manage_competition_evaluation'));
    }

    protected function getStats(): array
    {
        $report = app(CompetitionReadinessService::class)->evaluateAll();

        $aspects = $report['aspects'] ?? [];
        $completeAspects = collect($aspects)
            ->filter(fn (array $aspect) => ($aspect['completeness_percentage'] ?? 0) >= 100)
            ->count();

        $gaps = count($report['gaps'] ?? []);
        $readiness = (float) ($report['total_readiness_percentage'] ?? 0);

        return [
            Stat::make('Skor Kesiapan Internal', number_format($readiness, 1, ',', '.').'%')
                ->description($readiness >= 80 ? 'Siap untuk ditinjau' : 'Masih perlu perbaikan')
                ->descriptionIcon('heroicon-m-trophy')
                ->color($readiness >= 80 ? 'success' : ($readiness >= 50 ? 'warning' : 'danger')),

            Stat::make('Aspek Terpenuhi', $completeAspects.' / '.count($aspects))
                ->description('Aspek dengan kelengkapan 100%')
                ->descriptionIcon('heroicon-m-check-badge')
                ->color($completeAspects === count($aspects) && count($aspects) > 0 ? 'success' : 'warning'),

            Stat::make('Indikator Kekurangan', number_format($gaps, 0, ',', '.'))
                ->description('Perlu dilengkapi atau diverifikasi')
                ->descriptionIcon('heroicon-m-exclamation-triangle')
                ->color($gaps === 0 ? 'success' : 'danger'),

            Stat::make('Pemeriksaan Terakhir', $report['last_checked_at'] ?? '-')
                ->description('Waktu evaluasi internal terakhir')
                ->descriptionIcon('heroicon-m-clock')
                ->color('gray'),
        ];
    }
}
