@extends('layouts.app')

@section('page-title', $pageTitle ?? 'Admin')

@section('content')
<section class="card">
    <h1 class="text-3xl font-extrabold text-slate-900">{{ $pageTitle ?? 'Admin' }}</h1>
    <p class="mt-2 text-slate-600">{{ $pageDescription ?? 'Halaman admin tersedia.' }}</p>
    <div class="mt-6 rounded-2xl border border-emerald-100 bg-emerald-50 p-5 text-emerald-800">
        Navigasi sudah aktif. Data operasional utama tersedia melalui Dashboard, Verifikasi Campaign, Verifikasi Donasi, dan Sertifikat Donasi.
    </div>
</section>
@endsection
