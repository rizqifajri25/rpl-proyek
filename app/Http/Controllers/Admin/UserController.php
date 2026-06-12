<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        $users = User::with('role')
            ->where('id', '!=', auth()->id())
            ->orderBy('name')
            ->paginate(20);

        return view('admin.users.index', compact('users'));
    }

    public function activate(User $user)
    {
        $user->update([
            'is_active' => true,
            'deactivated_reason' => null,
            'deactivation_duration' => null,
            'appeal_reason' => null,
            'appeal_status' => 'none',
        ]);

        return back()->with('success', "Akun {$user->name} berhasil diaktifkan kembali.");
    }

    public function deactivate(Request $request, User $user)
    {
        $request->validate([
            'deactivated_reason' => 'required|string|max:1000',
            'deactivation_duration' => 'required|string|max:255',
        ]);

        $user->update([
            'is_active' => false,
            'deactivated_reason' => $request->input('deactivated_reason'),
            'deactivation_duration' => $request->input('deactivation_duration'),
            'appeal_reason' => null,
            'appeal_status' => 'none',
        ]);

        return back()->with('success', "Akun {$user->name} berhasil dinonaktifkan.");
    }

    public function approveAppeal(User $user)
    {
        $user->update([
            'is_active' => true,
            'deactivated_reason' => null,
            'deactivation_duration' => null,
            'appeal_reason' => null,
            'appeal_status' => 'none', // Reset to none since they are now active
        ]);

        return back()->with('success', "Banding disetujui. Akun {$user->name} telah aktif kembali.");
    }

    public function rejectAppeal(User $user)
    {
        $user->update([
            'appeal_status' => 'rejected',
        ]);

        return back()->with('success', "Banding untuk {$user->name} telah ditolak.");
    }

    public function destroy(User $user)
    {
        $user->delete();
        return back()->with('success', "Akun {$user->name} berhasil dihapus permanen.");
    }

    public function deactivatedScreen()
    {
        $user = auth()->user();

        // If user is actually active, redirect them away
        if ($user && $user->is_active) {
            return redirect()->route('dashboard');
        }

        return view('deactivated', compact('user'));
    }

    public function submitAppeal(Request $request)
    {
        $user = auth()->user();
        if ($user->is_active) {
            return redirect()->route('dashboard');
        }

        $request->validate([
            'appeal_reason' => 'required|string|max:2000',
        ]);

        $user->update([
            'appeal_reason' => $request->input('appeal_reason'),
            'appeal_status' => 'pending',
        ]);

        return back()->with('success', 'Banding Anda berhasil dikirim. Harap tunggu verifikasi admin.');
    }
}
