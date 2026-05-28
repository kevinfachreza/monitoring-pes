<x-app-layout>
    <x-slot name="header">
        <h1 class="text-2xl font-bold text-stone-950">Tambah Pengguna</h1>
        <p class="mt-1 text-sm text-stone-500">Buat akun baru untuk mengakses aplikasi monitoring.</p>
    </x-slot>

    <section class="max-w-4xl rounded-lg border border-amber-200 bg-white shadow-sm">
        <div class="border-b border-amber-100 px-6 py-4">
            <h2 class="text-base font-bold text-stone-950">Form Pengguna</h2>
            <p class="mt-1 text-sm text-stone-500">Lengkapi data akun, role, dan password awal.</p>
        </div>

        <form method="POST" action="{{ route('pengaturan.pengguna.store') }}" class="grid gap-5 p-6 lg:grid-cols-2">
            @csrf

            <div>
                <label for="name" class="block text-sm font-semibold text-stone-700">Nama</label>
                <input
                    id="name"
                    name="name"
                    type="text"
                    value="{{ old('name') }}"
                    class="mt-2 block w-full rounded-lg border-amber-200 bg-amber-50/40 text-sm shadow-sm focus:border-amber-700 focus:ring-amber-700"
                    required
                    autofocus
                >
                @error('name')
                    <p class="mt-2 text-sm font-medium text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="email" class="block text-sm font-semibold text-stone-700">Email</label>
                <input
                    id="email"
                    name="email"
                    type="email"
                    value="{{ old('email') }}"
                    class="mt-2 block w-full rounded-lg border-amber-200 bg-amber-50/40 text-sm shadow-sm focus:border-amber-700 focus:ring-amber-700"
                    required
                >
                @error('email')
                    <p class="mt-2 text-sm font-medium text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="role" class="block text-sm font-semibold text-stone-700">Role</label>
                <select
                    id="role"
                    name="role"
                    class="mt-2 block w-full rounded-lg border-amber-200 bg-amber-50/40 text-sm shadow-sm focus:border-amber-700 focus:ring-amber-700"
                    required
                >
                    @foreach ($roles as $value => $label)
                        <option value="{{ $value }}" @selected(old('role', 'petugas') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
                @error('role')
                    <p class="mt-2 text-sm font-medium text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <label for="password" class="block text-sm font-semibold text-stone-700">Password</label>
                    <input
                        id="password"
                        name="password"
                        type="password"
                        class="mt-2 block w-full rounded-lg border-amber-200 bg-amber-50/40 text-sm shadow-sm focus:border-amber-700 focus:ring-amber-700"
                        required
                    >
                    @error('password')
                        <p class="mt-2 text-sm font-medium text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password_confirmation" class="block text-sm font-semibold text-stone-700">Konfirmasi</label>
                    <input
                        id="password_confirmation"
                        name="password_confirmation"
                        type="password"
                        class="mt-2 block w-full rounded-lg border-amber-200 bg-amber-50/40 text-sm shadow-sm focus:border-amber-700 focus:ring-amber-700"
                        required
                    >
                </div>
            </div>

            <div class="flex items-center justify-between gap-3 border-t border-amber-100 pt-5 lg:col-span-2">
                <a href="{{ route('pengaturan.pengguna') }}" class="inline-flex items-center justify-center rounded-lg border border-amber-200 bg-white px-4 py-2.5 text-sm font-bold text-amber-900 transition hover:bg-amber-100">
                    Kembali
                </a>

                <button type="submit" class="inline-flex items-center justify-center rounded-lg bg-amber-900 px-5 py-2.5 text-sm font-bold text-white shadow-sm transition hover:bg-amber-950 focus:outline-none focus:ring-2 focus:ring-amber-700 focus:ring-offset-2">
                    Simpan Pengguna
                </button>
            </div>
        </form>
    </section>
</x-app-layout>
