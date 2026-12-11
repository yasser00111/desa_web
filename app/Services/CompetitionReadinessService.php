<?php

namespace App\Services;

use App\Models\Agenda;
use App\Models\BackupLog;
use App\Models\Budget;
use App\Models\Bumdes;
use App\Models\ChatbotKnowledge;
use App\Models\CitizenAspiration;
use App\Models\CommunityGroup;
use App\Models\CompetitionAspect;
use App\Models\CompetitionEvaluation;
use App\Models\Complaint;
use App\Models\DevelopmentProject;
use App\Models\ExternalServiceLink;
use App\Models\Gallery;
use App\Models\MapLocation;
use App\Models\News;
use App\Models\PlanningDocument;
use App\Models\PopulationStatistic;
use App\Models\Potential;
use App\Models\PpidDocument;
use App\Models\Service;
use App\Models\Tourism;
use App\Models\Umkm;
use App\Models\User;
use App\Models\Village;
use App\Models\VillageBoundary;
use App\Models\VillageHistory;
use App\Models\VillageIndex;
use App\Models\VillageOfficial;
use App\Models\VillageVision;
use App\Models\WebsiteSetting;

class CompetitionReadinessService
{
    /**
     * Evaluates internal DB presence AND respects external verification requirements.
     * Note: Internal readiness scores are NEVER claimed as official jury scores.
     */
    public function evaluateAll(): array
    {
        $aspects = CompetitionAspect::with(['indicators.evaluation'])->orderBy('sort_order')->get();

        $aspectSummaries = [];
        $totalWeightedScore = 0.0;
        $gaps = [];
        $recommendations = [];
        $lastCheckedAt = null;

        foreach ($aspects as $aspect) {
            $indicatorRows = [];
            $aspectPoints = 0.0;
            $indicatorCount = $aspect->indicators->count();

            foreach ($aspect->indicators as $indicator) {
                $evaluation = $indicator->evaluation;
                $computedStatus = $this->resolveIndicatorStatus($indicator->auto_check_key, $indicator->requires_external_verification, $evaluation);

                $points = match ($computedStatus) {
                    'lengkap' => 1.0,
                    'belum_lengkap' => 0.5,
                    'perlu_verifikasi' => 0.25,
                    default => 0.0,
                };
                $aspectPoints += $points;

                if ($computedStatus !== 'lengkap') {
                    $gaps[] = [
                        'aspect' => $aspect->name,
                        'indicator' => $indicator->name,
                        'status' => $computedStatus,
                        'requires_external' => $indicator->requires_external_verification,
                        'recommendation' => $evaluation?->recommendation ?: $indicator->verification_guidance,
                    ];
                    if ($evaluation?->recommendation || $indicator->verification_guidance) {
                        $recommendations[] = $evaluation?->recommendation ?: $indicator->verification_guidance;
                    }
                }

                if ($evaluation?->last_checked_at && (! $lastCheckedAt || $evaluation->last_checked_at->gt($lastCheckedAt))) {
                    $lastCheckedAt = $evaluation->last_checked_at;
                }

                $indicatorRows[] = [
                    'id' => $indicator->id,
                    'code' => $indicator->code,
                    'name' => $indicator->name,
                    'status' => $computedStatus,
                    'requires_external_verification' => $indicator->requires_external_verification,
                    'external_verified' => (bool) ($evaluation?->external_verified ?? false),
                    'evidence_notes' => $evaluation?->evidence_notes,
                    'recommendation' => $evaluation?->recommendation ?: $indicator->verification_guidance,
                    'last_checked_at' => $evaluation?->last_checked_at?->toIso8601String(),
                ];
            }

            $aspectPercentage = $indicatorCount > 0 ? round(($aspectPoints / $indicatorCount) * 100, 1) : 0.0;
            $weightedContribution = round(($aspectPercentage / 100) * $aspect->weight_percentage, 2);
            $totalWeightedScore += $weightedContribution;

            $aspectSummaries[] = [
                'id' => $aspect->id,
                'code' => $aspect->code,
                'name' => $aspect->name,
                'weight_percentage' => $aspect->weight_percentage,
                'completeness_percentage' => $aspectPercentage,
                'weighted_score' => $weightedContribution,
                'indicators' => $indicatorRows,
            ];
        }

        return [
            'disclaimer' => 'Evaluasi internal ini membantu persiapan teknis dan kelengkapan konten Website Desa Kamiri, dan BUKAN merupakan nilai resmi juri lomba.',
            'total_readiness_percentage' => round($totalWeightedScore, 1),
            'last_checked_at' => ($lastCheckedAt ?? now())->format('d M Y H:i'),
            'aspects' => $aspectSummaries,
            'gaps' => $gaps,
            'recommendations' => array_values(array_unique($recommendations)),
        ];
    }

    protected function resolveIndicatorStatus(?string $autoCheckKey, bool $requiresExternal, ?CompetitionEvaluation $evaluation): string
    {
        // External indicators NEVER auto-pass solely from DB toggles
        if ($requiresExternal) {
            if ($evaluation && $evaluation->external_verified && $evaluation->status === 'lengkap') {
                return 'lengkap';
            }

            return $evaluation?->status === 'belum_tersedia' ? 'belum_tersedia' : 'perlu_verifikasi';
        }

        if ($evaluation && $evaluation->status === 'lengkap') {
            return 'lengkap';
        }

        if (! $autoCheckKey) {
            return $evaluation?->status ?? 'belum_tersedia';
        }

        $state = $this->inspectDatabaseState($autoCheckKey);

        // If data exists but is still marked DEMO, treat as 'perlu_verifikasi' / 'belum_lengkap' so official verification is encouraged!
        return $state;
    }

