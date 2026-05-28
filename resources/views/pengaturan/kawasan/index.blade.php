<x-app-layout>
    <x-slot name="header">
        <h1 class="text-2xl font-bold text-stone-950">Kawasan</h1>
        <p class="mt-1 text-sm text-stone-500">Kelola daftar kawasan asal penumpang.</p>
    </x-slot>

    <div class="space-y-6">
        @if (session('status'))
            <div class="rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-semibold text-emerald-800">
                {{ session('status') }}
            </div>
        @endif

        <section class="overflow-hidden rounded-lg border border-amber-200 bg-white shadow-sm">
            <div class="flex flex-col gap-3 border-b border-amber-100 px-6 py-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="text-base font-bold text-stone-950">Daftar Kawasan</h2>
                    <p class="mt-1 text-sm text-stone-500">Nama kawasan dan aksi pengelolaan data.</p>
                </div>

                <a href="{{ route('pengaturan.kawasan.create') }}" class="inline-flex items-center justify-center rounded-lg bg-amber-900 px-4 py-2.5 text-sm font-bold text-white shadow-sm transition hover:bg-amber-950 focus:outline-none focus:ring-2 focus:ring-amber-700 focus:ring-offset-2">
                    Tambah Kawasan
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[560px] text-left text-sm">
                    <thead class="bg-stone-900 text-white">
                        <tr>
                            <th scope="col" class="w-20 px-6 py-4 text-xs font-bold uppercase">No</th>
                            <th scope="col" class="px-6 py-4 text-xs font-bold uppercase">Nama</th>
                            <th scope="col" class="px-6 py-4 text-right text-xs font-bold uppercase">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-amber-100">
                        @forelse ($kawasans as $kawasan)
                            <tr class="transition hover:bg-amber-50/70">
                                <td class="px-6 py-4 text-sm font-semibold text-stone-500">{{ $kawasans->firstItem() + $loop->index }}</td>
                                <td class="px-6 py-4 font-bold text-stone-800">{{ $kawasan->nama }}</td>
                                <td class="px-6 py-4">
                                    <div class="flex justify-end gap-2">
                                        <a href="{{ route('pengaturan.kawasan.edit', $kawasan) }}" class="inline-flex items-center justify-center rounded-lg border border-amber-200 bg-white px-3 py-2 text-xs font-bold text-amber-900 transition hover:bg-amber-100">
                                            Edit
                                        </a>

                                        <form method="POST" action="{{ route('pengaturan.kawasan.destroy', $kawasan) }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="inline-flex items-center justify-center rounded-lg bg-rose-700 px-3 py-2 text-xs font-bold text-white transition hover:bg-rose-800" onclick="return confirm('Hapus kawasan ini?')">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="px-6 py-10 text-center text-sm font-medium text-stone-500">
                                    Belum ada kawasan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($kawasans->hasPages())
                <div class="border-t border-amber-100 px-6 py-4">
                    {{ $kawasans->links() }}
                </div>
            @endif
        </section>
    </div>
</x-app-layout>
