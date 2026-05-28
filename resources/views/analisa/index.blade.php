<x-app-layout>
    <x-slot name="header">
        <h1 class="text-2xl font-bold text-stone-950">Analisa</h1>
        <p class="mt-1 text-sm text-stone-500">Ranking capaian negara berdasarkan target bulanan dan triwulan.</p>
    </x-slot>

    <section class="space-y-6">
        <div class="rounded-lg border border-amber-200 bg-white p-4 shadow-sm">
            <form method="GET" action="{{ route('analisa.index') }}" class="flex flex-col gap-3 sm:flex-row sm:items-end">
                <div>
                    <label for="bulan" class="block text-sm font-semibold text-stone-700">Bulan</label>
                    <select id="bulan" name="bulan" class="mt-2 block w-44 rounded-lg border-amber-200 bg-amber-50/40 text-sm font-bold text-stone-800 shadow-sm focus:border-amber-700 focus:ring-amber-700">
                        @foreach ($months as $value => $item)
                            <option value="{{ $value }}" @selected($month === $value)>{{ $item['label'] }}</option>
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

        <div class="grid gap-6 xl:grid-cols-3">
            <x-analisa-ranking-card
                title="Ranking Negara Melebihi Target Per Bulan"
                description="{{ $months[$month]['label'] }} {{ $year }}: capaian di atas 100%."
                :rows="$exceededRows"
                tone="emerald"
            />

            <x-analisa-ranking-card
                title="Ranking Negara Tidak Mencapai Target Per Bulan"
                description="{{ $months[$month]['label'] }} {{ $year }}: capaian di bawah 100%."
                :rows="$missedRows"
                tone="rose"
            />

            <x-analisa-ranking-card
                title="Ranking Negara Per Triwulan"
                description="{{ $quarters[$quarter]['label'] }} {{ $year }} berdasarkan bulan pilihan."
                :rows="$quarterlyRows"
                tone="amber"
            />
        </div>
    </section>
</x-app-layout>
