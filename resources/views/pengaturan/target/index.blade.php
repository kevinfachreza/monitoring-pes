@php
    $monthList = collect($months)
        ->map(fn ($label, $key) => ['key' => $key, 'label' => $label])
        ->values();
    $typeList = collect($types)
        ->map(fn ($label, $key) => ['key' => $key, 'label' => $label])
        ->values();
@endphp

<x-app-layout>
    <x-slot name="header">
        <h1 class="text-2xl font-bold text-stone-950">Target Bulanan</h1>
        <p class="mt-1 text-sm text-stone-500">Kelola target bulanan semua negara berdasarkan tahun.</p>
    </x-slot>

    <section
        x-data="{
            rows: @js($rows),
            originalRows: JSON.parse(JSON.stringify(@js($rows))),
            months: @js($monthList),
            types: @js($typeList),
            editing: {},
            allEditing: false,
            normalize(value) {
                return String(value || '').trim().toLowerCase();
            },
            numberValue(value) {
                const cleaned = String(value || '').replace(/[^\d]/g, '');
                return cleaned === '' ? 0 : Number(cleaned);
            },
            formatNumber(value) {
                return Number(value || 0).toLocaleString('id-ID');
            },
            startAllEdit() {
                this.allEditing = true;
                this.rows.forEach((row, index) => {
                    this.editing[index] = true;
                });
            },
            cancelAllEdit() {
                this.rows = JSON.parse(JSON.stringify(this.originalRows));
                this.editing = {};
                this.allEditing = false;
            },
            setValue(rowIndex, monthIndex, typeIndex, value) {
                const month = this.months[monthIndex]?.key;
                const type = this.types[typeIndex]?.key;

                if (!month || !type || !this.rows[rowIndex]) {
                    return;
                }

                this.rows[rowIndex].targets[month][type] = this.numberValue(value);
            },
            findRowIndex(countryName) {
                const normalized = this.normalize(countryName);
                return this.rows.findIndex((row) => this.normalize(row.negara) === normalized);
            },
            pasteExcel(event, rowIndex, monthIndex, typeIndex) {
                const text = event.clipboardData.getData('text');

                if (!text.includes('\n') && !text.includes('\t')) {
                    return;
                }

                event.preventDefault();

                let lines = text
                    .split(/\r?\n/)
                    .map((line) => line.split('\t'))
                    .filter((columns) => columns.some((value) => String(value || '').trim() !== ''));

                if (!lines.length) {
                    return;
                }

                const firstLine = lines[0].map((value) => this.normalize(value));
                const hasHeader = firstLine.includes('negara') || firstLine.includes('jan') || firstLine.includes('feb');

                if (hasHeader) {
                    lines = lines.slice(1);
                }

                lines.forEach((columns, offset) => {
                    const matchedRowIndex = this.findRowIndex(columns[0]);
                    const targetRowIndex = matchedRowIndex >= 0 ? matchedRowIndex : rowIndex + offset;
                    const firstTargetColumn = matchedRowIndex >= 0 ? 1 : 0;

                    if (!this.rows[targetRowIndex]) {
                        return;
                    }

                    columns.slice(firstTargetColumn).forEach((value, columnOffset) => {
                        const startSlot = (monthIndex * this.types.length) + typeIndex;
                        const targetSlot = matchedRowIndex >= 0 ? columnOffset : startSlot + columnOffset;
                        const targetMonthIndex = Math.floor(targetSlot / this.types.length);
                        const targetTypeIndex = targetSlot % this.types.length;

                        this.setValue(targetRowIndex, targetMonthIndex, targetTypeIndex, value);
                    });

                    this.editing[targetRowIndex] = true;
                });
            }
        }"
        class="space-y-6"
    >
        @if (session('status'))
            <div class="rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-semibold text-emerald-800">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="rounded-lg border border-rose-200 bg-rose-50 px-4 py-3 text-sm font-semibold text-rose-700">
                Data target belum valid. Pastikan semua nilai target berupa angka 0 atau lebih.
            </div>
        @endif

        <div class="flex flex-col gap-3 rounded-lg border border-amber-200 bg-white p-4 shadow-sm lg:flex-row lg:items-center lg:justify-between">
            <form method="GET" action="{{ route('pengaturan.target') }}" class="flex flex-col gap-3 sm:flex-row sm:items-end">
                <div>
                    <label for="tahun" class="block text-sm font-semibold text-stone-700">Tahun</label>
                    <select id="tahun" name="tahun" class="mt-2 block w-44 rounded-lg border-amber-200 bg-amber-50/40 text-sm shadow-sm focus:border-amber-700 focus:ring-amber-700">
                        @foreach ($years as $availableYear)
                            <option value="{{ $availableYear }}" @selected($availableYear === $year)>{{ $availableYear }}</option>
                        @endforeach
                    </select>
                </div>

                <button type="submit" class="inline-flex items-center justify-center rounded-lg border border-amber-200 bg-white px-4 py-2.5 text-sm font-bold text-amber-900 transition hover:bg-amber-100">
                    Terapkan Filter
                </button>
            </form>

            <div class="text-sm font-medium text-stone-500">
                Paste dari Excel langsung ke input bulan. Format: Negara, Jan Wisman, Jan Non, Feb Wisman, Feb Non, dan seterusnya.
            </div>
        </div>

        <form method="POST" action="{{ route('pengaturan.target.update') }}" class="overflow-hidden rounded-lg border border-amber-200 bg-white shadow-sm">
            @csrf
            <input type="hidden" name="tahun" value="{{ $year }}">

            <div class="flex flex-col gap-3 border-b border-amber-100 px-6 py-4 xl:flex-row xl:items-center xl:justify-between">
                <div>
                    <h2 class="text-base font-bold text-stone-950">Target Tahun {{ $year }}</h2>
                    <p class="mt-1 text-sm text-stone-500">Klik edit pada baris negara untuk mengubah target bulanan.</p>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <button type="button" x-show="!allEditing" @click="startAllEdit()" class="inline-flex items-center justify-center rounded-lg border border-amber-200 bg-white px-4 py-2.5 text-sm font-bold text-amber-900 transition hover:bg-amber-100">
                        Edit Mode
                    </button>

                    <button type="button" x-show="allEditing" @click="cancelAllEdit()" class="inline-flex items-center justify-center rounded-lg border border-amber-200 bg-white px-4 py-2.5 text-sm font-bold text-stone-600 transition hover:bg-amber-100 hover:text-amber-950">
                        Batal Edit
                    </button>

                    <button type="submit" class="inline-flex items-center justify-center rounded-lg bg-amber-900 px-5 py-2.5 text-sm font-bold text-white shadow-sm transition hover:bg-amber-950 focus:outline-none focus:ring-2 focus:ring-amber-700 focus:ring-offset-2">
                        Simpan Target
                    </button>
                </div>
            </div>

            <div class="overflow-x-auto" x-ref="table">
                <table class="min-w-[1900px] w-full text-left text-sm">
                    <thead class="bg-stone-900 text-white">
                        <tr>
                            <th scope="col" rowspan="2" class="sticky left-0 z-10 min-w-52 bg-stone-900 px-6 py-4 text-xs font-bold uppercase">Negara</th>
                            <template x-for="month in months" :key="month.key">
                                <th scope="col" colspan="2" class="border-l border-stone-700 px-3 py-3 text-center text-xs font-bold uppercase">
                                    <span x-text="month.label"></span>
                                </th>
                            </template>
                        </tr>
                        <tr>
                            <template x-for="month in months" :key="`${month.key}-types`">
                                <template x-for="type in types" :key="`${month.key}-${type.key}`">
                                    <th scope="col" class="border-l border-stone-700 px-3 py-2 text-center text-[11px] font-bold uppercase text-amber-100" x-text="type.label === 'W' ? 'Wisman' : 'Non'"></th>
                                </template>
                            </template>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-amber-100">
                        <template x-if="rows.length === 0">
                            <tr>
                                <td colspan="25" class="px-6 py-10 text-center text-sm font-medium text-stone-500">
                                    Belum ada negara. Tambahkan negara terlebih dahulu.
                                </td>
                            </tr>
                        </template>

                        <template x-for="(row, rowIndex) in rows" :key="row.negara_id">
                            <tr class="transition hover:bg-amber-50/70">
                                <td class="sticky left-0 z-10 bg-white px-6 py-4">
                                    <p class="font-bold text-stone-800" x-text="row.negara"></p>
                                    <p class="mt-1 text-xs text-stone-500" x-text="row.kawasan || '-'"></p>
                                </td>

                                <template x-for="(month, monthIndex) in months" :key="month.key">
                                    <template x-for="(type, typeIndex) in types" :key="`${month.key}-${type.key}`">
                                        <td class="border-l border-amber-100 px-3 py-3 text-center">
                                            <input type="hidden" :name="`targets[${row.negara_id}][${month.key}][${type.key}]`" :value="row.targets[month.key][type.key] || 0">

                                            <template x-if="allEditing || editing[rowIndex]">
                                                <input
                                                    type="number"
                                                    min="0"
                                                    inputmode="numeric"
                                                    x-model.number="row.targets[month.key][type.key]"
                                                    @paste="pasteExcel($event, rowIndex, monthIndex, typeIndex)"
                                                    :data-row-index="rowIndex"
                                                    :data-month-index="monthIndex"
                                                    :data-type-index="typeIndex"
                                                    class="mx-auto block h-9 w-20 rounded-lg border-amber-200 bg-amber-50/60 px-2 text-center text-sm font-bold text-stone-800 shadow-sm focus:border-amber-700 focus:ring-amber-700"
                                                >
                                            </template>

                                            <template x-if="!allEditing && !editing[rowIndex]">
                                                <span
                                                    class="inline-flex min-w-14 justify-center rounded-full px-3 py-1 text-xs font-bold ring-1"
                                                    :class="type.key === 'wisman' ? 'bg-emerald-100 text-emerald-800 ring-emerald-200' : 'bg-amber-100 text-amber-900 ring-amber-200'"
                                                    x-text="formatNumber(row.targets[month.key][type.key])"
                                                ></span>
                                            </template>
                                        </td>
                                    </template>
                                </template>
                            </tr>
                        </template>
                    </tbody>
                </table>
            </div>
        </form>
    </section>
</x-app-layout>
