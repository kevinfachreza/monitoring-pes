<?php

namespace App\Http\Controllers\Pengaturan;

use App\Http\Controllers\Controller;
use App\Models\Kawasan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class KawasanController extends Controller
{
    public function index(): View
    {
        return view('pengaturan.kawasan.index', [
            'kawasans' => Kawasan::query()->orderBy('nama')->paginate(10),
        ]);
    }

    public function create(): View
    {
        return view('pengaturan.kawasan.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama' => ['required', 'array'],
            'nama.*' => ['nullable', 'string', 'max:255'],
        ]);

        $names = collect($validated['nama'])
            ->map(fn ($name) => trim((string) $name))
            ->filter()
            ->unique(fn ($name) => mb_strtolower($name))
            ->values();

        if ($names->isEmpty()) {
            return back()
                ->withErrors(['nama' => 'Minimal satu nama kawasan harus diisi.'])
                ->withInput();
        }

        $names->each(fn ($name) => Kawasan::firstOrCreate(['nama' => $name]));

        return redirect()
            ->route('pengaturan.kawasan')
            ->with('status', "{$names->count()} kawasan berhasil disimpan.");
    }

    public function edit(Kawasan $kawasan): View
    {
        return view('pengaturan.kawasan.edit', [
            'kawasan' => $kawasan,
        ]);
    }

    public function update(Request $request, Kawasan $kawasan): RedirectResponse
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255', Rule::unique('kawasans', 'nama')->ignore($kawasan)],
        ]);

        $kawasan->update([
            'nama' => trim($validated['nama']),
        ]);

        return redirect()
            ->route('pengaturan.kawasan')
            ->with('status', 'Kawasan berhasil diperbarui.');
    }

    public function destroy(Kawasan $kawasan): RedirectResponse
    {
        $kawasan->delete();

        return redirect()
            ->route('pengaturan.kawasan')
            ->with('status', 'Kawasan berhasil dihapus.');
    }
}
