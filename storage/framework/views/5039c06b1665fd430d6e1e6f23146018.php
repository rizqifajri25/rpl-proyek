<?php $__env->startSection('content'); ?>


<section class="relative overflow-hidden rounded-3xl hero-bg px-6 py-12 text-white sm:px-12 sm:py-16 lg:py-20">
    
    <div class="absolute -right-16 -top-16 h-64 w-64 rounded-full bg-white/10 blur-2xl"></div>
    <div class="absolute -bottom-10 right-20 h-48 w-48 rounded-full bg-emerald-300/20 blur-xl"></div>
    <div class="absolute top-1/2 right-0 h-32 w-32 rounded-full bg-white/5"></div>

    <div class="relative grid gap-8 lg:grid-cols-2 lg:items-center">
        
        <div>
            <div class="inline-flex items-center gap-2 rounded-full bg-white/20 px-4 py-1.5 text-xs font-semibold text-emerald-100 backdrop-blur-sm mb-4">
                <span class="h-1.5 w-1.5 rounded-full bg-emerald-300 animate-pulse"></span>
                #OrangBaik — Yayasan Sumsel Peduli
            </div>
            <h1 class="text-3xl font-extrabold leading-tight sm:text-4xl lg:text-5xl">
                Bersama, Kita Bisa<br>
                <span class="text-emerald-200">Menghidupkan</span> Mereka
            </h1>
            <p class="mt-4 max-w-md text-base text-emerald-100 leading-relaxed">
                Temukan berbagai campaign pilihan yang membutuhkan bantuanmu. Donasi manual via transfer bank, transparan, dan diverifikasi admin. Setiap rupiah berarti!
            </p>

            
            <form action="<?php echo e(route('campaigns.index')); ?>" method="GET"
                  class="mt-6 flex max-w-md overflow-hidden rounded-2xl bg-white shadow-xl">
                <div class="flex flex-1 items-center px-4 gap-2">
                    <svg class="h-4 w-4 text-slate-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11A6 6 0 1 1 5 11a6 6 0 0 1 12 0z"/>
                    </svg>
                    <input type="text" name="q" placeholder="Cari campaign atau kata kunci..."
                           class="flex-1 bg-transparent py-3.5 text-sm text-slate-700 outline-none placeholder-slate-400">
                </div>
                <button type="submit" class="bg-emerald-600 px-6 py-3.5 text-sm font-bold text-white hover:bg-emerald-700 transition rounded-r-2xl">
                    Cari
                </button>
            </form>

            <div class="mt-6 flex flex-wrap gap-3">
                <a href="<?php echo e(route('campaigns.index')); ?>"
                   class="inline-flex items-center gap-2 rounded-xl bg-white px-6 py-3 text-sm font-bold text-emerald-700 shadow-lg hover:bg-emerald-50 transition">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"/></svg>
                    Lihat Semua Campaign
                </a>
                <a href="#cara-donasi"
                   class="inline-flex items-center gap-2 rounded-xl border-2 border-white/40 px-6 py-3 text-sm font-semibold text-white hover:bg-white/10 transition">
                    Cara Berdonasi
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </a>
            </div>
        </div>

        
        <div class="hidden lg:flex justify-center items-center">
            
            <div class="relative">
                <div class="absolute inset-0 rounded-3xl bg-white/10 backdrop-blur-sm"></div>
                <svg width="340" height="260" viewBox="0 0 340 260" fill="none" xmlns="http://www.w3.org/2000/svg" class="relative drop-shadow-2xl">
                    
                    <circle cx="170" cy="130" r="110" fill="white" opacity="0.15"/>
                    
                    <path d="M170 200 C140 175 90 150 90 110 C90 85 110 70 130 70 C145 70 158 80 170 95 C182 80 195 70 210 70 C230 70 250 85 250 110 C250 150 200 175 170 200Z" fill="#6ee7b7" opacity="0.9"/>
                    <path d="M170 185 C148 165 105 143 105 112 C105 93 120 83 135 83 C148 83 160 91 170 105 C180 91 192 83 205 83 C220 83 235 93 235 112 C235 143 192 165 170 185Z" fill="white" opacity="0.6"/>
                    
                    <path d="M80 170 C80 170 100 155 120 160 L140 165 C145 166 148 170 145 174 L140 180 C135 185 128 183 122 180 L110 175 C105 178 108 185 115 188 L135 193 C140 195 143 200 140 204 L135 210 C130 215 122 213 115 208 L95 198 C85 192 78 183 80 170Z" fill="#a7f3d0"/>
                    <path d="M260 170 C260 170 240 155 220 160 L200 165 C195 166 192 170 195 174 L200 180 C205 185 212 183 218 180 L230 175 C235 178 232 185 225 188 L205 193 C200 195 197 200 200 204 L205 210 C210 215 218 213 225 208 L245 198 C255 192 262 183 260 170Z" fill="#a7f3d0"/>
                    
                    <circle cx="100" cy="60" r="5" fill="white" opacity="0.7"/>
                    <circle cx="240" cy="55" r="4" fill="#fbbf24" opacity="0.8"/>
                    <circle cx="60" cy="130" r="3" fill="white" opacity="0.5"/>
                    <circle cx="285" cy="140" r="4" fill="white" opacity="0.6"/>
                    
                    <circle cx="125" cy="90" r="12" fill="#d1fae5"/>
                    <circle cx="215" cy="90" r="12" fill="#d1fae5"/>
                    <path d="M119 100 Q125 115 131 100" fill="#059669"/>
                    <path d="M209 100 Q215 115 221 100" fill="#059669"/>
                    
                    <rect x="155" y="115" width="30" height="20" rx="5" fill="white" opacity="0.9"/>
                    <text x="170" y="129" text-anchor="middle" font-size="10" font-weight="bold" fill="#059669">Rp</text>
                </svg>
                
                <div class="absolute -top-4 -left-4 rounded-2xl bg-white px-3 py-2 shadow-lg">
                    <p class="text-xs font-bold text-emerald-600"><?php echo e($stats['campaigns']); ?>+ Campaign</p>
                    <p class="text-[10px] text-slate-500">Aktif & Terverifikasi</p>
                </div>
                <div class="absolute -bottom-4 -right-4 rounded-2xl bg-white px-3 py-2 shadow-lg">
                    <p class="text-xs font-bold text-emerald-600">100%</p>
                    <p class="text-[10px] text-slate-500">Dana Tersalurkan</p>
                </div>
            </div>
        </div>
    </div>
