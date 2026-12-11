<?php

namespace App\Filament\Widgets;

use App\Models\Budget;
use App\Services\BudgetCalculationService;
use Filament\Widgets\ChartWidget;

class BudgetOverview extends ChartWidget
{
    protected static ?int $sort = 2;

    protected ?string $heading = 'Anggaran vs Realisasi per Tahun';

    protected ?string $description = 'Ringkasan APBDes dari data internal. Bukan dokumen resmi sebelum diverifikasi.';

    protected int|string|array $columnSpan = 'full';

    protected string $color = 'success';

    public static function canView(): bool
    {
        $user = auth()->user();

        return (bool) ($user?->hasRole('super_admin') || $user?->can('viewAny', Budget::class));
    }

    protected function getData(): array
    {
        $rows = app(BudgetCalculationService::class)->getYearlyComparison();

        return [
            'datasets' => [
                [
                    'label' => 'Anggaran (Rp)',
                    'data' => array_map(fn (array $row) => $row['anggaran'], $rows),
                    'backgroundColor' => 'rgba(20, 83, 45, 0.75)',
                    'borderColor' => '#14532D',
                    'borderWidth' => 1,
                ],
                [
                    'label' => 'Realisasi (Rp)',
                    'data' => array_map(fn (array $row) => $row['realisasi'], $rows),
                    'backgroundColor' => 'rgba(212, 168, 83, 0.8)',
                    'borderColor' => '#D4A853',
                    'borderWidth' => 1,
                ],
            ],
            'labels' => array_map(fn (array $row) => $row['year'], $rows),
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }

    protected function getOptions(): array
    {
        return [
            'plugins' => [
                'legend' => [
                    'position' => 'bottom',
                ],
            ],
            'scales' => [
                'y' => [
                    'ticks' => [
                        'callback' => null,
                    ],
                ],
            ],
        ];
    }
}
