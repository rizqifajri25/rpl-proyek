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


<section class="mt-12" id="campaign-pilihan">
    
    <div class="flex items-center justify-between mb-5">
        <div>
            <h2 class="text-2xl font-extrabold text-slate-800">Campaign Pilihan</h2>
            <p class="mt-1 text-sm text-slate-500">Campaign pilihan yang butuh dukunganmu sekarang</p>
        </div>
        <a href="<?php echo e(route('campaigns.all')); ?>"
           class="inline-flex items-center gap-1 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-2 text-sm font-semibold text-emerald-700 hover:bg-emerald-100 transition">
            Lihat semua
            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
        </a>
    </div>

    
    <div class="mb-6 overflow-x-auto pb-2 -mx-1 px-1">
        <div class="flex gap-2.5 w-max">
            
            <a href="<?php echo e(route('campaigns.all')); ?>"
               class="category-chip flex flex-col items-center gap-2 rounded-2xl border-2 border-emerald-500 bg-emerald-50 px-4 py-3 text-xs font-semibold text-emerald-700 hover:bg-emerald-100 transition whitespace-nowrap min-w-[80px]">
                <span class="text-2xl">🌟</span>
                <span>Semua</span>
            </a>
            
            <a href="<?php echo e(route('campaigns.all', ['category' => 'bencana-alam'])); ?>"
               class="category-chip flex flex-col items-center gap-2 rounded-2xl border-2 border-slate-200 bg-white px-4 py-3 text-xs font-semibold text-slate-600 hover:border-emerald-400 hover:bg-emerald-50 hover:text-emerald-700 transition whitespace-nowrap min-w-[80px]">
                <span class="text-2xl">🌊</span>
                <span>Bencana Alam</span>
            </a>
            
            <a href="<?php echo e(route('campaigns.all', ['category' => 'balita-anak-sakit'])); ?>"
               class="category-chip flex flex-col items-center gap-2 rounded-2xl border-2 border-slate-200 bg-white px-4 py-3 text-xs font-semibold text-slate-600 hover:border-emerald-400 hover:bg-emerald-50 hover:text-emerald-700 transition whitespace-nowrap min-w-[80px]">
                <span class="text-2xl">👶</span>
                <span>Balita & Anak Sakit</span>
            </a>
            
            <a href="<?php echo e(route('campaigns.all', ['category' => 'bantuan-pendidikan'])); ?>"
               class="category-chip flex flex-col items-center gap-2 rounded-2xl border-2 border-slate-200 bg-white px-4 py-3 text-xs font-semibold text-slate-600 hover:border-emerald-400 hover:bg-emerald-50 hover:text-emerald-700 transition whitespace-nowrap min-w-[80px]">
                <span class="text-2xl">🎓</span>
                <span>Bantuan Pendidikan</span>
            </a>
            
            <a href="<?php echo e(route('campaigns.all', ['category' => 'lingkungan'])); ?>"
               class="category-chip flex flex-col items-center gap-2 rounded-2xl border-2 border-slate-200 bg-white px-4 py-3 text-xs font-semibold text-slate-600 hover:border-emerald-400 hover:bg-emerald-50 hover:text-emerald-700 transition whitespace-nowrap min-w-[80px]">
                <span class="text-2xl">🌿</span>
                <span>Lingkungan</span>
            </a>
            
            <a href="<?php echo e(route('campaigns.all', ['category' => 'kegiatan-sosial'])); ?>"
               class="category-chip flex flex-col items-center gap-2 rounded-2xl border-2 border-slate-200 bg-white px-4 py-3 text-xs font-semibold text-slate-600 hover:border-emerald-400 hover:bg-emerald-50 hover:text-emerald-700 transition whitespace-nowrap min-w-[80px]">
                <span class="text-2xl">🤝</span>
                <span>Kegiatan Sosial</span>
            </a>
            
            <a href="<?php echo e(route('campaigns.all', ['category' => 'infrastruktur-umum'])); ?>"
               class="category-chip flex flex-col items-center gap-2 rounded-2xl border-2 border-slate-200 bg-white px-4 py-3 text-xs font-semibold text-slate-600 hover:border-emerald-400 hover:bg-emerald-50 hover:text-emerald-700 transition whitespace-nowrap min-w-[80px]">
                <span class="text-2xl">🏗️</span>
                <span>Infrastruktur</span>
            </a>
            
            <a href="<?php echo e(route('campaigns.all', ['category' => 'karya-kreatif-modal-usaha'])); ?>"
               class="category-chip flex flex-col items-center gap-2 rounded-2xl border-2 border-slate-200 bg-white px-4 py-3 text-xs font-semibold text-slate-600 hover:border-emerald-400 hover:bg-emerald-50 hover:text-emerald-700 transition whitespace-nowrap min-w-[90px]">
                <span class="text-2xl">💡</span>
                <span>Karya Kreatif</span>
            </a>
            
            <a href="<?php echo e(route('campaigns.all', ['category' => 'menolong-hewan'])); ?>"
               class="category-chip flex flex-col items-center gap-2 rounded-2xl border-2 border-slate-200 bg-white px-4 py-3 text-xs font-semibold text-slate-600 hover:border-emerald-400 hover:bg-emerald-50 hover:text-emerald-700 transition whitespace-nowrap min-w-[80px]">
                <span class="text-2xl">🐾</span>
                <span>Menolong Hewan</span>
            </a>
            
            <a href="<?php echo e(route('campaigns.all', ['category' => 'rumah-ibadah'])); ?>"
               class="category-chip flex flex-col items-center gap-2 rounded-2xl border-2 border-slate-200 bg-white px-4 py-3 text-xs font-semibold text-slate-600 hover:border-emerald-400 hover:bg-emerald-50 hover:text-emerald-700 transition whitespace-nowrap min-w-[80px]">
                <span class="text-2xl">🕌</span>
                <span>Rumah Ibadah</span>
            </a>
            
            <a href="<?php echo e(route('campaigns.all', ['category' => 'difabel'])); ?>"
               class="category-chip flex flex-col items-center gap-2 rounded-2xl border-2 border-slate-200 bg-white px-4 py-3 text-xs font-semibold text-slate-600 hover:border-emerald-400 hover:bg-emerald-50 hover:text-emerald-700 transition whitespace-nowrap min-w-[80px]">
                <span class="text-2xl">♿</span>
                <span>Difabel</span>
            </a>
            
            <a href="<?php echo e(route('campaigns.all', ['category' => 'panti-asuhan'])); ?>"
               class="category-chip flex flex-col items-center gap-2 rounded-2xl border-2 border-slate-200 bg-white px-4 py-3 text-xs font-semibold text-slate-600 hover:border-emerald-400 hover:bg-emerald-50 hover:text-emerald-700 transition whitespace-nowrap min-w-[80px]">
                <span class="text-2xl">🏠</span>
                <span>Panti Asuhan</span>
            </a>
            
            <a href="<?php echo e(route('campaigns.all', ['category' => 'kemanusiaan'])); ?>"
               class="category-chip flex flex-col items-center gap-2 rounded-2xl border-2 border-slate-200 bg-white px-4 py-3 text-xs font-semibold text-slate-600 hover:border-emerald-400 hover:bg-emerald-50 hover:text-emerald-700 transition whitespace-nowrap min-w-[80px]">
                <span class="text-2xl">❤️</span>
                <span>Kemanusiaan</span>
            </a>
        </div>
    </div>

    
    <div class="relative">
        
        <div id="campaignScrollContainer"
             class="flex gap-5 overflow-x-auto pb-4 scroll-smooth"
             style="scrollbar-width: none; -ms-overflow-style: none;">

            <?php
                $dummyCampaigns = [
                    [
                        'img' => 'https://images.unsplash.com/photo-1559027615-cd4628902d4a?w=400&h=260&fit=crop',
                        'days' => '9 hari lagi',
                        'days_color' => 'bg-red-500',
                        'fundraiser' => 'Ibuk Rohaya',
                        'title' => 'Nyeri Lahan Bakar Diyah Lila',
                        'desc' => 'Dukungan medis mendesak untuk Diyah Lila pasca operasi tulang belakang yang membutuhkan perawatan intensif.',
                        'collected' => 28500000,
                        'target' => 80000000,
                        'donors' => 842,
                        'percent' => 36,
                        'recipient' => 'Diyah Lila',
                        'hospital' => 'RS Sriwijaya',
                        'category' => 'Kesehatan',
                    ],
                    [
                        'img' => 'https://images.unsplash.com/photo-1584820927498-cfe5211fd8bf?w=400&h=260&fit=crop',
                        'days' => '15 hari lagi',
                        'days_color' => 'bg-orange-500',
                        'fundraiser' => 'Rumah Sakit Bunda & Dr. Setiawan',
                        'title' => 'Bantu Pemulihan Kritis Bapak Sucipto',
                        'desc' => 'Dukungan medis mendesak untuk Bapak Sucipto pasca operasi tulang belakang. Biaya rumah sakit sangat tinggi.',
                        'collected' => 45230000,
                        'target' => 100000000,
                        'donors' => 1230,
                        'percent' => 45,
                        'recipient' => 'Bapak Sucipto',
                        'hospital' => 'Rumah Sakit Bunda',
                        'category' => 'Kesehatan',
                    ],
                    [
                        'img' => 'https://images.unsplash.com/photo-1497486751825-1233686d5d80?w=400&h=260&fit=crop',
                        'days' => '3 bulan lagi',
                        'days_color' => 'bg-blue-500',
                        'fundraiser' => 'Yayasan Sumsel Peduli',
                        'title' => 'Korban Begal, Bantu Desa Banyuasin Pulih!',
                        'desc' => 'Masyarakat desa membutuhkan bantuan mendesak pasca kejadian begal yang meresahkan komunitas lokal.',
                        'collected' => 15230000,
                        'target' => 50000000,
                        'donors' => 412,
                        'percent' => 30,
                        'recipient' => 'Warga Desa Banyuasin',
                        'hospital' => 'Puskesmas Banyuasin',
                        'category' => 'Kemanusiaan',
                    ],
                    [
                        'img' => 'https://images.unsplash.com/photo-1488521787991-ed7bbaae773c?w=400&h=260&fit=crop',
                        'days' => '21 hari lagi',
                        'days_color' => 'bg-emerald-500',
                        'fundraiser' => 'Komunitas Peduli Anak',
                        'title' => 'Beasiswa Santri Prabumulih 2025',
                        'desc' => 'Bantu anak-anak berprestasi di Prabumulih agar tetap bisa mengenyam pendidikan terbaik.',
                        'collected' => 32000000,
                        'target' => 60000000,
                        'donors' => 678,
                        'percent' => 53,
                        'recipient' => '25 Santri Berprestasi',
                        'hospital' => 'Pesantren Darul Ulum',
                        'category' => 'Pendidikan',
                    ],
                    [
                        'img' => 'https://images.unsplash.com/photo-1547347298-4074fc3086f0?w=400&h=260&fit=crop',
                        'days' => '2 bulan lagi',
                        'days_color' => 'bg-green-500',
                        'fundraiser' => 'Relawan Hijau Sumsel',
                        'title' => 'Tanam 10.000 Pohon di Musi Rawas',
                        'desc' => 'Program penghijauan untuk mengembalikan ekosistem hutan yang rusak akibat banjir bandang tahun lalu.',
                        'collected' => 18750000,
                        'target' => 40000000,
                        'donors' => 521,
                        'percent' => 47,
                        'recipient' => 'Warga Musi Rawas',
                        'hospital' => 'Dinas Lingkungan Hidup',
                        'category' => 'Lingkungan',
                    ],
                    [
                        'img' => 'https://images.unsplash.com/photo-1551601651-2a8555f1a136?w=400&h=260&fit=crop',
                        'days' => '45 hari lagi',
                        'days_color' => 'bg-purple-500',
                        'fundraiser' => 'Masjid Agung Palembang',
                        'title' => 'Renovasi Masjid Dhuafa Lahat',
                        'desc' => 'Membangun kembali masjid yang rusak parah akibat gempa, agar warga dapat kembali beribadah dengan nyaman.',
                        'collected' => 67000000,
                        'target' => 120000000,
                        'donors' => 1845,
                        'percent' => 56,
                        'recipient' => 'Jamaah Masjid Al-Ikhlas',
                        'hospital' => 'Masjid Al-Ikhlas Lahat',
                        'category' => 'Rumah Ibadah',
                    ],
                ];
                // Merge real campaigns with dummy for display
                $displayCampaigns = $campaigns->take(6);
            ?>

            <?php $__currentLoopData = $dummyCampaigns; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $dummy): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php
                $realCampaign = $displayCampaigns->get($index);
                $cardTitle = $realCampaign ? $realCampaign->title : $dummy['title'];
                $cardDesc = $realCampaign ? $realCampaign->short_description : $dummy['desc'];
                $cardCollected = $realCampaign ? $realCampaign->collected_amount : $dummy['collected'];
                $cardTarget = $realCampaign ? $realCampaign->target_amount : $dummy['target'];
                $cardPercent = $realCampaign ? min(100, $realCampaign->progressPercentage()) : $dummy['percent'];
                $cardDonors = $realCampaign ? $realCampaign->donations()->count() : $dummy['donors'];
                $cardFundraiser = $realCampaign ? $realCampaign->fundraiser->name : $dummy['fundraiser'];
                $cardCategory = $realCampaign ? $realCampaign->category->name : $dummy['category'];
                $cardSlug = $realCampaign ? $realCampaign->slug : null;
                $cardImg = $dummy['img'];
                if($realCampaign) {
                    $cardImg = 'https://images.unsplash.com/photo-1532629345422-7515f3d16bb6?w=400&h=260&fit=crop';
                }
            ?>

            
            <article
                onclick="openCampaignModal(<?php echo e($index); ?>)"
                class="campaign-card group relative flex-shrink-0 w-72 sm:w-80 cursor-pointer overflow-hidden rounded-2xl bg-white shadow-md hover:shadow-xl transition-all duration-300 hover:-translate-y-1"
                style="min-width: 288px;"
                data-index="<?php echo e($index); ?>"
                data-title="<?php echo e($cardTitle); ?>"
                data-desc="<?php echo e($cardDesc); ?>"
                data-collected="<?php echo e($cardCollected); ?>"
                data-target="<?php echo e($cardTarget); ?>"
                data-percent="<?php echo e($cardPercent); ?>"
                data-donors="<?php echo e($cardDonors); ?>"
                data-fundraiser="<?php echo e($cardFundraiser); ?>"
                data-category="<?php echo e($cardCategory); ?>"
                data-days="<?php echo e($dummy['days']); ?>"
                data-recipient="<?php echo e($dummy['recipient']); ?>"
                data-hospital="<?php echo e($dummy['hospital']); ?>"
                data-img="<?php echo e($cardImg); ?>"
                data-slug="<?php echo e($cardSlug); ?>"
            >
                
                <div class="relative h-44 overflow-hidden">
                    <img src="<?php echo e($cardImg); ?>"
                         alt="<?php echo e($cardTitle); ?>"
                         class="h-full w-full object-cover transition duration-500 group-hover:scale-105"
                         onerror="this.src='https://images.unsplash.com/photo-1532629345422-7515f3d16bb6?w=400&h=260&fit=crop'">
                    
                    <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent"></div>
                    
                    <span class="absolute left-3 top-3 rounded-full <?php echo e($dummy['days_color']); ?> px-3 py-1 text-xs font-bold text-white shadow">
                        <?php echo e($dummy['days']); ?>

                    </span>
                    
                    <span class="absolute right-3 top-3 rounded-full bg-white/90 px-2.5 py-0.5 text-[10px] font-semibold text-emerald-700 backdrop-blur-sm">
                        <?php echo e($cardCategory); ?>

                    </span>
                    
                    <p class="absolute inset-x-3 bottom-3 line-clamp-2 text-sm font-bold text-white leading-snug drop-shadow">
                        <?php echo e($cardTitle); ?>

                    </p>
                </div>

                
                <div class="p-4">
                    
                    <div class="mb-2 flex items-center gap-1.5">
                        <div class="flex h-6 w-6 items-center justify-center rounded-full bg-emerald-100 text-[10px] font-bold text-emerald-700">
                            <?php echo e(strtoupper(substr($cardFundraiser, 0, 1))); ?>

                        </div>
                        <span class="text-xs font-semibold text-slate-600 truncate max-w-[160px]"><?php echo e($cardFundraiser); ?></span>
                        <svg class="h-3.5 w-3.5 flex-shrink-0 text-blue-500" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                        </svg>
                    </div>

                    
                    <div class="mb-2">
                        <div class="h-1.5 overflow-hidden rounded-full bg-slate-100">
                            <div class="h-full rounded-full bg-gradient-to-r from-emerald-500 to-emerald-400"
                                 style="width: <?php echo e($cardPercent); ?>%"></div>
                        </div>
                    </div>

                    
                    <div class="flex items-end justify-between">
                        <div>
                            <p class="text-base font-extrabold text-slate-800">
                                Rp <?php echo e(number_format($cardCollected, 0, ',', '.')); ?>

                            </p>
                            <p class="text-[10px] text-slate-400">terkumpul</p>
                        </div>
                        <span class="text-[10px] text-slate-400"><?php echo e(number_format($cardDonors)); ?> donatur</span>
                    </div>
                </div>
            </article>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

        
        <button onclick="scrollCampaigns(-1)"
                class="absolute -left-3 top-1/2 -translate-y-1/2 z-10 flex h-10 w-10 items-center justify-center rounded-full bg-white shadow-lg border border-slate-200 text-slate-600 hover:text-emerald-600 hover:border-emerald-400 transition hidden sm:flex">
            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        </button>
        <button onclick="scrollCampaigns(1)"
                class="absolute -right-3 top-1/2 -translate-y-1/2 z-10 flex h-10 w-10 items-center justify-center rounded-full bg-white shadow-lg border border-slate-200 text-slate-600 hover:text-emerald-600 hover:border-emerald-400 transition hidden sm:flex">
            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
        </button>
    </div>