</section>


<div class="mt-8 grid gap-4 sm:grid-cols-3">
    <div class="card-hover rounded-2xl border border-emerald-100 bg-white p-6 text-center shadow-sm">
        <div class="mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-xl bg-emerald-50">
            <svg class="h-6 w-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
        </div>
        <p class="text-3xl font-extrabold text-emerald-600"><?php echo e($stats['campaigns']); ?></p>
        <p class="mt-1 text-sm font-medium text-slate-500">Campaign Aktif</p>
    </div>
    <div class="card-hover rounded-2xl border border-emerald-100 bg-white p-6 text-center shadow-sm">
        <div class="mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-xl bg-emerald-50">
            <svg class="h-6 w-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </div>
        <p class="text-2xl font-extrabold text-emerald-600">Rp <?php echo e(number_format($stats['collected'], 0, ',', '.')); ?></p>
        <p class="mt-1 text-sm font-medium text-slate-500">Dana Terkumpul</p>
    </div>
    <div class="card-hover rounded-2xl border border-emerald-100 bg-white p-6 text-center shadow-sm">
        <div class="mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-xl bg-emerald-50">
            <svg class="h-6 w-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
        </div>
        <p class="text-3xl font-extrabold text-emerald-600"><?php echo e($stats['beneficiaries']); ?></p>
        <p class="mt-1 text-sm font-medium text-slate-500">Program Lokal</p>
    </div>
</div>


