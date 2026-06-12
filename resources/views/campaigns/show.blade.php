@extends('layouts.user')

@section('content')
@php
    $verifiedDonations = $campaign->donations->where('status', 'verified');
    $donorCount = $verifiedDonations->count();
    $progress = min(100, $campaign->progressPercentage());
    $mainImage = $campaign->thumbnail_path ? Storage::url($campaign->thumbnail_path) : asset('images/'.$campaign->image());
    $gallery = collect([$mainImage, asset('images/banjir.jpg'), asset('images/beasiswa.jpg'), asset('images/dapur_umum.jpg')])->unique()->take(4);
    $paymentMethods = [
        'qris' => 'QRIS', 'gopay' => 'GoPay', 'ovo' => 'OVO', 'dana' => 'DANA', 'linkaja' => 'LinkAja',
        'bca' => 'BCA Virtual Account', 'mandiri' => 'Mandiri Virtual Account', 'bri' => 'BRI Virtual Account',
        'bni' => 'BNI Virtual Account', 'sumselbabel' => 'Bank Sumsel Babel Virtual Account',
    ];
@endphp

<nav class="mb-6 flex flex-wrap items-center gap-2 text-sm text-slate-500">
    <a href="{{ route('home') }}" class="hover:text-emerald-600">Beranda</a><span>/</span>
    <a href="{{ route('campaigns.index') }}" class="hover:text-emerald-600">Campaign</a><span>/</span>
    <span class="font-semibold text-slate-700">{{ $campaign->title }}</span>
</nav>

@if(session('success'))
    <div class="mb-6 rounded-2xl border border-emerald-200 bg-emerald-50 p-4 font-semibold text-emerald-800">
        {{ session('success') }}
    </div>
@endif

@if($errors->any())
    <div class="mb-6 rounded-2xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
        <p class="font-bold">Mohon periksa kembali data donasi:</p>
        <ul class="mt-2 list-disc pl-5">
            @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
        </ul>
    </div>
@endif

