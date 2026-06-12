<?php $__env->startSection('page-title', 'Pengelolaan Pengguna'); ?>

<?php $__env->startSection('content'); ?>
<div class="mb-6">
    <h1 class="text-3xl font-extrabold text-slate-900">Pengelolaan Pengguna</h1>
    <p class="text-sm text-slate-500">Kelola status keaktifan, peran, banding akun, dan penghapusan akun donatur dan fundraiser.</p>
</div>

<?php if(session('success')): ?>
    <div class="mb-6 rounded-2xl border border-emerald-200 bg-emerald-50 p-4 text-emerald-800">
        <?php echo e(session('success')); ?>

    </div>
<?php endif; ?>

<div class="card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="border-b border-slate-200 bg-slate-50 text-slate-600 font-semibold uppercase">
                <tr>
                    <th class="px-6 py-4">Profil Pengguna</th>
                    <th class="px-6 py-4">Peran</th>
                    <th class="px-6 py-4">Status</th>
                    <th class="px-6 py-4">Detail Nonaktif & Banding</th>
                    <th class="px-6 py-4 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                <?php $__empty_1 = true; $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr class="hover:bg-slate-50/70">
                        <td class="px-6 py-4">
                            <div class="font-bold text-slate-900"><?php echo e($user->name); ?></div>
                            <div class="text-xs text-slate-500"><?php echo e($user->email); ?></div>
                            <div class="text-xs text-slate-400 mt-0.5"><?php echo e($user->phone ?: '-'); ?></div>
                        </td>
                        <td class="px-6 py-4">
                            <?php if($user->isRole('admin')): ?>
                                <span class="badge bg-purple-100 text-purple-700">Admin Yayasan</span>
                            <?php elseif($user->isRole('fundraiser')): ?>
                                <span class="badge bg-blue-100 text-blue-700">Fundraiser</span>
                            <?php else: ?>
                                <span class="badge bg-slate-100 text-slate-700">Donatur</span>
                            <?php endif; ?>
                        </td>
                        <td class="px-6 py-4">
                            <?php if($user->is_active): ?>
                                <span class="badge bg-emerald-100 text-emerald-700">Aktif</span>
                            <?php else: ?>
                                <span class="badge bg-red-100 text-red-700">Nonaktif</span>
                            <?php endif; ?>
                        </td>
                        <td class="px-6 py-4 max-w-xs">
                            <?php if(!$user->is_active): ?>
                                <div class="text-xs space-y-1">
                                    <p class="text-slate-600"><span class="font-bold">Alasan:</span> <?php echo e($user->deactivated_reason); ?></p>
                                    <p class="text-slate-600"><span class="font-bold">Durasi:</span> <?php echo e($user->deactivation_duration); ?></p>
                                </div>
                                
                                <?php if($user->appeal_status === 'pending'): ?>
                                    <div class="mt-2 p-3 border border-amber-200 bg-amber-50 rounded-xl text-xs text-amber-800">
                                        <p class="font-bold mb-1">Mengajukan Banding:</p>
                                        <p class="italic mb-2">"<?php echo e($user->appeal_reason); ?>"</p>
                                        <div class="flex gap-2">
                                            <form method="post" action="<?php echo e(route('admin.users.appeal.approve', $user)); ?>">
                                                <?php echo csrf_field(); ?>
                                                <?php echo method_field('patch'); ?>
                                                <button type="submit" class="bg-emerald-600 text-white rounded-lg px-2.5 py-1.5 font-bold hover:bg-emerald-700 transition text-[10px]">
                                                    Setujui
                                                </button>
                                            </form>
                                            <form method="post" action="<?php echo e(route('admin.users.appeal.reject', $user)); ?>">
                                                <?php echo csrf_field(); ?>
                                                <?php echo method_field('patch'); ?>
                                                <button type="submit" class="bg-red-600 text-white rounded-lg px-2.5 py-1.5 font-bold hover:bg-red-700 transition text-[10px]">
                                                    Tolak
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                <?php elseif($user->appeal_status === 'rejected'): ?>
                                    <div class="mt-1.5 text-[11px] text-red-600 font-bold">
                                        Banding Sebelumnya Ditolak
                                    </div>
                                <?php endif; ?>
                            <?php else: ?>
                                <span class="text-slate-400 text-xs">-</span>
                            <?php endif; ?>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex flex-col items-center gap-2">
                                <?php if($user->is_active): ?>
                                    <details class="group w-full max-w-[160px]">
                                        <summary class="btn-secondary text-xs cursor-pointer select-none text-center py-1.5 px-3 block">Nonaktifkan</summary>
                                        <form method="post" action="<?php echo e(route('admin.users.deactivate', $user)); ?>" class="mt-2 p-3 border border-slate-200 bg-slate-50 rounded-xl space-y-2 text-left w-full">
                                            <?php echo csrf_field(); ?>
                                            <?php echo method_field('patch'); ?>
                                            <div>
                                                <label class="block text-[10px] font-semibold text-slate-500">Alasan</label>
                                                <input type="text" name="deactivated_reason" class="input py-1 px-2 text-xs" placeholder="Spamming / Pelanggaran" required>
                                            </div>
                                            <div>
                                                <label class="block text-[10px] font-semibold text-slate-500">Durasi</label>
                                                <input type="text" name="deactivation_duration" class="input py-1 px-2 text-xs" placeholder="7 hari / Selamanya" required>
                                            </div>
                                            <button type="submit" class="btn-primary py-1.5 px-3 text-xs w-full mt-1">Simpan</button>
                                        </form>
                                    </details>
                                <?php else: ?>
                                    <form method="post" action="<?php echo e(route('admin.users.activate', $user)); ?>" class="w-full max-w-[160px]">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('patch'); ?>
                                        <button type="submit" class="btn-primary text-xs w-full py-1.5 px-3">
                                            Aktifkan
                                        </button>
                                    </form>
                                <?php endif; ?>

                                <form method="post" action="<?php echo e(route('admin.users.destroy', $user)); ?>" onsubmit="return confirm('Apakah Anda yakin ingin menghapus akun <?php echo e($user->name); ?> secara permanen? Semua data campaign dan donasinya akan terhapus.')" class="w-full max-w-[160px]">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('delete'); ?>
                                    <button type="submit" class="btn-secondary text-xs text-red-600 hover:bg-red-50 hover:text-red-700 w-full py-1.5 px-3">
                                        Hapus Akun
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="5" class="px-6 py-8 text-center text-slate-500">
                            Tidak ada pengguna lain terdaftar.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <?php if($users->hasPages()): ?>
        <div class="border-t border-slate-100 px-6 py-4 bg-slate-50">
            <?php echo e($users->links()); ?>

        </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\projek-rpl\projek-rpl-master\projek-rpl-master\resources\views/admin/users/index.blade.php ENDPATH**/ ?>