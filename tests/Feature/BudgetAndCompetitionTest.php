<?php

namespace Tests\Feature;

use App\Models\Budget;
use App\Models\BudgetCategory;
use App\Models\BudgetDetail;
use App\Models\BudgetFundingSource;
use App\Models\BudgetRealization;
use App\Models\CompetitionAspect;
use App\Services\BudgetCalculationService;
use App\Services\CompetitionReadinessService;
use Database\Seeders\CompetitionReadinessSeeder;
use Tests\TestCase;

class BudgetAndCompetitionTest extends TestCase
{
    public function test_budget_summary_calculates_totals_and_sector_realization(): void
    {
        $budget = Budget::create([
            'fiscal_year' => 2026,
            'title' => 'APBDes Desa Kamiri Tahun 2026 [DEMO]',
            'status' => 'approved',
            'is_demo' => true,
        ]);

        $source = BudgetFundingSource::create([
            'code' => 'DDS',
            'name' => 'Dana Desa',
        ]);

        $belanja = BudgetCategory::create([
            'budget_id' => $budget->id,
            'type' => 'belanja',
            'code' => '02',
            'name' => 'Belanja Pembangunan',
            'sector' => 'Pembangunan',
        ]);

        $detail = BudgetDetail::create([
            'budget_category_id' => $belanja->id,
            'budget_funding_source_id' => $source->id,
            'description' => 'Pekerjaan jalan dusun',
            'budget_amount' => 1000000,
        ]);

        BudgetRealization::create([
            'budget_detail_id' => $detail->id,
            'realization_date' => '2026-03-15',
            'amount' => 250000,
        ]);

        $pendapatan = BudgetCategory::create([
            'budget_id' => $budget->id,
            'type' => 'pendapatan',
            'code' => '01',
            'name' => 'Pendapatan Desa',
        ]);

        BudgetDetail::create([
            'budget_category_id' => $pendapatan->id,
            'budget_funding_source_id' => $source->id,
            'description' => 'Dana Desa',
            'budget_amount' => 1500000,
        ]);

        $summary = app(BudgetCalculationService::class)->getSummaryForYear(2026);

        $this->assertTrue($summary['hasData']);
        $this->assertSame(1500000.0, $summary['totals']['pendapatan']['budget']);
        $this->assertSame(1000000.0, $summary['totals']['belanja']['budget']);
        $this->assertSame(250000.0, $summary['totals']['belanja']['realization']);
        $this->assertSame(750000.0, $summary['totals']['belanja']['remaining']);
        $this->assertSame(25.0, $summary['totals']['belanja']['percentage']);

        $sector = collect($summary['sectors'])->firstWhere('sector', 'Pembangunan');
        $this->assertNotNull($sector);
        $this->assertSame(1000000.0, $sector['budget']);
        $this->assertSame(25.0, $sector['percentage']);

        $this->assertSame('Mar', $summary['monthlyTrend'][2]['label']);
        $this->assertSame(250000.0, $summary['monthlyTrend'][2]['amount']);
    }

    public function test_budget_summary_is_safe_when_no_budget_exists(): void
    {
        $summary = app(BudgetCalculationService::class)->getSummaryForYear(2030);

        $this->assertFalse($summary['hasData']);
        $this->assertNull($summary['budget']);
        $this->assertSame(0, $summary['totals']['belanja']['budget']);
        $this->assertSame([], $summary['sectors']);
    }

    public function test_competition_readiness_uses_eight_aspects_and_never_claims_official_score(): void
    {
        $this->seed(CompetitionReadinessSeeder::class);

        $aspects = CompetitionAspect::orderBy('sort_order')->get();
        $this->assertCount(8, $aspects);
        $this->assertSame(100, (int) $aspects->sum('weight_percentage'));

        $report = app(CompetitionReadinessService::class)->evaluateAll();

        $this->assertArrayHasKey('disclaimer', $report);
        $this->assertStringContainsString('BUKAN merupakan nilai resmi juri', $report['disclaimer']);
        $this->assertCount(8, $report['aspects']);
        $this->assertGreaterThanOrEqual(0, $report['total_readiness_percentage']);
        $this->assertLessThanOrEqual(100, $report['total_readiness_percentage']);

        // Indikator yang membutuhkan verifikasi eksternal tidak boleh otomatis "lengkap".
        $externalIndicators = collect($report['aspects'])
            ->flatMap(fn (array $aspect) => $aspect['indicators'])
            ->where('requires_external_verification', true);

        $this->assertNotEmpty($externalIndicators);

        foreach ($externalIndicators as $indicator) {
            $this->assertNotSame('lengkap', $indicator['status'], $indicator['name']);
        }
    }
}
