<x-app-layout>
    <x-slot name="header">
        <h1 class="text-2xl font-bold text-stone-950">
            {{ $title ?? 'Pengaturan' }}
        </h1>
        <p class="mt-1 text-sm text-stone-500">{{ $description ?? 'Kelola preferensi aplikasi dari halaman ini.' }}</p>
    </x-slot>

    <div class="rounded-lg border border-amber-200 bg-white p-6 shadow-sm">
        <p class="text-sm font-medium text-stone-600">Konten {{ strtolower($title ?? 'pengaturan') }} belum tersedia.</p>
    </div>
</x-app-layout>
