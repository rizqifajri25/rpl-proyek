<?php
namespace App\Http\Controllers;

use App\Http\Requests\StoreDonationRequest;
use App\Models\Campaign;
use App\Models\CampaignCategory;
use App\Repositories\CampaignRepository;
use App\Services\DonationService;
use Illuminate\Http\Request;

class CampaignController extends Controller
{
    public function __construct(
        private CampaignRepository $campaigns,
        private DonationService $donations
    ) {}

    public function index(Request $request)
    {
        return app(HomeController::class)($request);
    }

    public function allCampaigns(Request $request)
    {
        $campaigns = Campaign::query()
            ->with(['category', 'fundraiser'])
            ->withCount(['donations as verified_donations_count' => fn($q) => $q->where('status', 'verified')])
            ->where('status', 'active')
            ->when($request->q, fn($q, $s) => $q->where('title', 'like', "%{$s}%"))
            ->when($request->category, fn($q, $c) => $q->whereHas('category', fn($cat) => $cat->where('slug', $c)))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        $categories = CampaignCategory::orderBy('name')->get();

        return view('user.all-campaigns', compact('campaigns', 'categories'));
    }

    public function show(string $slug)
    {
        return view('campaigns.show', [
            'campaign' => $this->campaigns->findBySlug($slug)
        ]);
    }

    public function donate(StoreDonationRequest $request, Campaign $campaign)
    {
        abort_unless($campaign->status === 'active', 403);
        $this->donations->store($campaign, $request->validated(), $request->user()?->id);
        return back()->with('success', 'Donasi diterima. Admin akan memverifikasi bukti transfer Anda.');
    }
    public function detail_penggalangan(string $slug)
    {
        $campaign = Campaign::where('slug', $slug)->firstOrFail();
        return view('user.detail-penggalangan', compact('campaign'));
    }

    public function donasi(Request $request, string $slug)
    {
        $campaign = Campaign::where('slug', $slug)->firstOrFail();
        return view('user.donasi', compact('campaign'));
    }
    }
