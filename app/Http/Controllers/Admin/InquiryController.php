<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\InquiryRequest;
use App\Models\AdmissionPath;
use App\Models\Inquiry;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class InquiryController extends Controller
{
    /**
     * Display a listing of inquiries with search and status filter.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $status = (string) $request->query('status', '');

        $inquiries = Inquiry::query()
            ->with('admissionPath')
            ->when($search !== '', function (Builder $query) use ($search): void {
                $pattern = "%{$search}%";

                $query->where(function (Builder $subQuery) use ($pattern): void {
                    $subQuery
                        ->whereLike('name', $pattern)
                        ->orWhereLike('email', $pattern);
                });
            })
            ->when(in_array($status, Inquiry::STATUSES, true), function (Builder $query) use ($status): void {
                $query->where('status', $status);
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.inquiries.index', [
            'inquiries' => $inquiries,
            'search' => $search,
            'status' => in_array($status, Inquiry::STATUSES, true) ? $status : '',
            'totalAll' => Inquiry::query()->count(),
        ]);
    }

    /**
     * Show the form for creating a new inquiry.
     */
    public function create(): View
    {
        return view('admin.inquiries.create', [
            'admissionPaths' => AdmissionPath::query()->orderBy('name')->get(),
            'studyPrograms' => config('pmb.study_programs', []),
        ]);
    }

    /**
     * Store a newly created inquiry in storage.
     */
    public function store(InquiryRequest $request): RedirectResponse
    {
        Inquiry::create($request->validated());

        return redirect()
            ->route('admin.inquiries.index')
            ->with('success', 'Data peminat berhasil ditambahkan.');
    }

    /**
     * Display the specified inquiry.
     */
    public function show(Inquiry $inquiry): View
    {
        $inquiry->load('admissionPath');

        return view('admin.inquiries.show', [
            'inquiry' => $inquiry,
        ]);
    }

    /**
     * Show the form for editing the specified inquiry.
     */
    public function edit(Inquiry $inquiry): View
    {
        return view('admin.inquiries.edit', [
            'inquiry' => $inquiry,
            'admissionPaths' => AdmissionPath::query()->orderBy('name')->get(),
            'studyPrograms' => config('pmb.study_programs', []),
        ]);
    }

    /**
     * Update the specified inquiry in storage.
     */
    public function update(InquiryRequest $request, Inquiry $inquiry): RedirectResponse
    {
        $inquiry->update($request->validated());

        return redirect()
            ->route('admin.inquiries.index')
            ->with('success', 'Perubahan data peminat berhasil disimpan.');
    }

    /**
     * Remove the specified inquiry from storage.
     */
    public function destroy(Inquiry $inquiry): RedirectResponse
    {
        $inquiry->delete();

        return redirect()
            ->route('admin.inquiries.index')
            ->with('success', 'Data peminat berhasil dihapus.');
    }
}
