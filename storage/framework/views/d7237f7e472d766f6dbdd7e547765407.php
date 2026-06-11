

<?php $__env->startSection('content'); ?>


<nav class="mb-6 flex items-center gap-2 text-sm text-slate-500">
    <a href="<?php echo e(route('home')); ?>" class="hover:text-emerald-600">Beranda</a>
    <span>/</span>
    <span class="font-medium text-slate-700">Semua Campaign</span>
</nav>


<div class="mb-8">
    <h1 class="text-3xl font-extrabold text-slate-800">Semua Campaign</h1>
    <p class="mt-1 text-slate-500">Temukan campaign yang tepat dan bantu mereka yang membutuhkan</p>
</div>


<div class="mb-6 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
    <form method="GET" action="<?php echo e(route('campaigns.all')); ?>" class="flex flex-col gap-3 sm:flex-row">
        
        <div class="flex flex-1 items-center overflow-hidden rounded-xl border border-slate-200 bg-slate-50 focus-within:border-emerald-400 focus-within:ring-2 focus-within:ring-emerald-100 transition">
            <svg class="ml-3 h-4 w-4 shrink-0 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11A6 6 0 1 1 5 11a6 6 0 0 1 12 0z"/>
            </svg>
            <input type="text" name="q" value="<?php echo e(request('q')); ?>"
                   placeholder="Cari campaign atau kata kunci..."
                   class="w-full bg-transparent px-3 py-2.5 text-sm outline-none placeholder-slate-400">
        </div>
        
        <select name="category"
                class="rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm text-slate-700 outline-none focus:border-emerald-400 sm:w-52">
            <option value="">Semua Kategori</option>
            <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($cat->slug); ?>" <?php if(request('category') === $cat->slug): echo 'selected'; endif; ?>><?php echo e($cat->name); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
        <button type="submit"
                class="rounded-xl bg-emerald-600 px-6 py-2.5 text-sm font-semibold text-white hover:bg-emerald-700 transition">
            Cari
        </button>
        <?php if(request('q') || request('category')): ?>
        <a href="<?php echo e(route('campaigns.all')); ?>"
           class="rounded-xl border border-slate-200 px-6 py-2.5 text-sm font-semibold text-slate-600 hover:border-emerald-400 hover:text-emerald-600 transition text-center">
            Reset
        </a>
        <?php endif; ?>
    </form>
</div>


<div class="mb-8 overflow-x-auto pb-2 -mx-1 px-1">
    <div class="flex gap-2.5 w-max">
        <?php
            $categoryChips = [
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
            $activeCategory = request('category', '');
        ?>

        <?php $__currentLoopData = $categoryChips; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $chip): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php
            $isActive = $activeCategory === $chip['slug'];
        ?>
        <a href="<?php echo e(route('campaigns.all', array_filter(['category' => $chip['slug'], 'q' => request('q')]))); ?>"
           class="flex flex-col items-center gap-2 rounded-2xl border-2 px-4 py-3 text-xs font-semibold transition whitespace-nowrap min-w-[80px]
                  <?php echo e($isActive
                     ? 'border-emerald-500 bg-emerald-50 text-emerald-700'
                     : 'border-slate-200 bg-white text-slate-600 hover:border-emerald-400 hover:bg-emerald-50 hover:text-emerald-700'); ?>">
            <span class="text-2xl"><?php echo e($chip['icon']); ?></span>
            <span><?php echo e($chip['label']); ?></span>
        </a>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
</div>


<?php if($campaigns->total() > 0): ?>
<p class="mb-4 text-sm text-slate-500">
    Menampilkan <span class="font-semibold text-slate-700"><?php echo e($campaigns->total()); ?></span> campaign
    <?php if(request('category')): ?>
        di kategori <span class="font-semibold text-emerald-700"><?php echo e(request('category')); ?></span>
    <?php endif; ?>
    <?php if(request('q')): ?>
        untuk <span class="font-semibold text-emerald-700">"<?php echo e(request('q')); ?>"</span>
    <?php endif; ?>
</p>
<?php endif; ?>


