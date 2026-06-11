<?php
 
namespace App\Http\Controllers;
 
use App\Models\Campaign;
use App\Models\Donation;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
 
class DashboardController extends Controller
{
    public function __invoke(): View|RedirectResponse
    {
        $user = request()->user();
 
        return match ($user->role?->slug) {
 
            'fundraiser' => view('fundraiser.dashboard', [
                'campaigns' => Campaign::where('fundraiser_id', $user->id)
                    ->withCount('donations')
                    ->latest()
                    ->get(),
            ]),
 
            // Donor diarahkan ke halaman riwayat donasi (layout user)
            default => view('user.history', [
                'donations' => Donation::with(['campaign', 'proof', 'certificate'])
                    ->where('donor_id', $user->id)
                    ->latest()
                    ->paginate(10),
            ]),
        };
    }
}