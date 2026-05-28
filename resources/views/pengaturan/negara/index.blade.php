<x-app-layout>
    <x-slot name="header">
        <h1 class="text-2xl font-bold text-stone-950">Negara</h1>
        <p class="mt-1 text-sm text-stone-500">Kelola negara dan relasinya dengan kawasan.</p>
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
                    <h2 class="text-base font-bold text-stone-950">Daftar Negara</h2>
                    <p class="mt-1 text-sm text-stone-500">Nama negara, kawasan, dan aksi pengelolaan data.</p>
                </div>

                <a href="{{ route('pengaturan.negara.create') }}" class="inline-flex items-center justify-center rounded-lg bg-amber-900 px-4 py-2.5 text-sm font-bold text-white shadow-sm transition hover:bg-amber-950 focus:outline-none focus:ring-2 focus:ring-amber-700 focus:ring-offset-2">
                    Tambah Negara
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[680px] text-left text-sm">
                    <thead class="bg-stone-900 text-white">
                        <tr>
                            <th scope="col" class="w-20 px-6 py-4 text-xs font-bold uppercase">No</th>
                            <th scope="col" class="px-6 py-4 text-xs font-bold uppercase">Nama</th>
                            <th scope="col" class="px-6 py-4 text-xs font-bold uppercase">Kawasan</th>
                            <th scope="col" class="px-6 py-4 text-right text-xs font-bold uppercase">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-amber-100">
                        @forelse ($negaras as $negara)
                            <tr class="transition hover:bg-amber-50/70">
                                <td class="px-6 py-4 text-sm font-semibold text-stone-500">{{ $negaras->firstItem() + $loop->index }}</td>
                                <td class="px-6 py-4 font-bold text-stone-800">{{ $negara->nama }}</td>
                                <td class="px-6 py-4">
                                    <span class="inline-flex rounded-full bg-amber-100 px-3 py-1 text-xs font-bold text-amber-900 ring-1 ring-amber-200">
                                        {{ $negara->kawasan?->nama ?? '-' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex justify-end gap-2">
                                        <a href="{{ route('pengaturan.negara.edit', $negara) }}" class="inline-flex items-center justify-center rounded-lg border border-amber-200 bg-white px-3 py-2 text-xs font-bold text-amber-900 transition hover:bg-amber-100">
                                            Edit
                                        </a>

                                        <form method="POST" action="{{ route('pengaturan.negara.destroy', $negara) }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="inline-flex items-center justify-center rounded-lg bg-rose-700 px-3 py-2 text-xs font-bold text-white transition hover:bg-rose-800" onclick="return confirm('Hapus negara ini?')">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-10 text-center text-sm font-medium text-stone-500">
                                    Belum ada negara.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($negaras->hasPages())
                <div class="border-t border-amber-100 px-6 py-4">
                    {{ $negaras->links() }}
                </div>
            @endif
        </section>
    </div>
</x-app-layout>
