<?php

namespace App\Http\Controllers;

use App\Models\MonitoringForm;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AnalisaKehadiranController extends Controller
{
    private const MONTHS = [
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
        $month = (int) $request->query('bulan', 5);
        $month = array_key_exists($month, self::MONTHS) ? $month : 5;
        $year = (int) $request->query('tahun', 2026);
        $year = in_array($year, [2025, 2026], true) ? $year : 2026;
        $daysInMonth = Carbon::create($year, $month, 1)->daysInMonth;

        $attendance = MonitoringForm::query()
            ->whereYear('tgl_form', $year)
            ->whereMonth('tgl_form', $month)
            ->select('user_id')
            ->selectRaw('DAY(tgl_form) as day_number')
            ->selectRaw('COUNT(*) as total')
            ->groupBy('user_id', DB::raw('DAY(tgl_form)'))
            ->get()
            ->keyBy(fn ($row) => $row->user_id.'-'.$row->day_number);

        $rows = User::query()
            ->where('role', 'petugas')
            ->orderBy('name')
            ->get()
            ->map(function (User $user) use ($attendance, $daysInMonth) {
                $days = [];
                $summary = 0;

                for ($day = 1; $day <= $daysInMonth; $day++) {
                    $filled = (int) ($attendance->get($user->id.'-'.$day)?->total ?? 0) > 0;
                    $days[$day] = $filled;
                    $summary += $filled ? 1 : 0;
                }

                return [
                    'name' => $user->name,
                    'days' => $days,
                    'summary' => $summary,
                ];
            })
            ->sortByDesc('summary')
            ->values();

        return view('analisa-kehadiran.index', [
            'month' => $month,
            'year' => $year,
            'months' => self::MONTHS,
            'years' => [2025, 2026],
            'daysInMonth' => $daysInMonth,
            'rows' => $rows,
        ]);
    }
}
