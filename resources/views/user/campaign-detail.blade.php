@extends('layouts.user')

@section('content')

{{-- Breadcrumb --}}
<nav class="mb-6 flex items-center gap-2 text-sm text-slate-500">
    <a href="{{ route('home') }}" class="hover:text-emerald-600">Beranda</a>
    <span>/</span>
    <a href="{{ route('campaigns.index') }}" class="hover:text-emerald-600">Campaign</a>
    <span>/</span>
    <span class="truncate text-slate-700 font-medium">{{ $campaign->title }}</span>
</nav>

<div class="grid gap-8 lg:grid-cols-3">

    {{-- ===== KIRI: Info Campaign ===== --}}
    <article class="lg:col-span-2">

        {{-- Gambar utama --}}
        <div class="overflow-hidden rounded-3xl">
            <img
                src="{{ asset('images/' . $campaign->image()) }}"
                alt="{{ $campaign->title }}"
                class="aspect-video w-full object-cover"
            >
        </div>

        {{-- Judul & meta --}}
        <div class="mt-6">
            <span class="rounded-full bg-emerald-100 px-3 py-1 text-xs font-semibold uppercase tracking-wide text-emerald-700">
                ✓ Verified · {{ $campaign->category->name }}
            </span>
            <h1 class="mt-3 text-2xl font-bold text-slate-900 sm:text-3xl">
                {{ $campaign->title }}
            </h1>
            <p class="mt-2 text-sm text-slate-500">
                📍 {{ $campaign->location }}
                · Oleh <span class="font-semibold text-slate-700">{{ $campaign->fundraiser->name }}</span>
                @if($campaign->fundraiser->email_verified_at)
                    <span class="ml-1 inline-flex items-center rounded-full bg-emerald-50 px-2 py-0.5 text-xs text-emerald-700">✓ Akun Terverifikasi</span>
                @endif
            </p>
        </div>

        {{-- Progress bar --}}
        <div class="mt-6 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="h-4 overflow-hidden rounded-full bg-slate-100">
                <div
                    class="h-full rounded-full bg-emerald-500 transition-all"
                    style="width: {{ $campaign->progressPercentage() }}%"
                ></div>
            </div>
            <div class="mt-4 grid grid-cols-3 gap-4 text-center">
                <div>
                    <p class="text-lg font-bold text-slate-800">
                        Rp {{ number_format($campaign->collected_amount, 0, ',', '.') }}
                    </p>
                    <p class="text-xs text-slate-500">Terkumpul</p>
                </div>
                <div>
                    <p class="text-lg font-bold text-emerald-600">{{ number_format($campaign->progressPercentage(), 0) }}%</p>
                    <p class="text-xs text-slate-500">Tercapai</p>
                </div>
                <div>
                    <p class="text-lg font-bold text-slate-800">
                        {{ $campaign->donations()->where('status', 'verified')->count() }}
                    </p>
                    <p class="text-xs text-slate-500">Donatur</p>
                </div>
            </div>
        </div>

        {{-- TABS: Deskripsi / Update / Laporan Dana / Donatur --}}
        <div class="mt-8" x-data="{ tab: 'deskripsi' }">

            {{-- Tab nav --}}
            <div class="flex gap-1 rounded-2xl border border-slate-200 bg-white p-1.5">
                @foreach([
                    ['deskripsi', 'Deskripsi'],
                    ['update', 'Update'],
                    ['laporan', 'Laporan Dana'],
                    ['donatur', 'Donatur (' . $campaign->donations()->where('status','verified')->count() . ')'],
                ] as [$key, $label])
                <button
                    onclick="switchTab('{{ $key }}')"
                    id="tab-btn-{{ $key }}"
                    class="flex-1 rounded-xl py-2 text-sm font-semibold transition {{ $key === 'deskripsi' ? 'bg-emerald-600 text-white' : 'text-slate-500 hover:text-slate-700' }}"
                >
                    {{ $label }}
                </button>
                @endforeach
            </div>

            {{-- Tab content: Deskripsi --}}
            <div id="tab-deskripsi" class="mt-6 rounded-2xl border border-slate-200 bg-white p-6">
                <h2 class="text-lg font-bold text-slate-800">Deskripsi Campaign</h2>
                <p class="mt-4 whitespace-pre-line leading-7 text-slate-600">{{ $campaign->story }}</p>
            </div>

            {{-- Tab content: Update --}}
            <div id="tab-update" class="mt-6 hidden rounded-2xl border border-slate-200 bg-white p-6">
                <h2 class="text-lg font-bold text-slate-800">Update Terbaru</h2>
                @forelse($campaign->updates()->orderByDesc('published_at')->get() as $update)
                    <div class="mt-5 border-l-4 border-emerald-500 pl-4">
                        <div class="flex items-start justify-between gap-2">
                            <p class="font-semibold text-slate-800">{{ $update->title }}</p>
                            <span class="shrink-0 text-xs text-slate-400">
                                {{ optional($update->published_at)->format('d M Y') }}
                            </span>
                        </div>
                        <p class="mt-2 text-sm leading-relaxed text-slate-600">{{ $update->content }}</p>
                    </div>
                @empty
                    <p class="mt-4 text-sm text-slate-400">Belum ada update untuk campaign ini.</p>
                @endforelse
            </div>

            {{-- Tab content: Laporan Dana --}}
            <div id="tab-laporan" class="mt-6 hidden rounded-2xl border border-slate-200 bg-white p-6">
                <h2 class="text-lg font-bold text-slate-800">Laporan Penggunaan Dana</h2>
                @forelse($campaign->transparencyReports as $report)
                    <div class="mt-4 rounded-xl bg-emerald-50 p-4">
                        <div class="flex items-center justify-between">
                            <p class="font-semibold text-slate-800">{{ $report->title }}</p>
                            <span class="rounded-full bg-emerald-100 px-3 py-1 text-sm font-bold text-emerald-700">
                                Rp {{ number_format($report->amount_used, 0, ',', '.') }}
                            </span>
                        </div>
                        <p class="mt-2 text-sm text-slate-600">{{ $report->description }}</p>
                    </div>
                @empty
                    <p class="mt-4 text-sm text-slate-400">Laporan dana belum tersedia.</p>
                @endforelse
            </div>

            {{-- Tab content: Donatur --}}
            <div id="tab-donatur" class="mt-6 hidden rounded-2xl border border-slate-200 bg-white p-6">
                <h2 class="text-lg font-bold text-slate-800">Daftar Donatur</h2>
                @forelse($campaign->donations()->where('status','verified')->latest('verified_at')->limit(20)->get() as $donation)
                    <div class="mt-4 flex items-center gap-3 border-b border-slate-100 pb-4 last:border-0">
                        <div class="flex h-10 w-10 items-center justify-center rounded-full bg-emerald-100 text-sm font-bold text-emerald-700">
                            {{ strtoupper(substr($donation->donor_name, 0, 1)) }}
                        </div>
                        <div class="flex-1">
                            <p class="text-sm font-semibold text-slate-800">
                                {{ $donation->donor_name ?: 'Donatur Anonim' }}
                            </p>
                            @if($donation->message)
                                <p class="text-xs text-slate-500 italic">"{{ trim(preg_replace('/\[Metode:.*?\]|\[HP:.*?\]/', '', $donation->message)) }}"</p>
                            @endif
                        </div>
                        <div class="text-right">
                            <p class="text-sm font-bold text-emerald-600">
                                Rp {{ number_format($donation->amount, 0, ',', '.') }}
                            </p>
                            <p class="text-xs text-slate-400">
                                {{ optional($donation->verified_at)->format('d M Y') }}
                            </p>
                        </div>
                    </div>
                @empty
                    <p class="mt-4 text-sm text-slate-400">Belum ada donasi yang terverifikasi.</p>
                @endforelse
            </div>

        </div>

    </article>

    {{-- ===== KANAN: Sidebar Donasi ===== --}}
    <aside class="space-y-4">

        {{-- Info Campaign --}}
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <h3 class="font-bold text-slate-700">Informasi Campaign</h3>
            <dl class="mt-4 space-y-3 text-sm">
                <div class="flex justify-between">
                    <dt class="text-slate-500">Kategori</dt>
                    <dd class="font-medium text-slate-800">{{ $campaign->category->name }}</dd>
                </div>
                <div class="flex justify-between">
                    <dt class="text-slate-500">Lokasi</dt>
                    <dd class="font-medium text-slate-800">{{ $campaign->location }}</dd>
                </div>
                @if($campaign->starts_at)
                <div class="flex justify-between">
                    <dt class="text-slate-500">Dibuat</dt>
                    <dd class="font-medium text-slate-800">{{ $campaign->starts_at->format('d M Y') }}</dd>
                </div>
                @endif
                @if($campaign->ends_at)
                <div class="flex justify-between">
                    <dt class="text-slate-500">Akan berakhir</dt>
                    <dd class="font-medium text-red-600">{{ $campaign->ends_at->format('d M Y') }}</dd>
                </div>
                @endif
                <div class="flex justify-between">
                    <dt class="text-slate-500">Target</dt>
                    <dd class="font-bold text-emerald-600">Rp {{ number_format($campaign->target_amount, 0, ',', '.') }}</dd>
                </div>
            </dl>
        </div>

        {{-- Form Donasi --}}
        @if($campaign->status === 'active')
        <form
            class="sticky top-24 rounded-2xl border border-emerald-200 bg-white p-5 shadow-sm"
            method="post"
            enctype="multipart/form-data"
            action="{{ route('campaigns.donate', $campaign) }}"
        >
            @csrf

            <h2 class="text-lg font-bold text-slate-800">💚 Donasi Sekarang</h2>
            <p class="mt-2 text-xs text-slate-500 leading-relaxed">
                Transfer ke rekening <strong>BSI 1234-5678-90</strong> a.n. Yayasan Sosial Sumsel Peduli, lalu upload bukti transfer.
            </p>

            <div class="mt-4 space-y-3">
                <input
                    class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm outline-none focus:border-emerald-400 focus:ring-1 focus:ring-emerald-100"
                    name="donor_name"
                    placeholder="Nama donatur"
                    value="{{ old('donor_name', auth()->user()->name ?? '') }}"
                    required
                >
                <input
                    class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm outline-none focus:border-emerald-400 focus:ring-1 focus:ring-emerald-100"
                    name="donor_email"
                    type="email"
                    placeholder="Email donatur"
                    value="{{ old('donor_email', auth()->user()->email ?? '') }}"
                    required
                >

                {{-- Nominal quick select --}}
                <div class="grid grid-cols-3 gap-2">
                    @foreach([50000, 100000, 250000] as $nominal)
                    <button type="button"
                            onclick="document.querySelector('[name=amount]').value='{{ $nominal }}'"
                            class="rounded-xl border border-slate-200 py-2 text-xs font-semibold text-slate-600 hover:border-emerald-400 hover:text-emerald-600">
                        Rp {{ number_format($nominal, 0, ',', '.') }}
                    </button>
                    @endforeach
                </div>

                <input
                    class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm outline-none focus:border-emerald-400 focus:ring-1 focus:ring-emerald-100"
                    name="amount"
                    type="number"
                    min="10000"
                    placeholder="Nominal donasi (min. Rp 10.000)"
                    value="{{ old('amount') }}"
                    required
                >
                <input
                    class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm outline-none focus:border-emerald-400 focus:ring-1 focus:ring-emerald-100"
                    name="bank_name"
                    placeholder="Bank pengirim (contoh: BSI, BCA)"
                    value="{{ old('bank_name') }}"
                    required
                >
                <input
                    class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm outline-none focus:border-emerald-400 focus:ring-1 focus:ring-emerald-100"
                    name="account_name"
                    placeholder="Nama pemilik rekening"
                    value="{{ old('account_name') }}"
                    required
                >
                <input
                    class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm outline-none focus:border-emerald-400 focus:ring-1 focus:ring-emerald-100"
                    name="transfer_date"
                    type="date"
                    value="{{ old('transfer_date') }}"
                    required
                >
                <textarea
                    class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm outline-none focus:border-emerald-400 focus:ring-1 focus:ring-emerald-100"
                    name="message"
                    rows="2"
                    placeholder="Pesan / doa (opsional)"
                >{{ old('message') }}</textarea>

                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">
                        📎 Upload Bukti Transfer
                    </label>
                    <input
                        class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm file:mr-3 file:rounded-lg file:border-0 file:bg-emerald-50 file:px-3 file:py-1 file:text-xs file:font-semibold file:text-emerald-700"
                        name="proof"
                        type="file"
                        accept="image/*,application/pdf"
                        required
                    >
                </div>
            </div>

            <button type="submit"
                    class="mt-4 w-full rounded-xl bg-emerald-600 py-3 text-sm font-bold text-white hover:bg-emerald-700">
                💚 Kirim Bukti Donasi
            </button>

            <p class="mt-3 flex items-center gap-1 text-center text-xs text-slate-400 justify-center">
                🔒 Donasi Anda dijamin aman — 100% dana tersalurkan
            </p>

            @if($errors->any())
                <ul class="mt-3 space-y-1 text-xs text-red-600">
                    @foreach($errors->all() as $error)
                        <li>• {{ $error }}</li>
                    @endforeach
                </ul>
            @endif

        </form>

        {{-- Tombol share --}}
        <button onclick="navigator.clipboard.writeText(window.location.href).then(()=>alert('Link berhasil disalin!'))"
                class="w-full rounded-xl border border-slate-200 py-2.5 text-sm font-semibold text-slate-600 hover:border-emerald-400 hover:text-emerald-600">
            📤 Bagikan Campaign
        </button>

        @else
            <div class="rounded-2xl border border-amber-200 bg-amber-50 p-5 text-center">
                <p class="font-semibold text-amber-800">Campaign ini sudah berakhir</p>
                <p class="mt-1 text-sm text-amber-600">Terima kasih atas semua dukungan.</p>
            </div>
        @endif

    </aside>

</div>

{{-- Tab switching JS --}}
<script>
function switchTab(tab) {
    ['deskripsi', 'update', 'laporan', 'donatur'].forEach(function(t) {
        document.getElementById('tab-' + t).classList.toggle('hidden', t !== tab);
        const btn = document.getElementById('tab-btn-' + t);
        if (t === tab) {
            btn.classList.add('bg-emerald-600', 'text-white');
            btn.classList.remove('text-slate-500');
        } else {
            btn.classList.remove('bg-emerald-600', 'text-white');
            btn.classList.add('text-slate-500');
        }
    });
}
</script>

@endsection
