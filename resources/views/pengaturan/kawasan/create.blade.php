<x-app-layout>
    <x-slot name="header">
        <h1 class="text-2xl font-bold text-stone-950">Tambah Kawasan</h1>
        <p class="mt-1 text-sm text-stone-500">Input banyak kawasan sekaligus, termasuk dari paste Excel.</p>
    </x-slot>

    <section
        x-data="{
            rows: @js(old('nama', [''])),
            addRow() {
                this.rows.push('');
                this.$nextTick(() => {
                    const inputs = this.$refs.rows.querySelectorAll('input');
                    inputs[inputs.length - 1]?.focus();
                });
            },
            removeRow(index) {
                if (this.rows.length === 1) {
                    this.rows = [''];
                    return;
                }

                this.rows.splice(index, 1);
            },
            pasteExcel(event) {
                const text = event.clipboardData.getData('text');

                if (!text.includes('\n') && !text.includes('\t')) {
                    return;
                }

                event.preventDefault();

                const names = text
                    .split(/\r?\n/)
                    .map((line) => line.split('\t')[0]?.trim())
                    .filter(Boolean);

                if (names.length) {
                    this.rows = names;
                }
            }
        }"
        class="max-w-4xl rounded-lg border border-amber-200 bg-white shadow-sm"
    >
        <div class="border-b border-amber-100 px-6 py-4">
            <h2 class="text-base font-bold text-stone-950">Form Kawasan</h2>
            <p class="mt-1 text-sm text-stone-500">Tambah baris manual atau paste kolom nama kawasan dari Excel ke salah satu input.</p>
        </div>

        <form method="POST" action="{{ route('pengaturan.kawasan.store') }}" class="space-y-5 p-6">
            @csrf

            @error('nama')
                <div class="rounded-lg border border-rose-200 bg-rose-50 px-4 py-3 text-sm font-semibold text-rose-700">
                    {{ $message }}
                </div>
            @enderror

            <div class="space-y-3" x-ref="rows">
                <template x-for="(row, index) in rows" :key="index">
                    <div class="flex items-start gap-3">
                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-amber-100 text-sm font-bold text-amber-900" x-text="index + 1"></div>

                        <div class="flex-1">
                            <input
                                type="text"
                                name="nama[]"
                                x-model="rows[index]"
                                @paste="pasteExcel"
                                class="block w-full rounded-lg border-amber-200 bg-amber-50/40 text-sm shadow-sm focus:border-amber-700 focus:ring-amber-700"
                                placeholder="Nama kawasan"
                            >
                        </div>

                        <button type="button" @click="removeRow(index)" class="inline-flex h-10 items-center justify-center rounded-lg border border-amber-200 bg-white px-3 text-xs font-bold text-stone-600 transition hover:bg-amber-100 hover:text-amber-950">
                            Hapus
                        </button>
                    </div>
                </template>
            </div>

            @error('nama.*')
                <p class="text-sm font-medium text-rose-600">{{ $message }}</p>
            @enderror

            <div class="flex flex-col gap-3 border-t border-amber-100 pt-5 sm:flex-row sm:items-center sm:justify-between">
                <button type="button" @click="addRow()" class="inline-flex items-center justify-center rounded-lg border border-amber-200 bg-white px-4 py-2.5 text-sm font-bold text-amber-900 transition hover:bg-amber-100">
                    Tambah Baris
                </button>

                <div class="flex items-center justify-end gap-3">
                    <a href="{{ route('pengaturan.kawasan') }}" class="inline-flex items-center justify-center rounded-lg border border-amber-200 bg-white px-4 py-2.5 text-sm font-bold text-amber-900 transition hover:bg-amber-100">
                        Kembali
                    </a>

                    <button type="submit" class="inline-flex items-center justify-center rounded-lg bg-amber-900 px-5 py-2.5 text-sm font-bold text-white shadow-sm transition hover:bg-amber-950 focus:outline-none focus:ring-2 focus:ring-amber-700 focus:ring-offset-2">
                        Simpan Kawasan
                    </button>
                </div>
            </div>
        </form>
    </section>
</x-app-layout>
