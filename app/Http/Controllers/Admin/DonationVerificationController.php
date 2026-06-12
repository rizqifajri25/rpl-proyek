<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\VerifyDonationRequest;
use App\Models\Donation;
use App\Repositories\DonationRepository;
use App\Services\CertificateService;
use App\Services\DonationService;

class DonationVerificationController extends Controller
{
    public function __construct(
        private DonationRepository $repo,
        private DonationService $service,
        private CertificateService $certificates
    ) {}

    public function index()
    {
        $totalDonationsCount = Donation::where('status', 'verified')->count();
        $totalDonationsAmount = Donation::where('status', 'verified')->sum('amount');
        $pendingDonationsCount = Donation::where('status', 'waiting')->count();
        $pendingDonationsAmount = Donation::where('status', 'waiting')->sum('amount');

        return view('admin.donations.index', [
            'donations' => $this->repo->pending(),
            'totalDonationsCount' => $totalDonationsCount,
            'totalDonationsAmount' => $totalDonationsAmount,
            'pendingDonationsCount' => $pendingDonationsCount,
            'pendingDonationsAmount' => $pendingDonationsAmount,
        ]);
    }

    public function verify(VerifyDonationRequest $request, Donation $donation)
    {
        $this->service->verify($donation, $request->validated(), $request->user()->id, $request->ip(), $request->userAgent());
        
        if ($request->action === 'approve') {
            $this->certificates->issue($donation->fresh(['campaign', 'certificate']));
        }
        
        return back()->with('success', 'Status donasi diperbarui.');
    }
}