<div class="grid gap-8 lg:grid-cols-3">
    <article class="space-y-6 lg:col-span-2">
        <section class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
            <img src="{{ $mainImage }}" alt="{{ $campaign->title }}" class="aspect-video w-full object-cover" onerror="this.src='{{ asset('images/seragam.jpg') }}'">
            <div class="grid grid-cols-4 gap-2 p-3">
                @foreach($gallery as $image)
                    <img src="{{ $image }}" alt="Gallery {{ $campaign->title }}" class="h-20 w-full rounded-2xl object-cover" onerror="this.src='{{ asset('images/seragam.jpg') }}'">
                @endforeach
            </div>
        </section>

        <section class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
            <div class="flex flex-wrap items-start justify-between gap-4">
                <div>
                    <span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-bold text-emerald-700">{{ $campaign->category->name }}</span>
                    <h1 class="mt-3 text-3xl font-extrabold text-slate-900">{{ $campaign->title }}</h1>
                    <p class="mt-2 text-sm text-slate-500">Oleh <strong>{{ $campaign->fundraiser->name }}</strong> · {{ $campaign->location }}</p>
                </div>
                <button type="button" onclick="openDonationModal()" class="rounded-2xl bg-emerald-600 px-5 py-3 font-extrabold text-white shadow-lg hover:bg-emerald-700">
                    Donasi Sekarang
                </button>
            </div>

            <div class="mt-6">
                <div class="mb-2 flex justify-between text-sm">
                    <span class="font-bold text-emerald-700">{{ number_format($progress, 0) }}% terkumpul</span>
                    <span class="text-slate-500">Target Rp {{ number_format($campaign->target_amount, 0, ',', '.') }}</span>
                </div>
                <div class="h-4 overflow-hidden rounded-full bg-slate-100">
                    <div class="h-full rounded-full bg-gradient-to-r from-emerald-600 to-emerald-400" style="width: {{ $progress }}%"></div>
                </div>
            </div>

            <div class="mt-6 grid gap-3 sm:grid-cols-3">
                <div class="rounded-2xl bg-emerald-50 p-4"><p class="text-xs text-slate-500">Dana terkumpul</p><p class="text-xl font-extrabold text-slate-900">Rp {{ number_format($campaign->collected_amount, 0, ',', '.') }}</p></div>
                <div class="rounded-2xl bg-slate-50 p-4"><p class="text-xs text-slate-500">Target dana</p><p class="text-xl font-extrabold text-slate-900">Rp {{ number_format($campaign->target_amount, 0, ',', '.') }}</p></div>
                <div class="rounded-2xl bg-amber-50 p-4"><p class="text-xs text-slate-500">Jumlah donatur</p><p class="text-xl font-extrabold text-slate-900">{{ $donorCount }}</p></div>
            </div>
        </section>

        <section class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="text-xl font-extrabold text-slate-900">Cerita Lengkap Campaign</h2>
            <p class="mt-4 whitespace-pre-line leading-8 text-slate-600">{{ $campaign->story }}</p>
        </section>

        <section class="grid gap-6 lg:grid-cols-2">
            <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                <h2 class="text-xl font-extrabold text-slate-900">Update / Kabar Terbaru</h2>
                <div class="mt-4 space-y-4">
                    @forelse($campaign->updates as $update)
                        <div class="rounded-2xl bg-slate-50 p-4">
                            <p class="font-bold text-slate-800">{{ $update->title }}</p>
                            <p class="mt-1 text-xs text-slate-400">{{ optional($update->published_at)->format('d M Y') }}</p>
                            <p class="mt-2 text-sm text-slate-600">{{ $update->content }}</p>
                        </div>
                    @empty
                        <p class="rounded-2xl bg-slate-50 p-4 text-sm text-slate-500">Belum ada kabar terbaru.</p>
                    @endforelse
                </div>
            </div>

            <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                <h2 class="text-xl font-extrabold text-slate-900">Riwayat Penyaluran Dana</h2>
                <div class="mt-4 space-y-4">
                    @forelse($campaign->transparencyReports as $report)
                        <div class="rounded-2xl border border-emerald-100 bg-emerald-50 p-4">
                            <div class="flex items-start justify-between gap-3"><p class="font-bold text-slate-800">{{ $report->title }}</p><span class="text-sm font-extrabold text-emerald-700">Rp {{ number_format($report->amount_used, 0, ',', '.') }}</span></div>
                            <p class="mt-2 text-sm text-slate-600">{{ $report->description }}</p>
                        </div>
                    @empty
                        <p class="rounded-2xl bg-slate-50 p-4 text-sm text-slate-500">Belum ada laporan penyaluran dana.</p>
                    @endforelse
                </div>
            </div>
        </section>

        <section class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="text-xl font-extrabold text-slate-900">Daftar Donatur & Pesan/Doa</h2>
            <div class="mt-4 space-y-3">
                @forelse($verifiedDonations as $donation)
                    <div class="rounded-2xl border border-slate-100 p-4">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <p class="font-bold text-slate-800">{{ $donation->donor_name }}</p>
                            <p class="font-extrabold text-emerald-700">Rp {{ number_format($donation->amount, 0, ',', '.') }}</p>
                        </div>
                        @if($donation->message)<p class="mt-2 text-sm italic text-slate-600">“{{ trim(preg_replace('/\[Metode:.*?\]|\[HP:.*?\]/', '', $donation->message)) }}”</p>@endif
                    </div>
                @empty
                    <p class="rounded-2xl bg-slate-50 p-4 text-sm text-slate-500">Jadilah donatur pertama untuk campaign ini.</p>
                @endforelse
            </div>
        </section>
    </article>

    <aside class="space-y-4 lg:sticky lg:top-24 lg:self-start">
        <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
            <h3 class="text-lg font-extrabold text-slate-900">Informasi Campaign</h3>
            <dl class="mt-4 space-y-3 text-sm">
                <div class="flex justify-between gap-4"><dt class="text-slate-500">Status</dt><dd class="font-bold text-emerald-700">{{ ucfirst($campaign->status) }}</dd></div>
                <div class="flex justify-between gap-4"><dt class="text-slate-500">Deadline</dt><dd class="font-bold">{{ optional($campaign->ends_at)->format('d M Y') ?? '-' }}</dd></div>
                <div class="flex justify-between gap-4"><dt class="text-slate-500">Net-worth</dt><dd class="font-bold">Rp {{ number_format(max(0, $campaign->collected_amount - $campaign->used_amount), 0, ',', '.') }}</dd></div>
            </dl>
        </div>
        <button type="button" onclick="openDonationModal()" class="w-full rounded-2xl bg-emerald-600 py-4 text-center font-extrabold text-white shadow-lg hover:bg-emerald-700">
            Donasi Sekarang
        </button>
        <a href="https://wa.me/?text={{ urlencode('Saya mendukung campaign '.$campaign->title.' '.url()->current()) }}" target="_blank" class="block w-full rounded-2xl border border-emerald-200 py-3 text-center font-bold text-emerald-700 hover:bg-emerald-50">Bagikan ke WhatsApp</a>
    </aside>
