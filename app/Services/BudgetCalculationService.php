<?php

namespace App\Services;

use App\Models\Budget;
use App\Models\BudgetCategory;
use App\Models\BudgetDetail;
use App\Models\BudgetRealization;

class BudgetCalculationService
{
    public const SECTORS = [
        'Pemerintahan',
        'Pembangunan',
        'Pembinaan',
        'Pemberdayaan',
        'Penanggulangan Bencana',
    ];

    public function getSummaryForYear(int $year): array
    {
        $budget = Budget::with(['categories.details.realizations', 'categories.details.fundingSource', 'documents'])
            ->where('fiscal_year', $year)
            ->first();

        if (! $budget) {
            return [
                'budget' => null,
                'hasData' => false,
                'totals' => [
                    'pendapatan' => ['budget' => 0, 'realization' => 0, 'percentage' => 0],
                    'belanja' => ['budget' => 0, 'realization' => 0, 'remaining' => 0, 'percentage' => 0],
                    'pembiayaan' => ['budget' => 0, 'realization' => 0, 'percentage' => 0],
                ],
                'sectors' => [],
                'fundingSources' => [],
                'monthlyTrend' => [],
                'documents' => [],
            ];
        }

        $typeTotals = [
            'pendapatan' => ['budget' => 0.0, 'realization' => 0.0, 'percentage' => 0.0],
            'belanja' => ['budget' => 0.0, 'realization' => 0.0, 'remaining' => 0.0, 'percentage' => 0.0],
            'pembiayaan' => ['budget' => 0.0, 'realization' => 0.0, 'percentage' => 0.0],
        ];

        $sectorMap = [];
        foreach (self::SECTORS as $sector) {
            $sectorMap[$sector] = ['sector' => $sector, 'budget' => 0.0, 'realization' => 0.0, 'percentage' => 0.0];
        }

        $fundingMap = [];
        $monthlyMap = array_fill(1, 12, ['month' => 0, 'label' => '', 'amount' => 0.0]);
        $monthNames = [1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr', 5 => 'Mei', 6 => 'Jun', 7 => 'Jul', 8 => 'Agu', 9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des'];
        foreach ($monthNames as $m => $label) {
            $monthlyMap[$m] = ['month' => $m, 'label' => $label, 'amount' => 0.0];
        }

        foreach ($budget->categories as $category) {
            foreach ($category->details as $detail) {
                $detailBudget = (float) $detail->budget_amount;
                $detailRealization = (float) $detail->realizations->sum('amount');

                if (isset($typeTotals[$category->type])) {
                    $typeTotals[$category->type]['budget'] += $detailBudget;
                    $typeTotals[$category->type]['realization'] += $detailRealization;
                }

                if ($category->type === 'belanja' && $category->sector && isset($sectorMap[$category->sector])) {
                    $sectorMap[$category->sector]['budget'] += $detailBudget;
                    $sectorMap[$category->sector]['realization'] += $detailRealization;
                }

                $sourceName = $detail->fundingSource?->name ?? 'Sumber Lainnya';
                if (! isset($fundingMap[$sourceName])) {
                    $fundingMap[$sourceName] = ['name' => $sourceName, 'budget' => 0.0, 'realization' => 0.0];
                }
                $fundingMap[$sourceName]['budget'] += $detailBudget;
                $fundingMap[$sourceName]['realization'] += $detailRealization;

                foreach ($detail->realizations as $realization) {
                    if ($category->type === 'belanja' && $realization->realization_date) {
                        $month = (int) $realization->realization_date->format('n');
                        if (isset($monthlyMap[$month])) {
                            $monthlyMap[$month]['amount'] += (float) $realization->amount;
                        }
                    }
                }
            }
        }

        foreach ($typeTotals as $type => $vals) {
            $typeTotals[$type]['percentage'] = $vals['budget'] > 0
                ? round(($vals['realization'] / $vals['budget']) * 100, 2)
                : 0.0;
        }
        $typeTotals['belanja']['remaining'] = max(0, $typeTotals['belanja']['budget'] - $typeTotals['belanja']['realization']);

        foreach ($sectorMap as $key => $row) {
            $sectorMap[$key]['percentage'] = $row['budget'] > 0
                ? round(($row['realization'] / $row['budget']) * 100, 2)
                : 0.0;
        }

        return [
            'budget' => $budget,
            'hasData' => true,
            'totals' => $typeTotals,
            'sectors' => array_values($sectorMap),
            'fundingSources' => array_values($fundingMap),
            'monthlyTrend' => array_values($monthlyMap),
            'documents' => $budget->documents,
        ];
    }

    public function getYearlyComparison(): array
    {
        return Budget::orderBy('fiscal_year')
            ->get()
            ->map(function (Budget $budget) {
                $detailIds = BudgetDetail::whereIn(
                    'budget_category_id',
                    BudgetCategory::where('budget_id', $budget->id)->where('type', 'belanja')->pluck('id')
                )->pluck('id');

                $totalBudget = (float) BudgetDetail::whereIn('id', $detailIds)->sum('budget_amount');
                $totalRealization = (float) BudgetRealization::whereIn('budget_detail_id', $detailIds)->sum('amount');

                return [
                    'year' => (string) $budget->fiscal_year,
                    'anggaran' => $totalBudget,
                    'realisasi' => $totalRealization,
                    'persentase' => $totalBudget > 0 ? round(($totalRealization / $totalBudget) * 100, 2) : 0,
                ];
            })
            ->values()
            ->all();
    }
}
