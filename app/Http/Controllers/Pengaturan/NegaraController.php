<?php

namespace App\Http\Controllers\Pengaturan;

use App\Http\Controllers\Controller;
use App\Models\Kawasan;
use App\Models\Negara;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class NegaraController extends Controller
{
    public function index(): View
    {
        return view('pengaturan.negara.index', [
            'negaras' => Negara::query()
                ->with('kawasan')
                ->orderBy('nama')
                ->paginate(10),
        ]);
    }

    public function create(): View
    {
        return view('pengaturan.negara.create', [
            'kawasans' => Kawasan::query()->orderBy('nama')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama' => ['required', 'array'],
            'nama.*' => ['nullable', 'string', 'max:255'],
            'kawasan_id' => ['required', 'array'],
            'kawasan_id.*' => ['nullable', 'exists:kawasans,id'],
        ]);

        $rows = collect($validated['nama'])
            ->map(function ($name, $index) use ($validated) {
                return [
                    'nama' => trim((string) $name),
                    'kawasan_id' => $validated['kawasan_id'][$index] ?? null,
                ];
            })
            ->filter(fn ($row) => $row['nama'] !== '' && filled($row['kawasan_id']))
            ->unique(fn ($row) => $row['kawasan_id'].'|'.mb_strtolower($row['nama']))
            ->values();

        if ($rows->isEmpty()) {
            return back()
                ->withErrors(['nama' => 'Minimal satu nama negara dan kawasan harus diisi.'])
                ->withInput();
        }

        $rows->each(fn ($row) => Negara::firstOrCreate($row));

        return redirect()
            ->route('pengaturan.negara')
            ->with('status', "{$rows->count()} negara berhasil disimpan.");
    }

    public function edit(Negara $negara): View
    {
        return view('pengaturan.negara.edit', [
            'negara' => $negara,
            'kawasans' => Kawasan::query()->orderBy('nama')->get(),
        ]);
    }

    public function update(Request $request, Negara $negara): RedirectResponse
    {
        $validated = $request->validate([
            'nama' => [
                'required',
                'string',
                'max:255',
                Rule::unique('negaras', 'nama')
                    ->where('kawasan_id', $request->input('kawasan_id'))
                    ->ignore($negara),
            ],
            'kawasan_id' => ['required', 'exists:kawasans,id'],
        ]);

        $negara->update([
            'nama' => trim($validated['nama']),
            'kawasan_id' => $validated['kawasan_id'],
        ]);

        return redirect()
            ->route('pengaturan.negara')
            ->with('status', 'Negara berhasil diperbarui.');
    }

    public function destroy(Negara $negara): RedirectResponse
    {
        $negara->delete();

        return redirect()
            ->route('pengaturan.negara')
            ->with('status', 'Negara berhasil dihapus.');
    }
}
