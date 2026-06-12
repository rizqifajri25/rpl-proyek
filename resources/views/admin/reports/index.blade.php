@extends('layouts.app')

@section('page-title', 'Laporan Riwayat Donasi')

@section('content')
<div class="mb-6">
    <h1 class="text-3xl font-extrabold text-slate-900">Laporan Riwayat Donasi</h1>
    <p class="text-sm text-slate-500">Lihat semua riwayat donasi dari seluruh campaign yang telah masuk, dengan opsi filtering dan hapus data.</p>
</div>

<!-- Filter Section -->
<div class="card mb-6">
    <form method="get" action="{{ route('admin.reports.index') }}" class="flex flex-col gap-4 md:flex-row md:items-end">
        <div class="flex-1">
            <label for="campaign_id" class="block text-sm font-semibold text-slate-700">Filter Berdasarkan Campaign</label>
            <select name="campaign_id" id="campaign_id" class="input mt-1" onchange="this.form.submit()">
                <option value="">-- Semua Campaign --</option>
                @foreach($campaigns as $campaign)
                    <option value="{{ $campaign->id }}" {{ request('campaign_id') == $campaign->id ? 'selected' : '' }}>
                        {{ $campaign->title }}
                    </option>
                @endforeach
            </select>
        </div>
        <div>
            <a href="{{ route('admin.reports.index') }}" class="btn-secondary block w-full text-center py-2 px-4">Reset Filter</a>
        </div>
    </form>
</div>

<!-- Donation History List -->
<div class="card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="border-b border-slate-200 bg-slate-50 text-slate-600 font-semibold uppercase">
                <tr>
                    <th class="px-6 py-4">Donatur</th>
                    <th class="px-6 py-4">Campaign</th>
                    <th class="px-6 py-4 text-center">Waktu Donasi</th>
                    <th class="px-6 py-4 text-right">Jumlah</th>
                    <th class="px-6 py-4 text-center">Status</th>
                    <th class="px-6 py-4 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($donations as $donation)
                    <tr class="hover:bg-slate-50/70">
                        <td class="px-6 py-4">
                            <div class="font-bold text-slate-900">{{ $donation->donor_name }}</div>
                            <div class="text-xs text-slate-500">{{ $donation->donor_email }}</div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="text-slate-700 max-w-xs truncate text-wrap" title="{{ $donation->campaign->title }}">
                                {{ $donation->campaign->title }}
                            </div>
                        </td>
                        <td class="px-6 py-4 text-center text-slate-500 whitespace-nowrap">
                            {{ $donation->created_at->format('d M Y H:i') }}
                        </td>
                        <td class="px-6 py-4 text-right font-extrabold text-emerald-700 whitespace-nowrap">
                            Rp {{ number_format($donation->amount, 0, ',', '.') }}
                        </td>
                        <td class="px-6 py-4 text-center">
                            @if($donation->status === 'verified')
                                <span class="badge bg-emerald-100 text-emerald-700">Verified</span>
                            @elseif($donation->status === 'rejected')
                                <span class="badge bg-red-100 text-red-700">Rejected</span>
                            @else
                                <span class="badge bg-amber-100 text-amber-700">Waiting</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-center">
                            <form method="post" action="{{ route('admin.donations.destroy', $donation) }}" onsubmit="return confirm('Apakah Anda benar-benar yakin ingin menghapus data donasi dari {{ $donation->donor_name }}? Tindakan ini akan mengupdate total dana terkumpul campaign jika statusnya verified.')" class="inline-block">
                                @csrf
                                @method('delete')
                                <button type="submit" class="font-semibold text-red-600 hover:text-red-800 focus:outline-none">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-6 py-8 text-center text-slate-500">
                            Belum ada riwayat donasi yang sesuai filter.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    @if($donations->hasPages())
        <div class="border-t border-slate-100 px-6 py-4 bg-slate-50">
            {{ $donations->links() }}
        </div>
    @endif
</div>
@endsection