<?php
    $dummyAllCampaigns = [
        // Bencana Alam
        ['img'=>'https://images.unsplash.com/photo-1547483238-f400e65ccd56?w=500&h=280&fit=crop','days'=>'12 hari lagi','days_color'=>'bg-red-500','fundraiser'=>'Relawan Sumsel','title'=>'Bantuan Banjir Musi Rawas','desc'=>'Ribuan warga terdampak banjir besar di Musi Rawas membutuhkan bantuan darurat berupa makanan, pakaian, dan obat-obatan.','collected'=>38000000,'target'=>75000000,'donors'=>920,'percent'=>51,'recipient'=>'Warga Musi Rawas','hospital'=>'Posko BNPB Musi Rawas','category'=>'Bencana Alam','slug'=>null],
        // Kesehatan anak
        ['img'=>'https://images.unsplash.com/photo-1559757175-7cb5590c7c8b?w=500&h=280&fit=crop','days'=>'7 hari lagi','days_color'=>'bg-red-600','fundraiser'=>'RS Bunda Palembang','title'=>'Operasi Jantung Bayi Naura 8 Bulan','desc'=>'Bayi Naura membutuhkan operasi jantung segera. Keluarga tidak mampu menanggung biaya yang mencapai ratusan juta.','collected'=>55000000,'target'=>150000000,'donors'=>1420,'percent'=>37,'recipient'=>'Bayi Naura','hospital'=>'RS Jantung Palembang','category'=>'Balita & Anak Sakit','slug'=>null],
        // Pendidikan
        ['img'=>'https://images.unsplash.com/photo-1503676260728-1c00da094a0b?w=500&h=280&fit=crop','days'=>'30 hari lagi','days_color'=>'bg-blue-500','fundraiser'=>'Komunitas Peduli Anak','title'=>'Bantu Seragam Sekolah Anak Banyuasin','desc'=>'Ratusan anak di pelosok Banyuasin tidak bisa masuk sekolah karena tidak memiliki seragam. Bantu mereka meraih mimpi.','collected'=>12500000,'target'=>30000000,'donors'=>340,'percent'=>42,'recipient'=>'150 Siswa SDN 12 Banyuasin','hospital'=>'SDN 12 Banyuasin','category'=>'Bantuan Pendidikan','slug'=>'bantu-seragam-sekolah-anak-banyuasin'],
        // Lingkungan
        ['img'=>'https://images.unsplash.com/photo-1542601906990-b4d3fb778b09?w=500&h=280&fit=crop','days'=>'45 hari lagi','days_color'=>'bg-green-500','fundraiser'=>'Relawan Hijau','title'=>'Tanam 10.000 Pohon di Musi Rawas','desc'=>'Program penghijauan kembali lahan kritis di Musi Rawas yang terdampak banjir dan kebakaran hutan tahun lalu.','collected'=>18750000,'target'=>40000000,'donors'=>521,'percent'=>47,'recipient'=>'Warga Musi Rawas','hospital'=>'Dinas Lingkungan Hidup','category'=>'Lingkungan','slug'=>null],
        // Kegiatan Sosial
        ['img'=>'https://images.unsplash.com/photo-1529156069898-49953e39b3ac?w=500&h=280&fit=crop','days'=>'20 hari lagi','days_color'=>'bg-orange-500','fundraiser'=>'Yayasan Sumsel Peduli','title'=>'Dapur Umum Warga Ogan Ilir','desc'=>'Membantu warga kurang mampu di Ogan Ilir dengan menyediakan makanan bergizi setiap hari selama 6 bulan.','collected'=>22000000,'target'=>50000000,'donors'=>680,'percent'=>44,'recipient'=>'500 KK Ogan Ilir','hospital'=>'Pos Sosial Ogan Ilir','category'=>'Kegiatan Sosial','slug'=>'dapur-umum-warga-ogan-ilir'],
        // Infrastruktur
        ['img'=>'https://images.unsplash.com/photo-1504307651254-35680f356dfd?w=500&h=280&fit=crop','days'=>'2 bulan lagi','days_color'=>'bg-slate-500','fundraiser'=>'Warga RT 05 Lahat','title'=>'Jembatan Penghubung Desa Lahat','desc'=>'Jembatan gantung satu-satunya penghubung dua desa di Lahat rusak parah. Warga terpaksa memutar puluhan kilometer.','collected'=>65000000,'target'=>200000000,'donors'=>1100,'percent'=>33,'recipient'=>'2.000 Warga Desa Lahat','hospital'=>'Dinas PUPR Lahat','category'=>'Infrastruktur Umum','slug'=>null],
        // Karya Kreatif
        ['img'=>'https://images.unsplash.com/photo-1556761175-5973dc0f32e7?w=500&h=280&fit=crop','days'=>'25 hari lagi','days_color'=>'bg-purple-500','fundraiser'=>'Koperasi UMKM Sumsel','title'=>'Modal Usaha Ibu Rumah Tangga Prabumulih','desc'=>'Membantu 30 ibu rumah tangga di Prabumulih memulai usaha kecil pembuatan kerajinan rotan yang bernilai ekspor.','collected'=>28000000,'target'=>60000000,'donors'=>750,'percent'=>47,'recipient'=>'30 Ibu RT Prabumulih','hospital'=>'Koperasi Serba Usaha','category'=>'Karya Kreatif & Modal Usaha','slug'=>null],
        // Menolong Hewan
        ['img'=>'https://images.unsplash.com/photo-1583512603806-077998240c7a?w=500&h=280&fit=crop','days'=>'15 hari lagi','days_color'=>'bg-amber-500','fundraiser'=>'Komunitas Pecinta Hewan Palembang','title'=>'Sterilisasi & Vaksin Kucing Liar Palembang','desc'=>'Program sterilisasi dan vaksinasi kucing liar untuk mengendalikan populasi dan mencegah penyakit rabies di kota Palembang.','collected'=>9500000,'target'=>25000000,'donors'=>285,'percent'=>38,'recipient'=>'200 Kucing Liar Palembang','hospital'=>'Klinik Hewan Gratis','category'=>'Menolong Hewan','slug'=>null],
        // Rumah Ibadah
        ['img'=>'https://images.unsplash.com/photo-1564769625905-50e93615e769?w=500&h=280&fit=crop','days'=>'40 hari lagi','days_color'=>'bg-teal-500','fundraiser'=>'Masjid Agung Palembang','title'=>'Renovasi Masjid Dhuafa Lahat','desc'=>'Membangun kembali masjid yang rusak parah akibat gempa, agar warga dapat kembali beribadah dengan nyaman.','collected'=>67000000,'target'=>120000000,'donors'=>1845,'percent'=>56,'recipient'=>'Jamaah Masjid Al-Ikhlas','hospital'=>'Masjid Al-Ikhlas Lahat','category'=>'Rumah Ibadah','slug'=>'renovasi-rumah-dhuafa-lahat'],
        // Difabel
        ['img'=>'https://images.unsplash.com/photo-1544027993-37dbfe43562a?w=500&h=280&fit=crop','days'=>'35 hari lagi','days_color'=>'bg-indigo-500','fundraiser'=>'Yayasan Disabilitas Sumsel','title'=>'Kursi Roda untuk 50 Penyandang Difabel','desc'=>'Membantu penyandang disabilitas fisik di Sumatera Selatan mendapatkan kursi roda agar bisa beraktivitas mandiri.','collected'=>42000000,'target'=>75000000,'donors'=>890,'percent'=>56,'recipient'=>'50 Penyandang Difabel','hospital'=>'BRSPDM Palembang','category'=>'Difabel','slug'=>null],
        // Panti Asuhan
        ['img'=>'https://images.unsplash.com/photo-1491438590914-bc09fcaaf77a?w=500&h=280&fit=crop','days'=>'1 bulan lagi','days_color'=>'bg-pink-500','fundraiser'=>'Panti Asuhan Nur Hidayah','title'=>'Perbaikan Atap Panti Asuhan Nur Hidayah','desc'=>'Atap panti asuhan bocor parah dan membahayakan 45 anak yatim piatu yang tinggal di sana. Bantu mereka mendapat tempat tinggal layak.','collected'=>31000000,'target'=>55000000,'donors'=>670,'percent'=>56,'recipient'=>'45 Anak Yatim Piatu','hospital'=>'Panti Asuhan Nur Hidayah','category'=>'Panti Asuhan','slug'=>null],
        // Kemanusiaan
        ['img'=>'https://images.unsplash.com/photo-1532629345422-7515f3d16bb6?w=500&h=280&fit=crop','days'=>'9 hari lagi','days_color'=>'bg-red-500','fundraiser'=>'Ibuk Rohaya','title'=>'Luka Bakar 65% Akibat Air Keras','desc'=>'Korban penganiayaan dengan luka bakar 65% membutuhkan penanganan segera di rumah sakit rujukan provinsi.','collected'=>45230000,'target'=>100000000,'donors'=>1230,'percent'=>45,'recipient'=>'Bapak Sucipto','hospital'=>'RS Bunda Palembang','category'=>'Kemanusiaan','slug'=>null],
    ];
