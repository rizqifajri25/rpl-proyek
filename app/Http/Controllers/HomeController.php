<?php
namespace App\Http\Controllers;

use App\Models\Campaign;
use App\Models\CampaignCategory;
use App\Repositories\CampaignRepository;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function __construct(private CampaignRepository $campaigns) {}

    public function __invoke(Request $request)
    {
        $campaigns = Campaign::query()
            ->with(['category', 'fundraiser'])
            ->withCount(['donations as verified_donations_count' => fn($q) => $q->where('status', 'verified')])
            ->where('status', 'active')
            ->when($request->q, fn($q, $s) => $q->where('title', 'like', "%{$s}%"))
            ->when($request->category, fn($q, $c) => $q->whereHas('category', fn($cat) => $cat->where('slug', $c)))
            ->latest()
            ->limit(6)
            ->get();

        return view('user.home', [
            'campaigns'    => $campaigns,
            'categories'   => CampaignCategory::orderBy('name')->get(),
            'stats'        => [
                'campaigns'     => Campaign::where('status', 'active')->count(),
                'collected'     => Campaign::sum('collected_amount'),
                'beneficiaries' => Campaign::whereIn('status', ['active', 'completed'])->count(),
            ],
        ]);
    }
}
