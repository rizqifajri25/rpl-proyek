<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Admin — Sumsel Peduli</title>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
</head>
<body class="bg-emerald-950 text-slate-800 min-h-screen flex items-center justify-center">
    <div class="w-full max-w-md px-4">
 
        
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center h-16 w-16 rounded-2xl bg-emerald-600 shadow-lg mb-4">
                <svg width="32" height="32" viewBox="0 0 24 24" fill="none">
                    <path d="M12 2C8 2 4 5 4 9C4 13 7 16 10 18L12 22L14 18C17 16 20 13 20 9C20 5 16 2 12 2Z" fill="white" opacity="0.9"/>
                    <path d="M12 6C10.3 6 9 7.3 9 9C9 10.7 10.3 12 12 12C13.7 12 15 10.7 15 9C15 7.3 13.7 6 12 6Z" fill="#065f46"/>
                </svg>
            </div>
            <p class="text-emerald-400 text-sm uppercase tracking-widest font-semibold">Admin Panel</p>
            <h1 class="text-2xl font-extrabold text-white mt-1">Sumsel Peduli</h1>
            <p class="text-emerald-300 text-sm mt-2">Masuk sebagai administrator</p>
        </div>
 
        
        <div class="rounded-3xl bg-white p-8 shadow-2xl">
 
            <?php if(session('status')): ?>
                <div class="mb-4 rounded-xl border border-emerald-200 bg-emerald-50 p-3 text-sm text-emerald-800">
                    <?php echo e(session('status')); ?>

                </div>
            <?php endif; ?>
 
            <form method="POST" action="<?php echo e(route('admin.login')); ?>" class="space-y-4">
                <?php echo csrf_field(); ?>
 
                <div>
                    <label for="email" class="block text-sm font-semibold text-slate-700 mb-1.5">Email Admin</label>
                    <input id="email" type="email" name="email" value="<?php echo e(old('email')); ?>" required autofocus
                           class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none focus:border-emerald-400 focus:ring-2 focus:ring-emerald-100 transition placeholder-slate-400"
                           placeholder="admin@sumsel.com">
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
                    <label for="password" class="block text-sm font-semibold text-slate-700 mb-1.5">Password</label>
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
 
                <button type="submit"
                        class="w-full rounded-xl bg-emerald-600 py-3.5 text-sm font-extrabold text-white hover:bg-emerald-700 transition shadow-lg mt-2">
                    Masuk ke Admin Panel
                </button>
            </form>
 
            <div class="mt-6 text-center">
                <a href="<?php echo e(route('home')); ?>" class="text-sm text-slate-400 hover:text-slate-600 transition">
                    ← Kembali ke Website
                </a>
            </div>
        </div>
 
        <p class="text-center text-xs text-emerald-600 mt-6">
            Akses terbatas — hanya untuk administrator
        </p>
    </div>
</body>
</html><?php /**PATH D:\projek-rpl\projek-rpl-master\projek-rpl-master\resources\views/admin/login.blade.php ENDPATH**/ ?>