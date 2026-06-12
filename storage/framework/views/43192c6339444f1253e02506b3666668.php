<?php $__env->startSection('page-title', 'Pengaturan Platform & Profil'); ?>

<?php $__env->startSection('content'); ?>
<div class="mb-6">
    <h1 class="text-3xl font-extrabold text-slate-900">Pengaturan</h1>
    <p class="text-sm text-slate-500">Ubah konfigurasi platform donasi Sumsel Peduli dan perbarui foto profil Anda.</p>
</div>

<?php if(session('success')): ?>
    <div class="mb-6 rounded-2xl border border-emerald-200 bg-emerald-50 p-4 text-emerald-800">
        <?php echo e(session('success')); ?>

    </div>
<?php endif; ?>

<form method="post" action="<?php echo e(route('admin.settings.update')); ?>" enctype="multipart/form-data" class="space-y-6">
    <?php echo csrf_field(); ?>
    
    <div class="grid gap-6 md:grid-cols-3">
        <!-- Profile Settings Card -->
        <div class="card md:col-span-1 space-y-4">
            <h3 class="text-lg font-bold text-slate-900 border-b border-slate-100 pb-2">Foto Profil</h3>
            
            <div class="flex flex-col items-center py-4">
                <div class="relative h-32 w-32 rounded-full border border-slate-200 overflow-hidden bg-slate-100 shadow-sm flex items-center justify-center">
                    <?php if(
                        auth()->user()->avatar_path &&
                        Storage::disk('public')->exists(auth()->user()->avatar_path)
                    ): ?>
                        <img id="avatar-preview" src="<?php echo e(Storage::url(auth()->user()->avatar_path)); ?>" alt="Avatar" class="h-full w-full object-cover">
                    <?php else: ?>
                        <!-- Fallback initials avatar -->
                        <span id="avatar-fallback" class="text-3xl font-extrabold text-emerald-800 select-none">
                            <?php echo e(collect(explode(' ', auth()->user()->name))->map(fn($n) => mb_substr($n, 0, 1))->take(2)->join('')); ?>

                        </span>
                        <img id="avatar-preview" class="h-full w-full object-cover hidden">
                    <?php endif; ?>
                </div>
                
                <div class="mt-4 w-full">
                    <label class="block text-xs font-semibold text-slate-500 mb-1">Upload Foto Baru (Max 2MB)</label>
                    <input type="file" name="avatar" id="avatar-input" class="block w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100 cursor-pointer" accept="image/*">
                    <?php $__errorArgs = ['avatar'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <p class="text-red-500 text-xs mt-1"><?php echo e($message); ?></p>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
            </div>
        </div>

        <!-- Platform Settings Card -->
        <div class="card md:col-span-2 space-y-4">
            <h3 class="text-lg font-bold text-slate-900 border-b border-slate-100 pb-2">Konfigurasi Platform</h3>
            
            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="platform_name" class="block text-sm font-semibold text-slate-700">Nama Platform</label>
                    <input type="text" name="platform_name" id="platform_name" class="input" value="<?php echo e(old('platform_name', $settings['platform_name'] ?? '')); ?>" required>
                    <?php $__errorArgs = ['platform_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <p class="text-red-500 text-xs mt-1"><?php echo e($message); ?></p>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
                
                <div>
                    <label for="contact_email" class="block text-sm font-semibold text-slate-700">Email Hubungi Kami</label>
                    <input type="email" name="contact_email" id="contact_email" class="input" value="<?php echo e(old('contact_email', $settings['contact_email'] ?? '')); ?>" required>
                    <?php $__errorArgs = ['contact_email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <p class="text-red-500 text-xs mt-1"><?php echo e($message); ?></p>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
                
                <div>
                    <label for="contact_phone" class="block text-sm font-semibold text-slate-700">Nomor Telepon/WhatsApp</label>
                    <input type="text" name="contact_phone" id="contact_phone" class="input" value="<?php echo e(old('contact_phone', $settings['contact_phone'] ?? '')); ?>" required>
                    <?php $__errorArgs = ['contact_phone'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <p class="text-red-500 text-xs mt-1"><?php echo e($message); ?></p>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <div>
                    <label for="min_donation" class="block text-sm font-semibold text-slate-700">Minimal Donasi (Rp)</label>
                    <input type="number" name="min_donation" id="min_donation" class="input" min="1000" value="<?php echo e(old('min_donation', $settings['min_donation'] ?? 10000)); ?>" required>
                    <?php $__errorArgs = ['min_donation'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <p class="text-red-500 text-xs mt-1"><?php echo e($message); ?></p>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <div>
                    <label for="platform_fee_percent" class="block text-sm font-semibold text-slate-700">Biaya Operasional Yayasan (%)</label>
                    <input type="number" step="0.1" name="platform_fee_percent" id="platform_fee_percent" class="input" min="0" max="100" value="<?php echo e(old('platform_fee_percent', $settings['platform_fee_percent'] ?? 5)); ?>" required>
                    <?php $__errorArgs = ['platform_fee_percent'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <p class="text-red-500 text-xs mt-1"><?php echo e($message); ?></p>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <div class="flex items-center gap-3">
                    <div class="flex-1">
                        <label class="block text-sm font-semibold text-slate-700">Mode Pemeliharaan Situs</label>
                        <p class="text-xs text-slate-500">Aktifkan apabila Anda ingin menutup sementara akses publik ke platform.</p>
                    </div>
                    <div>
                        <label class="inline-flex items-center">
                            <input type="checkbox" name="maintenance_mode" value="1" class="mr-2" <?php echo e(old('maintenance_mode', $settings['maintenance_mode'] ?? false) ? 'checked' : ''); ?>>
                            <span class="text-sm">Aktif</span>
                        </label>
                    </div>
                </div>
            </div>
            
            <div class="border-t border-slate-100 pt-4 flex justify-end">
                <button type="submit" class="btn-primary py-2 px-6">
                    Simpan Perubahan
                </button>
            </div>
        </div>
    </div>
</form>

<script>
    // Live preview of upload photo
    document.getElementById('avatar-input').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(event) {
                const preview = document.getElementById('avatar-preview');
                const fallback = document.getElementById('avatar-fallback');
                
                preview.src = event.target.result;
                preview.classList.remove('hidden');
                if (fallback) {
                    fallback.classList.add('hidden');
                }
            }
            reader.readAsDataURL(file);
        }
    });
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\projek-rpl\projek-rpl-master\projek-rpl-master\resources\views/admin/settings/index.blade.php ENDPATH**/ ?>