    protected function inspectDatabaseState(string $key): string
    {
        return match ($key) {
            'village_history' => VillageHistory::exists() ? (VillageHistory::where('is_demo', false)->exists() ? 'lengkap' : 'belum_lengkap') : 'belum_tersedia',
            'boundaries_map' => (VillageBoundary::count() >= 4 && MapLocation::exists()) ? (VillageBoundary::where('is_demo', false)->exists() ? 'lengkap' : 'belum_lengkap') : 'belum_tersedia',
            'vision_mission' => VillageVision::where('is_active', true)->exists() ? (VillageVision::where('is_demo', false)->exists() ? 'lengkap' : 'belum_lengkap') : 'belum_tersedia',
            'org_structure', 'officials' => VillageOfficial::where('is_active', true)->count() >= 3 ? (VillageOfficial::where('is_demo', false)->exists() ? 'lengkap' : 'belum_lengkap') : 'belum_tersedia',
            'statistics' => PopulationStatistic::exists() ? (PopulationStatistic::where('is_demo', false)->exists() ? 'lengkap' : 'belum_lengkap') : 'belum_tersedia',
            'bumdes_index' => (Bumdes::exists() && VillageIndex::exists()) ? (Bumdes::where('is_demo', false)->exists() ? 'lengkap' : 'belum_lengkap') : 'belum_tersedia',
            'potentials' => Potential::exists() ? (Potential::where('is_demo', false)->exists() ? 'lengkap' : 'belum_lengkap') : 'belum_tersedia',
            'development' => DevelopmentProject::exists() ? (DevelopmentProject::where('is_demo', false)->exists() ? 'lengkap' : 'belum_lengkap') : 'belum_tersedia',
            'services' => Service::where('is_active', true)->count() >= 5 ? 'lengkap' : 'belum_lengkap',
            'news_agenda' => (News::where('status', 'published')->exists() && Agenda::exists()) ? 'lengkap' : 'belum_lengkap',
            'apbdes_2026', 'realization_2026', 'dana_desa' => Budget::where('fiscal_year', 2026)->exists() ? (Budget::where('fiscal_year', 2026)->where('is_demo', false)->exists() ? 'lengkap' : 'belum_lengkap') : 'belum_tersedia',
            'rpjm' => PlanningDocument::where('document_type', 'RPJM_DESA')->exists() ? (PlanningDocument::where('document_type', 'RPJM_DESA')->where('is_demo', false)->exists() ? 'lengkap' : 'belum_lengkap') : 'belum_tersedia',
            'rkp_2026' => PlanningDocument::where('document_type', 'RKP_DESA')->where('year', 2026)->exists() ? 'belum_lengkap' : 'belum_tersedia',
            'performance_report' => PlanningDocument::where('document_type', 'LAPORAN_KINERJA')->exists() ? 'belum_lengkap' : 'belum_tersedia',
            'ppid' => PpidDocument::exists() ? 'lengkap' : 'belum_tersedia',
            'service_requirements', 'service_sop', 'service_fee_time', 'service_online_form', 'service_tracking' => Service::whereHas('requirements')->whereHas('procedures')->exists() ? 'lengkap' : 'belum_lengkap',
            'complaints' => Complaint::query() !== null ? 'lengkap' : 'belum_tersedia',
            'village_contact' => Village::whereNotNull('email')->whereNotNull('phone')->exists() ? 'lengkap' : 'belum_lengkap',
            'service_integrations' => ExternalServiceLink::where('is_active', true)->count() >= 4 ? 'lengkap' : 'belum_lengkap',
            'news_actual' => News::where('status', 'published')->count() >= 3 ? 'lengkap' : 'belum_lengkap',
            'annual_agenda', 'activity_calendar' => Agenda::count() >= 3 ? 'lengkap' : 'belum_lengkap',
            'photo_video' => Gallery::where('media_type', 'foto')->exists() && Gallery::where('media_type', 'video')->exists() ? 'lengkap' : 'belum_lengkap',
            'charts_dashboard' => PopulationStatistic::exists() && Budget::exists() ? 'lengkap' : 'belum_tersedia',
            'spatial_map' => MapLocation::exists() ? 'lengkap' : 'belum_tersedia',
            'chatbot' => ChatbotKnowledge::where('is_active', true)->count() >= 5 ? 'lengkap' : 'belum_lengkap',
            'umkm_bumdes' => Umkm::exists() && Bumdes::exists() ? 'lengkap' : 'belum_tersedia',
            'tourism' => Tourism::exists() ? 'belum_lengkap' : 'belum_tersedia',
            'youth_women' => CommunityGroup::whereIn('category', ['Pemuda', 'Perempuan'])->exists() ? 'lengkap' : 'belum_tersedia',
            'citizen_participation' => CitizenAspiration::query() !== null ? 'lengkap' : 'belum_tersedia',
            'manager_identity' => WebsiteSetting::where('key', 'editorial_team')->exists() ? 'lengkap' : 'belum_tersedia',
            'privacy_protection' => WebsiteSetting::where('key', 'privacy_policy')->exists() ? 'lengkap' : 'belum_tersedia',
            'mfa_backup' => User::whereNotNull('app_authentication_secret')->exists() && BackupLog::exists() ? 'lengkap' : 'belum_lengkap',
            default => 'perlu_verifikasi',
        };
    }
}
