<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePublicInquiryRequest;
use App\Models\AdmissionPath;
use App\Models\Inquiry;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class PublicController extends Controller
{
    /**
     * Display the public landing page.
     */
    public function home(): View
    {
        return view('public.home', [
            'studyPrograms' => config('pmb.study_programs', []),
        ]);
    }

    /**
     * Display active admission paths and the prospective student inquiry form.
     */
    public function admissionPaths(): View
    {
        $admissionPaths = AdmissionPath::query()
            ->active()
            ->orderBy('start_date')
            ->orderBy('name')
            ->get();

        $openAdmissionPaths = $admissionPaths
            ->filter(fn (AdmissionPath $path): bool => $path->status !== AdmissionPath::STATUS_CLOSED)
            ->values();

        return view('public.admission-paths', [
            'admissionPaths' => $admissionPaths,
            'openAdmissionPaths' => $openAdmissionPaths,
            'studyPrograms' => config('pmb.study_programs', []),
        ]);
    }

    /**
     * Store a new public inquiry from the admission paths page.
     */
    public function storeInquiry(StorePublicInquiryRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['status'] = Inquiry::STATUS_NEW;

        Inquiry::create($data);

        return redirect()
            ->to(route('admission-paths.index').'#form-minat')
            ->with('success', 'Terima kasih telah mendaftar minat di Nova Institut Technology. Data Anda sudah tercatat dan tim admisi kami akan segera menghubungi Anda.');
    }
}
