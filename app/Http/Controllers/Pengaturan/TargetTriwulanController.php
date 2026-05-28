<?php

namespace App\Http\Controllers\Pengaturan;

use App\Http\Controllers\Controller;
use App\Models\Negara;
use App\Models\TargetTriwulan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TargetTriwulanController extends Controller
{
    private const QUARTERS = [
        'tw1' => 'Triwulan I',
        'tw2' => 'Triwulan II',
        'tw3' => 'Triwulan III',
        'tw4' => 'Triwulan IV',
    ];

    private const TYPES = [
        'wisman' => 'Wisman',
        'non_wisman' => 'Non',
    ];

    public function index(Request $request): View
    {
        $year = (int) $request->query('tahun', now()->year);
        $year = $year >= 2000 && $year <= 2100 ? $year : now()->year;

        $targets = TargetTriwulan::query()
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
                    'targets' => collect(array_keys(self::QUARTERS))
                        ->mapWithKeys(fn ($quarter) => [
                            $quarter => [
                                'wisman' => (int) ($target?->{$quarter.'_wisman'} ?? 0),
                                'non_wisman' => (int) ($target?->{$quarter.'_non_wisman'} ?? 0),
                            ],
                        ])
                        ->all(),
                ];
            })
            ->values();

        return view('pengaturan.target-triwulan.index', [
            'quarters' => self::QUARTERS,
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
        $quarterKeys = array_keys(self::QUARTERS);
        $typeKeys = array_keys(self::TYPES);

        $payload = collect($validated['targets'] ?? [])
            ->only($countryIds)
            ->map(fn ($values) => collect($values)
                ->only($quarterKeys)
                ->map(fn ($quarterValues) => collect($quarterValues)->only($typeKeys)->all())
                ->all());

        foreach ($payload as $countryId => $values) {
            $targetValues = [];

            foreach (array_keys(self::QUARTERS) as $quarter) {
                foreach (array_keys(self::TYPES) as $type) {
                    $targetValues[$quarter.'_'.$type] = (int) ($values[$quarter][$type] ?? 0);
                }
            }

            TargetTriwulan::updateOrCreate(
                [
                    'negara_id' => $countryId,
                    'tahun' => $validated['tahun'],
                ],
                $targetValues
            );
        }

        return redirect()
            ->route('pengaturan.target-triwulan', ['tahun' => $validated['tahun']])
            ->with('status', 'Target triwulan berhasil disimpan.');
    }
}
