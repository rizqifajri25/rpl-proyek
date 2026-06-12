@extends('layouts.app')

@section('page-title', 'Pengelolaan Pengguna')

@section('content')
<div class="mb-6">
    <h1 class="text-3xl font-extrabold text-slate-900">Pengelolaan Pengguna</h1>
    <p class="text-sm text-slate-500">Kelola status keaktifan, peran, banding akun, dan penghapusan akun donatur dan fundraiser.</p>
</div>

@if(session('success'))
    <div class="mb-6 rounded-2xl border border-emerald-200 bg-emerald-50 p-4 text-emerald-800">
        {{ session('success') }}
    </div>
@endif

<div class="card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="border-b border-slate-200 bg-slate-50 text-slate-600 font-semibold uppercase">
                <tr>
                    <th class="px-6 py-4">Profil Pengguna</th>
                    <th class="px-6 py-4">Peran</th>
                    <th class="px-6 py-4">Status</th>
                    <th class="px-6 py-4">Detail Nonaktif & Banding</th>
                    <th class="px-6 py-4 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($users as $user)
                    <tr class="hover:bg-slate-50/70">
                        <td class="px-6 py-4">
                            <div class="font-bold text-slate-900">{{ $user->name }}</div>
                            <div class="text-xs text-slate-500">{{ $user->email }}</div>
                            <div class="text-xs text-slate-400 mt-0.5">{{ $user->phone ?: '-' }}</div>
                        </td>
                        <td class="px-6 py-4">
                            @if($user->isRole('admin'))
                                <span class="badge bg-purple-100 text-purple-700">Admin Yayasan</span>
                            @elseif($user->isRole('fundraiser'))
                                <span class="badge bg-blue-100 text-blue-700">Fundraiser</span>
                            @else
                                <span class="badge bg-slate-100 text-slate-700">Donatur</span>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            @if($user->is_active)
                                <span class="badge bg-emerald-100 text-emerald-700">Aktif</span>
                            @else
                                <span class="badge bg-red-100 text-red-700">Nonaktif</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 max-w-xs">
                            @if(!$user->is_active)
                                <div class="text-xs space-y-1">
                                    <p class="text-slate-600"><span class="font-bold">Alasan:</span> {{ $user->deactivated_reason }}</p>
                                    <p class="text-slate-600"><span class="font-bold">Durasi:</span> {{ $user->deactivation_duration }}</p>
                                </div>
                                
                                @if($user->appeal_status === 'pending')
                                    <div class="mt-2 p-3 border border-amber-200 bg-amber-50 rounded-xl text-xs text-amber-800">
                                        <p class="font-bold mb-1">Mengajukan Banding:</p>
                                        <p class="italic mb-2">"{{ $user->appeal_reason }}"</p>
                                        <div class="flex gap-2">
                                            <form method="post" action="{{ route('admin.users.appeal.approve', $user) }}">
                                                @csrf
                                                @method('patch')
                                                <button type="submit" class="bg-emerald-600 text-white rounded-lg px-2.5 py-1.5 font-bold hover:bg-emerald-700 transition text-[10px]">
                                                    Setujui
                                                </button>
                                            </form>
                                            <form method="post" action="{{ route('admin.users.appeal.reject', $user) }}">
                                                @csrf
                                                @method('patch')
                                                <button type="submit" class="bg-red-600 text-white rounded-lg px-2.5 py-1.5 font-bold hover:bg-red-700 transition text-[10px]">
                                                    Tolak
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                @elseif($user->appeal_status === 'rejected')
                                    <div class="mt-1.5 text-[11px] text-red-600 font-bold">
                                        Banding Sebelumnya Ditolak
                                    </div>
                                @endif
                            @else
                                <span class="text-slate-400 text-xs">-</span>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex flex-col items-center gap-2">
                                @if($user->is_active)
                                    <details class="group w-full max-w-[160px]">
                                        <summary class="btn-secondary text-xs cursor-pointer select-none text-center py-1.5 px-3 block">Nonaktifkan</summary>
                                        <form method="post" action="{{ route('admin.users.deactivate', $user) }}" class="mt-2 p-3 border border-slate-200 bg-slate-50 rounded-xl space-y-2 text-left w-full">
                                            @csrf
                                            @method('patch')
                                            <div>
                                                <label class="block text-[10px] font-semibold text-slate-500">Alasan</label>
                                                <input type="text" name="deactivated_reason" class="input py-1 px-2 text-xs" placeholder="Spamming / Pelanggaran" required>
                                            </div>
                                            <div>
                                                <label class="block text-[10px] font-semibold text-slate-500">Durasi</label>
                                                <input type="text" name="deactivation_duration" class="input py-1 px-2 text-xs" placeholder="7 hari / Selamanya" required>
                                            </div>
                                            <button type="submit" class="btn-primary py-1.5 px-3 text-xs w-full mt-1">Simpan</button>
                                        </form>
                                    </details>
                                @else
                                    <form method="post" action="{{ route('admin.users.activate', $user) }}" class="w-full max-w-[160px]">
                                        @csrf
                                        @method('patch')
                                        <button type="submit" class="btn-primary text-xs w-full py-1.5 px-3">
                                            Aktifkan
                                        </button>
                                    </form>
                                @endif

                                <form method="post" action="{{ route('admin.users.destroy', $user) }}" onsubmit="return confirm('Apakah Anda yakin ingin menghapus akun {{ $user->name }} secara permanen? Semua data campaign dan donasinya akan terhapus.')" class="w-full max-w-[160px]">
                                    @csrf
                                    @method('delete')
                                    <button type="submit" class="btn-secondary text-xs text-red-600 hover:bg-red-50 hover:text-red-700 w-full py-1.5 px-3">
                                        Hapus Akun
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-8 text-center text-slate-500">
                            Tidak ada pengguna lain terdaftar.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($users->hasPages())
        <div class="border-t border-slate-100 px-6 py-4 bg-slate-50">
            {{ $users->links() }}
        </div>
    @endif
</div>
@endsection
