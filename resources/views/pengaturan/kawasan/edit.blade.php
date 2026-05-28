<x-app-layout>
    <x-slot name="header">
        <h1 class="text-2xl font-bold text-stone-950">Edit Kawasan</h1>
        <p class="mt-1 text-sm text-stone-500">Perbarui nama kawasan.</p>
    </x-slot>

    <section class="max-w-3xl rounded-lg border border-amber-200 bg-white shadow-sm">
        <div class="border-b border-amber-100 px-6 py-4">
            <h2 class="text-base font-bold text-stone-950">{{ $kawasan->nama }}</h2>
        </div>

        <form method="POST" action="{{ route('pengaturan.kawasan.update', $kawasan) }}" class="space-y-5 p-6">
            @csrf
            @method('PUT')

            <div>
                <label for="nama" class="block text-sm font-semibold text-stone-700">Nama</label>
                <input
                    id="nama"
                    name="nama"
                    type="text"
                    value="{{ old('nama', $kawasan->nama) }}"
                    class="mt-2 block w-full rounded-lg border-amber-200 bg-amber-50/40 text-sm shadow-sm focus:border-amber-700 focus:ring-amber-700"
                    required
                    autofocus
                >
                @error('nama')
                    <p class="mt-2 text-sm font-medium text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center justify-between gap-3 border-t border-amber-100 pt-5">
                <a href="{{ route('pengaturan.kawasan') }}" class="inline-flex items-center justify-center rounded-lg border border-amber-200 bg-white px-4 py-2.5 text-sm font-bold text-amber-900 transition hover:bg-amber-100">
                    Kembali
                </a>

                <button type="submit" class="inline-flex items-center justify-center rounded-lg bg-amber-900 px-5 py-2.5 text-sm font-bold text-white shadow-sm transition hover:bg-amber-950 focus:outline-none focus:ring-2 focus:ring-amber-700 focus:ring-offset-2">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </section>
</x-app-layout>
