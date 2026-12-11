<?php

namespace App\Filament\Widgets;

use App\Models\ServiceRequest;
use Filament\Widgets\ChartWidget;

class ServiceRequestStatusChart extends ChartWidget
{
    protected static ?int $sort = 3;

    protected ?string $heading = 'Status Permohonan Layanan';

    protected ?string $description = 'Distribusi seluruh permohonan layanan desa.';

    protected int|string|array $columnSpan = 1;

    protected string $color = 'warning';

    public static function canView(): bool
    {
        $user = auth()->user();

        return (bool) ($user?->hasRole('super_admin') || $user?->can('viewAny', ServiceRequest::class));
    }

    protected function getData(): array
    {
        $labels = [
            'menunggu' => 'Menunggu',
            'diverifikasi' => 'Diverifikasi',
            'perlu_perbaikan' => 'Perlu Perbaikan',
            'diproses' => 'Diproses',
            'disetujui' => 'Disetujui',
            'selesai' => 'Selesai',
            'ditolak' => 'Ditolak',
        ];

        $counts = ServiceRequest::query()
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $colors = [
            'menunggu' => '#D4A853',
            'diverifikasi' => '#2E7D32',
            'perlu_perbaikan' => '#b45309',
            'diproses' => '#1d4ed8',
            'disetujui' => '#15803d',
            'selesai' => '#14532D',
            'ditolak' => '#b91c1c',
        ];

        return [
            'datasets' => [
                [
                    'label' => 'Jumlah Permohonan',
                    'data' => array_map(fn (string $status) => (int) ($counts[$status] ?? 0), array_keys($labels)),
                    'backgroundColor' => array_map(fn (string $status) => $colors[$status], array_keys($labels)),
                ],
            ],
            'labels' => array_values($labels),
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }
}
