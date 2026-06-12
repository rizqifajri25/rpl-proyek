

<?php $__env->startSection('page-title', 'Verifikasi Campaign'); ?>

<?php $__env->startSection('content'); ?>
<div class="mb-6 flex flex-wrap items-center justify-between gap-3">
    <div><h1 class="text-3xl font-extrabold text-slate-900">Verifikasi & Kelola Campaign</h1><p class="text-sm text-slate-500">Admin dapat membuat, mengedit, menghapus, dan memverifikasi campaign fundraiser.</p></div>
    <a class="btn-primary" href="<?php echo e(route('admin.campaigns.create')); ?>">+ Buat Campaign</a>
</div>

<div class="space-y-4">
<?php $__empty_1 = true; $__currentLoopData = $campaigns; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $campaign): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
    <div class="card">
        <div class="grid gap-4 lg:grid-cols-[1fr,320px]">
            <div>
                <div class="flex flex-wrap items-center gap-2">
                    <p class="text-lg font-extrabold text-slate-900"><?php echo e($campaign->title); ?></p>
                    <span class="badge <?php echo e($campaign->status === 'active' ? 'bg-emerald-100 text-emerald-700' : ($campaign->status === 'rejected' ? 'bg-red-100 text-red-700' : 'bg-amber-100 text-amber-700')); ?>"><?php echo e(ucfirst($campaign->status)); ?></span>
                </div>
                <p class="mt-1 text-sm text-slate-600"><?php echo e($campaign->category->name); ?> · Rp <?php echo e(number_format($campaign->target_amount,0,',','.')); ?> · Fundraiser: <?php echo e($campaign->fundraiser->name ?? '-'); ?></p>
                <p class="mt-2 text-sm text-slate-600"><?php echo e($campaign->short_description); ?></p>
                <div class="mt-4 flex flex-wrap gap-2">
                    <a class="btn-secondary text-sm" href="<?php echo e(route('campaigns.show', $campaign->slug)); ?>" target="_blank">Lihat Detail</a>
                    <a class="btn-secondary text-sm" href="<?php echo e(route('admin.campaigns.edit', $campaign)); ?>">Edit</a>
                    <form method="post" action="<?php echo e(route('admin.campaigns.destroy', $campaign)); ?>" onsubmit="return confirm('Hapus campaign ini?')"><?php echo csrf_field(); ?> <?php echo method_field('delete'); ?><button class="btn-secondary text-sm text-red-600">Hapus</button></form>
                </div>
            </div>
            <form method="post" action="<?php echo e(route('admin.campaigns.verify',$campaign)); ?>" class="space-y-2">
                <?php echo csrf_field(); ?> <?php echo method_field('patch'); ?>
                <textarea class="input" name="admin_notes" placeholder="Catatan verifikasi"><?php echo e(old('admin_notes', $campaign->admin_notes)); ?></textarea>
                <div class="flex gap-2"><button class="btn-primary flex-1" name="action" value="approve">Approve</button><button class="btn-secondary flex-1" name="action" value="reject">Reject</button></div>
            </form>
        </div>
    </div>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
    <div class="card text-center text-slate-500">Belum ada campaign.</div>
<?php endif; ?>
</div>
<div class="mt-6"><?php echo e($campaigns->links()); ?></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\projek-rpl\projek-rpl-master\projek-rpl-master\resources\views/admin/campaigns/index.blade.php ENDPATH**/ ?>