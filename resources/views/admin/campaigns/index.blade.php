@extends('layouts.app')

@section('page-title', 'Verifikasi Campaign')

@section('content')
<div class="mb-6 flex flex-wrap items-center justify-between gap-3">
    <div><h1 class="text-3xl font-extrabold text-slate-900">Verifikasi & Kelola Campaign</h1><p class="text-sm text-slate-500">Admin dapat membuat, mengedit, menghapus, dan memverifikasi campaign fundraiser.</p></div>
    <a class="btn-primary" href="{{ route('admin.campaigns.create') }}">+ Buat Campaign</a>
</div>

<div class="space-y-4">
@forelse($campaigns as $campaign)
    <div class="card">
        <div class="grid gap-4 lg:grid-cols-[1fr,320px]">
            <div>
                <div class="flex flex-wrap items-center gap-2">
                    <p class="text-lg font-extrabold text-slate-900">{{ $campaign->title }}</p>
                    <span class="badge {{ $campaign->status === 'active' ? 'bg-emerald-100 text-emerald-700' : ($campaign->status === 'rejected' ? 'bg-red-100 text-red-700' : 'bg-amber-100 text-amber-700') }}">{{ ucfirst($campaign->status) }}</span>
                </div>
                <p class="mt-1 text-sm text-slate-600">{{ $campaign->category->name }} · Rp {{ number_format($campaign->target_amount,0,',','.') }} · Fundraiser: {{ $campaign->fundraiser->name ?? '-' }}</p>
                <p class="mt-2 text-sm text-slate-600">{{ $campaign->short_description }}</p>
                <div class="mt-4 flex flex-wrap gap-2">
                    <a class="btn-secondary text-sm" href="{{ route('campaigns.show', $campaign->slug) }}" target="_blank">Lihat Detail</a>
                    <a class="btn-secondary text-sm" href="{{ route('admin.campaigns.edit', $campaign) }}">Edit</a>
                    <form method="post" action="{{ route('admin.campaigns.destroy', $campaign) }}" onsubmit="return confirm('Hapus campaign ini?')">@csrf @method('delete')<button class="btn-secondary text-sm text-red-600">Hapus</button></form>
                </div>
            </div>
            <form method="post" action="{{ route('admin.campaigns.verify',$campaign) }}" class="space-y-2">
                @csrf @method('patch')
                <textarea class="input" name="admin_notes" placeholder="Catatan verifikasi">{{ old('admin_notes', $campaign->admin_notes) }}</textarea>
                <div class="flex gap-2"><button class="btn-primary flex-1" name="action" value="approve">Approve</button><button class="btn-secondary flex-1" name="action" value="reject">Reject</button></div>
            </form>
        </div>
    </div>
@empty
    <div class="card text-center text-slate-500">Belum ada campaign.</div>
@endforelse
</div>
<div class="mt-6">{{ $campaigns->links() }}</div>
@endsection
