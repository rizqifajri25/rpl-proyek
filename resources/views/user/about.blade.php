@extends('layouts.user')

@section('content')

{{-- Hero About --}}
<section class="relative overflow-hidden rounded-3xl hero-bg px-8 py-14 text-white sm:px-14 sm:py-20">
    <div class="absolute -right-10 -top-10 h-48 w-48 rounded-full bg-white/10 blur-2xl"></div>
    <div class="absolute -bottom-6 right-24 h-32 w-32 rounded-full bg-white/10"></div>

    <div class="relative max-w-2xl">
        <div class="inline-flex items-center gap-2 rounded-full bg-white/20 px-4 py-1.5 text-xs font-bold text-emerald-100 mb-4">
            <span class="h-1.5 w-1.5 rounded-full bg-emerald-300 animate-pulse"></span>
            Yayasan Sumsel Peduli
        </div>
        <h1 class="text-3xl font-extrabold sm:text-4xl">Tentang Kami</h1>
        <p class="mt-4 text-emerald-100 leading-relaxed text-lg max-w-lg">
            Platform donasi lokal yang menghubungkan para #OrangBaik dengan mereka yang membutuhkan bantuan di Sumatera Selatan.
        </p>
    </div>
</section>

<div class="mt-12 max-w-5xl mx-auto">

    {{-- Visi Misi --}}
    <div class="grid gap-6 md:grid-cols-2 mb-12">
        <div class="card-hover rounded-3xl border border-slate-200 bg-white p-8 shadow-sm">
            <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-emerald-100 text-2xl mb-5">🎯</div>
            <h2 class="text-xl font-extrabold text-emerald-700 mb-3">Visi Kami</h2>
            <p class="text-slate-600 leading-relaxed">
                Menjadi jembatan utama dalam gotong royong masyarakat Sumatera Selatan untuk menciptakan perubahan hidup yang lebih baik, merata, dan berkelanjutan bagi seluruh lapisan masyarakat.
            </p>
        </div>
        <div class="card-hover rounded-3xl border border-slate-200 bg-white p-8 shadow-sm">
            <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-blue-100 text-2xl mb-5">🚀</div>
            <h2 class="text-xl font-extrabold text-blue-700 mb-3">Misi Kami</h2>
            <ul class="space-y-3 text-slate-600">
                @foreach([
                    'Menjamin transparansi setiap rupiah donasi kepada publik.',
                    'Memverifikasi setiap campaign agar akurat dan terpercaya.',
                    'Mendorong empati dan gotong royong masyarakat lokal.',
                    'Menghubungkan donatur dengan penerima secara langsung.',
                ] as $mission)
                <li class="flex items-start gap-2.5">
                    <svg class="h-5 w-5 text-emerald-500 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                    <span class="text-sm">{{ $mission }}</span>
                </li>
                @endforeach
            </ul>
        </div>
    </div>

    {{-- Stats --}}
    <div class="grid grid-cols-2 gap-4 sm:grid-cols-4 mb-12">
        @foreach([
            ['500+','Donatur Aktif','👥'],
            ['50+','Campaign Selesai','✅'],
            ['100%','Dana Tersalurkan','💰'],
            ['5 Tahun','Berpengalaman','⭐'],
        ] as [$num,$label,$icon])
        <div class="card-hover rounded-2xl border border-slate-200 bg-white p-5 text-center shadow-sm">
            <div class="text-2xl mb-2">{{ $icon }}</div>
            <p class="text-2xl font-extrabold text-emerald-600">{{ $num }}</p>
            <p class="text-xs text-slate-500 mt-1">{{ $label }}</p>
        </div>
        @endforeach
    </div>

    {{-- Nilai-nilai --}}
    <div class="mb-12">
        <h2 class="text-2xl font-extrabold text-slate-800 text-center mb-2">Nilai-Nilai Kami</h2>
        <p class="text-slate-500 text-center text-sm mb-8">Yang menjadi fondasi setiap langkah kami</p>
        <div class="grid gap-5 sm:grid-cols-3">
            @foreach([
                ['🛡️','Transparansi','Setiap rupiah donasi dapat dilacak dan dipertanggungjawabkan secara publik.','from-emerald-500 to-emerald-400'],
                ['❤️','Empati','Kami percaya bahwa kepedulian sesama adalah kunci perubahan sosial yang nyata.','from-red-400 to-red-500'],
                ['🤝','Kolaborasi','Bersama donatur, fundraiser, dan penerima manfaat, kita ciptakan dampak lebih besar.','from-blue-500 to-blue-400'],
            ] as [$icon,$title,$desc,$gradient])
            <div class="card-hover rounded-2xl bg-white border border-slate-200 p-6 shadow-sm">
                <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-gradient-to-br {{ $gradient }} text-2xl mb-4 shadow-md">
                    {{ $icon }}
                </div>
                <h3 class="font-extrabold text-slate-800 mb-2">{{ $title }}</h3>
                <p class="text-sm text-slate-500 leading-relaxed">{{ $desc }}</p>
            </div>
            @endforeach
        </div>
    </div>

    {{-- Kontak --}}
    <div class="rounded-3xl bg-gradient-to-br from-emerald-700 to-emerald-500 p-10 text-white">
        <div class="text-center mb-8">
            <h2 class="text-2xl font-extrabold">Hubungi Kami</h2>
            <p class="mt-2 text-emerald-100">Punya pertanyaan atau ingin bermitra dengan kami?</p>
        </div>
        <div class="grid gap-5 sm:grid-cols-3">
            @foreach([
                ['📍','Alamat','Jl. Sudirman No. 1, Palembang, Sumatera Selatan 30111'],
                ['📧','Email','info@sumselpeduli.org'],
                ['📞','Telepon','0812-3456-7890 (Jam Kerja)'],
            ] as [$icon,$label,$value])
            <div class="rounded-2xl bg-white/10 backdrop-blur-sm p-5 text-center border border-white/20">
                <div class="text-2xl mb-2">{{ $icon }}</div>
                <p class="text-xs font-bold text-emerald-200 uppercase tracking-wide mb-1">{{ $label }}</p>
                <p class="text-sm text-white">{{ $value }}</p>
            </div>
            @endforeach
        </div>
        <div class="mt-8 text-center">
            <a href="{{ route('campaigns.index') }}"
               class="inline-flex items-center gap-2 rounded-xl bg-white px-8 py-3.5 text-sm font-extrabold text-emerald-700 hover:bg-emerald-50 transition shadow-lg">
                Mulai Berdonasi Sekarang
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
            </a>
        </div>
    </div>

</div>
@endsection
