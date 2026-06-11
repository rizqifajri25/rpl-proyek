<?php $__env->startSection('content'); ?>

<div class="mx-auto max-w-4xl">

    <div class="mb-6 flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Riwayat Donasi</h1>
            <p class="mt-1 text-sm text-slate-500">Semua donasi yang pernah kamu lakukan.</p>
        </div>
        <a href="<?php echo e(route('campaigns.index')); ?>"
           class="rounded-xl bg-emerald-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-emerald-700">
            + Donasi Baru
        </a>
    </div>

    
    <div class="mb-4 flex gap-2 overflow-x-auto pb-1">
        <?php $__currentLoopData = [''=>'Semua', 'waiting'=>'Menunggu', 'verified'=>'Terverifikasi', 'rejected'=>'Ditolak']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $val => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <a href="<?php echo e(route('donor.history', array_merge(request()->query(), ['status' => $val]))); ?>"
               class="shrink-0 rounded-xl px-4 py-2 text-sm font-semibold transition
                      <?php echo e(request('status', '') === $val
                            ? 'bg-emerald-600 text-white'
                            : 'border border-slate-200 bg-white text-slate-600 hover:border-emerald-400 hover:text-emerald-600'); ?>">
                <?php echo e($label); ?>

            </a>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>

    
    <div class="rounded-2xl border border-slate-200 bg-white shadow-sm overflow-hidden">
        <?php $__empty_1 = true; $__currentLoopData = $donations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $donation): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="flex items-center gap-4 border-b border-slate-100 p-5 last:border-0 hover:bg-slate-50 transition">

                
                <div class="h-14 w-14 shrink-0 overflow-hidden rounded-xl bg-emerald-100">
                    <img src="<?php echo e(asset('images/' . $donation->campaign->image())); ?>"
                         alt="<?php echo e($donation->campaign->title); ?>"
                         class="h-full w-full object-cover">
                </div>

                <div class="flex-1 min-w-0">
                    <p class="truncate font-semibold text-slate-800"><?php echo e($donation->campaign->title); ?></p>
                    <p class="text-xs text-slate-400">
                        <?php echo e($donation->created_at->format('d M Y, H:i')); ?>

                        · via <?php echo e($donation->proof->bank_name ?? '-'); ?>

                    </p>
                    <?php if($donation->message): ?>
                        <p class="mt-1 text-xs italic text-slate-500">"<?php echo e($donation->message); ?>"</p>
                    <?php endif; ?>
                </div>

                <div class="shrink-0 text-right">
                    <p class="font-bold text-slate-800">Rp <?php echo e(number_format($donation->amount, 0, ',', '.')); ?></p>
                    <?php
                        $map = [
                            'waiting'  => ['bg-amber-100 text-amber-700',  '🕐 Menunggu Verifikasi'],
                            'verified' => ['bg-emerald-100 text-emerald-700', '✅ Terverifikasi'],
                            'rejected' => ['bg-red-100 text-red-700', '❌ Ditolak'],
                        ];
                        [$cls, $label] = $map[$donation->status] ?? ['bg-slate-100 text-slate-600', $donation->status];
                    ?>
                    <span class="mt-1 inline-block rounded-full <?php echo e($cls); ?> px-2.5 py-0.5 text-xs font-semibold">
                        <?php echo e($label); ?>

                    </span>

                    <?php if($donation->certificate): ?>
                        <a href="<?php echo e(route('certificates.download', $donation->certificate)); ?>"
                           class="mt-2 block text-xs font-medium text-emerald-600 hover:underline">
                            📥 Unduh Sertifikat
                        </a>
                    <?php endif; ?>
                </div>

            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="py-16 text-center">
                <p class="text-slate-400">Belum ada donasi.</p>
                <a href="<?php echo e(route('campaigns.index')); ?>" class="mt-3 inline-block text-sm font-medium text-emerald-600 hover:underline">
                    Mulai berdonasi sekarang →
                </a>
            </div>
        <?php endif; ?>
    </div>

    
    <div class="mt-6">
        <?php echo e($donations->links()); ?>

    </div>

</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.user', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\natal\Desktop\Documents\CoolYeah\RPL\Aplikasi_RPL\projek-rpl-master\resources\views/user/history.blade.php ENDPATH**/ ?>