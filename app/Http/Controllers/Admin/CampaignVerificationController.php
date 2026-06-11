<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCampaignRequest;
use App\Http\Requests\UpdateCampaignRequest;
use App\Http\Requests\VerifyCampaignRequest;
use App\Models\Campaign;
use App\Models\CampaignCategory;
use App\Repositories\CampaignRepository;
use App\Services\CampaignService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CampaignVerificationController extends Controller
{
    public function __construct(private CampaignRepository $repo, private CampaignService $service) {}

    public function index(): View
    {
        return view('admin.campaigns.index', ['campaigns' => $this->repo->dashboardList()]);
    }

    public function create(): View
    {
        return view('fundraiser.campaigns.form', [
            'campaign' => new Campaign(['status' => 'active']),
            'categories' => CampaignCategory::orderBy('name')->get(),
            'adminMode' => true,
        ]);
    }

    public function store(StoreCampaignRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['status'] = $data['status'] ?? 'active';
        $campaign = $this->service->store($data, $request->user()->id);

        if (($data['status'] ?? null) === 'active') {
            $campaign->update(['verified_by' => $request->user()->id, 'verified_at' => now()]);
        }

        return redirect()->route('admin.campaigns.index')->with('success', 'Campaign admin berhasil dibuat.');
    }

    public function edit(Campaign $campaign): View
    {
        return view('fundraiser.campaigns.form', [
            'campaign' => $campaign,
            'categories' => CampaignCategory::orderBy('name')->get(),
            'adminMode' => true,
        ]);
    }

    public function update(UpdateCampaignRequest $request, Campaign $campaign): RedirectResponse
    {
        $this->service->update($campaign, $request->validated());

        return redirect()->route('admin.campaigns.index')->with('success', 'Campaign berhasil diperbarui.');
    }

    public function destroy(Campaign $campaign): RedirectResponse
    {
        $campaign->delete();

        return back()->with('success', 'Campaign berhasil dihapus.');
    }

    public function verify(VerifyCampaignRequest $request, Campaign $campaign): RedirectResponse
    {
        $this->service->verify($campaign, $request->validated(), $request->user()->id, $request->ip(), $request->userAgent());

        return back()->with('success', 'Status campaign diperbarui.');
    }
}
