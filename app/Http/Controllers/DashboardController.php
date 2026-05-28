<?php

namespace App\Http\Controllers;

use App\Models\MonitoringForm;
use App\Models\Negara;
use App\Models\TargetBulanan;
use App\Models\User;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    private const MONTHS = [
        'jan' => 'Jan',
        'feb' => 'Feb',
        'mar' => 'Mar',
        'apr' => 'Apr',
        'mei' => 'Mei',
        'jun' => 'Jun',
        'jul' => 'Jul',
        'agu' => 'Agu',
        'sep' => 'Sep',
        'okt' => 'Okt',
        'nov' => 'Nov',
        'des' => 'Des',
    ];

    private const MONTH_NAMES = [
        1 => 'Januari',
        2 => 'Februari',
        3 => 'Maret',
        4 => 'April',
        5 => 'Mei',
        6 => 'Juni',
        7 => 'Juli',
        8 => 'Agustus',
        9 => 'September',
        10 => 'Oktober',
        11 => 'November',
        12 => 'Desember',
    ];

    public function __invoke(Request $request): View
    {
        $periodOptions = $this->periodOptions();
        $selectedPeriod = $request->query('periode', '2026-05');
        $selectedPeriod = array_key_exists($selectedPeriod, $periodOptions) ? $selectedPeriod : '2026-05';
        $selectedDate = Carbon::createFromFormat('Y-m', $selectedPeriod)->startOfMonth();
        $monthKey = array_keys(self::MONTHS)[$selectedDate->month - 1];
        $selectedYear = (int) $selectedDate->year;
        $recapYear = (int) $request->query('tahun', $selectedYear);
        $recapYear = in_array($recapYear, [2025, 2026], true) ? $recapYear : $selectedYear;

        return view('dashboard', [
            'periodOptions' => $periodOptions,
            'selectedPeriod' => $selectedPeriod,
            'yearOptions' => [2025, 2026],
            'recapYear' => $recapYear,
            'summaryCards' => $this->summaryCards($selectedYear, $selectedDate->month, $monthKey),
            'officerRows' => $this->officerRows($selectedYear, $selectedDate->month),
            'monthlyRecapRows' => $this->monthlyRecapRows($recapYear),
            'months' => self::MONTHS,
        ]);
    }

    private function periodOptions(): array
    {
        $options = [];
        $period = CarbonPeriod::create('2025-01-01', '1 month', '2026-05-01');

        foreach ($period as $date) {
            $options[$date->format('Y-m')] = self::MONTH_NAMES[$date->month].' '.$date->year;
        }

        return $options;
    }

    private function summaryCards(int $year, int $month, string $monthKey): array
    {
        $targets = TargetBulanan::query()
            ->where('tahun', $year)
            ->selectRaw("COALESCE(SUM({$monthKey}_wisman), 0) as wisman")
            ->selectRaw("COALESCE(SUM({$monthKey}_non_wisman), 0) as non_wisman")
            ->first();

        $realizations = MonitoringForm::query()
            ->whereYear('tgl_form', $year)
            ->whereMonth('tgl_form', $month)
            ->selectRaw("SUM(CASE WHEN jenis = 'wisman' THEN 1 ELSE 0 END) as wisman")
            ->selectRaw("SUM(CASE WHEN jenis = 'non' THEN 1 ELSE 0 END) as non_wisman")
            ->first();

        $wismanTarget = (int) ($targets?->wisman ?? 0);
        $nonTarget = (int) ($targets?->non_wisman ?? 0);
        $wismanRealization = (int) ($realizations?->wisman ?? 0);
        $nonRealization = (int) ($realizations?->non_wisman ?? 0);

        return [
            [
                'label' => 'Wisman',
                'target' => $wismanTarget,
                'realisasi' => $wismanRealization,
                'capaian' => $this->percentage($wismanRealization, $wismanTarget),
            ],
            [
                'label' => 'Non Wisman',
                'target' => $nonTarget,
                'realisasi' => $nonRealization,
                'capaian' => $this->percentage($nonRealization, $nonTarget),
            ],
            [
                'label' => 'Total',
                'target' => $wismanTarget + $nonTarget,
                'realisasi' => $wismanRealization + $nonRealization,
                'capaian' => $this->percentage($wismanRealization + $nonRealization, $wismanTarget + $nonTarget),
            ],
        ];
    }

    private function officerRows(int $year, int $month): array
    {
        $counts = MonitoringForm::query()
            ->whereYear('tgl_form', $year)
            ->whereMonth('tgl_form', $month)
            ->select('user_id')
            ->selectRaw("SUM(CASE WHEN jenis = 'wisman' THEN 1 ELSE 0 END) as wisman")
            ->selectRaw("SUM(CASE WHEN jenis = 'non' THEN 1 ELSE 0 END) as non_wisman")
            ->selectRaw('COUNT(*) as total')
            ->groupBy('user_id')
            ->get()
            ->keyBy('user_id');

        return User::query()
            ->where('role', 'petugas')
            ->orderBy('name')
            ->get()
            ->map(function (User $user) use ($counts) {
                $count = $counts->get($user->id);

                return [
                    'name' => $user->name,
                    'wisman' => (int) ($count?->wisman ?? 0),
                    'non_wisman' => (int) ($count?->non_wisman ?? 0),
                    'total' => (int) ($count?->total ?? 0),
                ];
            })
            ->sortByDesc('total')
            ->values()
            ->all();
    }

    private function monthlyRecapRows(int $year): array
    {
        $realizations = MonitoringForm::query()
            ->whereYear('tgl_form', $year)
            ->select('negara_id')
            ->selectRaw('MONTH(tgl_form) as month_number')
            ->selectRaw("SUM(CASE WHEN jenis = 'wisman' THEN 1 ELSE 0 END) as wisman")
            ->selectRaw("SUM(CASE WHEN jenis = 'non' THEN 1 ELSE 0 END) as non_wisman")
            ->selectRaw('COUNT(*) as total')
            ->groupBy('negara_id', DB::raw('MONTH(tgl_form)'))
            ->get()
            ->keyBy(fn ($row) => $row->negara_id.'-'.$row->month_number);

        $targets = TargetBulanan::query()
            ->where('tahun', $year)
            ->get()
            ->keyBy('negara_id');

        return Negara::query()
            ->orderBy('nama')
            ->get()
            ->map(function (Negara $country) use ($realizations, $targets) {
                $target = $targets->get($country->id);
                $months = [];

                foreach (array_keys(self::MONTHS) as $index => $monthKey) {
                    $monthNumber = $index + 1;
                    $realization = $realizations->get($country->id.'-'.$monthNumber);
                    $wismanTarget = (int) ($target?->{$monthKey.'_wisman'} ?? 0);
                    $nonTarget = (int) ($target?->{$monthKey.'_non_wisman'} ?? 0);
                    $realizationTotal = (int) ($realization?->total ?? 0);

                    $months[$monthKey] = [
                        'pengisian' => [
                            'wisman' => (int) ($realization?->wisman ?? 0),
                            'non_wisman' => (int) ($realization?->non_wisman ?? 0),
                            'total' => $realizationTotal,
                        ],
                        'target' => [
                            'wisman' => $wismanTarget,
                            'non_wisman' => $nonTarget,
                            'percentage' => $this->percentage($realizationTotal, $wismanTarget + $nonTarget),
                        ],
                    ];
                }

                return [
                    'country' => $country->nama,
                    'months' => $months,
                ];
            })
            ->all();
    }

    private function percentage(int $realization, int $target): float
    {
        if ($target <= 0) {
            return 0;
        }

        return round(($realization / $target) * 100, 1);
    }
}
