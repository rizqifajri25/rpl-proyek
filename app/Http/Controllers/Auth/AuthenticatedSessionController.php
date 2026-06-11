<?php
 
namespace App\Http\Controllers\Auth;
 
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
 
class AuthenticatedSessionController extends Controller
{
    /**
     * Tampilkan halaman login USER (bukan admin).
     */
    public function create()
    {
        return view('auth.login');
    }
 
    /**
     * Proses login user — donor atau fundraiser.
     * Admin yang nyasar ke sini diarahkan ke /admin/login.
     */
    public function store(Request $request)
    {
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);
 
        if (!Auth::attempt($credentials, $request->boolean('remember'))) {
            throw ValidationException::withMessages([
                'email' => 'Kredensial tidak valid.',
            ]);
        }
 
        // Admin yang login lewat halaman user diarahkan ke admin panel
        if (Auth::user()->role?->slug === 'admin') {
            Auth::logout();
            $request->session()->invalidate();
            throw ValidationException::withMessages([
                'email' => 'Akun admin? Silakan login melalui halaman admin.',
            ]);
        }
 
        $request->session()->regenerate();
 
        return redirect()->intended(route('dashboard'));
    }
 
    /**
     * Logout user — kembali ke halaman utama.
     */
    public function destroy(Request $request)
    {
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
 
        return redirect('/');
    }
}
 