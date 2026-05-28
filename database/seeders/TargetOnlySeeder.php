<?php

namespace Database\Seeders;

use App\Models\Negara;
use App\Models\TargetBulanan;
use App\Models\TargetTahunan;
use App\Models\TargetTriwulan;
use Illuminate\Database\Seeder;

class TargetOnlySeeder extends Seeder
{
    /**
     * Seed target data only.
     */
    public function run(): void
    {
        for ($year = 2025; $year <= (int) now()->year; $year++) {
            $this->seedTargets($year);
        }
    }

    private function seedTargets(int $year): void
    {
        $months = ['jan', 'feb', 'mar', 'apr', 'mei', 'jun', 'jul', 'agu', 'sep', 'okt', 'nov', 'des'];
        $quarters = [
            'tw1' => ['jan', 'feb', 'mar'],
            'tw2' => ['apr', 'mei', 'jun'],
            'tw3' => ['jul', 'agu', 'sep'],
            'tw4' => ['okt', 'nov', 'des'],
        ];

        Negara::query()->orderBy('id')->each(function (Negara $country) use ($year, $months, $quarters) {
            $monthlyTargets = [];

            foreach ($months as $month) {
                $monthlyTargets[$month.'_wisman'] = $this->targetValue($country->id, $year, $month, 'wisman');
                $monthlyTargets[$month.'_non_wisman'] = $this->targetValue($country->id, $year, $month, 'non_wisman');
            }

            TargetBulanan::updateOrCreate(
                [
                    'negara_id' => $country->id,
                    'tahun' => $year,
                ],
                $monthlyTargets
            );

            $quarterlyTargets = [];

            foreach ($quarters as $quarter => $quarterMonths) {
                $quarterlyTargets[$quarter.'_wisman'] = collect($quarterMonths)->sum(fn ($month) => $monthlyTargets[$month.'_wisman']);
                $quarterlyTargets[$quarter.'_non_wisman'] = collect($quarterMonths)->sum(fn ($month) => $monthlyTargets[$month.'_non_wisman']);
            }

            TargetTriwulan::updateOrCreate(
                [
                    'negara_id' => $country->id,
                    'tahun' => $year,
                ],
                $quarterlyTargets
            );

            TargetTahunan::updateOrCreate(
                [
                    'negara_id' => $country->id,
                    'tahun' => $year,
                ],
                [
                    'total' => collect($monthlyTargets)->sum(),
                ]
            );
        });
    }

    private function targetValue(int $countryId, int $year, string $period, string $type): int
    {
        return (int) (hexdec(hash('crc32b', "target-only-{$countryId}-{$year}-{$period}-{$type}")) % 151);
    }
}
