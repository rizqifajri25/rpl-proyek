@extends('layouts.user')

@section('content')

<div class="mx-auto max-w-2xl">
    <h1 class="text-2xl font-bold text-slate-800">Pengaturan Akun</h1>
    <p class="mt-1 text-sm text-slate-500">Kelola informasi profil kamu.</p>

    <div class="mt-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        <h2 class="font-bold text-slate-700">Informasi Akun</h2>

        <dl class="mt-4 space-y-4 text-sm">
            <div class="flex items-center justify-between rounded-xl bg-slate-50 px-4 py-3">
                <dt class="text-slate-500">Nama</dt>
                <dd class="font-semibold text-slate-800">{{ auth()->user()->name }}</dd>
            </div>
            <div class="flex items-center justify-between rounded-xl bg-slate-50 px-4 py-3">
                <dt class="text-slate-500">Email</dt>
                <dd class="font-semibold text-slate-800">{{ auth()->user()->email }}</dd>
            </div>
            <div class="flex items-center justify-between rounded-xl bg-slate-50 px-4 py-3">
                <dt class="text-slate-500">Role</dt>
                <dd class="font-semibold text-slate-800">Donatur</dd>
            </div>
            <div class="flex items-center justify-between rounded-xl bg-slate-50 px-4 py-3">
                <dt class="text-slate-500">Bergabung sejak</dt>
                <dd class="font-semibold text-slate-800">{{ auth()->user()->created_at->format('d M Y') }}</dd>
            </div>
        </dl>

        <p class="mt-6 text-xs text-slate-400">
            Untuk mengubah data akun, silakan hubungi admin.
        </p>
    </div>

    <div class="mt-4 rounded-2xl border border-red-100 bg-red-50 p-5">
        <h2 class="font-bold text-red-700">Logout</h2>
        <p class="mt-1 text-sm text-slate-500">Keluar dari akun kamu di perangkat ini.</p>
        <form method="post" action="{{ route('logout') }}" class="mt-3">
            @csrf
            <button class="rounded-xl bg-red-600 px-5 py-2 text-sm font-semibold text-white hover:bg-red-700">
                Logout Sekarang
            </button>
        </form>
    </div>
</div>

@endsection
