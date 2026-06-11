<?php

namespace App\Http\Controllers;

use App\Models\Certificate;
use App\Models\Donation;
use App\Services\CertificateService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class CertificateController extends Controller
{
    public function index(): View
    {
        return view('admin.certificates.index', [
            'certificates' => Certificate::with(['donation.campaign'])->latest()->paginate(15),
            'verifiedWithoutCertificate' => Donation::with('campaign')
                ->where('status', 'verified')
                ->whereDoesntHave('certificate')
                ->latest()
                ->paginate(10, ['*'], 'donations_page'),
        ]);
    }

    public function download(Certificate $certificate)
    {
        abort_unless($certificate->donation->donor_id === request()->user()->id || request()->user()->isRole('admin'), 403);

        return Storage::disk('public')->download($certificate->pdf_path);
    }

    public function regenerate(Certificate $certificate, CertificateService $service): RedirectResponse
    {
        abort_unless(request()->user()->isRole('admin'), 403);

        $donation = $certificate->donation()->with('campaign')->firstOrFail();

        if (Storage::disk('public')->exists($certificate->pdf_path)) {
            Storage::disk('public')->delete($certificate->pdf_path);
        }

        $certificate->delete();
        $service->issue($donation);

        return back()->with('success', 'Sertifikat berhasil dibuat ulang.');
    }

    public function generate(Donation $donation, CertificateService $service): RedirectResponse
    {
        abort_unless(request()->user()->isRole('admin'), 403);

        $service->issue($donation->load(['campaign', 'certificate']));

        return back()->with('success', 'Sertifikat berhasil dibuat.');
    }

    public function email(Certificate $certificate, CertificateService $service): RedirectResponse
    {
        abort_unless(request()->user()->isRole('admin'), 403);
        $service->email($certificate);

        return back()->with('success', 'Sertifikat dikirim melalui email.');
    }
}
