<?php

namespace App\Http\Controllers\Pengaturan;

use App\Http\Controllers\Controller;
use App\Models\Negara;
use App\Models\TargetBulanan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TargetBulananController extends Controller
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

    private const TYPES = [
        'wisman' => 'W',
        'non_wisman' => 'N',
    ];

    public function index(Request $request): View
    {
        $year = (int) $request->query('tahun', now()->year);
        $year = $year >= 2000 && $year <= 2100 ? $year : now()->year;

        $targets = TargetBulanan::query()
            ->where('tahun', $year)
            ->get()
            ->keyBy('negara_id');

        $rows = Negara::query()
            ->with('kawasan')
            ->orderBy('nama')
            ->get()
            ->map(function (Negara $negara) use ($targets, $year) {
                $target = $targets->get($negara->id);

                return [
                    'negara_id' => $negara->id,
                    'negara' => $negara->nama,
                    'kawasan' => $negara->kawasan?->nama,
                    'tahun' => $year,
                    'targets' => collect(array_keys(self::MONTHS))
                        ->mapWithKeys(fn ($month) => [
                            $month => [
                                'wisman' => (int) ($target?->{$month.'_wisman'} ?? 0),
                                'non_wisman' => (int) ($target?->{$month.'_non_wisman'} ?? 0),
                            ],
                        ])
                        ->all(),
                ];
            })
            ->values();

        return view('pengaturan.target.index', [
            'months' => self::MONTHS,
            'types' => self::TYPES,
            'rows' => $rows,
            'year' => $year,
            'years' => range(now()->year - 2, now()->year + 3),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'tahun' => ['required', 'integer', 'min:2000', 'max:2100'],
            'targets' => ['nullable', 'array'],
            'targets.*' => ['array'],
            'targets.*.*' => ['array'],
            'targets.*.*.*' => ['nullable', 'integer', 'min:0', 'max:999999'],
        ]);

        $countryIds = Negara::query()->pluck('id')->map(fn ($id) => (string) $id)->all();
        $monthKeys = array_keys(self::MONTHS);
        $typeKeys = array_keys(self::TYPES);

        $payload = collect($validated['targets'] ?? [])
            ->only($countryIds)
            ->map(fn ($values) => collect($values)
                ->only($monthKeys)
                ->map(fn ($monthValues) => collect($monthValues)->only($typeKeys)->all())
                ->all());

        foreach ($payload as $countryId => $values) {
            $targetValues = [];

            foreach (array_keys(self::MONTHS) as $month) {
                foreach (array_keys(self::TYPES) as $type) {
                    $targetValues[$month.'_'.$type] = (int) ($values[$month][$type] ?? 0);
                }
            }

            TargetBulanan::updateOrCreate(
                [
                    'negara_id' => $countryId,
                    'tahun' => $validated['tahun'],
                ],
                $targetValues
            );
        }

        return redirect()
            ->route('pengaturan.target', ['tahun' => $validated['tahun']])
            ->with('status', 'Target bulanan berhasil disimpan.');
    }
}
