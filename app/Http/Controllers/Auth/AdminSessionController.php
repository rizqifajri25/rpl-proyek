<?php
 
namespace App\Http\Controllers\Auth;
 
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
 
class AdminSessionController extends Controller
{
    /**
     * Tampilkan halaman login admin (tampilan berbeda dari login user).
     */
    public function create()
    {
        return view('admin.login');
    }
 
    /**
     * Proses login admin — cek role admin, tolak kalau bukan.
     */
    public function store(Request $request)
    {
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);
 
        if (!Auth::attempt($credentials, $request->boolean('remember'))) {
            throw ValidationException::withMessages([
                'email' => 'Email atau password salah.',
            ]);
        }
 
        // Kalau bukan admin, logout langsung dan tolak
        if (Auth::user()->role?->slug !== 'admin') {
            Auth::logout();
            $request->session()->invalidate();
            throw ValidationException::withMessages([
                'email' => 'Akun ini tidak memiliki akses admin.',
            ]);
        }
 
        $request->session()->regenerate();
 
        return redirect()->route('admin.dashboard');
    }
 
    /**
     * Logout admin — kembali ke halaman login admin (bukan login user).
     */
    public function destroy(Request $request)
    {
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
 
        return redirect()->route('admin.login');
    }
}