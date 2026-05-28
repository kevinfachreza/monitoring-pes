<?php

namespace App\Http\Controllers;

use App\Models\MonitoringForm;
use App\Models\Negara;
use App\Models\TargetBulanan;
use App\Models\TargetTriwulan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AnalisaController extends Controller
{
    private const QUARTERS = [
        1 => ['label' => 'TW 1', 'months' => [1, 2, 3], 'target_key' => 'tw1'],
        2 => ['label' => 'TW 2', 'months' => [4, 5, 6], 'target_key' => 'tw2'],
        3 => ['label' => 'TW 3', 'months' => [7, 8, 9], 'target_key' => 'tw3'],
        4 => ['label' => 'TW 4', 'months' => [10, 11, 12], 'target_key' => 'tw4'],
    ];

    private const MONTHS = [
        1 => ['label' => 'Januari', 'target_key' => 'jan'],
        2 => ['label' => 'Februari', 'target_key' => 'feb'],
        3 => ['label' => 'Maret', 'target_key' => 'mar'],
        4 => ['label' => 'April', 'target_key' => 'apr'],
        5 => ['label' => 'Mei', 'target_key' => 'mei'],
        6 => ['label' => 'Juni', 'target_key' => 'jun'],
        7 => ['label' => 'Juli', 'target_key' => 'jul'],
        8 => ['label' => 'Agustus', 'target_key' => 'agu'],
        9 => ['label' => 'September', 'target_key' => 'sep'],
        10 => ['label' => 'Oktober', 'target_key' => 'okt'],
        11 => ['label' => 'November', 'target_key' => 'nov'],
        12 => ['label' => 'Desember', 'target_key' => 'des'],
    ];

    public function __invoke(Request $request): View
    {
        $month = (int) $request->query('bulan', 5);
        $month = array_key_exists($month, self::MONTHS) ? $month : 5;
        $year = (int) $request->query('tahun', 2026);
        $year = in_array($year, [2025, 2026], true) ? $year : 2026;
        $quarter = (int) ceil($month / 3);

        $monthlyRows = $this->monthlyRows($month, $year);
        $quarterlyRows = $this->quarterlyRows($quarter, $year);

        return view('analisa.index', [
            'month' => $month,
            'quarter' => $quarter,
            'year' => $year,
            'months' => self::MONTHS,
            'quarters' => self::QUARTERS,
            'years' => [2025, 2026],
            'exceededRows' => $monthlyRows
                ->filter(fn ($row) => $row['target'] > 0 && $row['capaian'] > 100)
                ->sortByDesc('capaian')
                ->values()
                ->take(10),
            'missedRows' => $monthlyRows
                ->filter(fn ($row) => $row['target'] > 0 && $row['capaian'] < 100)
                ->sortBy('capaian')
                ->values()
                ->take(10),
            'quarterlyRows' => $quarterlyRows
                ->sortByDesc('capaian')
                ->values()
                ->take(10),
        ]);
    }

    private function monthlyRows(int $month, int $year)
    {
        $monthKey = self::MONTHS[$month]['target_key'];

        $realizations = MonitoringForm::query()
            ->whereYear('tgl_form', $year)
            ->whereMonth('tgl_form', $month)
            ->select('negara_id')
            ->selectRaw('COUNT(*) as total')
            ->groupBy('negara_id')
            ->get()
            ->keyBy('negara_id');

        $targets = TargetBulanan::query()
            ->where('tahun', $year)
            ->get()
            ->keyBy('negara_id');

        return Negara::query()
            ->orderBy('nama')
            ->get()
            ->map(function (Negara $country) use ($realizations, $targets, $monthKey) {
                $target = $targets->get($country->id);
                $realization = $realizations->get($country->id);
                $targetTotal = (int) (($target?->{$monthKey.'_wisman'} ?? 0) + ($target?->{$monthKey.'_non_wisman'} ?? 0));
                $total = (int) ($realization?->total ?? 0);

                return [
                    'negara' => $country->nama,
                    'total' => $total,
                    'target' => $targetTotal,
                    'capaian' => $targetTotal > 0 ? round(($total / $targetTotal) * 100, 1) : 0,
                ];
            });
    }

    private function quarterlyRows(int $quarter, int $year)
    {
        $quarterConfig = self::QUARTERS[$quarter];
        $targetKey = $quarterConfig['target_key'];

        $realizations = MonitoringForm::query()
            ->whereYear('tgl_form', $year)
            ->whereIn(DB::raw('MONTH(tgl_form)'), $quarterConfig['months'])
            ->select('negara_id')
            ->selectRaw('COUNT(*) as total')
            ->groupBy('negara_id')
            ->get()
            ->keyBy('negara_id');

        $targets = TargetTriwulan::query()
            ->where('tahun', $year)
            ->get()
            ->keyBy('negara_id');

        return Negara::query()
            ->orderBy('nama')
            ->get()
            ->map(function (Negara $country) use ($realizations, $targets, $targetKey) {
                $target = $targets->get($country->id);
                $realization = $realizations->get($country->id);
                $targetTotal = (int) (($target?->{$targetKey.'_wisman'} ?? 0) + ($target?->{$targetKey.'_non_wisman'} ?? 0));
                $total = (int) ($realization?->total ?? 0);

                return [
                    'negara' => $country->nama,
                    'total' => $total,
                    'target' => $targetTotal,
                    'capaian' => $targetTotal > 0 ? round(($total / $targetTotal) * 100, 1) : 0,
                ];
            });
    }
}
