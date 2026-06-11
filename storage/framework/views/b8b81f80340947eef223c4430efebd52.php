<?php $__env->startSection('content'); ?>


<nav class="mb-6 flex items-center gap-2 text-sm text-slate-500 flex-wrap">
    <a href="<?php echo e(route('home')); ?>" class="hover:text-emerald-600 transition flex items-center gap-1">
        <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
        Beranda
    </a>
    <svg class="h-3.5 w-3.5 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
    <a href="<?php echo e(route('campaigns.index')); ?>" class="hover:text-emerald-600 transition">Campaign</a>
    <svg class="h-3.5 w-3.5 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
    <span class="truncate text-slate-700 font-medium max-w-[200px] sm:max-w-none"><?php echo e($campaign->title); ?></span>
</nav>

<div class="grid gap-8 lg:grid-cols-3">

    
    <article class="lg:col-span-2">

        
        <div class="relative overflow-hidden rounded-3xl shadow-lg">
            
            <img src="<?php echo e(asset('images/' . $campaign->image())); ?>"
                 alt="<?php echo e($campaign->title); ?>"
                 class="aspect-video w-full object-cover"
                 onerror="this.src='https://images.unsplash.com/photo-1532629345422-7515f3d16bb6?w=800&h=450&fit=crop'">
            
            <div class="absolute inset-0 bg-gradient-to-t from-black/50 via-transparent to-transparent"></div>
            <div class="absolute left-4 top-4 flex items-center gap-1.5 rounded-full bg-emerald-600/90 px-3 py-1.5 text-xs font-bold text-white backdrop-blur-sm">
                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                Verified
            </div>
            <div class="absolute right-4 top-4 rounded-full bg-white/90 px-3 py-1 text-xs font-semibold text-emerald-700 backdrop-blur-sm">
                <?php echo e($campaign->category->name); ?>

            </div>
            
            <?php if($campaign->ends_at): ?>
            <div class="absolute bottom-4 right-4 rounded-xl bg-black/60 px-3 py-1.5 text-xs font-bold text-white backdrop-blur-sm">
                🕒 <?php echo e(now()->diffInDays($campaign->ends_at)); ?> hari lagi
            </div>
            <?php endif; ?>
        </div>

        
        <div class="mt-6">
            <h1 class="text-2xl font-extrabold text-slate-900 sm:text-3xl leading-tight">
                <?php echo e($campaign->title); ?>

            </h1>
            <div class="mt-3 flex flex-wrap items-center gap-3 text-sm text-slate-500">
                <span class="flex items-center gap-1">
                    <svg class="h-4 w-4 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    <?php echo e($campaign->location); ?>

                </span>
                <span class="flex items-center gap-1.5">
                    
                    <div class="flex h-6 w-6 items-center justify-center rounded-full bg-emerald-600 text-xs font-bold text-white">
                        <?php echo e(strtoupper(substr($campaign->fundraiser->name, 0, 1))); ?>

                    </div>
                    Oleh <span class="font-semibold text-slate-700"><?php echo e($campaign->fundraiser->name); ?></span>
                </span>
                <?php if($campaign->fundraiser->email_verified_at): ?>
                    <span class="inline-flex items-center gap-1 rounded-full bg-emerald-50 border border-emerald-200 px-2.5 py-0.5 text-xs font-semibold text-emerald-700">
                        <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                        Akun Terverifikasi
                    </span>
                <?php endif; ?>
            </div>
        </div>

        
        <div class="mt-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <div class="mb-3 flex items-center justify-between text-sm">
                <span class="font-semibold text-emerald-600"><?php echo e(number_format($campaign->progressPercentage(), 0)); ?>% dari target</span>
                <span class="text-slate-500">Target: Rp <?php echo e(number_format($campaign->target_amount, 0, ',', '.')); ?></span>
            </div>
            <div class="h-4 overflow-hidden rounded-full bg-slate-100 shadow-inner">
                <div class="h-full rounded-full bg-gradient-to-r from-emerald-500 to-emerald-400 transition-all relative"
                     style="width: <?php echo e(min(100, $campaign->progressPercentage())); ?>%">
                    <div class="absolute inset-0 rounded-full bg-white/30 animate-pulse"></div>
                </div>
            </div>
            <div class="mt-5 grid grid-cols-3 gap-4 text-center">
                <div class="rounded-xl bg-emerald-50 p-3">
                    <p class="text-lg font-extrabold text-slate-800">
                        Rp <?php echo e(number_format($campaign->collected_amount, 0, ',', '.')); ?>

                    </p>
                    <p class="text-xs text-slate-500 mt-0.5">Terkumpul</p>
                </div>
                <div class="rounded-xl bg-blue-50 p-3">
                    <p class="text-lg font-extrabold text-blue-600"><?php echo e(number_format($campaign->progressPercentage(), 0)); ?>%</p>
                    <p class="text-xs text-slate-500 mt-0.5">Tercapai</p>
                </div>
                <div class="rounded-xl bg-orange-50 p-3">
                    <p class="text-lg font-extrabold text-slate-800">
                        <?php echo e($campaign->donations()->where('status', 'verified')->count()); ?>

                    </p>
                    <p class="text-xs text-slate-500 mt-0.5">Donatur</p>
                </div>
            </div>
        </div>

        
        <div class="mt-8">
            
            <div class="flex gap-1 overflow-x-auto rounded-2xl border border-slate-200 bg-white p-1.5 shadow-sm">
                <?php $__currentLoopData = [
                    ['deskripsi', 'Deskripsi', '📄'],
                    ['update', 'Update', '🔔'],
                    ['laporan', 'Laporan Dana', '📊'],
                    ['donatur', 'Donatur (' . $campaign->donations()->where('status','verified')->count() . ')', '👥'],
                ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$key, $label, $icon]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <button onclick="switchTab('<?php echo e($key); ?>')" id="tab-btn-<?php echo e($key); ?>"
                        class="flex-shrink-0 flex items-center gap-1.5 rounded-xl px-3 py-2 text-xs sm:text-sm font-semibold transition
                               <?php echo e($key === 'deskripsi' ? 'bg-emerald-600 text-white shadow-sm' : 'text-slate-500 hover:text-slate-700 hover:bg-slate-50'); ?>">
                    <span><?php echo e($icon); ?></span>
                    <span class="hidden sm:inline"><?php echo e($label); ?></span>
                    <span class="sm:hidden"><?php echo e(explode(' ', $label)[0]); ?></span>
                </button>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>

            
            <div id="tab-deskripsi" class="mt-4 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <h2 class="text-lg font-bold text-slate-800 flex items-center gap-2">
                    <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-emerald-100 text-emerald-600 text-sm">📄</span>
                    Deskripsi Campaign
                </h2>
                <p class="mt-4 whitespace-pre-line leading-7 text-slate-600"><?php echo e($campaign->story); ?></p>

                
                <div class="mt-6 flex items-start gap-3 rounded-xl bg-emerald-50 p-4 border border-emerald-100">
                    <svg class="h-5 w-5 text-emerald-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <p class="text-sm text-emerald-800">Campaign ini telah diverifikasi oleh tim admin Sumsel Peduli. Setiap donasi akan disalurkan langsung kepada penerima manfaat.</p>
                </div>
            </div>

            
            <div id="tab-update" class="mt-4 hidden rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <h2 class="text-lg font-bold text-slate-800 flex items-center gap-2">
                    <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-blue-100 text-blue-600 text-sm">🔔</span>
                    Update Terbaru
                </h2>
                <?php $__empty_1 = true; $__currentLoopData = $campaign->updates()->orderByDesc('published_at')->get(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $update): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="mt-5 flex gap-4">
                        <div class="flex flex-col items-center">
                            <div class="flex h-9 w-9 items-center justify-center rounded-full bg-emerald-600 text-white text-xs font-bold shrink-0">
                                <?php echo e($loop->iteration); ?>

                            </div>
                            <?php if(!$loop->last): ?>
                                <div class="mt-2 flex-1 w-0.5 bg-emerald-100 min-h-[30px]"></div>
                            <?php endif; ?>
                        </div>
                        <div class="flex-1 pb-5">
                            <div class="flex items-start justify-between gap-2 flex-wrap">
                                <p class="font-bold text-slate-800"><?php echo e($update->title); ?></p>
                                <span class="shrink-0 rounded-full bg-slate-100 px-2.5 py-0.5 text-xs text-slate-500">
                                    <?php echo e(optional($update->published_at)->format('d M Y')); ?>

                                </span>
                            </div>
                            <p class="mt-2 text-sm leading-relaxed text-slate-600"><?php echo e($update->content); ?></p>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="mt-6 flex flex-col items-center py-8 text-center">
                        <span class="text-4xl mb-3">🔔</span>
                        <p class="text-slate-400 font-medium">Belum ada update untuk campaign ini</p>
                        <p class="text-sm text-slate-400 mt-1">Pantau terus perkembangan campaign ini</p>
                    </div>
                <?php endif; ?>
            </div>

            
            <div id="tab-laporan" class="mt-4 hidden rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <h2 class="text-lg font-bold text-slate-800 flex items-center gap-2">
                    <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-orange-100 text-orange-600 text-sm">📊</span>
                    Laporan Penggunaan Dana
                </h2>
                <?php $__empty_1 = true; $__currentLoopData = $campaign->transparencyReports; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $report): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="mt-4 rounded-xl border border-emerald-100 bg-emerald-50 p-4 hover:border-emerald-300 transition">
                        <div class="flex items-start justify-between gap-3 flex-wrap">
                            <p class="font-bold text-slate-800"><?php echo e($report->title); ?></p>
                            <span class="rounded-xl bg-emerald-600 px-3 py-1.5 text-sm font-bold text-white">
                                Rp <?php echo e(number_format($report->amount_used, 0, ',', '.')); ?>

                            </span>
                        </div>
                        <p class="mt-2 text-sm text-slate-600 leading-relaxed"><?php echo e($report->description); ?></p>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="mt-6 flex flex-col items-center py-8 text-center">
                        <span class="text-4xl mb-3">📊</span>
                        <p class="text-slate-400 font-medium">Laporan dana belum tersedia</p>
                        <p class="text-sm text-slate-400 mt-1">Laporan akan diupdate secara berkala oleh penggalang dana</p>
                    </div>
                <?php endif; ?>
            </div>

            
            <div id="tab-donatur" class="mt-4 hidden rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <h2 class="text-lg font-bold text-slate-800 flex items-center gap-2">
                    <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-purple-100 text-purple-600 text-sm">👥</span>
                    Daftar Donatur
                </h2>
                <?php $__empty_1 = true; $__currentLoopData = $campaign->donations()->where('status','verified')->latest('verified_at')->limit(20)->get(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $donation): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="mt-4 flex items-center gap-3 rounded-xl border border-slate-100 p-3 hover:border-emerald-200 hover:bg-emerald-50/50 transition">
                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-gradient-to-br from-emerald-400 to-emerald-600 text-sm font-bold text-white">
                            <?php echo e(strtoupper(substr($donation->donor_name ?: 'A', 0, 1))); ?>

                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-bold text-slate-800 truncate"><?php echo e($donation->donor_name ?: 'Donatur Anonim'); ?></p>
                            <?php if($donation->message): ?>
                                <p class="text-xs text-slate-500 italic line-clamp-1">"<?php echo e($donation->message); ?>"</p>
                            <?php endif; ?>
                        </div>
                        <div class="text-right shrink-0">
                            <p class="text-sm font-extrabold text-emerald-600">Rp <?php echo e(number_format($donation->amount, 0, ',', '.')); ?></p>
                            <p class="text-xs text-slate-400"><?php echo e(optional($donation->verified_at)->format('d M Y')); ?></p>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="mt-6 flex flex-col items-center py-8 text-center">
                        <span class="text-4xl mb-3">💚</span>
                        <p class="text-slate-400 font-medium">Jadilah donatur pertama!</p>
                        <p class="text-sm text-slate-400 mt-1">Bantu campaign ini mencapai targetnya</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>

    </article>

    
    <aside class="space-y-4 lg:sticky lg:top-24 lg:self-start">

        
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="mb-3">
                <p class="text-2xl font-extrabold text-emerald-600">
                    Rp <?php echo e(number_format($campaign->collected_amount, 0, ',', '.')); ?>

                </p>
                <p class="text-sm text-slate-500 mt-0.5">terkumpul dari Rp <?php echo e(number_format($campaign->target_amount, 0, ',', '.')); ?></p>
            </div>
            <div class="h-3 overflow-hidden rounded-full bg-slate-100">
                <div class="h-full rounded-full bg-gradient-to-r from-emerald-500 to-emerald-400"
                     style="width: <?php echo e(min(100, $campaign->progressPercentage())); ?>%"></div>
            </div>
            <div class="mt-3 flex justify-between text-sm">
                <span class="font-semibold text-emerald-600"><?php echo e(number_format($campaign->progressPercentage(), 0)); ?>%</span>
                <span class="text-slate-500"><?php echo e($campaign->donations()->where('status','verified')->count()); ?> donatur</span>
            </div>
            <?php if($campaign->ends_at): ?>
            <div class="mt-2 flex items-center gap-1.5 text-sm text-orange-600 font-medium">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <?php echo e(now()->diffInDays($campaign->ends_at)); ?> hari lagi
            </div>
            <?php endif; ?>
        </div>

        
        <?php if($campaign->status === 'active'): ?>
        <?php if(auth()->guard()->check()): ?>
        <form class="rounded-2xl border border-emerald-200 bg-white p-5 shadow-sm"
              method="post" enctype="multipart/form-data"
              action="<?php echo e(route('campaigns.donate', $campaign)); ?>">
            <?php echo csrf_field(); ?>
            <h2 class="text-lg font-extrabold text-slate-800 flex items-center gap-2">
                <span class="text-xl">💚</span> Donasi Sekarang
            </h2>
            <div class="mt-2 rounded-xl bg-emerald-50 p-3 text-xs text-emerald-800 border border-emerald-100">
                Transfer ke <strong>BSI 1234-5678-90</strong> a.n. Yayasan Sosial Sumsel Peduli, lalu upload bukti transfer di bawah.
            </div>

            <div class="mt-4 space-y-3">
                <input class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm outline-none focus:border-emerald-400 focus:ring-2 focus:ring-emerald-100 transition"
                       name="donor_name" placeholder="Nama donatur"
                       value="<?php echo e(old('donor_name', auth()->user()->name ?? '')); ?>" required>
                <input class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm outline-none focus:border-emerald-400 focus:ring-2 focus:ring-emerald-100 transition"
                       name="donor_email" type="email" placeholder="Email donatur"
                       value="<?php echo e(old('donor_email', auth()->user()->email ?? '')); ?>" required>

                
                <div>
                    <p class="text-xs font-semibold text-slate-500 mb-2">Pilih nominal cepat:</p>
                    <div class="grid grid-cols-3 gap-2">
                        <?php $__currentLoopData = [50000, 100000, 250000]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $nominal): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <button type="button"
                                onclick="setNominal(<?php echo e($nominal); ?>)"
                                class="nominal-btn rounded-xl border-2 border-slate-200 py-2 text-xs font-bold text-slate-600 hover:border-emerald-400 hover:bg-emerald-50 hover:text-emerald-700 transition">
                            Rp <?php echo e(number_format($nominal, 0, ',', '.')); ?>

                        </button>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>

                <input id="amount-input"
                       class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm outline-none focus:border-emerald-400 focus:ring-2 focus:ring-emerald-100 transition"
                       name="amount" type="number" min="10000" placeholder="Nominal donasi (min. Rp 10.000)"
                       value="<?php echo e(old('amount')); ?>" required>
                <input class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm outline-none focus:border-emerald-400 transition"
                       name="bank_name" placeholder="Bank pengirim (contoh: BSI, BCA)" value="<?php echo e(old('bank_name')); ?>" required>
                <input class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm outline-none focus:border-emerald-400 transition"
                       name="account_name" placeholder="Nama pemilik rekening pengirim" value="<?php echo e(old('account_name')); ?>" required>
                <input class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm outline-none focus:border-emerald-400 transition"
                       name="transfer_date" type="date" value="<?php echo e(old('transfer_date', date('Y-m-d'))); ?>" required>
                <textarea class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm outline-none focus:border-emerald-400 transition"
                          name="message" rows="2" placeholder="Pesan / doa untuk penerima (opsional)"><?php echo e(old('message')); ?></textarea>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">📎 Upload Bukti Transfer *</label>
                    <input class="w-full rounded-xl border border-slate-200 px-4 py-2 text-sm file:mr-3 file:rounded-lg file:border-0 file:bg-emerald-50 file:px-3 file:py-1.5 file:text-xs file:font-bold file:text-emerald-700 hover:file:bg-emerald-100"
                           name="proof" type="file" accept="image/*,application/pdf" required>
                </div>
            </div>

            <button type="submit"
                    class="mt-4 w-full rounded-xl bg-emerald-600 py-3.5 text-sm font-extrabold text-white hover:bg-emerald-700 transition shadow-lg hover:shadow-emerald-200">
                💚 Kirim Bukti Donasi
            </button>
            <p class="mt-3 flex items-center justify-center gap-1.5 text-center text-xs text-slate-400">
                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                Donasi Anda dijamin aman — 100% dana tersalurkan
            </p>

            <?php if($errors->any()): ?>
                <div class="mt-3 rounded-xl bg-red-50 border border-red-100 p-3">
                    <ul class="space-y-1 text-xs text-red-600">
                        <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><li class="flex items-center gap-1">• <?php echo e($error); ?></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                </div>
            <?php endif; ?>
        </form>
        <?php else: ?>
        
        <div class="rounded-2xl border-2 border-emerald-200 bg-emerald-50 p-6 text-center">
            <div class="mx-auto mb-3 flex h-16 w-16 items-center justify-center rounded-full bg-emerald-100">
                <svg class="h-8 w-8 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
            </div>
            <h3 class="font-bold text-slate-800 text-lg">Ingin Berdonasi?</h3>
            <p class="mt-2 text-sm text-slate-600">Masuk atau daftar terlebih dahulu untuk melakukan donasi.</p>
            <div class="mt-4 flex flex-col gap-2">
                <a href="<?php echo e(route('login')); ?>" class="w-full rounded-xl bg-emerald-600 py-3.5 text-sm font-extrabold text-white hover:bg-emerald-700 transition shadow-lg flex items-center justify-center gap-2">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/></svg>
                    💚 Donasi Sekarang
                </a>
                <a href="<?php echo e(route('register')); ?>" class="w-full rounded-xl border-2 border-emerald-300 py-2.5 text-sm font-semibold text-emerald-700 hover:bg-emerald-50 transition">
                    Daftar Gratis
                </a>
            </div>
        </div>
        <?php endif; ?>

        
        <button onclick="shareOrCopy(this)"
                class="w-full rounded-xl border-2 border-slate-200 py-3 text-sm font-semibold text-slate-600 hover:border-emerald-400 hover:text-emerald-600 transition flex items-center justify-center gap-2">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"/></svg>
            Bagikan Campaign
        </button>

        <?php else: ?>
            <div class="rounded-2xl border border-amber-200 bg-amber-50 p-6 text-center">
                <p class="text-2xl mb-2">✅</p>
                <p class="font-bold text-amber-800">Campaign sudah selesai</p>
                <p class="mt-1 text-sm text-amber-600">Terima kasih atas semua dukungan dari para donatur!</p>
            </div>
            
            <button onclick="shareOrCopy(this)"
                    class="w-full rounded-xl border-2 border-slate-200 py-3 text-sm font-semibold text-slate-600 hover:border-emerald-400 hover:text-emerald-600 transition flex items-center justify-center gap-2">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"/></svg>
                Bagikan Campaign
            </button>
        <?php endif; ?>

        
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <h3 class="font-bold text-slate-700 flex items-center gap-2 mb-4">
                <svg class="h-5 w-5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                Informasi Campaign
            </h3>
            <dl class="space-y-3 text-sm">
                <div class="flex justify-between border-b border-slate-50 pb-2">
                    <dt class="text-slate-500">Kategori</dt>
                    <dd class="font-semibold text-slate-800 text-right"><?php echo e($campaign->category->name); ?></dd>
                </div>
                <div class="flex justify-between border-b border-slate-50 pb-2">
                    <dt class="text-slate-500">Lokasi</dt>
                    <dd class="font-semibold text-slate-800 text-right"><?php echo e($campaign->location); ?></dd>
                </div>
                <?php if($campaign->starts_at): ?>
                <div class="flex justify-between border-b border-slate-50 pb-2">
                    <dt class="text-slate-500">Dibuat</dt>
                    <dd class="font-semibold text-slate-800"><?php echo e($campaign->starts_at->format('d M Y')); ?></dd>
                </div>
                <?php endif; ?>
                <?php if($campaign->ends_at): ?>
                <div class="flex justify-between border-b border-slate-50 pb-2">
                    <dt class="text-slate-500">Berakhir</dt>
                    <dd class="font-semibold text-red-600"><?php echo e($campaign->ends_at->format('d M Y')); ?></dd>
                </div>
                <?php endif; ?>
                <div class="flex justify-between">
                    <dt class="text-slate-500">Target</dt>
                    <dd class="font-extrabold text-emerald-600">Rp <?php echo e(number_format($campaign->target_amount, 0, ',', '.')); ?></dd>
                </div>
            </dl>
        </div>

    </aside>

