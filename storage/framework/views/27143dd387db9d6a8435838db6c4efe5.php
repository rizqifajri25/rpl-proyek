

<?php $__env->startSection('page-title', 'Sertifikat Donasi'); ?>

<?php $__env->startSection('content'); ?>
<section class="card">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-900">Sertifikat Donasi</h1>
            <p class="text-sm text-slate-500">Generate otomatis setelah donasi berhasil, download ulang, dan kirim email sertifikat.</p>
        </div>
    </div>

    <div class="mt-6 overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                <tr><th class="px-4 py-3">Nomor</th><th>Donatur</th><th>Campaign</th><th>Nominal</th><th>Tanggal</th><th>Aksi</th></tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                <?php $__empty_1 = true; $__currentLoopData = $certificates; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $certificate): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td class="px-4 py-3 font-bold text-slate-800"><?php echo e($certificate->certificate_number); ?></td>
                        <td><?php echo e($certificate->donation->donor_name); ?></td>
                        <td><?php echo e($certificate->donation->campaign->title); ?></td>
                        <td>Rp <?php echo e(number_format($certificate->donation->amount, 0, ',', '.')); ?></td>
                        <td><?php echo e($certificate->issued_at->format('d M Y')); ?></td>
                        <td class="flex flex-wrap gap-2 py-3">
                            <a class="btn-secondary text-xs" href="<?php echo e(route('certificates.download', $certificate)); ?>">Download PDF</a>
                            <form method="post" action="<?php echo e(route('admin.certificates.regenerate', $certificate)); ?>"><?php echo csrf_field(); ?><button class="btn-secondary text-xs">Generate Ulang</button></form>
                            <form method="post" action="<?php echo e(route('admin.certificates.email', $certificate)); ?>"><?php echo csrf_field(); ?><button class="btn-primary text-xs">Email</button></form>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="6" class="px-4 py-6 text-center text-slate-500">Belum ada sertifikat.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <div class="mt-4"><?php echo e($certificates->links()); ?></div>
</section>

<section class="card mt-6">
    <h2 class="text-xl font-extrabold text-slate-900">Donasi Terverifikasi Tanpa Sertifikat</h2>
    <div class="mt-4 space-y-3">
        <?php $__empty_1 = true; $__currentLoopData = $verifiedWithoutCertificate; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $donation): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-slate-200 p-4">
                <div><p class="font-bold"><?php echo e($donation->donor_name); ?> · Rp <?php echo e(number_format($donation->amount, 0, ',', '.')); ?></p><p class="text-sm text-slate-500"><?php echo e($donation->campaign->title); ?></p></div>
                <form method="post" action="<?php echo e(route('admin.certificates.generate', $donation)); ?>"><?php echo csrf_field(); ?><button class="btn-primary">Generate Sertifikat</button></form>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <p class="rounded-2xl bg-slate-50 p-4 text-slate-500">Semua donasi terverifikasi sudah memiliki sertifikat.</p>
        <?php endif; ?>
    </div>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\projek-rpl\projek-rpl-master\projek-rpl-master\resources\views/admin/certificates/index.blade.php ENDPATH**/ ?>