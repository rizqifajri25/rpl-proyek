<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Donation;
use Illuminate\Http\Request;

class DonorController extends Controller
{
    /**
     * Halaman profil donor — menampilkan ringkasan donasi.
     */
    public function profile()
    {
        $user = auth()->user();

        $donations = Donation::where('donor_id', $user->id)
            ->with('campaign')
            ->latest()
            ->get();

        return view('user.profile', [
            'totalDonations'    => $donations->count(),
            'verifiedDonations' => $donations->where('status', 'verified')->count(),
            'totalAmount'       => $donations->where('status', 'verified')->sum('amount'),
            'recentDonations'   => $donations->take(5),
        ]);
    }

    /**
     * Halaman riwayat donasi — bisa difilter per status.
     */
    public function history(Request $request)
    {
        $query = Donation::where('donor_id', auth()->id())
            ->with(['campaign', 'proof', 'certificate'])
            ->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        return view('user.history', [
            'donations' => $query->paginate(10)->withQueryString(),
        ]);
    }

    /**
     * Halaman pengaturan akun donor.
     */
    public function settings()
    {
        return view('user.settings');
    }
}
