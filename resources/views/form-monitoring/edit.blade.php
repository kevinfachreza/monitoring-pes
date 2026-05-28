<x-app-layout>
    <x-slot name="header">
        <h1 class="text-2xl font-bold text-stone-950">Edit Form Monitoring</h1>
        <p class="mt-1 text-sm text-stone-500">Perbarui data form monitoring dan file jika diperlukan.</p>
    </x-slot>

    <section class="max-w-4xl rounded-lg border border-amber-200 bg-white shadow-sm">
        <div class="border-b border-amber-100 px-6 py-4">
            <h2 class="text-base font-bold text-stone-950">{{ $form->tgl_form?->format('d M Y') }}</h2>
            <p class="mt-1 text-sm text-stone-500">Dibuat oleh {{ $form->user?->name ?? '-' }}</p>
        </div>

        <form method="POST" action="{{ route('form.update', $form) }}" enctype="multipart/form-data" class="grid gap-5 p-6 lg:grid-cols-2">
            @csrf
            @method('PUT')

            <div>
                <label for="tgl_form" class="block text-sm font-semibold text-stone-700">Tanggal</label>
                <input id="tgl_form" name="tgl_form" type="date" value="{{ old('tgl_form', $form->tgl_form?->toDateString()) }}" class="mt-2 block w-full rounded-lg border-amber-200 bg-amber-50/40 text-sm shadow-sm focus:border-amber-700 focus:ring-amber-700" required>
                @error('tgl_form')
                    <p class="mt-2 text-sm font-medium text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="negara_id" class="block text-sm font-semibold text-stone-700">Negara</label>
                <select id="negara_id" name="negara_id" class="mt-2 block w-full rounded-lg border-amber-200 bg-amber-50/40 text-sm shadow-sm focus:border-amber-700 focus:ring-amber-700" required>
                    @foreach ($negaras as $negara)
                        <option value="{{ $negara->id }}" @selected((int) old('negara_id', $form->negara_id) === $negara->id)>{{ $negara->nama }}</option>
                    @endforeach
                </select>
                @error('negara_id')
                    <p class="mt-2 text-sm font-medium text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="jenis" class="block text-sm font-semibold text-stone-700">Jenis</label>
                <select id="jenis" name="jenis" class="mt-2 block w-full rounded-lg border-amber-200 bg-amber-50/40 text-sm shadow-sm focus:border-amber-700 focus:ring-amber-700" required>
                    @foreach ($types as $value => $label)
                        <option value="{{ $value }}" @selected(old('jenis', $form->jenis) === $value)>{{ $label }}</option>
                    @endforeach
                </select>
                @error('jenis')
                    <p class="mt-2 text-sm font-medium text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="file" class="block text-sm font-semibold text-stone-700">File</label>
                <input id="file" name="file" type="file" class="mt-2 block w-full rounded-lg border border-amber-200 bg-amber-50/40 text-sm text-stone-700 file:mr-4 file:border-0 file:bg-amber-900 file:px-4 file:py-2.5 file:text-sm file:font-bold file:text-white focus:border-amber-700 focus:ring-amber-700">
                @if ($form->file_upload_path)
                    <a href="{{ route('form.file', $form) }}" class="mt-2 inline-flex text-sm font-bold text-amber-900 underline decoration-amber-300 underline-offset-4 hover:text-amber-950">
                        File saat ini
                    </a>
                @endif
                @error('file')
                    <p class="mt-2 text-sm font-medium text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center justify-between gap-3 border-t border-amber-100 pt-5 lg:col-span-2">
                <a href="{{ route('form.index') }}" class="inline-flex items-center justify-center rounded-lg border border-amber-200 bg-white px-4 py-2.5 text-sm font-bold text-amber-900 transition hover:bg-amber-100">
                    Kembali
                </a>

                <button type="submit" class="inline-flex items-center justify-center rounded-lg bg-amber-900 px-5 py-2.5 text-sm font-bold text-white shadow-sm transition hover:bg-amber-950 focus:outline-none focus:ring-2 focus:ring-amber-700 focus:ring-offset-2">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </section>
</x-app-layout>
