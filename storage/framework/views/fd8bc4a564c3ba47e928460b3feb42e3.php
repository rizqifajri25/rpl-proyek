<?php $__env->startSection('page-title', 'Laporan Riwayat Donasi'); ?>

<?php $__env->startSection('content'); ?>
<div class="mb-6">
    <h1 class="text-3xl font-extrabold text-slate-900">Laporan Riwayat Donasi</h1>
    <p class="text-sm text-slate-500">Lihat semua riwayat donasi dari seluruh campaign yang telah masuk, dengan opsi filtering dan hapus data.</p>
</div>

<!-- Filter Section -->
<div class="card mb-6">
    <form method="get" action="<?php echo e(route('admin.reports.index')); ?>" class="flex flex-col gap-4 md:flex-row md:items-end">
        <div class="flex-1">
            <label for="campaign_id" class="block text-sm font-semibold text-slate-700">Filter Berdasarkan Campaign</label>
            <select name="campaign_id" id="campaign_id" class="input mt-1" onchange="this.form.submit()">
                <option value="">-- Semua Campaign --</option>
                <?php $__currentLoopData = $campaigns; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $campaign): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($campaign->id); ?>" <?php echo e(request('campaign_id') == $campaign->id ? 'selected' : ''); ?>>
                        <?php echo e($campaign->title); ?>

                    </option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>
        <div>
            <a href="<?php echo e(route('admin.reports.index')); ?>" class="btn-secondary block w-full text-center py-2 px-4">Reset Filter</a>
        </div>
    </form>
</div>

<!-- Donation History List -->
<div class="card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="border-b border-slate-200 bg-slate-50 text-slate-600 font-semibold uppercase">
                <tr>
                    <th class="px-6 py-4">Donatur</th>
                    <th class="px-6 py-4">Campaign</th>
                    <th class="px-6 py-4 text-center">Waktu Donasi</th>
                    <th class="px-6 py-4 text-right">Jumlah</th>
                    <th class="px-6 py-4 text-center">Status</th>
                    <th class="px-6 py-4 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                <?php $__empty_1 = true; $__currentLoopData = $donations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $donation): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr class="hover:bg-slate-50/70">
                        <td class="px-6 py-4">
                            <div class="font-bold text-slate-900"><?php echo e($donation->donor_name); ?></div>
                            <div class="text-xs text-slate-500"><?php echo e($donation->donor_email); ?></div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="text-slate-700 max-w-xs truncate text-wrap" title="<?php echo e($donation->campaign->title); ?>">
                                <?php echo e($donation->campaign->title); ?>

                            </div>
                        </td>
                        <td class="px-6 py-4 text-center text-slate-500 whitespace-nowrap">
                            <?php echo e($donation->created_at->format('d M Y H:i')); ?>

                        </td>
                        <td class="px-6 py-4 text-right font-extrabold text-emerald-700 whitespace-nowrap">
                            Rp <?php echo e(number_format($donation->amount, 0, ',', '.')); ?>

                        </td>
                        <td class="px-6 py-4 text-center">
                            <?php if($donation->status === 'verified'): ?>
                                <span class="badge bg-emerald-100 text-emerald-700">Verified</span>
                            <?php elseif($donation->status === 'rejected'): ?>
                                <span class="badge bg-red-100 text-red-700">Rejected</span>
                            <?php else: ?>
                                <span class="badge bg-amber-100 text-amber-700">Waiting</span>
                            <?php endif; ?>
                        </td>
                        <td class="px-6 py-4 text-center">
                            <form method="post" action="<?php echo e(route('admin.donations.destroy', $donation)); ?>" onsubmit="return confirm('Apakah Anda benar-benar yakin ingin menghapus data donasi dari <?php echo e($donation->donor_name); ?>? Tindakan ini akan mengupdate total dana terkumpul campaign jika statusnya verified.')" class="inline-block">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('delete'); ?>
                                <button type="submit" class="font-semibold text-red-600 hover:text-red-800 focus:outline-none">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="6" class="px-6 py-8 text-center text-slate-500">
                            Belum ada riwayat donasi yang sesuai filter.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    
    <?php if($donations->hasPages()): ?>
        <div class="border-t border-slate-100 px-6 py-4 bg-slate-50">
            <?php echo e($donations->links()); ?>

        </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\projek-rpl\projek-rpl-master\projek-rpl-master\resources\views/admin/reports/index.blade.php ENDPATH**/ ?>