</div>

<script>
function shareOrCopy(btn) {
    const url = window.location.href;
    const title = document.querySelector('h1') ? document.querySelector('h1').innerText : document.title;
    if (navigator.share) {
        navigator.share({ title: title, url: url }).catch(() => {});
    } else {
        navigator.clipboard.writeText(url).then(() => {
            const orig = btn.innerHTML;
            btn.innerHTML = '<svg class="h-4 w-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg> Link Disalin!';
            btn.classList.add('border-emerald-500','text-emerald-600');
            setTimeout(() => { btn.innerHTML = orig; btn.classList.remove('border-emerald-500','text-emerald-600'); }, 2500);
        });
    }
}
function switchTab(tab) {
    ['deskripsi','update','laporan','donatur'].forEach(function(t) {
        document.getElementById('tab-' + t).classList.toggle('hidden', t !== tab);
        var btn = document.getElementById('tab-btn-' + t);
        if (t === tab) {
            btn.classList.add('bg-emerald-600','text-white','shadow-sm');
            btn.classList.remove('text-slate-500','hover:text-slate-700','hover:bg-slate-50');
        } else {
            btn.classList.remove('bg-emerald-600','text-white','shadow-sm');
            btn.classList.add('text-slate-500','hover:text-slate-700','hover:bg-slate-50');
        }
    });
}
function setNominal(val) {
    document.getElementById('amount-input').value = val;
    document.querySelectorAll('.nominal-btn').forEach(function(b) {
        b.classList.remove('border-emerald-500','bg-emerald-50','text-emerald-700');
        b.classList.add('border-slate-200','text-slate-600');
    });
    event.target.classList.add('border-emerald-500','bg-emerald-50','text-emerald-700');
    event.target.classList.remove('border-slate-200','text-slate-600');
}
</script>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.user', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\projek-rpl\projek-rpl-master\projek-rpl-master\resources\views/campaigns/show.blade.php ENDPATH**/ ?>