?>

<div class="grid gap-6 sm:grid-cols-2 xl:grid-cols-3">
    
    <?php $__empty_1 = true; $__currentLoopData = $campaigns; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $campaign): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
    <?php
        $imgs = ['ambulans.jpg','banjir.jpg','beasiswa.jpg','dapur_umum.jpg','gizi.jpg','katarak.jpg','renovasi.jpg','seragam.jpg'];
        $fallbackImgs = [
            'https://images.unsplash.com/photo-1532629345422-7515f3d16bb6?w=500&h=280&fit=crop',
            'https://images.unsplash.com/photo-1503676260728-1c00da094a0b?w=500&h=280&fit=crop',
            'https://images.unsplash.com/photo-1488521787991-ed7bbaae773c?w=500&h=280&fit=crop',
            'https://images.unsplash.com/photo-1497486751825-1233686d5d80?w=500&h=280&fit=crop',
            'https://images.unsplash.com/photo-1584820927498-cfe5211fd8bf?w=500&h=280&fit=crop',
            'https://images.unsplash.com/photo-1547347298-4074fc3086f0?w=500&h=280&fit=crop',
        ];
        $cardImg = $fallbackImgs[$loop->index % count($fallbackImgs)];
        $percent = min(100, $campaign->progressPercentage());
        $daysLeft = $campaign->ends_at ? now()->diffInDays($campaign->ends_at, false) : 30;
        $daysLabel = $daysLeft > 0 ? ($daysLeft > 30 ? ceil($daysLeft/30).' bulan lagi' : $daysLeft.' hari lagi') : 'Segera berakhir';
        $daysBg = $daysLeft <= 7 ? 'bg-red-500' : ($daysLeft <= 20 ? 'bg-orange-500' : 'bg-blue-500');
    ?>
    <article class="group flex flex-col overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-md hover:shadow-xl transition-all duration-300 hover:-translate-y-0.5">
        
        <a href="<?php echo e(route('campaigns.show', $campaign->slug)); ?>" class="block relative h-48 overflow-hidden">
            <img src="<?php echo e($cardImg); ?>"
                 alt="<?php echo e($campaign->title); ?>"
                 class="h-full w-full object-cover transition duration-500 group-hover:scale-105"
                 onerror="this.src='https://images.unsplash.com/photo-1532629345422-7515f3d16bb6?w=500&h=280&fit=crop'">
            <div class="absolute inset-0 bg-gradient-to-t from-black/50 via-transparent to-transparent"></div>
            <span class="absolute left-3 top-3 rounded-full <?php echo e($daysBg); ?> px-3 py-1 text-xs font-bold text-white shadow"><?php echo e($daysLabel); ?></span>
            <span class="absolute right-3 top-3 rounded-full bg-white/90 px-2.5 py-0.5 text-[10px] font-semibold text-emerald-700 backdrop-blur-sm"><?php echo e($campaign->category->name); ?></span>
            <p class="absolute inset-x-3 bottom-3 line-clamp-1 text-sm font-bold text-white drop-shadow"><?php echo e($campaign->title); ?></p>
        </a>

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
            <p class="line-clamp-2 text-sm text-slate-500 leading-relaxed mb-4"><?php echo e($campaign->short_description); ?></p>

            
            <div class="mb-4">
                <div class="mb-1.5 flex justify-between text-xs">
                    <span class="font-semibold text-emerald-600"><?php echo e(number_format($percent, 0)); ?>% tercapai</span>
                    <span class="text-slate-400"><?php echo e($campaign->donations()->where('status','verified')->count()); ?> donatur</span>
                </div>
                <div class="h-2 overflow-hidden rounded-full bg-slate-100">
                    <div class="h-full rounded-full bg-gradient-to-r from-emerald-500 to-emerald-400 transition-all"
                         style="width: <?php echo e($percent); ?>%"></div>
                </div>
            </div>

            
            <div class="mb-4 rounded-xl bg-emerald-50 px-4 py-3">
                <p class="text-base font-extrabold text-slate-800">
                    Rp <?php echo e(number_format($campaign->collected_amount, 0, ',', '.')); ?>

                    <span class="text-sm font-normal text-slate-400">terkumpul</span>
                </p>
                <p class="text-xs text-slate-400 mt-0.5">dari target Rp <?php echo e(number_format($campaign->target_amount, 0, ',', '.')); ?></p>
            </div>

            
            <div class="mt-auto flex gap-2">
                <a href="<?php echo e(route('campaigns.show', $campaign->slug)); ?>"
                   class="flex-1 rounded-xl bg-emerald-600 py-2.5 text-center text-sm font-bold text-white hover:bg-emerald-700 transition">
                    💚 Donasi Sekarang
                </a>
                <a href="<?php echo e(route('campaigns.show', $campaign->slug)); ?>"
                   class="rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-medium text-slate-600 hover:border-emerald-400 hover:text-emerald-600 transition">
                    Detail
                </a>
            </div>
        </div>
    </article>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
    
    <?php $__currentLoopData = $dummyAllCampaigns; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $dummy): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <article class="group flex flex-col overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-md hover:shadow-xl transition-all duration-300 hover:-translate-y-0.5">
        <div class="relative h-48 overflow-hidden">
            <img src="<?php echo e($dummy['img']); ?>"
                 alt="<?php echo e($dummy['title']); ?>"
                 class="h-full w-full object-cover transition duration-500 group-hover:scale-105"
                 onerror="this.src='https://images.unsplash.com/photo-1532629345422-7515f3d16bb6?w=500&h=280&fit=crop'">
            <div class="absolute inset-0 bg-gradient-to-t from-black/50 via-transparent to-transparent"></div>
            <span class="absolute left-3 top-3 rounded-full <?php echo e($dummy['days_color']); ?> px-3 py-1 text-xs font-bold text-white shadow"><?php echo e($dummy['days']); ?></span>
            <span class="absolute right-3 top-3 rounded-full bg-white/90 px-2.5 py-0.5 text-[10px] font-semibold text-emerald-700 backdrop-blur-sm"><?php echo e($dummy['category']); ?></span>
            <p class="absolute inset-x-3 bottom-3 line-clamp-1 text-sm font-bold text-white drop-shadow"><?php echo e($dummy['title']); ?></p>
        </div>

        <div class="flex flex-1 flex-col p-5">
            <div class="mb-3 flex items-center gap-2">
                <div class="flex h-7 w-7 items-center justify-center rounded-full bg-emerald-100 text-xs font-bold text-emerald-700">
                    <?php echo e(strtoupper(substr($dummy['fundraiser'], 0, 1))); ?>

                </div>
                <span class="text-xs font-semibold text-slate-600 truncate"><?php echo e($dummy['fundraiser']); ?></span>
                <svg class="h-3.5 w-3.5 text-blue-500 flex-shrink-0" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                </svg>
            </div>

            <h3 class="line-clamp-2 text-base font-bold text-slate-800 leading-snug mb-2"><?php echo e($dummy['title']); ?></h3>
            <p class="line-clamp-2 text-sm text-slate-500 leading-relaxed mb-4"><?php echo e($dummy['desc']); ?></p>

            <div class="mb-4">
                <div class="mb-1.5 flex justify-between text-xs">
                    <span class="font-semibold text-emerald-600"><?php echo e($dummy['percent']); ?>% tercapai</span>
                    <span class="text-slate-400"><?php echo e(number_format($dummy['donors'])); ?> donatur</span>
                </div>
                <div class="h-2 overflow-hidden rounded-full bg-slate-100">
                    <div class="h-full rounded-full bg-gradient-to-r from-emerald-500 to-emerald-400"
                         style="width: <?php echo e($dummy['percent']); ?>%"></div>
                </div>
            </div>

            <div class="mb-4 rounded-xl bg-emerald-50 px-4 py-3">
                <p class="text-base font-extrabold text-slate-800">
                    Rp <?php echo e(number_format($dummy['collected'], 0, ',', '.')); ?>

                    <span class="text-sm font-normal text-slate-400">terkumpul</span>
                </p>
                <p class="text-xs text-slate-400 mt-0.5">dari target Rp <?php echo e(number_format($dummy['target'], 0, ',', '.')); ?></p>
            </div>

            <div class="mt-auto flex gap-2">
                <a href="<?php echo e($dummy['slug'] ? route('campaigns.show', $dummy['slug']) : '#'); ?>"
                   class="flex-1 rounded-xl bg-emerald-600 py-2.5 text-center text-sm font-bold text-white hover:bg-emerald-700 transition">
                    💚 Donasi Sekarang
                </a>
                <a href="<?php echo e($dummy['slug'] ? route('campaigns.show', $dummy['slug']) : '#'); ?>"
                   class="rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-medium text-slate-600 hover:border-emerald-400 hover:text-emerald-600 transition">
                    Detail
                </a>
            </div>
        </div>
    </article>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    <?php endif; ?>
</div>


<?php if($campaigns->hasPages()): ?>
<div class="mt-10"><?php echo e($campaigns->appends(request()->query())->links()); ?></div>
<?php endif; ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.user', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\natal\Desktop\Documents\CoolYeah\RPL\Aplikasi_RPL\projek-rpl-master\resources\views/user/all-campaigns.blade.php ENDPATH**/ ?>