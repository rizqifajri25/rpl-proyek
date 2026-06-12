<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Campaign;
use App\Models\Donation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class DonationReportController extends Controller
{
    public function index(Request $request)
    {
        $campaigns = Campaign::orderBy('title')->get();

        $query = Donation::with(['campaign', 'proof'])->latest();

        if ($request->filled('campaign_id')) {
            $query->where('campaign_id', $request->input('campaign_id'));
        }

        $donations = $query->paginate(20)->withQueryString();

        return view('admin.reports.index', compact('campaigns', 'donations'));
    }

    public function destroy(Donation $donation)
    {
        DB::transaction(function () use ($donation) {
            // Decrement campaign collected amount if the donation was verified
            if ($donation->status === 'verified') {
                $donation->campaign()->decrement('collected_amount', $donation->amount);
            }

            // Clean up proof file from storage
            if ($donation->proof && $donation->proof->file_path) {
                if (str_starts_with($donation->proof->file_path, 'donation-proofs/')) {
                    Storage::disk('public')->delete($donation->proof->file_path);
                }
            }

            $donation->delete();
        });

        return back()->with('success', 'Riwayat donasi berhasil dihapus.');
    }
}
