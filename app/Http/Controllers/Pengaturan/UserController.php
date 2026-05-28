<?php

namespace App\Http\Controllers\Pengaturan;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserController extends Controller
{
    private const ROLES = [
        'admin' => 'Admin',
        'supervisor' => 'Supervisor',
        'petugas' => 'Petugas',
    ];

    public function index(): View
    {
        return view('pengaturan.pengguna.index', [
            'users' => User::query()->latest()->paginate(10),
            'roles' => self::ROLES,
        ]);
    }

    public function create(): View
    {
        return view('pengaturan.pengguna.create', [
            'roles' => self::ROLES,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email'],
            'role' => ['required', Rule::in(array_keys(self::ROLES))],
            'password' => ['required', 'string', 'confirmed', 'min:8'],
        ]);

        User::create($validated);

        return redirect()
            ->route('pengaturan.pengguna')
            ->with('status', 'Pengguna berhasil ditambahkan.');
    }

    public function edit(User $user): View
    {
        return view('pengaturan.pengguna.edit', [
            'user' => $user,
            'roles' => self::ROLES,
        ]);
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user)],
            'role' => ['required', Rule::in(array_keys(self::ROLES))],
        ]);

        $user->update($validated);

        return redirect()
            ->route('pengaturan.pengguna')
            ->with('status', 'Pengguna berhasil diperbarui.');
    }

    public function resetPassword(User $user): RedirectResponse
    {
        $user->update([
            'password' => 'password123',
        ]);

        return redirect()
            ->route('pengaturan.pengguna')
            ->with('status', "Password {$user->name} berhasil direset ke password123.");
    }
}
