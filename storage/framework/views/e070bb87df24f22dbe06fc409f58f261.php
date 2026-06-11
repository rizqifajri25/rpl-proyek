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
                        <a href="#" class="flex h-9 w-9 items-center justify-center rounded-xl bg-slate-100 text-slate-600 hover:bg-emerald-100 hover:text-emerald-700 transition text-sm">f</a>
                        <a href="#" class="flex h-9 w-9 items-center justify-center rounded-xl bg-slate-100 text-slate-600 hover:bg-emerald-100 hover:text-emerald-700 transition text-sm">ig</a>
                        <a href="#" class="flex h-9 w-9 items-center justify-center rounded-xl bg-slate-100 text-slate-600 hover:bg-emerald-100 hover:text-emerald-700 transition text-sm">yt</a>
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