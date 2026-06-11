@extends('layouts.app')

@section('page-title', 'Verifikasi Donasi')

@section('content')
<h1 class="text-3xl font-extrabold text-slate-900">Verifikasi Donasi</h1>
<p class="mt-1 text-sm text-slate-500">Kelola bukti transfer, approve/reject donasi, dan hitung total campaign otomatis.</p>
<div class="mt-6 space-y-4">
@forelse($donations as $donation)
    <div class="card">
        <div class="grid gap-4 md:grid-cols-3">
            <div><p class="font-bold text-slate-900">{{ $donation->donor_name }}</p><p class="text-sm text-slate-600">{{ $donation->campaign->title }}</p><p class="font-extrabold text-emerald-700">Rp {{ number_format($donation->amount,0,',','.') }}</p><p class="mt-1 text-xs text-slate-500">{{ $donation->message }}</p></div>
            <div class="text-sm text-slate-600"><p>Metode/Bank: {{ $donation->proof?->bank_name ?? '-' }}</p><p>Nama Akun: {{ $donation->proof?->account_name ?? '-' }}</p>@if($donation->proof && $donation->proof->file_size > 0)<a class="font-semibold text-emerald-700" href="{{ Storage::url($donation->proof->file_path) }}" target="_blank">Lihat bukti transfer</a>@else<p class="mt-2 rounded-xl bg-amber-50 p-3 text-amber-700">Bukti fisik belum diupload; verifikasi dari status pembayaran/VA/QRIS.</p>@endif</div>
            <form method="post" action="{{ route('admin.donations.verify',$donation) }}" class="space-y-2">@csrf @method('patch')<textarea class="input" name="admin_notes" placeholder="Catatan admin"></textarea><div class="flex gap-2"><button class="btn-primary flex-1" name="action" value="approve">Approve</button><button class="btn-secondary flex-1" name="action" value="reject">Reject</button></div></form>
        </div>
    </div>
@empty
    <div class="card text-center text-slate-500">Tidak ada donasi menunggu verifikasi.</div>
@endforelse
</div>
<div class="mt-6">{{ $donations->links() }}</div>
@endsection
