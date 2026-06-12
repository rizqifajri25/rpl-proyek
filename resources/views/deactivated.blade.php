<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Akun Dinonaktifkan | Sumsel Peduli</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-100 flex items-center justify-center min-h-screen text-slate-800 p-4">
    <div class="max-w-md w-full bg-white rounded-2xl border border-slate-200 shadow-xl p-8">
        <div class="text-center">
            <!-- Warning Sign -->
            <div class="mx-auto flex items-center justify-center h-16 w-16 rounded-full bg-red-100 text-red-600 mb-4">
                <svg class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                </svg>
            </div>
            
            <h1 class="text-2xl font-extrabold text-slate-900">Akun Dinonaktifkan</h1>
            <p class="mt-2 text-sm text-slate-500">Akses ke akun Anda telah dibatasi sementara oleh administrator.</p>
        </div>

        @if(session('success'))
            <div class="mt-6 rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-emerald-800 text-sm">
                {{ session('success') }}
            </div>
        @endif

        <div class="mt-6 space-y-4">
            <!-- Details Block -->
            <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4 text-sm space-y-2">
                <div>
                    <span class="font-bold text-slate-700">Alasan Penonaktifan:</span>
                    <p class="text-slate-600 mt-1">{{ $user->deactivated_reason ?: 'Tidak ada alasan spesifik.' }}</p>
                </div>
                <hr class="border-slate-200">
                <div>
                    <span class="font-bold text-slate-700">Durasi:</span>
                    <p class="text-slate-600 mt-1 font-semibold text-red-600">{{ $user->deactivation_duration ?: 'Selamanya / Sampai diaktifkan kembali' }}</p>
                </div>
            </div>

            <!-- Appeal Actions -->
            @if($user->appeal_status === 'pending')
                <div class="rounded-2xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-800 space-y-2">
                    <p class="font-bold">Banding Sedang Ditinjau</p>
                    <p>Permintaan banding Anda telah terkirim dan sedang ditinjau oleh Admin Yayasan. Harap periksa secara berkala.</p>
                    <p class="text-xs text-amber-600 mt-1 italic">"{{ $user->appeal_reason }}"</p>
                </div>
            @else
                <div class="border-t border-slate-100 pt-4">
                    <h2 class="text-lg font-bold text-slate-900 mb-2">Ajukan Banding</h2>
                    
                    @if($user->appeal_status === 'rejected')
                        <div class="mb-3 rounded-xl border border-red-200 bg-red-50 p-3 text-red-800 text-xs font-semibold">
                            Banding sebelumnya ditolak. Anda dapat mencoba mengirimkan alasan banding baru di bawah ini.
                        </div>
                    @endif

                    <form method="post" action="{{ route('deactivated.appeal') }}" class="space-y-3">
                        @csrf
                        <div>
                            <label for="appeal_reason" class="sr-only">Alasan Banding</label>
                            <textarea id="appeal_reason" name="appeal_reason" class="input h-28" placeholder="Tuliskan alasan mengapa akun Anda layak untuk diaktifkan kembali..." required></textarea>
                            @error('appeal_reason')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        <button type="submit" class="btn-primary w-full">Kirim Alasan Banding</button>
                    </form>
                </div>
            @endif
            
            <!-- Logout Action -->
            <div class="border-t border-slate-100 pt-4 text-center">
                <form method="post" action="{{ $user->isRole('admin') ? route('admin.logout') : route('logout') }}">
                    @csrf
                    <button type="submit" class="text-sm font-semibold text-slate-500 hover:text-slate-700 underline focus:outline-none">
                        Keluar dari Akun (Logout)
                    </button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