<section class="mt-12">
    <div class="mb-6">
        <h2 class="text-2xl font-extrabold text-slate-800">Campaign Pilihan</h2>
        <p class="mt-1 text-sm text-slate-500">Campaign pilihan yang butuh dukunganmu sekarang</p>
    </div>

    
    <?php
        $homeChips = [
            ['slug' => '', 'label' => 'Semua', 'icon' => '🌟'],
            ['slug' => 'bencana-alam', 'label' => 'Bencana Alam', 'icon' => '🌊'],
            ['slug' => 'balita-anak-sakit', 'label' => 'Balita & Anak Sakit', 'icon' => '👶'],
            ['slug' => 'bantuan-pendidikan', 'label' => 'Bantuan Pendidikan', 'icon' => '🎓'],
            ['slug' => 'lingkungan', 'label' => 'Lingkungan', 'icon' => '🌿'],
            ['slug' => 'kegiatan-sosial', 'label' => 'Kegiatan Sosial', 'icon' => '🤝'],
            ['slug' => 'infrastruktur-umum', 'label' => 'Infrastruktur', 'icon' => '🏗️'],
            ['slug' => 'karya-kreatif-modal-usaha', 'label' => 'Karya Kreatif', 'icon' => '💡'],
            ['slug' => 'menolong-hewan', 'label' => 'Menolong Hewan', 'icon' => '🐾'],
            ['slug' => 'rumah-ibadah', 'label' => 'Rumah Ibadah', 'icon' => '🕌'],
            ['slug' => 'difabel', 'label' => 'Difabel', 'icon' => '♿'],
            ['slug' => 'panti-asuhan', 'label' => 'Panti Asuhan', 'icon' => '🏠'],
            ['slug' => 'kemanusiaan', 'label' => 'Kemanusiaan', 'icon' => '❤️'],
        ];
        $activeHomeCategory = request('category', '');
    ?>
    <div class="mb-6 overflow-x-auto pb-2 -mx-1 px-1">
        <div class="flex gap-2.5 w-max">
            <?php $__currentLoopData = $homeChips; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $chip): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php $isActive = $activeHomeCategory === $chip['slug']; ?>
            <a href="<?php echo e(route('campaigns.all', array_filter(['category' => $chip['slug']]))); ?>"
               class="flex flex-col items-center gap-1.5 rounded-2xl border-2 px-4 py-3 text-xs font-semibold transition whitespace-nowrap min-w-[75px]
                      <?php echo e($isActive
                         ? 'border-emerald-500 bg-emerald-50 text-emerald-700'
                         : 'border-slate-200 bg-white text-slate-600 hover:border-emerald-400 hover:bg-emerald-50 hover:text-emerald-700'); ?>">
                <span class="text-2xl"><?php echo e($chip['icon']); ?></span>
                <span><?php echo e($chip['label']); ?></span>
            </a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>

    
    <div class="grid gap-6 sm:grid-cols-2 xl:grid-cols-3">
        <?php $__empty_1 = true; $__currentLoopData = $campaigns; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $campaign): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <?php
                $images = ['ambulans.jpg','banjir.jpg','beasiswa.jpg','dapur_umum.jpg','gizi.jpg','katarak.jpg','renovasi.jpg','seragam.jpg'];
                $img = $campaign->image() ?: $images[($loop->index) % count($images)];
                $daysLeft = $campaign->ends_at ? now()->diffInDays($campaign->ends_at, false) : 30;
                $daysLabel = $daysLeft > 0 ? ($daysLeft > 30 ? ceil($daysLeft/30).' bulan lagi' : $daysLeft.' hari lagi') : 'Segera berakhir';
                $daysBg = $daysLeft <= 7 ? 'bg-red-500' : ($daysLeft <= 20 ? 'bg-orange-500' : 'bg-blue-500');
            ?>
            <a href="<?php echo e(route('campaigns.show', $campaign->slug)); ?>" class="group block">
            <article class="card-hover flex h-full flex-col overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-md">
                
                <div class="relative overflow-hidden">
                    <img src="<?php echo e(asset('images/' . $img)); ?>"
                         alt="<?php echo e($campaign->title); ?>"
                         class="aspect-video w-full object-cover transition duration-500 group-hover:scale-105"
                         onerror="this.src='https://images.unsplash.com/photo-1532629345422-7515f3d16bb6?w=400&h=225&fit=crop'">
                    
                    <span class="absolute left-3 top-3 rounded-full <?php echo e($daysBg); ?> px-3 py-1 text-xs font-bold text-white shadow"><?php echo e($daysLabel); ?></span>
                    
                    <span class="absolute right-3 top-3 rounded-full bg-white/90 px-2.5 py-0.5 text-[10px] font-semibold text-emerald-700 backdrop-blur-sm">
                        <?php echo e($campaign->category->name); ?>

                    </span>
                    
                    <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent"></div>
                    <p class="absolute inset-x-3 bottom-3 line-clamp-1 text-sm font-bold text-white drop-shadow"><?php echo e($campaign->title); ?></p>
                </div>

                <div class="flex flex-1 flex-col p-5">
                    
                    <div class="mb-3 flex items-center gap-2">
                        <div class="flex h-7 w-7 items-center justify-center rounded-full bg-emerald-100 text-xs font-bold text-emerald-700">
                            <?php echo e(strtoupper(substr($campaign->fundraiser->name ?? 'A', 0, 1))); ?>

                        </div>
                        <span class="text-xs font-semibold text-slate-600 truncate"><?php echo e($campaign->fundraiser->name ?? 'Penggalang'); ?></span>
                        <svg class="h-3.5 w-3.5 text-blue-500 flex-shrink-0" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                        </svg>
                    </div>

                    
                    <h3 class="line-clamp-2 text-base font-bold text-slate-800 leading-snug mb-2"><?php echo e($campaign->title); ?></h3>

                    
                    <div class="mb-3">
                        <div class="mb-1.5 flex justify-between text-xs">
                            <span class="font-semibold text-emerald-600"><?php echo e(number_format($campaign->progressPercentage(), 0)); ?>% tercapai</span>
                            <span class="text-slate-400"><?php echo e($campaign->verified_donations_count ?? 0); ?> donatur</span>
                        </div>
                        <div class="h-2 overflow-hidden rounded-full bg-slate-100">
                            <div class="h-full rounded-full bg-gradient-to-r from-emerald-500 to-emerald-400 transition-all"
                                 style="width: <?php echo e(min(100, $campaign->progressPercentage())); ?>%"></div>
                        </div>
                    </div>

                    
                    <div class="mt-auto rounded-xl bg-emerald-50 px-4 py-3">
                        <p class="text-base font-extrabold text-slate-800">
                            Rp <?php echo e(number_format($campaign->collected_amount, 0, ',', '.')); ?>

                            <span class="text-sm font-normal text-slate-400">terkumpul</span>
                        </p>
                        <p class="text-xs text-slate-400 mt-0.5">dari target Rp <?php echo e(number_format($campaign->target_amount, 0, ',', '.')); ?></p>
                    </div>
                </div>
            </article>
            </a>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="col-span-3 flex flex-col items-center justify-center rounded-3xl border-2 border-dashed border-slate-200 bg-white py-20 text-center">
                <svg class="h-16 w-16 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                <p class="mt-4 text-lg font-semibold text-slate-400">Belum ada campaign ditemukan</p>
                <p class="mt-1 text-sm text-slate-400">Coba pilih kategori lain</p>
                <a href="<?php echo e(route('home')); ?>" class="mt-4 rounded-xl bg-emerald-600 px-6 py-2.5 text-sm font-semibold text-white hover:bg-emerald-700">Reset Filter</a>
            </div>
        <?php endif; ?>
    </div>

    
    <div class="mt-8 text-center">
        <a href="<?php echo e(route('campaigns.all')); ?>"
           class="inline-flex items-center gap-2 rounded-xl border-2 border-emerald-200 bg-white px-8 py-3 text-sm font-bold text-emerald-700 hover:bg-emerald-50 hover:border-emerald-400 transition shadow-sm">
            Lihat Semua Penggalangan Dana
            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
        </a>
    </div>
