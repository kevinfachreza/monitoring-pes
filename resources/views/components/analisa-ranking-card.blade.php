@props([
    'title',
    'description',
    'rows',
    'tone' => 'amber',
])

@php
    $toneClasses = [
        'emerald' => 'bg-emerald-100 text-emerald-800 ring-emerald-200',
        'rose' => 'bg-rose-100 text-rose-800 ring-rose-200',
        'amber' => 'bg-amber-100 text-amber-900 ring-amber-200',
    ][$tone] ?? 'bg-amber-100 text-amber-900 ring-amber-200';
@endphp

<article class="overflow-hidden rounded-lg border border-amber-200 bg-white shadow-sm">
    <div class="border-b border-amber-100 px-4 py-3">
        <h2 class="text-sm font-bold leading-snug text-stone-950">{{ $title }}</h2>
        <p class="mt-1 text-xs leading-relaxed text-stone-500">{{ $description }}</p>
    </div>

    <div class="max-h-[420px] overflow-auto">
        <table class="w-full table-fixed text-left text-xs">
            <thead class="bg-stone-900 text-white">
                <tr>
                    <th scope="col" class="w-10 px-2 py-3 font-bold uppercase">#</th>
                    <th scope="col" class="px-2 py-3 font-bold uppercase">Negara</th>
                    <th scope="col" class="w-14 px-2 py-3 text-right font-bold uppercase">Total</th>
                    <th scope="col" class="w-14 px-2 py-3 text-right font-bold uppercase">Target</th>
                    <th scope="col" class="w-16 px-2 py-3 text-right font-bold uppercase">%</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-amber-100">
                @forelse ($rows as $row)
                    <tr class="transition hover:bg-amber-50/70">
                        <td class="px-2 py-2 font-black text-stone-500">{{ $loop->iteration }}</td>
                        <td class="truncate px-2 py-2 font-bold text-stone-800" title="{{ $row['negara'] }}">{{ $row['negara'] }}</td>
                        <td class="px-2 py-2 text-right font-semibold text-stone-700">{{ number_format($row['total']) }}</td>
                        <td class="px-2 py-2 text-right font-semibold text-stone-700">{{ number_format($row['target']) }}</td>
                        <td class="px-2 py-2 text-right">
                            <span class="inline-flex min-w-12 justify-center rounded-full px-2 py-1 text-[11px] font-bold ring-1 {{ $toneClasses }}">
                                {{ number_format($row['capaian'], 1) }}%
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-8 text-center text-sm font-medium text-stone-500">Tidak ada data.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</article>
