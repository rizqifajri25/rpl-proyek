<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo e($title ?? 'Sumsel Peduli — Platform Donasi Sumatera Selatan'); ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    <style>
        * { font-family: 'Inter', sans-serif; }
        .line-clamp-2 { display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
        .line-clamp-3 { display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden; }
        .hero-bg {
            background: linear-gradient(135deg, #065f46 0%, #059669 50%, #10b981 100%);
        }
        .card-hover { transition: all 0.25s ease; }
        .card-hover:hover { transform: translateY(-4px); box-shadow: 0 20px 40px rgba(0,0,0,0.1); }
        /* Mobile hamburger menu */
        #mobile-menu { display: none; }
        #mobile-menu.open { display: block; }
    </style>
</head>
<body class="bg-slate-50 text-slate-800">

    
    <header class="sticky top-0 z-50 border-b border-emerald-100 bg-white shadow-sm">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-3 sm:px-6">

            
            <a href="<?php echo e(route('home')); ?>" class="flex items-center gap-2 shrink-0">
                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-600 text-white shadow-md">
                    
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M12 2C8 2 4 5 4 9C4 13 7 16 10 18L12 22L14 18C17 16 20 13 20 9C20 5 16 2 12 2Z" fill="white" opacity="0.9"/>
                        <path d="M12 6C10.3 6 9 7.3 9 9C9 10.7 10.3 12 12 12C13.7 12 15 10.7 15 9C15 7.3 13.7 6 12 6Z" fill="#065f46"/>
                        <path d="M8 14L12 22L16 14" stroke="white" stroke-width="1.5" stroke-linecap="round" opacity="0.6"/>
                    </svg>
                </div>
                <div>
                    <span class="text-lg font-bold text-emerald-700 leading-none block">Sumsel Peduli</span>
                    <span class="text-[10px] text-emerald-500 font-medium leading-none">#OrangBaik</span>
                </div>
            </a>

            
            <nav class="hidden items-center gap-1 md:flex">
                <a href="<?php echo e(route('home')); ?>"
                   class="rounded-lg px-4 py-2 text-sm font-medium transition hover:bg-emerald-50 hover:text-emerald-700 <?php echo e(request()->routeIs('home') ? 'bg-emerald-50 text-emerald-700 font-semibold' : 'text-slate-600'); ?>">
                    Beranda
                </a>
                <a href="<?php echo e(route('campaigns.index')); ?>"
                   class="rounded-lg px-4 py-2 text-sm font-medium transition hover:bg-emerald-50 hover:text-emerald-700 <?php echo e(request()->routeIs('campaigns.*') ? 'bg-emerald-50 text-emerald-700 font-semibold' : 'text-slate-600'); ?>">
                    Campaign
                </a>
                <a href="<?php echo e(route('about')); ?>"
                   class="rounded-lg px-4 py-2 text-sm font-medium transition hover:bg-emerald-50 hover:text-emerald-700 <?php echo e(request()->routeIs('about') ? 'bg-emerald-50 text-emerald-700 font-semibold' : 'text-slate-600'); ?>">
                    Tentang Kami
                </a>
                <?php if(auth()->guard()->check()): ?>
                    <?php if((auth()->user()->isRole('user') || auth()->user()->isRole('donor'))): ?>
                        <a href="<?php echo e(route('donor.history')); ?>"
                           class="rounded-lg px-4 py-2 text-sm font-medium transition hover:bg-emerald-50 hover:text-emerald-700 <?php echo e(request()->routeIs('donor.history') ? 'bg-emerald-50 text-emerald-700 font-semibold' : 'text-slate-600'); ?>">
                            Riwayat
                        </a>
                        <a href="<?php echo e(route('donor.profile')); ?>"
                           class="rounded-lg px-4 py-2 text-sm font-medium transition hover:bg-emerald-50 hover:text-emerald-700 <?php echo e(request()->routeIs('donor.profile') ? 'bg-emerald-50 text-emerald-700 font-semibold' : 'text-slate-600'); ?>">
                            Profil
                        </a>
                    <?php endif; ?>
                <?php endif; ?>
            </nav>

            
            <div class="flex items-center gap-2">
                
                <form action="<?php echo e(route('campaigns.index')); ?>" method="GET" class="hidden lg:flex">
                    <div class="flex items-center overflow-hidden rounded-xl border border-slate-200 bg-slate-50 focus-within:border-emerald-400 focus-within:ring-2 focus-within:ring-emerald-100 transition">
                        <input type="text" name="q" value="<?php echo e(request('q')); ?>"
                               placeholder="Cari campaign..."
                               class="w-44 bg-transparent px-3 py-2 text-sm outline-none placeholder-slate-400">
                        <button type="submit" class="px-3 py-2 text-slate-400 hover:text-emerald-600">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11A6 6 0 1 1 5 11a6 6 0 0 1 12 0z"/>
                            </svg>
                        </button>
                    </div>
                </form>

                <?php if(auth()->guard()->check()): ?>
                    
                    <div class="relative group">
                        <button class="flex items-center gap-2 rounded-xl border border-slate-200 px-3 py-2 text-sm font-medium hover:border-emerald-400 hover:text-emerald-600 transition">
                            <div class="flex h-7 w-7 items-center justify-center rounded-full bg-emerald-600 text-xs font-bold text-white">
                                <?php echo e(strtoupper(substr(auth()->user()->name, 0, 1))); ?>

                            </div>
                            <span class="hidden sm:inline max-w-[100px] truncate"><?php echo e(auth()->user()->name); ?></span>
                            <svg class="h-3 w-3 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </button>
                        <div class="absolute right-0 mt-2 hidden w-52 rounded-2xl border border-slate-100 bg-white shadow-xl group-hover:block z-50">
                            <div class="border-b border-slate-100 px-4 py-3">
                                <p class="text-sm font-semibold text-slate-800 truncate"><?php echo e(auth()->user()->name); ?></p>
                                <p class="text-xs text-slate-500 truncate"><?php echo e(auth()->user()->email); ?></p>
                            </div>
                            <?php if((auth()->user()->isRole('user') || auth()->user()->isRole('donor'))): ?>
                                <a href="<?php echo e(route('donor.profile')); ?>" class="flex items-center gap-2 px-4 py-2.5 text-sm text-slate-600 hover:bg-emerald-50 hover:text-emerald-700">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                    Profil Saya
                                </a>
                                <a href="<?php echo e(route('donor.history')); ?>" class="flex items-center gap-2 px-4 py-2.5 text-sm text-slate-600 hover:bg-emerald-50 hover:text-emerald-700">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                                    Riwayat Donasi
                                </a>
                                <a href="<?php echo e(route('donor.settings')); ?>" class="flex items-center gap-2 px-4 py-2.5 text-sm text-slate-600 hover:bg-emerald-50 hover:text-emerald-700">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                    Pengaturan
                                </a>
                            <?php elseif(auth()->user()->isRole('admin')): ?>
                                <a href="<?php echo e(route('admin.dashboard')); ?>" class="flex items-center gap-2 px-4 py-2.5 text-sm text-slate-600 hover:bg-emerald-50 hover:text-emerald-700">
                                    🛡️ Admin Panel
                                </a>
                            <?php elseif(auth()->user()->isRole('fundraiser')): ?>
                                <a href="<?php echo e(route('fundraiser.campaigns.index')); ?>" class="flex items-center gap-2 px-4 py-2.5 text-sm text-slate-600 hover:bg-emerald-50 hover:text-emerald-700">
                                    📋 Kelola Campaign
                                </a>
                            <?php endif; ?>
                            <div class="border-t border-slate-100 mt-1">
                                <form method="post" action="<?php echo e(auth()->user()->isRole('admin') ? route('admin.logout') : route('logout')); ?>">
                                    <?php echo csrf_field(); ?>
                                    <button class="w-full rounded-b-2xl px-4 py-2.5 text-left text-sm text-red-500 hover:bg-red-50 flex items-center gap-2">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                                        Logout
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                <?php else: ?>
                    <a href="<?php echo e(route('login')); ?>" class="rounded-xl border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-700 hover:border-emerald-400 hover:text-emerald-600 transition hidden sm:inline-flex">
                        Masuk
                    </a>
                    <a href="<?php echo e(route('register')); ?>" class="rounded-xl bg-emerald-600 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-700 transition shadow-sm">
                        Daftar
                    </a>
                <?php endif; ?>

                
                <button id="hamburger-btn" class="md:hidden rounded-lg border border-slate-200 p-2 text-slate-600 hover:text-emerald-600 transition" onclick="toggleMobileMenu()">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
            </div>
        </div>

        
        <div id="mobile-menu" class="border-t border-slate-100 bg-white md:hidden">
            <div class="px-4 py-3 space-y-1">
                <a href="<?php echo e(route('home')); ?>" class="block rounded-lg px-3 py-2.5 text-sm font-medium text-slate-700 hover:bg-emerald-50 hover:text-emerald-700">🏠 Beranda</a>
                <a href="<?php echo e(route('campaigns.index')); ?>" class="block rounded-lg px-3 py-2.5 text-sm font-medium text-slate-700 hover:bg-emerald-50 hover:text-emerald-700">📋 Campaign</a>
                <a href="<?php echo e(route('about')); ?>" class="block rounded-lg px-3 py-2.5 text-sm font-medium text-slate-700 hover:bg-emerald-50 hover:text-emerald-700">ℹ️ Tentang Kami</a>
                <?php if(auth()->guard()->check()): ?>
                    <?php if((auth()->user()->isRole('user') || auth()->user()->isRole('donor'))): ?>
                        <a href="<?php echo e(route('donor.history')); ?>" class="block rounded-lg px-3 py-2.5 text-sm font-medium text-slate-700 hover:bg-emerald-50 hover:text-emerald-700">📜 Riwayat Donasi</a>
                        <a href="<?php echo e(route('donor.profile')); ?>" class="block rounded-lg px-3 py-2.5 text-sm font-medium text-slate-700 hover:bg-emerald-50 hover:text-emerald-700">👤 Profil Saya</a>
                    <?php endif; ?>
                <?php endif; ?>
                <form action="<?php echo e(route('campaigns.index')); ?>" method="GET" class="mt-2">
                    <div class="flex overflow-hidden rounded-xl border border-slate-200 bg-slate-50">
                        <input type="text" name="q" placeholder="Cari campaign..." class="flex-1 bg-transparent px-3 py-2.5 text-sm outline-none">
                        <button type="submit" class="px-4 text-slate-400">🔍</button>
                    </div>
                </form>
            </div>
        </div>
    </header>

    
    <?php if(session('success')): ?>
        <div class="mx-auto mt-4 max-w-7xl px-4 sm:px-6">
            <div class="flex items-center gap-3 rounded-2xl border border-emerald-200 bg-emerald-50 p-4 text-sm font-medium text-emerald-800">
                <svg class="h-5 w-5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <?php echo e(session('success')); ?>

            </div>
        </div>
    <?php endif; ?>
    <?php if(session('error')): ?>
        <div class="mx-auto mt-4 max-w-7xl px-4 sm:px-6">
            <div class="flex items-center gap-3 rounded-2xl border border-red-200 bg-red-50 p-4 text-sm font-medium text-red-800">
                <svg class="h-5 w-5 text-red-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <?php echo e(session('error')); ?>

            </div>
        </div>
    <?php endif; ?>

    
    <main class="mx-auto max-w-7xl px-4 py-8 sm:px-6">
        <?php echo $__env->yieldContent('content'); ?>
    </main>

    
    <footer class="mt-16 border-t border-slate-200 bg-white" id="tentang">
        <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6">
            <div class="grid gap-10 md:grid-cols-4">
                
                <div class="md:col-span-2">
                    <a href="<?php echo e(route('home')); ?>" class="flex items-center gap-2">
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-600 text-white">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none"><path d="M12 2C8 2 4 5 4 9C4 13 7 16 10 18L12 22L14 18C17 16 20 13 20 9C20 5 16 2 12 2Z" fill="white" opacity="0.9"/><path d="M12 6C10.3 6 9 7.3 9 9C9 10.7 10.3 12 12 12C13.7 12 15 10.7 15 9C15 7.3 13.7 6 12 6Z" fill="#065f46"/></svg>
                        </div>
                        <div>
                            <span class="text-lg font-bold text-emerald-700 block leading-none">Sumsel Peduli</span>
                            <span class="text-xs text-emerald-500">#OrangBaik</span>
                        </div>
                    </a>
                    <p class="mt-4 text-sm text-slate-500 leading-relaxed max-w-xs">
                        Platform donasi lokal yang transparan dan terpercaya untuk masyarakat Sumatera Selatan. Bersama kita wujudkan perubahan nyata.
                    </p>
                    <div class="mt-4 flex gap-3">
                        <a href="https://facebook.com" class="flex h-9 w-9 items-center justify-center rounded-xl bg-slate-100 text-slate-600 hover:bg-emerald-100 hover:text-emerald-700 transition text-sm"><img src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAADAAAAAwCAYAAABXAvmHAAAACXBIWXMAAAsTAAALEwEAmpwYAAADYUlEQVR4nO2ZzU4TURTHeYHSe2c6idG9r2BYu5GYYOnM9JMCYeXGxBWJaxcVsNAWKi2lgIDAyp1bwiPIA5jwYQyYGCRojBE95k5n2unMnZnOvQPpYk7y33T1+92cO+dMZ2AgrLDCCqsvKzK18zgyufs5MrkHg5O7enZgcMLIOz3bEB03smXKJkTzJG+1IC0bgMaMrOtZA5RrBeeanWRXtaBM4xRn68P+BSb2TiNtcJ/weX/w2AEeZxtaUHblxL9An8DjbAOEzAr4FggMfowfXmAX6A94gU3ACu4Ev+kBb4Cv65e1CTizAihVBaRWIKqUACllPRVAyaoFvq7Fv8BNwGcacC9fgxfrB3BweAxfvl3BxdUvLSdfL+Hw0zlE5QUbPKOAP3jUA/yD51twfH4JboUS8zZ4IV3jEQgAPteEu2PLcHT23RW+I9ANzyHgNqDM8Bsu8GuAMzWYXt2HXgolijZ4Ib3MIhAQfK6pXdj9j0c22LOLH/BwehuwPK+dPIHH2h3ohhdZBIKC1wTUCpxf/LQJPC1/ACFV7e75tB2eUSAYeJKoXILff65tAvenapZ+p8OLqTc8AnzwZDgRAVqJit4uXS1jgk+14NkF8sFslOTZ7nph0+7wYqrKIMCxlKHkknbqrSxANFGkC4zOARp9bcocCGrZBs8hwLbXOLWMV73cOgBRXbTBi0kmAfaljFVgvPAexOSSDZ78xiTgPl2t8KuePe9VQ8+aLWALfIxFgBWebJIsAtd//8EdtUiFjyUXGQR6hW+Dm14ByWqc6ExXcjlpheMzgOOz7QhykQrPIeAfnrbLEwm6wCz1wlrhYyqTgPeAssKb36DME5Y8It0Fqjr8EhU+plY4BDjhyXByF6h6wrML8MCb9hq3OyD2AB9TywwCAcGT1QC7CSQNcGd4ZoEg4Mleg+MOAk9e9QQvKQwCfv7y8NooSa/TSmgLGPAVKryklDgEOOHJU8ZdYNETnl0gAPiWwIyDQKEneElZYBBggO+8QXWvw44CI4We4DkEnKerM7wB3hlQQnxOu7CkZcipaxkpgEhayAZfssFLMpNAMPBOqwH95EtUeEmeZxe4DXhJcYdnEiBfRvoFXpKL/j9w4FR9GKfrpzcDX3aGl83gLXhptPjIt0BYYYUV1sBt1H9ja3+JK6NR4QAAAABJRU5ErkJggg==" alt="facebook"></a>
                        <a href="https://instagram.com" class="flex h-9 w-9 items-center justify-center rounded-xl bg-slate-100 text-slate-600 hover:bg-emerald-100 hover:text-emerald-700 transition text-sm"><img src="data:image/png;base64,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" alt="instagram-new"></a>
                        <a href="https://youtube.com" class="flex h-9 w-9 items-center justify-center rounded-xl bg-slate-100 text-slate-600 hover:bg-emerald-100 hover:text-emerald-700 transition text-sm"><img src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAADAAAAAwCAYAAABXAvmHAAAACXBIWXMAAAsTAAALEwEAmpwYAAAE8klEQVR4nO2XyW8bZRjGc2MR3KlUCbIvzerxvo1nscfrTJzESexItOqhEhKXiiLUQlt6CydOgOAfgEZcWRTCJhC0BdETlUgc0ibx2LPbHieBBPKicUiENM4y40SNhB/puf+e932/9/u+pqaGGmqooYYaOkQCffHZMj3VU2HSVIWevFihJ2+qiYkP1NjEx+XY+Fw5Nv5zOZrKlqIprhwek8vUqFyiRv8oUaNQCo1AMZRcL5FJuUgkZYVk8grOzCs4c0/B6Fk5QM8oWOIdGY2/IftjLyq+CC64qc5lZ+qpJrMqxdLtKp1+S6XT9yt0plhhMlA1na5aTUyCGtc8AWpsHMpRzSkoR1JQDo9BOTwKu/BVB5NQJDUPQ5FgdozToGCaE6AEEqCgcVDQGMj+GMi+aNWSNyJKnvBdyUXd4n3UmSPBV5jMBZVJr+1BPyZ42RsByRMGyU2B5KJAdAQl3k7GDoRXmSlCpTN/nTZ4yRkC0RkE0UFUZCfZd0CA9I+nF54E0U6CYMVv14RfS06dVZnM9mmGF20ECAi+sYSiT+qrT2dIc/BjVfhiaATE4DBIGvRJwVtxEKwYiEP+bn0HhjOX6qk8S9CwevVNWLl8DVaxOMg4fSLwAoKBMBhganVg2kzld8dmKRCD7c1N0FT8fA6W4ingAvHjh7cEgBtEr9RanzNm4bWZX0Sj8F9tSTKsXr0FK/4ISFXw44Hnh1AtwPv6APTk92bhtZlfRCNQS6Uvv4XfI6NQ8EeOBZ4fRIEb8H2qD5BIPzALrx3YRX+4ZoDdbqy8dhOW3SEQfZG64PkBP3D9vp90AcrxCdYsvHZYDwqw1425b2CRGgHWHTINzw/4gOvzLOkPcXyiZBa+GsBHHRpgrxuvXodHdgIEDdwofL8XuF6PUKMD4xtm4bVVmfUeLcCuirNfQ5ZgIG8njMH3eaHQ61b1AaKpv83Ca6sy6w2BUW1yPCwGEiAYgOd6PZDvcW3pApQiWgBz8Nqez3rMBogDbwC+cM4NhR7Xuj5AdGzDLLx2SWXdQUPwxdmvIIslgNWgjcFDvsfJ6kcoMlYyC69dUlk3eSTwLVGC5Vdeh4fajWo1Dl91l/OBvgPhMdYsvHbDLrjII1V9AUtArgpueGyg6m4nsJ32O/oA1Oiv9TyJF5z7B9gS5Z2qIxjwNrwu+HyXA/Kd9s90AYqhke/qec/vF0Bblwt4AnI23NCq5PaHB7bD9qG+A8Hk7Xo+IwsOsnbVrRjw2q4/Jvh8hx3y7ba3awQYma7nJ7VgJ2D7z53ntPLJbHXD5Oy44UuKOxwecu3IyzVGaPhSPT+pVScJy5evwaOXrsBDGw68gzgReLbdCmwLEtUHIEbIer6BoouCgiMIBe1dY/Rt02cAvg2B1ResnboAIpo8qxDM9ol9A48Jnm21bMy3tT3RVEsKTv9wuuERYJstH9WE/zcAJmP01mmFzzVb1HxLf2/TQZIDifMKmlg7bfBs85C40jKoP7y1VMTCrTIam5Z8sV9kb7T42OBbLVKuBbnDtlhucM/bnmsyKw5FnxG94R7REwqKDuqC6AzdEB3B9wQHMSPYyS9EG35PQLB5HsFWeASTeUtA5gfR9T34ft9aod8rF/q8MtfrXs6fc/1W6Hbdzfe4Zgtdjpl8l/1dtsN2nW23nS902IhcB9KVO4M8bRq4oYYaaqih/43+AQy0b09LS6azAAAAAElFTkSuQmCC" alt="youtube-play"></a>
                    </div>
                </div>
                
                <div>
                    <h4 class="font-bold text-slate-700 mb-4">Navigasi</h4>
                    <ul class="space-y-2.5 text-sm text-slate-500">
                        <li><a href="<?php echo e(route('home')); ?>" class="hover:text-emerald-600 transition">Beranda</a></li>
                        <li><a href="<?php echo e(route('campaigns.index')); ?>" class="hover:text-emerald-600 transition">Semua Campaign</a></li>
                        <li><a href="<?php echo e(route('about')); ?>" class="hover:text-emerald-600 transition">Tentang Kami</a></li>
                        <?php if(auth()->guard()->guest()): ?>
                        <li><a href="<?php echo e(route('login')); ?>" class="hover:text-emerald-600 transition">Masuk</a></li>
                        <li><a href="<?php echo e(route('register')); ?>" class="hover:text-emerald-600 transition">Daftar</a></li>
                        <?php endif; ?>
                    </ul>
                </div>
                
                <div>
                    <h4 class="font-bold text-slate-700 mb-4">Kontak</h4>
                    <ul class="space-y-2.5 text-sm text-slate-500">
                        <li class="flex items-start gap-2">
                            <span class="mt-0.5">📍</span>
                            <span>Jl. Sudirman No. 1, Palembang, Sumatera Selatan</span>
                        </li>
                        <li class="flex items-center gap-2">
                            <span>📧</span>
                            <span>info@sumselpeduli.org</span>
                        </li>
                        <li class="flex items-center gap-2">
                            <span>📞</span>
                            <span>0812-3456-7890</span>
                        </li>
                        <li class="flex items-center gap-2">
                            <span>🏦</span>
                            <span>BSI: 1234-5678-90</span>
                        </li>
                    </ul>
                </div>
            </div>
            <div class="mt-10 border-t border-slate-100 pt-6 flex flex-col items-center gap-2 sm:flex-row sm:justify-between text-xs text-slate-400">
                <span>© <?php echo e(date('Y')); ?> Sumsel Peduli — Yayasan Sosial Sumatera Selatan. Semua hak dilindungi.</span>
                <span>Dibuat dengan ❤️ untuk #OrangBaik</span>
            </div>
        </div>
    </footer>

    <script>
    function toggleMobileMenu() {
        const menu = document.getElementById('mobile-menu');
        menu.classList.toggle('open');
    }
    </script>
</body>
</html><?php /**PATH D:\projek-rpl\projek-rpl-master\projek-rpl-master\resources\views/layouts/user.blade.php ENDPATH**/ ?>