</div>

<div id="donationModal" class="fixed inset-0 z-[80] hidden items-center justify-center bg-slate-950/60 p-4">
    <div class="max-h-[92vh] w-full max-w-2xl overflow-y-auto rounded-3xl bg-white shadow-2xl">
        <div class="sticky top-0 z-10 flex items-center justify-between border-b bg-white p-5">
            <div><p class="text-xs font-bold uppercase tracking-wide text-emerald-600">Form Donasi Aman</p><h2 class="text-xl font-extrabold text-slate-900">{{ $campaign->title }}</h2></div>
            <button type="button" onclick="closeDonationModal()" class="rounded-full bg-slate-100 px-3 py-1 text-xl">×</button>
        </div>

        <form method="post" action="{{ route('campaigns.donate', $campaign) }}" class="p-5" enctype="multipart/form-data">
            @csrf
            <div class="mb-5 grid grid-cols-4 gap-2 text-center text-xs font-bold">
                @foreach([1=>'Data',2=>'Metode',3=>'Instruksi',4=>'Sukses'] as $step => $label)
                    <div id="step-indicator-{{ $step }}" class="rounded-full px-3 py-2 {{ $step === 1 ? 'bg-emerald-600 text-white' : 'bg-slate-100 text-slate-500' }}">{{ $step }}. {{ $label }}</div>
                @endforeach
            </div>

            <div data-step="1" class="donation-step space-y-4">
                <div><p class="mb-2 font-bold text-slate-700">Nominal cepat</p><div class="grid grid-cols-2 gap-2 sm:grid-cols-4">@foreach([20000,50000,100000,250000] as $nominal)<button type="button" onclick="setDonationAmount({{ $nominal }}, this)" class="rounded-2xl border border-slate-200 px-3 py-3 font-bold hover:border-emerald-400 hover:bg-emerald-50">Rp{{ number_format($nominal, 0, ',', '.') }}</button>@endforeach</div></div>
                <input id="donationAmount" name="amount" type="number" min="10000" value="{{ old('amount') }}" placeholder="Custom Nominal" class="input" required>
                <div class="grid gap-3 sm:grid-cols-2"><input name="donor_name" value="{{ old('donor_name', auth()->user()->name ?? '') }}" placeholder="Nama" class="input"><input name="donor_email" type="email" value="{{ old('donor_email', auth()->user()->email ?? '') }}" placeholder="Email" class="input" required></div>
                <input name="donor_phone" value="{{ old('donor_phone') }}" placeholder="Nomor HP" class="input">
                <label class="flex items-center gap-2 text-sm font-semibold"><input name="is_anonymous" value="1" type="checkbox" class="rounded border-slate-300 text-emerald-600"> Donatur Anonim</label>
                <textarea name="message" rows="3" class="input" placeholder="Pesan/doa donatur">{{ old('message') }}</textarea>
            </div>

            <div data-step="2" class="donation-step hidden space-y-4">
                <p class="font-bold text-slate-700">Metode Pembayaran</p>
                <div class="grid gap-2 sm:grid-cols-2">
                    @foreach($paymentMethods as $value => $label)
                        <label class="flex cursor-pointer items-center gap-3 rounded-2xl border border-slate-200 p-3 hover:border-emerald-300"><input type="radio" name="payment_method" value="{{ $value }}" @checked(old('payment_method', 'qris') === $value) class="text-emerald-600"><span class="font-semibold">{{ $label }}</span></label>
                    @endforeach
                </div>
            </div>

            <div data-step="3" class="donation-step hidden space-y-4">
                <div id="qrisBox" class="rounded-3xl border border-emerald-100 bg-emerald-50 p-5 text-center">
                    <div class="mx-auto grid h-56 w-56 place-items-center rounded-3xl bg-white text-6xl shadow-inner">▦</div>
                    <p class="mt-3 font-bold text-emerald-800">Scan QRIS Sumsel Peduli</p>
                    <button type="button" class="mt-3 rounded-xl bg-white px-4 py-2 font-bold text-emerald-700 shadow">Download QR</button>
                </div>
                <div id="vaBox" class="hidden rounded-3xl border border-slate-200 bg-slate-50 p-5">
                    <p class="text-sm text-slate-500">Nomor Virtual Account</p>
                    <div class="mt-2 flex items-center justify-between gap-3 rounded-2xl bg-white p-4"><strong id="vaNumber" class="text-xl">8808 1234 5678 9000</strong><button type="button" onclick="copyVa()" class="rounded-xl bg-emerald-600 px-4 py-2 font-bold text-white">Copy</button></div>
                    <ol class="mt-4 list-decimal space-y-1 pl-5 text-sm text-slate-600"><li>Buka mobile banking/e-wallet.</li><li>Pilih transfer ke Virtual Account sesuai metode.</li><li>Masukkan nominal yang sama.</li><li>Selesaikan pembayaran dan tunggu verifikasi admin.</li></ol>
                </div>
            </div>

            <div data-step="4" class="donation-step hidden space-y-4 text-center">
                <div class="mx-auto grid h-20 w-20 place-items-center rounded-full bg-emerald-100 text-4xl">✓</div>
                <h3 class="text-2xl font-extrabold text-slate-900">Terima kasih atas donasi Anda</h3>
                <p class="font-bold text-emerald-700">Status: Pembayaran Berhasil</p>
                <p class="text-sm text-slate-500">Klik submit agar donasi tersimpan dan bisa diverifikasi admin.</p>
                <a href="https://wa.me/?text={{ urlencode('Saya baru berdonasi untuk '.$campaign->title.' '.url()->current()) }}" target="_blank" class="inline-flex rounded-2xl bg-emerald-600 px-5 py-3 font-extrabold text-white">Bagikan ke WhatsApp</a>
            </div>

            <div class="mt-6 flex justify-between gap-3 border-t pt-4">
                <button type="button" id="prevBtn" onclick="prevDonationStep()" class="rounded-xl border border-slate-200 px-4 py-2 font-bold text-slate-600" disabled>Kembali</button>
                <button type="button" id="nextBtn" onclick="nextDonationStep()" class="rounded-xl bg-emerald-600 px-5 py-2 font-extrabold text-white">Lanjut</button>
                <button type="submit" id="submitBtn" class="hidden rounded-xl bg-emerald-600 px-5 py-2 font-extrabold text-white">Simpan Donasi</button>
            </div>
        </form>
    </div>
