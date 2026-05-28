<?php

namespace Database\Seeders;

use App\Models\Kawasan;
use App\Models\Negara;
use App\Models\TargetBulanan;
use App\Models\TargetTahunan;
use App\Models\TargetTriwulan;
use App\Models\User;
use Carbon\CarbonPeriod;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->seedUsers();
        $this->seedRegionsAndCountries();
        $this->seedTargetsFromYear(2025);
        $this->seedMonitoringForms();
    }

    private function seedUsers(): void
    {
        $names = [
            'Andi Saputra',
            'Budi Santoso',
            'Citra Dewi',
            'Dina Lestari',
            'Eko Prasetyo',
            'Fitri Handayani',
            'Gilang Ramadhan',
            'Hana Maharani',
            'Indra Wijaya',
            'Joko Susanto',
            'Kartika Sari',
            'Lukman Hakim',
            'Maya Anggraini',
            'Nanda Permana',
            'Oki Setiawan',
            'Putri Amelia',
            'Qori Maulana',
            'Rani Puspita',
            'Satria Nugroho',
            'Tia Wulandari',
            'Umar Fauzi',
            'Vina Aprillia',
            'Wahyu Hidayat',
            'Yuni Kartini',
            'Zaki Firmansyah',
            'Agus Hermawan',
            'Bella Oktaviani',
            'Dedi Kurniawan',
            'Elsa Nuraini',
            'Fajar Maulana',
            'Gita Prameswari',
            'Hendra Gunawan',
            'Intan Safitri',
            'Jihan Aulia',
            'Kurniawan Adi',
            'Laila Fitriani',
            'Miftah Farhan',
            'Novi Rahmawati',
            'Rizky Ananda',
            'Sinta Maharani',
            'Teguh Prabowo',
            'Utami Dewi',
            'Vicky Ardiansyah',
            'Winda Pertiwi',
            'Yudha Saputra',
            'Ayu Lestari',
            'Bayu Pamungkas',
            'Dwi Astuti',
            'Farida Nabila',
            'Reza Mahendra',
        ];

        for ($index = 1; $index <= 50; $index++) {
            User::updateOrCreate(
                ['email' => sprintf('petugas%02d@example.com', $index)],
                [
                    'name' => $names[$index - 1],
                    'role' => 'petugas',
                    'email_verified_at' => now(),
                    'password' => Hash::make('password'),
                ]
            );
        }
    }

    private function seedRegionsAndCountries(): void
    {
        $regions = [
            'Asia Timur' => ['Jepang', 'Korea Selatan', 'Cina', 'Taiwan', 'Hong Kong', 'Mongolia'],
            'Asia Tenggara' => ['Singapura', 'Malaysia', 'Thailand', 'Vietnam', 'Filipina', 'Brunei Darussalam'],
            'Asia Selatan' => ['India', 'Pakistan', 'Bangladesh', 'Sri Lanka', 'Nepal'],
            'Asia Barat' => ['Arab Saudi', 'Uni Emirat Arab', 'Qatar', 'Turki', 'Yordania'],
            'Eropa Barat' => ['Prancis', 'Jerman', 'Belanda', 'Belgia', 'Swiss'],
            'Eropa Timur' => ['Polandia', 'Rusia', 'Ukraina', 'Rumania', 'Bulgaria'],
            'Eropa Utara' => ['Swedia', 'Norwegia', 'Denmark', 'Finlandia', 'Islandia'],
            'Eropa Selatan' => ['Italia', 'Spanyol', 'Portugal', 'Yunani', 'Kroasia'],
            'Amerika Utara' => ['Amerika Serikat', 'Kanada', 'Meksiko'],
            'Amerika Selatan' => ['Brasil', 'Argentina', 'Chile', 'Peru', 'Kolombia'],
            'Oseania' => ['Australia', 'Selandia Baru', 'Fiji'],
            'Afrika Utara' => ['Mesir', 'Maroko', 'Tunisia'],
            'Afrika Selatan' => ['Afrika Selatan', 'Namibia', 'Botswana'],
        ];

        foreach ($regions as $regionName => $countries) {
            $region = Kawasan::firstOrCreate(['nama' => $regionName]);

            foreach ($countries as $countryName) {
                Negara::updateOrCreate(
                    ['nama' => $countryName],
                    ['kawasan_id' => $region->id]
                );
            }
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

    private function seedTargetsFromYear(int $startYear): void
    {
        for ($year = $startYear; $year <= (int) now()->year; $year++) {
            $this->seedTargets($year);
        }
    }

    private function targetValue(int $countryId, int $year, string $period, string $type): int
    {
        return (int) (hexdec(hash('crc32b', "{$countryId}-{$year}-{$period}-{$type}")) % 501);
    }

    private function seedMonitoringForms(): void
    {
        $userIds = User::query()
            ->where('role', 'petugas')
            ->orderBy('id')
            ->pluck('id')
            ->values();

        $countryIds = Negara::query()
            ->orderBy('id')
            ->pluck('id')
            ->values();

        if ($userIds->isEmpty() || $countryIds->isEmpty()) {
            return;
        }

        DB::table('forms')
            ->where('file_upload_path', 'like', 'dummy/forms/%')
            ->delete();

        $dummyFilePath = 'dummy/forms/form-monitoring-dummy.txt';

        Storage::disk('public')->put($dummyFilePath, 'Dummy file untuk data seeder Form Monitoring.');

        $batch = [];
        $period = CarbonPeriod::create('2025-01-01', '2026-05-28');

        foreach ($period as $date) {
            $dateString = $date->toDateString();
            $dailyCount = $this->dummyDailyFormCount($dateString);

            for ($index = 1; $index <= $dailyCount; $index++) {
                $createdAt = $date->copy()
                    ->setTime($index % 24, ($index * 7) % 60, ($index * 13) % 60)
                    ->toDateTimeString();

                $batch[] = [
                    'user_id' => $userIds[($index + $date->dayOfYear) % $userIds->count()],
                    'tgl_form' => $dateString,
                    'negara_id' => $countryIds[($index + $date->month + $date->day) % $countryIds->count()],
                    'jenis' => $index % 2 === 0 ? 'wisman' : 'non',
                    'file_upload_path' => $dummyFilePath,
                    'created_at' => $createdAt,
                    'updated_at' => $createdAt,
                ];

                if (count($batch) >= 1000) {
                    DB::table('forms')->insert($batch);
                    $batch = [];
                }
            }
        }

        if ($batch !== []) {
            DB::table('forms')->insert($batch);
        }
    }

    private function dummyDailyFormCount(string $date): int
    {
        return (int) (hexdec(hash('crc32b', "forms-{$date}")) % 501);
    }
}
