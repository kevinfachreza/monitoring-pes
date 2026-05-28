<?php

namespace App\Http\Controllers;

use App\Models\MonitoringForm;
use App\Models\Negara;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class FormMonitoringController extends Controller
{
    private const TYPES = [
        'wisman' => 'Wisman',
        'non' => 'Non Wisman',
    ];

    public function index(Request $request): View
    {
        $selectedUserId = (int) $request->query('user_id', $request->user()->id);

        $forms = MonitoringForm::query()
            ->with(['negara', 'user'])
            ->when($selectedUserId, fn ($query) => $query->where('user_id', $selectedUserId))
            ->when($request->filled('date_from'), fn ($query) => $query->whereDate('tgl_form', '>=', $request->query('date_from')))
            ->when($request->filled('date_to'), fn ($query) => $query->whereDate('tgl_form', '<=', $request->query('date_to')))
            ->latest('tgl_form')
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('form-monitoring.index', [
            'forms' => $forms,
            'users' => User::query()->orderBy('name')->get(),
            'types' => self::TYPES,
            'filters' => [
                'user_id' => $selectedUserId,
                'date_from' => $request->query('date_from'),
                'date_to' => $request->query('date_to'),
            ],
        ]);
    }

    public function create(): View
    {
        return view('form-monitoring.create', [
            'negaras' => Negara::query()->orderBy('nama')->get(),
            'types' => self::TYPES,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'tgl_form' => ['required', 'date'],
            'negara_id' => ['required', 'exists:negaras,id'],
            'jenis' => ['required', Rule::in(array_keys(self::TYPES))],
            'file' => ['required', 'file', 'max:10240'],
        ]);

        $path = $request->file('file')->store('form-monitoring', 'public');

        MonitoringForm::create([
            'user_id' => $request->user()->id,
            'tgl_form' => $validated['tgl_form'],
            'negara_id' => $validated['negara_id'],
            'jenis' => $validated['jenis'],
            'file_upload_path' => $path,
        ]);

        return redirect()
            ->route('form.index')
            ->with('status', 'Form monitoring berhasil dibuat.');
    }

    public function edit(MonitoringForm $form): View
    {
        return view('form-monitoring.edit', [
            'form' => $form,
            'negaras' => Negara::query()->orderBy('nama')->get(),
            'types' => self::TYPES,
        ]);
    }

    public function update(Request $request, MonitoringForm $form): RedirectResponse
    {
        $validated = $request->validate([
            'tgl_form' => ['required', 'date'],
            'negara_id' => ['required', 'exists:negaras,id'],
            'jenis' => ['required', Rule::in(array_keys(self::TYPES))],
            'file' => ['nullable', 'file', 'max:10240'],
        ]);

        $payload = [
            'tgl_form' => $validated['tgl_form'],
            'negara_id' => $validated['negara_id'],
            'jenis' => $validated['jenis'],
        ];

        if ($request->hasFile('file')) {
            if ($form->file_upload_path) {
                Storage::disk('public')->delete($form->file_upload_path);
            }

            $payload['file_upload_path'] = $request->file('file')->store('form-monitoring', 'public');
        }

        $form->update($payload);

        return redirect()
            ->route('form.index')
            ->with('status', 'Form monitoring berhasil diperbarui.');
    }

    public function destroy(MonitoringForm $form): RedirectResponse
    {
        if ($form->file_upload_path) {
            Storage::disk('public')->delete($form->file_upload_path);
        }

        $form->delete();

        return redirect()
            ->route('form.index')
            ->with('status', 'Form monitoring berhasil dihapus.');
    }

    public function download(MonitoringForm $form): StreamedResponse|RedirectResponse
    {
        if (! $form->file_upload_path || ! Storage::disk('public')->exists($form->file_upload_path)) {
            return redirect()
                ->route('form.index')
                ->with('status', 'File tidak ditemukan.');
        }

        return Storage::disk('public')->download($form->file_upload_path);
    }
}