</section>


<section class="mt-16 rounded-3xl bg-gradient-to-br from-emerald-50 to-white border border-emerald-100 p-8 sm:p-12" id="cara-donasi">
    <div class="text-center mb-10">
        <span class="inline-block rounded-full bg-emerald-100 px-4 py-1.5 text-xs font-bold text-emerald-700 mb-3">MUDAH & TRANSPARAN</span>
        <h2 class="text-3xl font-extrabold text-slate-800">Cara Berdonasi</h2>
        <p class="mt-2 text-slate-500">Tiga langkah mudah untuk membantu sesama</p>
    </div>
    <div class="grid gap-6 sm:grid-cols-3">
        <?php $__currentLoopData = [
            ['1','🔍','Pilih Campaign','Jelajahi dan pilih campaign yang ingin kamu dukung dari berbagai kategori.','from-blue-500 to-blue-400'],
            ['2','🏦','Transfer Bank','Transfer donasi ke rekening BSI 1234-5678-90 a.n. Yayasan Sumsel Peduli.','from-emerald-500 to-emerald-400'],
            ['3','📸','Upload Bukti','Upload foto bukti transfer. Admin akan verifikasi dalam 1×24 jam kerja.','from-orange-500 to-orange-400'],
        ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$no,$icon,$title,$desc,$gradient]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="group card-hover flex flex-col rounded-2xl bg-white p-6 shadow-sm border border-slate-200">
            <div class="mb-4 flex h-14 w-14 items-center justify-center rounded-2xl bg-gradient-to-br <?php echo e($gradient); ?> text-2xl shadow-md">
                <?php echo e($icon); ?>

            </div>
            <div class="flex items-center gap-2 mb-2">
                <span class="flex h-6 w-6 items-center justify-center rounded-full bg-slate-100 text-xs font-bold text-slate-600"><?php echo e($no); ?></span>
                <h3 class="font-bold text-slate-800"><?php echo e($title); ?></h3>
            </div>
            <p class="text-sm text-slate-500 leading-relaxed"><?php echo e($desc); ?></p>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
    <div class="mt-10 text-center">
        <?php if(auth()->guard()->guest()): ?>
        <p class="text-sm text-slate-500 mb-4">Belum punya akun? Daftar gratis dan mulai berdonasi sekarang!</p>
        <a href="<?php echo e(route('register')); ?>" class="inline-flex items-center gap-2 rounded-xl bg-emerald-600 px-8 py-3.5 text-sm font-bold text-white hover:bg-emerald-700 transition shadow-lg">
            Daftar & Mulai Berdonasi
            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
        </a>
        <?php else: ?>
        <a href="<?php echo e(route('campaigns.index')); ?>" class="inline-flex items-center gap-2 rounded-xl bg-emerald-600 px-8 py-3.5 text-sm font-bold text-white hover:bg-emerald-700 transition shadow-lg">
            Lihat Semua Campaign
            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
        </a>
        <?php endif; ?>
    </div>
</section>


<section class="mt-16 grid gap-6 sm:grid-cols-3">
    <?php $__currentLoopData = [
        ['🛡️','100% Terverifikasi','Setiap campaign dan donasi diverifikasi langsung oleh admin kami.'],
        ['💳','Transfer Langsung','Donasi via transfer bank — aman dan tidak ada potongan platform.'],
        ['📊','Transparan','Laporan penggunaan dana terbuka untuk semua donatur.'],
    ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$icon,$title,$desc]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <div class="flex items-start gap-4 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
        <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-emerald-50 text-2xl"><?php echo e($icon); ?></div>
        <div>
            <h3 class="font-bold text-slate-800"><?php echo e($title); ?></h3>
            <p class="mt-1 text-sm text-slate-500"><?php echo e($desc); ?></p>
        </div>
    </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</section>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.user', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\natal\Desktop\Documents\CoolYeah\RPL\Aplikasi_RPL\projek-rpl-master\resources\views/user/home.blade.php ENDPATH**/ ?>