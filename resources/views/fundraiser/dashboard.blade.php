@extends('layouts.app')

@section('page-title', 'Dashboard Fundraiser')

@section('content')
@php
    $activeCampaigns = $campaigns->where('status', 'active')->count();
    $totalCollected = $campaigns->sum('collected_amount');
    $localPrograms = $campaigns->pluck('category_id')->filter()->unique()->count();
@endphp
<div class="flex flex-wrap items-center justify-between gap-3"><div><h1 class="text-3xl font-extrabold text-slate-900">Dashboard Fundraiser</h1><p class="text-sm text-slate-500">Statistik otomatis berdasarkan campaign milik Anda.</p></div><a class="btn-primary" href="{{ route('fundraiser.campaigns.create') }}">Buat Campaign</a></div>
<div class="mt-6 grid gap-4 md:grid-cols-3">
    <x-stat-card label="Campaign Aktif" :value="$activeCampaigns" />
    <x-stat-card label="Dana Terkumpul" :value="'Rp '.number_format($totalCollected, 0, ',', '.')" />
    <x-stat-card label="Program Lokal" :value="$localPrograms" />
</div>
<div class="mt-6 grid gap-4 md:grid-cols-3">
@forelse($campaigns as $campaign)
    <div class="card"><p class="badge {{ $campaign->status === 'active' ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">{{ ucfirst($campaign->status) }}</p><h2 class="mt-3 font-bold text-slate-900">{{ $campaign->title }}</h2><p class="text-sm text-slate-600">Rp {{ number_format($campaign->collected_amount,0,',','.') }} terkumpul</p><div class="mt-3 h-2 overflow-hidden rounded-full bg-slate-100"><div class="h-full bg-emerald-600" style="width: {{ min(100, $campaign->progressPercentage()) }}%"></div></div><a class="mt-4 inline-block font-bold text-emerald-700" href="{{ route('fundraiser.campaigns.edit',$campaign) }}">Kelola</a></div>
@empty
    <div class="card col-span-full text-center text-slate-500">Anda belum memiliki campaign. Klik tombol Buat Campaign untuk memulai.</div>
@endforelse
</div>
@endsection
