<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo e($title ?? 'Admin Panel Sumsel Peduli'); ?></title>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
</head>
<body class="bg-slate-100 text-slate-800">
    <div class="min-h-screen lg:flex">
        <aside class="bg-emerald-950 text-white lg:fixed lg:inset-y-0 lg:w-72">
            <div class="flex h-20 items-center border-b border-white/10 px-6"><div><p class="text-sm uppercase tracking-widest text-emerald-200"><?php echo e(auth()->user()?->isRole('admin') ? 'Admin Panel' : 'Fundraiser Panel'); ?></p><h1 class="text-xl font-bold">Sumsel Peduli</h1></div></div>
            <nav class="space-y-2 px-4 py-6">
                <?php if(auth()->user()?->isRole('admin')): ?>
                    <a class="flex rounded-xl px-4 py-3 font-semibold hover:bg-white/10 <?php echo e(request()->routeIs('admin.dashboard') ? 'bg-white/15' : ''); ?>" href="<?php echo e(route('admin.dashboard')); ?>">Dashboard</a>
                    <a class="flex rounded-xl px-4 py-3 font-semibold hover:bg-white/10 <?php echo e(request()->routeIs('admin.campaigns.*') ? 'bg-white/15' : ''); ?>" href="<?php echo e(route('admin.campaigns.index')); ?>">Verifikasi Campaign</a>
                    <a class="flex rounded-xl px-4 py-3 font-semibold hover:bg-white/10 <?php echo e(request()->routeIs('admin.donations.*') ? 'bg-white/15' : ''); ?>" href="<?php echo e(route('admin.donations.index')); ?>">Verifikasi Donasi</a>
                    <a class="flex rounded-xl px-4 py-3 font-semibold hover:bg-white/10 <?php echo e(request()->routeIs('admin.certificates.*') ? 'bg-white/15' : ''); ?>" href="<?php echo e(route('admin.certificates.index')); ?>">Sertifikat Donasi</a>
                    <a class="flex rounded-xl px-4 py-3 font-semibold hover:bg-white/10" href="<?php echo e(route('admin.reports.index')); ?>">Laporan</a>
                    <a class="flex rounded-xl px-4 py-3 font-semibold hover:bg-white/10" href="<?php echo e(route('admin.users.index')); ?>">Pengguna</a>
                    <a class="flex rounded-xl px-4 py-3 font-semibold hover:bg-white/10" href="<?php echo e(route('admin.settings.index')); ?>">Pengaturan</a>
                <?php else: ?>
                    <a class="flex rounded-xl px-4 py-3 font-semibold hover:bg-white/10 <?php echo e(request()->routeIs('dashboard') ? 'bg-white/15' : ''); ?>" href="<?php echo e(route('dashboard')); ?>">Dashboard</a>
                    <a class="flex rounded-xl px-4 py-3 font-semibold hover:bg-white/10 <?php echo e(request()->routeIs('fundraiser.campaigns.*') ? 'bg-white/15' : ''); ?>" href="<?php echo e(route('fundraiser.campaigns.index')); ?>">Campaign Saya</a>
                    <a class="flex rounded-xl px-4 py-3 font-semibold hover:bg-white/10" href="<?php echo e(route('fundraiser.campaigns.create')); ?>">Buat Campaign</a>
                <?php endif; ?>
                <a class="flex rounded-xl px-4 py-3 font-semibold hover:bg-white/10" href="<?php echo e(route('home')); ?>">Lihat Website</a>
            </nav>
            <div class="border-t border-white/10 p-4 text-sm text-emerald-100">
                <div class="h-12 w-12 rounded-full border border-white/20 overflow-hidden bg-white/10 flex items-center justify-center mb-3">
                    <?php if(auth()->user()->avatar_path): ?>
                        <img src="<?php echo e(Storage::url(auth()->user()->avatar_path)); ?>" alt="Avatar" class="h-full w-full object-cover">
                    <?php else: ?>
                        <span class="text-sm font-bold text-emerald-250">
                            <?php echo e(collect(explode(' ', auth()->user()->name))->map(fn($n) => mb_substr($n, 0, 1))->take(2)->join('')); ?>

                        </span>
                    <?php endif; ?>
                </div>
                <p class="font-semibold"><?php echo e(auth()->user()->name); ?></p><p><?php echo e(auth()->user()->email); ?></p>
                <form class="mt-4" method="post" action="<?php echo e(auth()->user()->isRole('admin') ? route('admin.logout') : route('logout')); ?>"><?php echo csrf_field(); ?><button class="w-full rounded-xl bg-white/10 px-4 py-2 font-semibold hover:bg-white/20">Logout</button></form>
            </div>
        </aside>
        <div class="lg:ml-72 lg:flex-1">
            <header class="sticky top-0 z-10 border-b border-slate-200 bg-white/90 backdrop-blur"><div class="flex items-center justify-between px-6 py-4"><div><p class="text-sm text-slate-500">Panel pengelolaan yayasan</p><h2 class="text-2xl font-bold text-slate-900"><?php echo $__env->yieldContent('page-title', 'Dashboard'); ?></h2></div><div class="rounded-2xl bg-emerald-50 px-4 py-2 text-sm font-semibold text-emerald-700"><?php echo e(now()->translatedFormat('d F Y')); ?></div></div></header>
            <?php if(session('success')): ?><div class="mx-6 mt-6 rounded-2xl border border-emerald-200 bg-emerald-50 p-4 text-emerald-800"><?php echo e(session('success')); ?></div><?php endif; ?>
            <main class="p-6"><?php echo $__env->yieldContent('content'); ?></main>
        </div>
    </div>
</body>
</html>
<?php /**PATH D:\projek-rpl\projek-rpl-master\projek-rpl-master\resources\views/layouts/app.blade.php ENDPATH**/ ?>