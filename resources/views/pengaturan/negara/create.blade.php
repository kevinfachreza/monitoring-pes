@php
    $oldNames = old('nama', ['']);
    $oldKawasanIds = old('kawasan_id', []);
    $defaultKawasanId = $kawasans->first()?->id;
    $oldRows = collect($oldNames)->map(fn ($name, $index) => [
        'nama' => $name,
        'kawasan_id' => $oldKawasanIds[$index] ?? $defaultKawasanId,
    ])->values();
@endphp

<x-app-layout>
    <x-slot name="header">
        <h1 class="text-2xl font-bold text-stone-950">Tambah Negara</h1>
        <p class="mt-1 text-sm text-stone-500">Input banyak negara sekaligus dan pilih kawasan masing-masing.</p>
    </x-slot>

    <section
        x-data="{
            rows: @js($oldRows),
            kawasans: @js($kawasans->map(fn ($kawasan) => ['id' => $kawasan->id, 'nama' => $kawasan->nama])->values()),
            defaultKawasanId: @js($defaultKawasanId),
            addRow() {
                this.rows.push({ nama: '', kawasan_id: this.rows[0]?.kawasan_id || this.defaultKawasanId });
                this.$nextTick(() => {
                    const inputs = this.$refs.rows.querySelectorAll('input');
                    inputs[inputs.length - 1]?.focus();
                });
            },
            removeRow(index) {
                if (this.rows.length === 1) {
                    this.rows = [{ nama: '', kawasan_id: this.defaultKawasanId }];
                    return;
                }

                this.rows.splice(index, 1);
            },
            findKawasanId(name, fallbackId) {
                if (!name) {
                    return fallbackId;
                }

                const found = this.kawasans.find((kawasan) => kawasan.nama.toLowerCase() === name.trim().toLowerCase());
                return found?.id || fallbackId;
            },
            pasteExcel(event, index) {
                if (index !== 0) {
                    return;
                }

                const text = event.clipboardData.getData('text');

                if (!text.includes('\n') && !text.includes('\t')) {
                    return;
                }

                event.preventDefault();

                const fallbackId = this.rows[0]?.kawasan_id || this.defaultKawasanId;
                const parsedRows = text
                    .split(/\r?\n/)
                    .map((line) => line.split('\t'))
                    .map((columns) => ({
                        nama: (columns[0] || '').trim(),
                        kawasan_id: this.findKawasanId(columns[1] || '', fallbackId),
                    }))
                    .filter((row) => row.nama);

                if (parsedRows.length) {
                    this.rows = parsedRows;
                }
            }
        }"
        class="max-w-5xl rounded-lg border border-amber-200 bg-white shadow-sm"
    >
        <div class="border-b border-amber-100 px-6 py-4">
            <h2 class="text-base font-bold text-stone-950">Form Negara</h2>
            <p class="mt-1 text-sm text-stone-500">Paste Excel di input nama baris pertama. Kolom pertama nama negara, kolom kedua nama kawasan.</p>
        </div>

        @if ($kawasans->isEmpty())
            <div class="m-6 rounded-lg border border-rose-200 bg-rose-50 px-4 py-3 text-sm font-semibold text-rose-700">
                Data kawasan belum tersedia. Tambahkan kawasan terlebih dahulu sebelum membuat negara.
            </div>
        @else
            <form method="POST" action="{{ route('pengaturan.negara.store') }}" class="space-y-5 p-6">
                @csrf

                @error('nama')
                    <div class="rounded-lg border border-rose-200 bg-rose-50 px-4 py-3 text-sm font-semibold text-rose-700">
                        {{ $message }}
                    </div>
                @enderror

                <div class="space-y-3" x-ref="rows">
                    <template x-for="(row, index) in rows" :key="index">
                        <div class="grid gap-3 lg:grid-cols-[40px_1fr_260px_auto]">
                            <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-amber-100 text-sm font-bold text-amber-900" x-text="index + 1"></div>

                            <input
                                type="text"
                                name="nama[]"
                                x-model="rows[index].nama"
                                @paste="pasteExcel($event, index)"
                                class="block w-full rounded-lg border-amber-200 bg-amber-50/40 text-sm shadow-sm focus:border-amber-700 focus:ring-amber-700"
                                placeholder="Nama negara"
                                required
                            >

                            <select
                                name="kawasan_id[]"
                                x-model="rows[index].kawasan_id"
                                class="block w-full rounded-lg border-amber-200 bg-amber-50/40 text-sm shadow-sm focus:border-amber-700 focus:ring-amber-700"
                                required
                            >
                                <template x-for="kawasan in kawasans" :key="kawasan.id">
                                    <option :value="kawasan.id" x-text="kawasan.nama"></option>
                                </template>
                            </select>

                            <button type="button" @click="removeRow(index)" class="inline-flex h-10 items-center justify-center rounded-lg border border-amber-200 bg-white px-3 text-xs font-bold text-stone-600 transition hover:bg-amber-100 hover:text-amber-950">
                                Hapus
                            </button>
                        </div>
                    </template>
                </div>

                @error('nama.*')
                    <p class="text-sm font-medium text-rose-600">{{ $message }}</p>
                @enderror

                @error('kawasan_id.*')
                    <p class="text-sm font-medium text-rose-600">{{ $message }}</p>
                @enderror

                <div class="flex flex-col gap-3 border-t border-amber-100 pt-5 sm:flex-row sm:items-center sm:justify-between">
                    <button type="button" @click="addRow()" class="inline-flex items-center justify-center rounded-lg border border-amber-200 bg-white px-4 py-2.5 text-sm font-bold text-amber-900 transition hover:bg-amber-100">
                        Tambah Baris
                    </button>

                    <div class="flex items-center justify-end gap-3">
                        <a href="{{ route('pengaturan.negara') }}" class="inline-flex items-center justify-center rounded-lg border border-amber-200 bg-white px-4 py-2.5 text-sm font-bold text-amber-900 transition hover:bg-amber-100">
                            Kembali
                        </a>

                        <button type="submit" class="inline-flex items-center justify-center rounded-lg bg-amber-900 px-5 py-2.5 text-sm font-bold text-white shadow-sm transition hover:bg-amber-950 focus:outline-none focus:ring-2 focus:ring-amber-700 focus:ring-offset-2">
                            Simpan Negara
                        </button>
                    </div>
                </div>
            </form>
        @endif
    </section>
</x-app-layout>