</section>


<div id="campaignModal" class="fixed inset-0 z-50 hidden items-end justify-center sm:items-center p-0 sm:p-4">
    
    <div class="absolute inset-0 bg-black/50 backdrop-blur-sm" onclick="closeCampaignModal()"></div>

    
    <div class="relative w-full max-w-lg max-h-[92vh] overflow-y-auto rounded-t-3xl sm:rounded-3xl bg-white shadow-2xl">
        
        <button onclick="closeCampaignModal()"
                class="absolute right-4 top-4 z-10 flex h-8 w-8 items-center justify-center rounded-full bg-white/80 text-slate-600 shadow hover:bg-slate-100 transition">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>

        
        <div class="relative h-56 overflow-hidden rounded-t-3xl sm:rounded-t-3xl">
            <img id="modalImg" src="" alt="" class="h-full w-full object-cover">
            <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent"></div>
            <span id="modalDays" class="absolute left-4 bottom-4 rounded-full bg-white/20 backdrop-blur-sm px-3 py-1 text-sm font-bold text-white border border-white/30"></span>
        </div>

        
        <div class="p-5 sm:p-6">
            
            <span id="modalCategory" class="inline-block rounded-full bg-emerald-100 px-3 py-0.5 text-xs font-semibold text-emerald-700 mb-2"></span>

            
            <h2 id="modalTitle" class="text-lg font-extrabold text-slate-800 leading-snug mb-3"></h2>

            
            <div class="mb-4 rounded-2xl bg-slate-50 p-4 grid grid-cols-2 gap-4 text-sm">
                <div>
                    <p class="text-xs text-slate-400 mb-1">Galang Dana oleh</p>
                    <div class="flex items-center gap-1.5">
                        <div id="modalFundraiserAvatar" class="flex h-7 w-7 items-center justify-center rounded-full bg-emerald-200 text-xs font-bold text-emerald-800"></div>
                        <div>
                            <p id="modalFundraiser" class="font-semibold text-slate-700 text-xs leading-tight"></p>
                            <span class="inline-flex items-center gap-0.5 text-[10px] text-blue-600">
                                <svg class="h-3 w-3" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                                Verified
                            </span>
                        </div>
                    </div>
                </div>
                <div>
                    <p class="text-xs text-slate-400 mb-1">Penerima Dana</p>
                    <p id="modalRecipient" class="font-semibold text-slate-700 text-xs leading-tight"></p>
                    <p id="modalHospital" class="text-[10px] text-slate-400 mt-0.5"></p>
                    <span class="inline-block mt-0.5 text-[10px] text-emerald-600">✓ Dokumentasi ID Terverifikasi</span>
                </div>
            </div>

            
            <div class="mb-5">
                <div class="flex items-center justify-between text-xs mb-1.5">
                    <span class="font-semibold text-emerald-600" id="modalPercent"></span>
                    <span class="text-slate-400" id="modalDonors"></span>
                </div>
                <div class="h-3 overflow-hidden rounded-full bg-slate-100 mb-2">
                    <div id="modalProgressBar" class="h-full rounded-full bg-gradient-to-r from-emerald-500 to-emerald-400 transition-all duration-700"></div>
                </div>
                <div class="flex items-center justify-between text-xs">
                    <span class="text-slate-500">Terkumpul <span id="modalCollected" class="font-bold text-slate-800"></span></span>
                    <span class="text-slate-500">Target <span id="modalTarget" class="font-bold text-slate-800"></span></span>
                </div>
            </div>

            
            <p id="modalDesc" class="text-sm text-slate-500 leading-relaxed mb-5 line-clamp-4"></p>

            
            <div class="mb-5 rounded-2xl border border-slate-200 p-4">
                <p class="text-xs font-semibold text-slate-600 mb-3">Update Terbaru</p>
                <div class="flex gap-3 items-start mb-3">
                    <div class="h-8 w-8 rounded-full bg-emerald-100 flex items-center justify-center text-xs font-bold text-emerald-700 flex-shrink-0" id="updateAvatar1"></div>
                    <div>
                        <p class="text-xs font-semibold text-slate-700" id="updateName1"></p>
                        <p class="text-xs text-slate-500">Dukungan medis mendesak untuk pemulihan pasien pasca operasi.</p>
                        <p class="text-[10px] text-slate-400 mt-0.5">1 hari lalu</p>
                    </div>
                </div>
                <div class="flex gap-3 items-start">
                    <div class="h-8 w-8 rounded-full bg-blue-100 flex items-center justify-center text-xs font-bold text-blue-700 flex-shrink-0" id="updateAvatar2"></div>
                    <div>
                        <p class="text-xs font-semibold text-slate-700" id="updateName2"></p>
                        <p class="text-xs text-slate-500">Terima kasih atas dukungannya. Dana sangat membantu proses pemulihan.</p>
                        <p class="text-[10px] text-slate-400 mt-0.5">3 hari lalu</p>
                    </div>
                </div>
            </div>

            
            <div class="flex gap-3">
                <a id="modalDonateBtn" href="#"
                   class="flex-1 rounded-xl bg-emerald-600 py-3 text-center text-sm font-bold text-white hover:bg-emerald-700 transition shadow-sm">
                    💚 Donasi Sekarang
                </a>
                <button onclick="shareModal()"
                        class="flex items-center gap-1.5 rounded-xl border border-slate-200 px-4 py-3 text-sm font-medium text-slate-600 hover:border-emerald-400 hover:text-emerald-600 transition">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"/></svg>
                    Bagikan
                </button>
            </div>
        </div>
    </div>
