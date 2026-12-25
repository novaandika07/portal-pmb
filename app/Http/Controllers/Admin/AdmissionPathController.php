<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\AdmissionPathRequest;
use App\Models\AdmissionPath;
use Illuminate\Contracts\View\View;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;

class AdmissionPathController extends Controller
{
    /**
     * Display a listing of admission paths.
     */
    public function index(): View
    {
        $admissionPaths = AdmissionPath::query()
            ->withCount('inquiries')
            ->orderByDesc('is_active')
            ->orderBy('start_date')
            ->orderBy('name')
            ->paginate(10);

        $allPaths = AdmissionPath::query()->get();

        $summary = [
            'total' => $allPaths->count(),
            'open' => $allPaths->filter(
                fn (AdmissionPath $path): bool => $path->is_active && $path->status === AdmissionPath::STATUS_OPEN,
            )->count(),
            'quota' => (int) $allPaths->where('is_active', true)->sum('quota'),
        ];

        return view('admin.admission-paths.index', [
            'admissionPaths' => $admissionPaths,
            'summary' => $summary,
        ]);
    }

    /**
     * Show the form for creating a new admission path.
     */
    public function create(): View
    {
        return view('admin.admission-paths.create');
    }

    /**
     * Store a newly created admission path in storage.
     */
    public function store(AdmissionPathRequest $request): RedirectResponse
    {
        AdmissionPath::create($request->validated());

        return redirect()
            ->route('admin.admission-paths.index')
            ->with('success', 'Jalur seleksi berhasil ditambahkan.');
    }

    /**
     * Display the specified admission path.
     */
    public function show(AdmissionPath $admissionPath): View
    {
        $admissionPath->loadCount('inquiries');

        return view('admin.admission-paths.show', [
            'admissionPath' => $admissionPath,
        ]);
    }

    /**
     * Show the form for editing the specified admission path.
     */
    public function edit(AdmissionPath $admissionPath): View
    {
        return view('admin.admission-paths.edit', [
            'admissionPath' => $admissionPath,
        ]);
    }

    /**
     * Update the specified admission path in storage.
     */
    public function update(AdmissionPathRequest $request, AdmissionPath $admissionPath): RedirectResponse
    {
        $admissionPath->update($request->validated());

        return redirect()
            ->route('admin.admission-paths.index')
            ->with('success', 'Perubahan jalur seleksi berhasil disimpan.');
    }

    /**
     * Remove the specified admission path from storage.
     */
    public function destroy(AdmissionPath $admissionPath): RedirectResponse
    {
        if ($admissionPath->inquiries()->exists()) {
            return redirect()
                ->route('admin.admission-paths.index')
                ->with('error', 'Jalur seleksi tidak dapat dihapus karena sudah memiliki peminat. Nonaktifkan jalur ini sebagai gantinya.');
        }

        try {
            $admissionPath->delete();
        } catch (QueryException) {
            return redirect()
                ->route('admin.admission-paths.index')
                ->with('error', 'Jalur seleksi gagal dihapus karena masih terkait dengan data peminat.');
        }

        return redirect()
            ->route('admin.admission-paths.index')
            ->with('success', 'Jalur seleksi berhasil dihapus.');
    }
}
