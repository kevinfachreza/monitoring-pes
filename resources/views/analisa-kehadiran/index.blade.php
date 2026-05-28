<x-app-layout>
    <x-slot name="header">
        <h1 class="text-2xl font-bold text-stone-950">Analisa Kehadiran</h1>
        <p class="mt-1 text-sm text-stone-500">Pantau kehadiran petugas berdasarkan pengisian form harian.</p>
    </x-slot>

    <section class="space-y-6">
        <div class="rounded-lg border border-amber-200 bg-white p-4 shadow-sm">
            <form method="GET" action="{{ route('analisa-kehadiran.index') }}" class="flex flex-col gap-3 sm:flex-row sm:items-end">
                <div>
                    <label for="bulan" class="block text-sm font-semibold text-stone-700">Bulan</label>
                    <select id="bulan" name="bulan" class="mt-2 block w-44 rounded-lg border-amber-200 bg-amber-50/40 text-sm font-bold text-stone-800 shadow-sm focus:border-amber-700 focus:ring-amber-700">
                        @foreach ($months as $value => $label)
                            <option value="{{ $value }}" @selected($month === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="tahun" class="block text-sm font-semibold text-stone-700">Tahun</label>
                    <select id="tahun" name="tahun" class="mt-2 block w-36 rounded-lg border-amber-200 bg-amber-50/40 text-sm font-bold text-stone-800 shadow-sm focus:border-amber-700 focus:ring-amber-700">
                        @foreach ($years as $availableYear)
                            <option value="{{ $availableYear }}" @selected($year === $availableYear)>{{ $availableYear }}</option>
                        @endforeach
                    </select>
                </div>

                <button type="submit" class="inline-flex items-center justify-center rounded-lg bg-amber-900 px-5 py-2.5 text-sm font-bold text-white shadow-sm transition hover:bg-amber-950">
                    Terapkan
                </button>
            </form>
        </div>

        <section class="overflow-hidden rounded-lg border border-amber-200 bg-white shadow-sm">
            <div class="border-b border-amber-100 px-6 py-4">
                <h2 class="text-base font-bold text-stone-950">Kehadiran {{ $months[$month] }} {{ $year }}</h2>
                <p class="mt-1 text-sm text-stone-500">Centang muncul jika petugas memiliki minimal satu form pada tanggal tersebut.</p>
            </div>

            <div class="max-h-[520px] overflow-auto">
                <table class="min-w-[1300px] w-full text-left text-sm">
                    <thead class="bg-stone-900 text-white">
                        <tr>
                            <th scope="col" class="sticky left-0 top-0 z-30 min-w-52 bg-stone-900 px-5 py-4 text-xs font-bold uppercase">Nama</th>
                            @for ($day = 1; $day <= $daysInMonth; $day++)
                                <th scope="col" class="sticky top-0 z-20 w-11 border-l border-stone-700 bg-stone-900 px-2 py-4 text-center text-xs font-bold uppercase">{{ $day }}</th>
                            @endfor
                            <th scope="col" class="sticky right-0 top-0 z-30 w-28 bg-stone-900 px-4 py-4 text-center text-xs font-bold uppercase">Total</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-amber-100">
                        @forelse ($rows as $row)
                            <tr class="transition hover:bg-amber-50/70">
                                <td class="sticky left-0 z-10 bg-white px-5 py-3 font-bold text-stone-800">{{ $row['name'] }}</td>
                                @for ($day = 1; $day <= $daysInMonth; $day++)
                                    <td class="border-l border-amber-100 px-2 py-3 text-center">
                                        @if ($row['days'][$day])
                                            <span class="inline-flex h-6 w-6 items-center justify-center rounded-full bg-emerald-100 text-emerald-700 ring-1 ring-emerald-200">
                                                <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                                    <path fill-rule="evenodd" d="M16.7 5.3a1 1 0 0 1 0 1.4l-7.25 7.25a1 1 0 0 1-1.4 0L3.3 9.2a1 1 0 1 1 1.4-1.4l4.05 4.04L15.3 5.3a1 1 0 0 1 1.4 0z" clip-rule="evenodd" />
                                                </svg>
                                            </span>
                                        @else
                                            <span class="inline-flex h-6 w-6 items-center justify-center rounded-full bg-stone-100 text-stone-300 ring-1 ring-stone-200">-</span>
                                        @endif
                                    </td>
                                @endfor
                                <td class="sticky right-0 z-10 bg-white px-4 py-3 text-center">
                                    <span class="inline-flex min-w-12 justify-center rounded-full bg-amber-100 px-3 py-1 text-xs font-bold text-amber-900 ring-1 ring-amber-200">
                                        {{ $row['summary'] }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ $daysInMonth + 2 }}" class="px-6 py-10 text-center text-sm font-medium text-stone-500">
                                    Belum ada petugas.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </section>
</x-app-layout>