</div>

<script>
let donationStep = 1;
function openDonationModal(){ document.getElementById('donationModal').classList.remove('hidden'); document.getElementById('donationModal').classList.add('flex'); }
function closeDonationModal(){ document.getElementById('donationModal').classList.add('hidden'); document.getElementById('donationModal').classList.remove('flex'); }
function setDonationAmount(amount, btn){ document.getElementById('donationAmount').value = amount; btn.parentElement.querySelectorAll('button').forEach(b => b.classList.remove('border-emerald-500','bg-emerald-50')); btn.classList.add('border-emerald-500','bg-emerald-50'); }
function selectedPayment(){ return document.querySelector('input[name="payment_method"]:checked')?.value || 'qris'; }
function refreshDonationStep(){
    document.querySelectorAll('.donation-step').forEach(el => el.classList.toggle('hidden', Number(el.dataset.step) !== donationStep));
    for(let i=1;i<=4;i++){ const el=document.getElementById('step-indicator-'+i); el.className='rounded-full px-3 py-2 '+(i===donationStep?'bg-emerald-600 text-white':'bg-slate-100 text-slate-500'); }
    document.getElementById('prevBtn').disabled = donationStep === 1;
    document.getElementById('nextBtn').classList.toggle('hidden', donationStep === 4);
    document.getElementById('submitBtn').classList.toggle('hidden', donationStep !== 4);
    const isQris = selectedPayment() === 'qris';
    document.getElementById('qrisBox')?.classList.toggle('hidden', !isQris);
    document.getElementById('vaBox')?.classList.toggle('hidden', isQris);
}
function nextDonationStep(){ if(donationStep < 4){ donationStep++; refreshDonationStep(); } }
function prevDonationStep(){ if(donationStep > 1){ donationStep--; refreshDonationStep(); } }
function copyVa(){ navigator.clipboard?.writeText(document.getElementById('vaNumber').innerText); }
document.querySelectorAll('input[name="payment_method"]').forEach(el => el.addEventListener('change', refreshDonationStep));
@if($errors->any()) openDonationModal(); @endif
</script>
@endsection
