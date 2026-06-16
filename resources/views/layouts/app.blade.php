<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Admin Panel Sumsel Peduli' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-100 text-slate-800">
    <div class="min-h-screen lg:flex">
        <aside class="bg-emerald-950 text-white lg:fixed lg:inset-y-0 lg:w-72">
            <div class="flex h-20 items-center border-b border-white/10 px-6"><div><p class="text-sm uppercase tracking-widest text-emerald-200">{{ auth()->user()?->isRole('admin') ? 'Admin Panel' : 'Fundraiser Panel' }}</p><h1 class="text-xl font-bold">Sumsel Peduli</h1></div></div>
            <nav class="space-y-2 px-4 py-6">
                @if(auth()->user()?->isRole('admin'))
                    <a class="flex rounded-xl px-4 py-3 font-semibold hover:bg-white/10 {{ request()->routeIs('admin.dashboard') ? 'bg-white/15' : '' }}" href="{{ route('admin.dashboard') }}">Dashboard</a>
                    <a class="flex rounded-xl px-4 py-3 font-semibold hover:bg-white/10 {{ request()->routeIs('admin.campaigns.*') ? 'bg-white/15' : '' }}" href="{{ route('admin.campaigns.index') }}">Verifikasi Campaign</a>
                    <a class="flex rounded-xl px-4 py-3 font-semibold hover:bg-white/10 {{ request()->routeIs('admin.donations.*') ? 'bg-white/15' : '' }}" href="{{ route('admin.donations.index') }}">Verifikasi Donasi</a>
                    <a class="flex rounded-xl px-4 py-3 font-semibold hover:bg-white/10 {{ request()->routeIs('admin.certificates.*') ? 'bg-white/15' : '' }}" href="{{ route('admin.certificates.index') }}">Sertifikat Donasi</a>
                    <a class="flex rounded-xl px-4 py-3 font-semibold hover:bg-white/10" href="{{ route('admin.reports.index') }}">Laporan</a>
                    <a class="flex rounded-xl px-4 py-3 font-semibold hover:bg-white/10" href="{{ route('admin.users.index') }}">Pengguna</a>
                    <a class="flex rounded-xl px-4 py-3 font-semibold hover:bg-white/10" href="{{ route('admin.settings.index') }}">Pengaturan</a>
                @else
                    <a class="flex rounded-xl px-4 py-3 font-semibold hover:bg-white/10 {{ request()->routeIs('dashboard') ? 'bg-white/15' : '' }}" href="{{ route('dashboard') }}">Dashboard</a>
                    <a class="flex rounded-xl px-4 py-3 font-semibold hover:bg-white/10 {{ request()->routeIs('fundraiser.campaigns.*') ? 'bg-white/15' : '' }}" href="{{ route('fundraiser.campaigns.index') }}">Campaign Saya</a>
                    <a class="flex rounded-xl px-4 py-3 font-semibold hover:bg-white/10" href="{{ route('fundraiser.campaigns.create') }}">Buat Campaign</a>
                @endif
                <a class="flex rounded-xl px-4 py-3 font-semibold hover:bg-white/10" href="{{ route('home') }}">Lihat Website</a>
            </nav>
            <div class="border-t border-white/10 p-4 text-sm text-emerald-100">
                <div class="h-12 w-12 rounded-full border border-white/20 overflow-hidden bg-white/10 flex items-center justify-center mb-3">
                    @if(
                        auth()->user()->avatar_path &&
                        Storage::disk('public')->exists(auth()->user()->avatar_path)
                    )
                        <img src="{{ Storage::url(auth()->user()->avatar_path) }}" alt="Avatar" class="h-full w-full object-cover">
                    @else
                        <span class="text-sm font-bold text-emerald-250">
                            {{ collect(explode(' ', auth()->user()->name))->map(fn($n) => mb_substr($n, 0, 1))->take(2)->join('') }}
                        </span>
                    @endif
                </div>
                <p class="font-semibold">{{ auth()->user()->name }}</p><p>{{ auth()->user()->email }}</p>
                <form class="mt-4" method="post" action="{{ auth()->user()->isRole('admin') ? route('admin.logout') : route('logout') }}">@csrf<button class="w-full rounded-xl bg-white/10 px-4 py-2 font-semibold hover:bg-white/20">Logout</button></form>
            </div>
        </aside>
        <div class="lg:ml-72 lg:flex-1">
            <header class="sticky top-0 z-10 border-b border-slate-200 bg-white/90 backdrop-blur"><div class="flex items-center justify-between px-6 py-4"><div><p class="text-sm text-slate-500">Panel pengelolaan yayasan</p><h2 class="text-2xl font-bold text-slate-900">@yield('page-title', 'Dashboard')</h2></div><div class="rounded-2xl bg-emerald-50 px-4 py-2 text-sm font-semibold text-emerald-700">{{ now()->translatedFormat('d F Y') }}</div></div></header>
            @if(session('success'))<div class="mx-6 mt-6 rounded-2xl border border-emerald-200 bg-emerald-50 p-4 text-emerald-800">{{ session('success') }}</div>@endif
            <main class="p-6">@yield('content')</main>
        </div>
    </div>
</body>
</html>
