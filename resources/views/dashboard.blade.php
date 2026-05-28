<x-app-layout>
    <x-slot name="header">
        <h1 class="text-2xl font-bold text-stone-950">
            Monitoring Passenger Exit Survey (PES)
        </h1>
        <p class="mt-1 text-sm text-stone-500">Pantau target, realisasi, dan rekap pengisian form monitoring.</p>
    </x-slot>

    <section class="space-y-8">
        <div class="rounded-lg border border-amber-200 bg-white p-4 shadow-sm">
            <form method="GET" action="{{ route('dashboard') }}" class="flex flex-col gap-3 sm:flex-row sm:items-end">
                <div class="w-full sm:max-w-xs">
                    <label for="periode" class="block text-sm font-semibold text-stone-700">Bulan & Tahun</label>
                    <select id="periode" name="periode" class="mt-2 block w-full rounded-lg border-amber-200 bg-amber-50/40 text-sm font-bold text-stone-800 shadow-sm focus:border-amber-700 focus:ring-amber-700">
                        @foreach ($periodOptions as $value => $label)
                            <option value="{{ $value }}" @selected($selectedPeriod === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <input type="hidden" name="tahun" value="{{ $recapYear }}">

                <button type="submit" class="inline-flex items-center justify-center rounded-lg bg-amber-900 px-5 py-2.5 text-sm font-bold text-white shadow-sm transition hover:bg-amber-950">
                    Terapkan
                </button>
            </form>
        </div>

        <div class="grid gap-4 lg:grid-cols-3">
            @foreach ($summaryCards as $card)
                <article class="rounded-lg border border-amber-200 bg-white p-5 shadow-sm">
                    <div class="flex items-center justify-between gap-3">
                        <h2 class="text-base font-black text-stone-950">{{ $card['label'] }}</h2>
                        <span class="rounded-full bg-amber-100 px-3 py-1 text-xs font-bold text-amber-900 ring-1 ring-amber-200">
                            {{ number_format($card['capaian'], 1) }}%
                        </span>
                    </div>

                    <div class="mt-5 grid grid-cols-3 gap-3">
                        <div>
                            <p class="text-xs font-bold uppercase tracking-wide text-stone-500">Target</p>
                            <p class="mt-2 text-2xl font-black text-stone-950">{{ number_format($card['target']) }}</p>
                        </div>
                        <div>
                            <p class="text-xs font-bold uppercase tracking-wide text-stone-500">Realisasi</p>
                            <p class="mt-2 text-2xl font-black text-amber-950">{{ number_format($card['realisasi']) }}</p>
                        </div>
                        <div>
                            <p class="text-xs font-bold uppercase tracking-wide text-stone-500">Capaian</p>
                            <p class="mt-2 text-2xl font-black text-emerald-700">{{ number_format($card['capaian'], 1) }}%</p>
                        </div>
                    </div>

                    <div class="mt-5 h-2 rounded-full bg-amber-100">
                        <div class="h-2 rounded-full bg-amber-800" style="width: {{ min($card['capaian'], 100) }}%"></div>
                    </div>
                </article>
            @endforeach
        </div>

        <div class="overflow-hidden rounded-lg border border-amber-200 bg-white shadow-sm">
            <div class="border-b border-amber-100 px-6 py-4">
                <h2 class="text-base font-bold text-stone-950">Rekap Pengisian Per Petugas</h2>
                <p class="mt-1 text-sm text-stone-500">Jumlah pengisian berdasarkan periode bulan yang dipilih.</p>
            </div>

            <div class="max-h-[300px] overflow-auto">
                <table class="w-full min-w-[720px] text-left text-sm">
                    <thead class="bg-stone-900 text-white">
                        <tr>
                            <th scope="col" class="w-16 px-6 py-4 text-xs font-bold uppercase">No</th>
                            <th scope="col" class="px-6 py-4 text-xs font-bold uppercase">Petugas</th>
                            <th scope="col" class="px-6 py-4 text-center text-xs font-bold uppercase">Wisman</th>
                            <th scope="col" class="px-6 py-4 text-center text-xs font-bold uppercase">Non Wisman</th>
                            <th scope="col" class="px-6 py-4 text-center text-xs font-bold uppercase">Total</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-amber-100">
                        @forelse ($officerRows as $row)
                            <tr class="transition hover:bg-amber-50/70">
                                <td class="px-6 py-4 text-sm font-semibold text-stone-500">{{ $loop->iteration }}</td>
                                <td class="px-6 py-4 font-bold text-stone-800">{{ $row['name'] }}</td>
                                <td class="px-6 py-4 text-center">
                                    <span class="inline-flex min-w-12 justify-center rounded-full bg-emerald-100 px-3 py-1 text-xs font-bold text-emerald-800 ring-1 ring-emerald-200">{{ number_format($row['wisman']) }}</span>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <span class="inline-flex min-w-12 justify-center rounded-full bg-amber-100 px-3 py-1 text-xs font-bold text-amber-900 ring-1 ring-amber-200">{{ number_format($row['non_wisman']) }}</span>
                                </td>
                                <td class="px-6 py-4 text-center font-black text-amber-900">{{ number_format($row['total']) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-10 text-center text-sm font-medium text-stone-500">Belum ada data petugas.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="overflow-hidden rounded-lg border border-amber-200 bg-white shadow-sm">
            <div class="flex flex-col gap-3 border-b border-amber-100 px-6 py-4 lg:flex-row lg:items-center lg:justify-between">
                <div>
                    <h2 class="text-base font-bold text-stone-950">Rekap Per Bulan</h2>
                    <p class="mt-1 text-sm text-stone-500">Per negara: baris pengisian dan baris target untuk setiap bulan.</p>
                </div>

                <form method="GET" action="{{ route('dashboard') }}" class="flex items-end gap-3">
                    <input type="hidden" name="periode" value="{{ $selectedPeriod }}">
                    <div>
                        <label for="tahun" class="block text-sm font-semibold text-stone-700">Tahun</label>
                        <select id="tahun" name="tahun" class="mt-2 block w-36 rounded-lg border-amber-200 bg-amber-50/40 text-sm font-bold text-stone-800 shadow-sm focus:border-amber-700 focus:ring-amber-700">
                            @foreach ($yearOptions as $year)
                                <option value="{{ $year }}" @selected($recapYear === $year)>{{ $year }}</option>
                            @endforeach
                        </select>
                    </div>

                    <button type="submit" class="inline-flex items-center justify-center rounded-lg border border-amber-200 bg-white px-4 py-2.5 text-sm font-bold text-amber-900 transition hover:bg-amber-100">
                        Filter
                    </button>
                </form>
            </div>

            <div class="max-h-[300px] overflow-auto">
                <table class="min-w-[2600px] w-full text-left text-sm">
                    <thead class="bg-stone-900 text-white">
                        <tr>
                            <th scope="col" rowspan="2" class="sticky left-0 top-0 z-30 min-w-44 bg-stone-900 px-5 py-4 text-xs font-bold uppercase">Negara</th>
                            <th scope="col" rowspan="2" class="sticky left-44 top-0 z-30 min-w-28 bg-stone-900 px-4 py-4 text-xs font-bold uppercase">Per Row</th>
                            @foreach ($months as $month)
                                <th scope="col" colspan="3" class="sticky top-0 z-20 border-l border-stone-700 bg-stone-900 px-3 py-3 text-center text-xs font-bold uppercase">{{ $month }}</th>
                            @endforeach
                        </tr>
                        <tr>
                            @foreach ($months as $month)
                                <th scope="col" class="sticky top-[45px] z-20 border-l border-stone-700 bg-stone-900 px-3 py-2 text-center text-[11px] font-bold uppercase text-amber-100">Wisman</th>
                                <th scope="col" class="sticky top-[45px] z-20 border-l border-stone-700 bg-stone-900 px-3 py-2 text-center text-[11px] font-bold uppercase text-amber-100">Non Wisman</th>
                                <th scope="col" class="sticky top-[45px] z-20 border-l border-stone-700 bg-stone-900 px-3 py-2 text-center text-[11px] font-bold uppercase text-amber-100">Total</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-amber-100">
                        @forelse ($monthlyRecapRows as $row)
                            <tr class="hover:bg-amber-50/70">
                                <td rowspan="2" class="sticky left-0 z-10 bg-white px-5 py-4 align-top font-bold text-stone-800">{{ $row['country'] }}</td>
                                <td class="sticky left-44 z-10 bg-white px-4 py-4 text-xs font-bold uppercase text-stone-500">Pengisian</td>
                                @foreach ($months as $key => $month)
                                    @php
                                        $pengisian = $row['months'][$key]['pengisian'];
                                    @endphp
                                    <td class="border-l border-amber-100 px-3 py-3 text-center">
                                        <p class="text-sm font-black text-emerald-700">{{ number_format($pengisian['wisman']) }}</p>
                                    </td>
                                    <td class="border-l border-amber-100 px-3 py-3 text-center">
                                        <p class="text-sm font-black text-amber-800">{{ number_format($pengisian['non_wisman']) }}</p>
                                    </td>
                                    <td class="border-l border-amber-100 px-3 py-3 text-center">
                                        <p class="text-sm font-black text-stone-900">{{ number_format($pengisian['total']) }}</p>
                                    </td>
                                @endforeach
                            </tr>
                            <tr class="hover:bg-amber-50/70">
                                <td class="sticky left-44 z-10 bg-white px-4 py-4 text-xs font-bold uppercase text-stone-500">Target</td>
                                @foreach ($months as $key => $month)
                                    @php
                                        $target = $row['months'][$key]['target'];
                                    @endphp
                                    <td class="border-l border-amber-100 px-3 py-3 text-center">
                                        <p class="text-sm font-black text-emerald-700">{{ number_format($target['wisman']) }}</p>
                                    </td>
                                    <td class="border-l border-amber-100 px-3 py-3 text-center">
                                        <p class="text-sm font-black text-amber-800">{{ number_format($target['non_wisman']) }}</p>
                                    </td>
                                    <td class="border-l border-amber-100 px-3 py-3 text-center">
                                        <p class="text-sm font-black text-stone-900">{{ number_format($target['percentage'], 1) }}%</p>
                                    </td>
                                @endforeach
                            </tr>
                        @empty
                            <tr>
                                <td colspan="38" class="px-6 py-10 text-center text-sm font-medium text-stone-500">Belum ada negara.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </section>
</x-app-layout>
