

<?php $__env->startSection('page-title', 'Verifikasi Donasi'); ?>

<?php $__env->startSection('content'); ?>
<h1 class="text-3xl font-extrabold text-slate-900">Verifikasi Donasi</h1>
<p class="mt-1 text-sm text-slate-500">Kelola bukti transfer, approve/reject donasi, dan hitung total campaign otomatis.</p>

<div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
    <div class="card">
        <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Total Donasi (Verified)</p>
        <p class="mt-2 text-2xl font-bold text-slate-900"><?php echo e($totalDonationsCount); ?></p>
    </div>
    <div class="card">
        <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Dana Terkumpul (Verified)</p>
        <p class="mt-2 text-2xl font-bold text-brand-600">Rp <?php echo e(number_format($totalDonationsAmount, 0, ',', '.')); ?></p>
    </div>
    <div class="card">
        <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Antrian Pending</p>
        <p class="mt-2 text-2xl font-bold text-amber-600"><?php echo e($pendingDonationsCount); ?></p>
    </div>
    <div class="card">
        <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Nominal Pending</p>
        <p class="mt-2 text-2xl font-bold text-slate-700">Rp <?php echo e(number_format($pendingDonationsAmount, 0, ',', '.')); ?></p>
    </div>
</div>

<div class="mt-6 space-y-4">
<?php $__empty_1 = true; $__currentLoopData = $donations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $donation): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
    <div class="card">
        <div class="grid gap-4 md:grid-cols-3">
            <div><p class="font-bold text-slate-900"><?php echo e($donation->donor_name); ?></p><p class="text-sm text-slate-600"><?php echo e($donation->campaign->title); ?></p><p class="font-extrabold text-emerald-700">Rp <?php echo e(number_format($donation->amount,0,',','.')); ?></p><p class="mt-1 text-xs text-slate-500"><?php echo e($donation->message); ?></p></div>
            <div class="text-sm text-slate-600"><p>Metode/Bank: <?php echo e($donation->proof?->bank_name ?? '-'); ?></p><p>Nama Akun: <?php echo e($donation->proof?->account_name ?? '-'); ?></p><?php if($donation->proof && $donation->proof->file_size > 0): ?><a class="font-semibold text-emerald-700" href="<?php echo e(Storage::url($donation->proof->file_path)); ?>" target="_blank">Lihat bukti transfer</a><?php else: ?><p class="mt-2 rounded-xl bg-amber-50 p-3 text-amber-700">Bukti fisik belum diupload; verifikasi dari status pembayaran/VA/QRIS.</p><?php endif; ?></div>
            <form method="post" action="<?php echo e(route('admin.donations.verify',$donation)); ?>" class="space-y-2"><?php echo csrf_field(); ?> <?php echo method_field('patch'); ?><textarea class="input" name="admin_notes" placeholder="Catatan admin"></textarea><div class="flex gap-2"><button class="btn-primary flex-1" name="action" value="approve">Approve</button><button class="btn-secondary flex-1" name="action" value="reject">Reject</button></div></form>
        </div>
    </div>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
    <div class="card text-center text-slate-500">Tidak ada donasi menunggu verifikasi.</div>
<?php endif; ?>
</div>
<div class="mt-6"><?php echo e($donations->links()); ?></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\projek-rpl\projek-rpl-master\projek-rpl-master\resources\views/admin/donations/index.blade.php ENDPATH**/ ?>