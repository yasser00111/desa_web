<?php

namespace App\Filament\Widgets;

use App\Models\Agenda;
use App\Models\Complaint;
use App\Models\News;
use App\Models\PopulationStatistic;
use App\Models\ServiceRequest;
use App\Models\Umkm;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class VillageStatsOverview extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    protected ?string $heading = 'Ringkasan Desa Kamiri';

    protected ?string $description = 'Data internal panel admin. Periksa status DEMO sebelum dipublikasikan.';

    protected function getStats(): array
    {
        $population = PopulationStatistic::query()->orderByDesc('year')->first();

        $activeServiceRequests = ServiceRequest::query()
            ->whereNotIn('status', ['selesai', 'ditolak'])
            ->count();

        $activeComplaints = Complaint::query()
            ->whereNotIn('status', ['selesai', 'ditolak'])
            ->count();

        $publishedNews = News::query()->where('status', 'published')->count();
        $activeUmkm = Umkm::query()->where('is_active', true)->count();
        $upcomingAgenda = Agenda::query()->whereDate('event_date', '>=', now()->toDateString())->count();

        return [
            Stat::make('Total Penduduk', $population?->total_population
                ? number_format($population->total_population, 0, ',', '.')
                : 'Belum ada')
                ->description($population
                    ? 'Sumber data tahun '.$population->year
                    : 'Lengkapi data kependudukan')
                ->descriptionIcon('heroicon-m-users')
                ->color('success'),

            Stat::make('Permohonan Layanan Aktif', number_format($activeServiceRequests, 0, ',', '.'))
                ->description('Menunggu, diproses, atau perlu perbaikan')
                ->descriptionIcon('heroicon-m-document-text')
                ->color($activeServiceRequests > 0 ? 'warning' : 'success'),

            Stat::make('Aduan Warga Aktif', number_format($activeComplaints, 0, ',', '.'))
                ->description('Belum selesai ditindaklanjuti')
                ->descriptionIcon('heroicon-m-chat-bubble-left-right')
                ->color($activeComplaints > 0 ? 'warning' : 'success'),

            Stat::make('Berita Dipublikasikan', number_format($publishedNews, 0, ',', '.'))
                ->description('Konten publik yang tayang')
                ->descriptionIcon('heroicon-m-newspaper')
                ->color('success'),

            Stat::make('UMKM Terdaftar', number_format($activeUmkm, 0, ',', '.'))
                ->description('Usaha aktif di direktori UMKM')
                ->descriptionIcon('heroicon-m-building-storefront')
                ->color('success'),

            Stat::make('Agenda Mendatang', number_format($upcomingAgenda, 0, ',', '.'))
                ->description('Kegiatan desa yang akan datang')
                ->descriptionIcon('heroicon-m-calendar-days')
                ->color($upcomingAgenda > 0 ? 'success' : 'gray'),
        ];
    }
}
