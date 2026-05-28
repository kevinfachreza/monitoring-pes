<x-app-layout>
    <x-slot name="header">
        <h1 class="text-2xl font-bold text-stone-950">Pengguna</h1>
        <p class="mt-1 text-sm text-stone-500">Kelola data pengguna dan hak akses aplikasi.</p>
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
                    <h2 class="text-base font-bold text-stone-950">Daftar Pengguna</h2>
                    <p class="mt-1 text-sm text-stone-500">Nama, role, dan aksi pengelolaan akun.</p>
                </div>

                <a href="{{ route('pengaturan.pengguna.create') }}" class="inline-flex items-center justify-center rounded-lg bg-amber-900 px-4 py-2.5 text-sm font-bold text-white shadow-sm transition hover:bg-amber-950 focus:outline-none focus:ring-2 focus:ring-amber-700 focus:ring-offset-2">
                    Tambah Pengguna
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[680px] text-left text-sm">
                    <thead class="bg-stone-900 text-white">
                        <tr>
                            <th scope="col" class="px-6 py-4 text-xs font-bold uppercase">Nama</th>
                            <th scope="col" class="px-6 py-4 text-xs font-bold uppercase">Role</th>
                            <th scope="col" class="px-6 py-4 text-right text-xs font-bold uppercase">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-amber-100">
                        @forelse ($users as $user)
                            <tr class="transition hover:bg-amber-50/70">
                                <td class="px-6 py-4">
                                    <p class="font-bold text-stone-800">{{ $user->name }}</p>
                                    <p class="mt-1 text-xs text-stone-500">{{ $user->email }}</p>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="inline-flex rounded-full bg-amber-100 px-3 py-1 text-xs font-bold uppercase tracking-wide text-amber-900 ring-1 ring-amber-200">
                                        {{ $roles[$user->role] ?? ucfirst($user->role ?? 'petugas') }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex justify-end gap-2">
                                        <a href="{{ route('pengaturan.pengguna.edit', $user) }}" class="inline-flex items-center justify-center rounded-lg border border-amber-200 bg-white px-3 py-2 text-xs font-bold text-amber-900 transition hover:bg-amber-100">
                                            Edit
                                        </a>

                                        <form method="POST" action="{{ route('pengaturan.pengguna.reset-password', $user) }}">
                                            @csrf
                                            <button type="submit" class="inline-flex items-center justify-center rounded-lg bg-stone-900 px-3 py-2 text-xs font-bold text-white transition hover:bg-stone-950" onclick="return confirm('Reset password pengguna ini ke password123?')">
                                                Reset Password
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="px-6 py-10 text-center text-sm font-medium text-stone-500">
                                    Belum ada pengguna.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($users->hasPages())
                <div class="border-t border-amber-100 px-6 py-4">
                    {{ $users->links() }}
                </div>
            @endif
        </section>
    </div>
</x-app-layout>
