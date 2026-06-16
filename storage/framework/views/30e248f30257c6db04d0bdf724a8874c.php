<?php $__env->startSection('content'); ?>

<div class="mx-auto max-w-4xl">

    
    <div class="relative overflow-hidden rounded-3xl hero-bg p-8 text-white sm:p-10">
        <div class="absolute -right-10 -top-10 h-48 w-48 rounded-full bg-white/10 blur-2xl"></div>
        <div class="relative flex items-center gap-5 flex-wrap">
            
            <div class="flex h-20 w-20 items-center justify-center rounded-full bg-white/20 text-3xl font-extrabold border-4 border-white/30 shrink-0">
                <?php echo e(strtoupper(substr(auth()->user()->name, 0, 1))); ?>

            </div>
            <div class="flex-1">
                <div class="inline-flex items-center gap-1.5 rounded-full bg-white/20 px-3 py-1 text-xs font-bold text-emerald-100 mb-2">
                    <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                    Donatur Terdaftar · #OrangBaik
                </div>
                <h1 class="text-2xl font-extrabold"><?php echo e(auth()->user()->name); ?></h1>
                <p class="mt-1 text-emerald-200"><?php echo e(auth()->user()->email); ?></p>
            </div>
            <a href="<?php echo e(route('donor.settings')); ?>"
               class="rounded-xl border-2 border-white/40 px-4 py-2 text-sm font-semibold text-white hover:bg-white/10 transition">
                ⚙️ Edit Profil
            </a>
        </div>
    </div>

    
    <div class="mt-6 grid gap-4 sm:grid-cols-3">
        <div class="card-hover rounded-2xl border border-emerald-100 bg-white p-6 text-center shadow-sm">
            <div class="mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-xl bg-emerald-100">
                <svg class="h-6 w-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
            </div>
            <p class="text-2xl font-extrabold text-emerald-600"><?php echo e($totalDonations); ?></p>
            <p class="mt-1 text-xs font-medium text-slate-500">Total Donasi</p>
        </div>
        <div class="card-hover rounded-2xl border border-emerald-100 bg-white p-6 text-center shadow-sm">
            <div class="mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-xl bg-blue-100">
                <svg class="h-6 w-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <p class="text-lg font-extrabold text-blue-600">Rp <?php echo e(number_format($totalAmount, 0, ',', '.')); ?></p>
            <p class="mt-1 text-xs font-medium text-slate-500">Dana Disalurkan</p>
        </div>
        <div class="card-hover rounded-2xl border border-emerald-100 bg-white p-6 text-center shadow-sm">
            <div class="mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-xl bg-orange-100">
                <svg class="h-6 w-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <p class="text-2xl font-extrabold text-orange-600"><?php echo e($verifiedDonations); ?></p>
            <p class="mt-1 text-xs font-medium text-slate-500">Donasi Terverifikasi</p>
        </div>
    </div>

    
    <div class="mt-8 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        <div class="flex items-center justify-between mb-5">
            <h2 class="font-extrabold text-slate-800 flex items-center gap-2">
                <span class="text-lg">💚</span> Donasi Terbaru
            </h2>
            <a href="<?php echo e(route('donor.history')); ?>" class="rounded-lg border border-emerald-200 bg-emerald-50 px-3 py-1.5 text-xs font-bold text-emerald-700 hover:bg-emerald-100 transition">
                Lihat semua →
            </a>
        </div>

        <div class="space-y-3">
            <?php $__empty_1 = true; $__currentLoopData = $recentDonations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $donation): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="flex items-center gap-4 rounded-xl border border-slate-100 p-4 hover:border-emerald-200 hover:bg-emerald-50/30 transition">
                    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-emerald-100 text-xl">💚</div>
                    <div class="flex-1 min-w-0">
                        <p class="truncate text-sm font-bold text-slate-800"><?php echo e($donation->campaign->title); ?></p>
                        <p class="text-xs text-slate-400 mt-0.5"><?php echo e($donation->created_at->format('d M Y')); ?></p>
                    </div>
                    <div class="text-right shrink-0">
                        <p class="text-sm font-extrabold text-slate-800">Rp <?php echo e(number_format($donation->amount, 0, ',', '.')); ?></p>
                        <?php
                            $statusMap = [
                                'waiting'  => ['bg-amber-100 text-amber-700', 'Menunggu'],
                                'verified' => ['bg-emerald-100 text-emerald-700', 'Terverifikasi'],
                                'rejected' => ['bg-red-100 text-red-700', 'Ditolak'],
                            ];
                            [$cls, $label] = $statusMap[$donation->status] ?? ['bg-slate-100 text-slate-600', $donation->status];
                        ?>
                        <span class="mt-1 inline-block rounded-full <?php echo e($cls); ?> px-2 py-0.5 text-xs font-bold"><?php echo e($label); ?></span>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="flex flex-col items-center py-10 text-center">
                    <span class="text-4xl mb-3">💚</span>
                    <p class="text-slate-400 font-medium">Belum ada riwayat donasi</p>
                    <p class="text-sm text-slate-400 mt-1">Mulai berdonasi dan buat perbedaan hari ini!</p>
                    <a href="<?php echo e(route('campaigns.index')); ?>" class="mt-4 rounded-xl bg-emerald-600 px-6 py-2.5 text-sm font-bold text-white hover:bg-emerald-700 transition">
                        Lihat Campaign
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>

    
    <div class="mt-6 grid gap-4 sm:grid-cols-2">
        <a href="<?php echo e(route('donor.settings')); ?>"
           class="card-hover flex items-center gap-4 rounded-2xl border-2 border-slate-200 bg-white p-5 hover:border-emerald-300 transition">
            <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-slate-100 text-xl shrink-0">⚙️</div>
            <div>
                <p class="font-bold text-slate-800">Pengaturan Akun</p>
                <p class="text-xs text-slate-500 mt-0.5">Ubah password dan preferensi</p>
            </div>
        </a>
        <a href="<?php echo e(route('campaigns.index')); ?>"
           class="card-hover flex items-center gap-4 rounded-2xl bg-emerald-600 p-5 text-white hover:bg-emerald-700 transition">
            <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-white/20 text-xl shrink-0">💚</div>
            <div>
                <p class="font-bold">Donasi Lagi</p>
                <p class="text-xs text-emerald-200 mt-0.5">Lihat campaign yang butuh bantuan</p>
            </div>
        </a>
    </div>

</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.user', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\projek-rpl\projek-rpl-master\projek-rpl-master\resources\views/user/profile.blade.php ENDPATH**/ ?>