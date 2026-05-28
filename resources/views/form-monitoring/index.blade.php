<x-app-layout>
    <x-slot name="header">
        <h1 class="text-2xl font-bold text-stone-950">Form Monitoring</h1>
        <p class="mt-1 text-sm text-stone-500">Daftar form monitoring yang telah dibuat user.</p>
    </x-slot>

    <div class="space-y-6">
        @if (session('status'))
            <div class="rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-semibold text-emerald-800">
                {{ session('status') }}
            </div>
        @endif

        <section class="rounded-lg border border-amber-200 bg-white p-4 shadow-sm">
            <form method="GET" action="{{ route('form.index') }}" class="grid gap-4 lg:grid-cols-[1fr_1fr_1fr_auto_auto] lg:items-end">
                <div>
                    <label for="user_id" class="block text-sm font-semibold text-stone-700">User</label>
                    <select id="user_id" name="user_id" class="mt-2 block w-full rounded-lg border-amber-200 bg-amber-50/40 text-sm shadow-sm focus:border-amber-700 focus:ring-amber-700">
                        @foreach ($users as $user)
                            <option value="{{ $user->id }}" @selected((int) $filters['user_id'] === $user->id)>{{ $user->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="date_from" class="block text-sm font-semibold text-stone-700">Tanggal Dari</label>
                    <input id="date_from" name="date_from" type="date" value="{{ $filters['date_from'] }}" class="mt-2 block w-full rounded-lg border-amber-200 bg-amber-50/40 text-sm shadow-sm focus:border-amber-700 focus:ring-amber-700">
                </div>

                <div>
                    <label for="date_to" class="block text-sm font-semibold text-stone-700">Tanggal Sampai</label>
                    <input id="date_to" name="date_to" type="date" value="{{ $filters['date_to'] }}" class="mt-2 block w-full rounded-lg border-amber-200 bg-amber-50/40 text-sm shadow-sm focus:border-amber-700 focus:ring-amber-700">
                </div>

                <button type="submit" class="inline-flex items-center justify-center rounded-lg border border-amber-200 bg-white px-4 py-2.5 text-sm font-bold text-amber-900 transition hover:bg-amber-100">
                    Filter
                </button>

                <a href="{{ route('form.create') }}" class="inline-flex items-center justify-center rounded-lg bg-amber-900 px-4 py-2.5 text-sm font-bold text-white shadow-sm transition hover:bg-amber-950">
                    Buat Form
                </a>
            </form>
        </section>

        <section class="overflow-hidden rounded-lg border border-amber-200 bg-white shadow-sm">
            <div class="border-b border-amber-100 px-6 py-4">
                <h2 class="text-base font-bold text-stone-950">Daftar Form</h2>
                <p class="mt-1 text-sm text-stone-500">Tanggal form, negara, jenis, file, dan informasi pembuat.</p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[980px] text-left text-sm">
                    <thead class="bg-stone-900 text-white">
                        <tr>
                            <th scope="col" class="w-16 px-6 py-4 text-xs font-bold uppercase">No</th>
                            <th scope="col" class="px-6 py-4 text-xs font-bold uppercase">Tanggal Form</th>
                            <th scope="col" class="px-6 py-4 text-xs font-bold uppercase">Negara</th>
                            <th scope="col" class="px-6 py-4 text-xs font-bold uppercase">Jenis</th>
                            <th scope="col" class="px-6 py-4 text-xs font-bold uppercase">File</th>
                            <th scope="col" class="px-6 py-4 text-xs font-bold uppercase">Info</th>
                            <th scope="col" class="px-6 py-4 text-right text-xs font-bold uppercase">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-amber-100">
                        @forelse ($forms as $form)
                            <tr class="transition hover:bg-amber-50/70">
                                <td class="px-6 py-4 text-sm font-semibold text-stone-500">{{ $forms->firstItem() + $loop->index }}</td>
                                <td class="px-6 py-4 font-bold text-stone-800">{{ $form->tgl_form?->format('d M Y') }}</td>
                                <td class="px-6 py-4 text-stone-700">{{ $form->negara?->nama ?? '-' }}</td>
                                <td class="px-6 py-4">
                                    <span class="inline-flex rounded-full bg-amber-100 px-3 py-1 text-xs font-bold text-amber-900 ring-1 ring-amber-200">
                                        {{ $types[$form->jenis] ?? ucfirst($form->jenis) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    @if ($form->file_upload_path)
                                        <a href="{{ route('form.file', $form) }}" class="font-bold text-amber-900 underline decoration-amber-300 underline-offset-4 hover:text-amber-950">
                                            Lihat File
                                        </a>
                                    @else
                                        <span class="text-stone-400">-</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4">
                                    <p class="font-semibold text-stone-700">{{ $form->created_at?->format('d M Y H:i') }}</p>
                                    <p class="mt-1 text-xs text-stone-500">oleh {{ $form->user?->name ?? '-' }}</p>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex justify-end gap-2">
                                        <a href="{{ route('form.edit', $form) }}" class="inline-flex items-center justify-center rounded-lg border border-amber-200 bg-white px-3 py-2 text-xs font-bold text-amber-900 transition hover:bg-amber-100">
                                            Edit
                                        </a>

                                        <form method="POST" action="{{ route('form.destroy', $form) }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="inline-flex items-center justify-center rounded-lg bg-rose-700 px-3 py-2 text-xs font-bold text-white transition hover:bg-rose-800" onclick="return confirm('Hapus form ini?')">
                                                Delete
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-10 text-center text-sm font-medium text-stone-500">
                                    Belum ada form monitoring.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($forms->hasPages())
                <div class="border-t border-amber-100 px-6 py-4">
                    {{ $forms->links() }}
                </div>
            @endif
        </section>
    </div>
</x-app-layout>
