<?php $__env->startSection('content'); ?>
<div class="min-h-[70vh] flex items-center justify-center py-8">
    <div class="w-full max-w-md">

        
        <div class="text-center mb-8">
            <a href="<?php echo e(route('home')); ?>" class="inline-flex items-center gap-2 mb-6">
                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-emerald-600 text-white shadow-lg">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none"><path d="M12 2C8 2 4 5 4 9C4 13 7 16 10 18L12 22L14 18C17 16 20 13 20 9C20 5 16 2 12 2Z" fill="white" opacity="0.9"/><path d="M12 6C10.3 6 9 7.3 9 9C9 10.7 10.3 12 12 12C13.7 12 15 10.7 15 9C15 7.3 13.7 6 12 6Z" fill="#065f46"/></svg>
                </div>
                <div class="text-left">
                    <span class="text-xl font-extrabold text-emerald-700 block leading-none">Sumsel Peduli</span>
                    <span class="text-xs text-emerald-500">#OrangBaik</span>
                </div>
            </a>
            <h1 class="text-2xl font-extrabold text-slate-800">Masuk ke Akun Anda</h1>
            <p class="mt-2 text-sm text-slate-500">Bergabung bersama ribuan #OrangBaik di Sumatera Selatan</p>
        </div>

        
        <div class="rounded-3xl border border-slate-200 bg-white p-8 shadow-lg">

            <?php if(session('status')): ?>
                <div class="mb-4 rounded-xl border border-emerald-200 bg-emerald-50 p-3 text-sm text-emerald-800">
                    <?php echo e(session('status')); ?>

                </div>
            <?php endif; ?>

            <form method="post" action="<?php echo e(route('login')); ?>" class="space-y-4">
                <?php echo csrf_field(); ?>

                <div>
                    <label for="email" class="block text-sm font-semibold text-slate-700 mb-1.5">Email</label>
                    <input id="email" type="email" name="email" value="<?php echo e(old('email')); ?>" required autofocus
                           class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none focus:border-emerald-400 focus:ring-2 focus:ring-emerald-100 transition placeholder-slate-400"
                           placeholder="nama@email.com">
                    <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <p class="mt-1 text-xs text-red-500"><?php echo e($message); ?></p>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <div>
                    <div class="flex items-center justify-between mb-1.5">
                        <label for="password" class="block text-sm font-semibold text-slate-700">Password</label>
                        <?php if(Route::has('password.request')): ?>
                        <a href="<?php echo e(route('password.request')); ?>" class="text-xs font-medium text-emerald-600 hover:text-emerald-700 transition">
                            Lupa password?
                        </a>
                        <?php endif; ?>
                    </div>
                    <input id="password" type="password" name="password" required
                           class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none focus:border-emerald-400 focus:ring-2 focus:ring-emerald-100 transition placeholder-slate-400"
                           placeholder="••••••••">
                    <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <p class="mt-1 text-xs text-red-500"><?php echo e($message); ?></p>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <div class="flex items-center gap-2">
                    <input type="checkbox" name="remember" id="remember" class="h-4 w-4 rounded border-slate-300 text-emerald-600 focus:ring-emerald-500">
                    <label for="remember" class="text-sm text-slate-600 select-none">Ingat saya</label>
                </div>

                <button type="submit"
                        class="w-full rounded-xl bg-emerald-600 py-3.5 text-sm font-extrabold text-white hover:bg-emerald-700 transition shadow-lg hover:shadow-emerald-200 mt-2">
                    Masuk Sekarang
                </button>
            </form>

            <div class="mt-6 border-t border-slate-100 pt-5 text-center">
                <p class="text-sm text-slate-500">
                    Belum punya akun?
                    <a href="<?php echo e(route('register')); ?>" class="font-bold text-emerald-600 hover:text-emerald-700 transition">
                        Daftar Gratis
                    </a>
                </p>
            </div>
        </div>

        
        <div class="mt-6 flex items-center justify-center gap-6 text-xs text-slate-400">
            <span class="flex items-center gap-1">🔒 Aman & Terenkripsi</span>
            <span class="flex items-center gap-1">✅ Terverifikasi Admin</span>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.user', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\natal\Desktop\Documents\CoolYeah\RPL\Aplikasi_RPL\projek-rpl-master\resources\views/auth/login.blade.php ENDPATH**/ ?>