</div>


<script>
    // Data campaigns untuk modal
    const campaignData = [];
    document.querySelectorAll('.campaign-card').forEach(card => {
        campaignData.push({
            index: card.dataset.index,
            title: card.dataset.title,
            desc: card.dataset.desc,
            collected: card.dataset.collected,
            target: card.dataset.target,
            percent: card.dataset.percent,
            donors: card.dataset.donors,
            fundraiser: card.dataset.fundraiser,
            category: card.dataset.category,
            days: card.dataset.days,
            recipient: card.dataset.recipient,
            hospital: card.dataset.hospital,
            img: card.dataset.img,
            slug: card.dataset.slug,
        });
    });

    function formatRp(num) {
        return 'Rp ' + parseInt(num).toLocaleString('id-ID');
    }

    function openCampaignModal(index) {
        const d = campaignData[index];
        if (!d) return;

        document.getElementById('modalImg').src = d.img;
        document.getElementById('modalImg').alt = d.title;
        document.getElementById('modalDays').textContent = d.days;
        document.getElementById('modalCategory').textContent = d.category;
        document.getElementById('modalTitle').textContent = d.title;
        document.getElementById('modalDesc').textContent = d.desc;
        document.getElementById('modalFundraiser').textContent = d.fundraiser;
        document.getElementById('modalFundraiserAvatar').textContent = d.fundraiser.charAt(0).toUpperCase();
        document.getElementById('modalRecipient').textContent = d.recipient;
        document.getElementById('modalHospital').textContent = d.hospital;
        document.getElementById('modalPercent').textContent = Math.round(d.percent) + '% tercapai';
        document.getElementById('modalDonors').textContent = parseInt(d.donors).toLocaleString('id-ID') + ' donatur';
        document.getElementById('modalProgressBar').style.width = Math.min(100, d.percent) + '%';
        document.getElementById('modalCollected').textContent = formatRp(d.collected);
        document.getElementById('modalTarget').textContent = formatRp(d.target);

        // Update feed avatars
        const initials1 = d.fundraiser.charAt(0).toUpperCase();
        const initials2 = d.recipient ? d.recipient.charAt(0).toUpperCase() : 'D';
        document.getElementById('updateAvatar1').textContent = initials1;
        document.getElementById('updateName1').textContent = d.fundraiser;
        document.getElementById('updateAvatar2').textContent = initials2;
        document.getElementById('updateName2').textContent = d.hospital;

        // Set donate button URL
        const slug = d.slug || '#';
        document.getElementById('modalDonateBtn').href = slug !== '#' ? '/campaigns/' + slug : '#';

        // Show modal
        const modal = document.getElementById('campaignModal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        document.body.style.overflow = 'hidden';
    }

    function closeCampaignModal() {
        const modal = document.getElementById('campaignModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        document.body.style.overflow = '';
    }

    function shareModal() {
        if (navigator.share) {
            navigator.share({ title: document.getElementById('modalTitle').textContent, url: window.location.href });
        } else {
            navigator.clipboard.writeText(window.location.href);
            alert('Link berhasil disalin!');
        }
    }

    // Horizontal scroll
    function scrollCampaigns(direction) {
        const container = document.getElementById('campaignScrollContainer');
        container.scrollBy({ left: direction * 320, behavior: 'smooth' });
    }

    // Keyboard escape to close modal
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') closeCampaignModal();
    });
</script>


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

<?php echo $__env->make('layouts.user', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\natal\Desktop\Documents\CoolYeah\RPL\Aplikasi_RPL\projek-rpl-master\resources\views/welcome.blade.php ENDPATH**/ ?>