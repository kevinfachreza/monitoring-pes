<?php

namespace App\Http\Controllers\Pengaturan;

use App\Http\Controllers\Controller;
use App\Models\Negara;
use App\Models\TargetTahunan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TargetTahunanController extends Controller
{
    public function index(Request $request): View
    {
        $year = (int) $request->query('tahun', now()->year);
        $year = $year >= 2000 && $year <= 2100 ? $year : now()->year;

        $targets = TargetTahunan::query()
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
                    'total' => (int) ($target?->total ?? 0),
                ];
            })
            ->values();

        return view('pengaturan.target-tahunan.index', [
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
            'targets.*' => ['nullable', 'integer', 'min:0', 'max:999999'],
        ]);

        $countryIds = Negara::query()->pluck('id')->map(fn ($id) => (string) $id)->all();
        $payload = collect($validated['targets'] ?? [])->only($countryIds);

        foreach ($payload as $countryId => $total) {
            TargetTahunan::updateOrCreate(
                [
                    'negara_id' => $countryId,
                    'tahun' => $validated['tahun'],
                ],
                [
                    'total' => (int) ($total ?? 0),
                ]
            );
        }

        return redirect()
            ->route('pengaturan.target-tahunan', ['tahun' => $validated['tahun']])
            ->with('status', 'Target tahunan berhasil disimpan.');
    }
}
