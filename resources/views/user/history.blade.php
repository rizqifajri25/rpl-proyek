@extends('layouts.user')

@section('content')

<div class="mx-auto max-w-4xl">

    <div class="mb-6 flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Riwayat Donasi</h1>
            <p class="mt-1 text-sm text-slate-500">Semua donasi yang pernah kamu lakukan.</p>
        </div>
        <a href="{{ route('campaigns.index') }}"
           class="rounded-xl bg-emerald-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-emerald-700">
            + Donasi Baru
        </a>
    </div>

    {{-- Filter status --}}
    <div class="mb-4 flex gap-2 overflow-x-auto pb-1">
        @foreach([''=>'Semua', 'waiting'=>'Menunggu', 'verified'=>'Terverifikasi', 'rejected'=>'Ditolak'] as $val => $label)
            <a href="{{ route('donor.history', array_merge(request()->query(), ['status' => $val])) }}"
               class="shrink-0 rounded-xl px-4 py-2 text-sm font-semibold transition
                      {{ request('status', '') === $val
                            ? 'bg-emerald-600 text-white'
                            : 'border border-slate-200 bg-white text-slate-600 hover:border-emerald-400 hover:text-emerald-600' }}">
                {{ $label }}
            </a>
        @endforeach
    </div>

    {{-- Tabel donasi --}}
    <div class="rounded-2xl border border-slate-200 bg-white shadow-sm overflow-hidden">
        @forelse($donations as $donation)
            <div class="flex items-center gap-4 border-b border-slate-100 p-5 last:border-0 hover:bg-slate-50 transition">

                {{-- Thumbnail campaign --}}
                <div class="h-14 w-14 shrink-0 overflow-hidden rounded-xl bg-emerald-100">
                    <img src="{{ asset('images/' . $donation->campaign->image()) }}"
                         alt="{{ $donation->campaign->title }}"
                         class="h-full w-full object-cover">
                </div>

                <div class="flex-1 min-w-0">
                    <p class="truncate font-semibold text-slate-800">{{ $donation->campaign->title }}</p>
                    <p class="text-xs text-slate-400">
                        {{ $donation->created_at->format('d M Y, H:i') }}
                        · via {{ $donation->proof->bank_name ?? '-' }}
                    </p>
                    @if($donation->message)
                        <p class="mt-1 text-xs italic text-slate-500">"{{ trim(preg_replace('/\[Metode:.*?\]|\[HP:.*?\]/', '', $donation->message)) }}"</p>
                    @endif
                </div>

                <div class="shrink-0 text-right">
                    <p class="font-bold text-slate-800">Rp {{ number_format($donation->amount, 0, ',', '.') }}</p>
                    @php
                        $map = [
                            'waiting'  => ['bg-amber-100 text-amber-700',  '🕐 Menunggu Verifikasi'],
                            'verified' => ['bg-emerald-100 text-emerald-700', '✅ Terverifikasi'],
                            'rejected' => ['bg-red-100 text-red-700', '❌ Ditolak'],
                        ];
                        [$cls, $label] = $map[$donation->status] ?? ['bg-slate-100 text-slate-600', $donation->status];
                    @endphp
                    <span class="mt-1 inline-block rounded-full {{ $cls }} px-2.5 py-0.5 text-xs font-semibold">
                        {{ $label }}
                    </span>

                    @if($donation->certificate)
                        <a href="{{ route('certificates.download', $donation->certificate) }}"
                           class="mt-2 block text-xs font-medium text-emerald-600 hover:underline">
                            📥 Unduh Sertifikat
                        </a>
                    @endif
                </div>

            </div>
        @empty
            <div class="py-16 text-center">
                <p class="text-slate-400">Belum ada donasi.</p>
                <a href="{{ route('campaigns.index') }}" class="mt-3 inline-block text-sm font-medium text-emerald-600 hover:underline">
                    Mulai berdonasi sekarang →
                </a>
            </div>
        @endforelse
    </div>

    {{-- Pagination --}}
    <div class="mt-6">
        {{ $donations->links() }}
    </div>

</div>

@endsection
