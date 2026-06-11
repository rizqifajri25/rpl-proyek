{{-- resources/views/components/campaign-card.blade.php --}}
@props(['campaign'])

<div class="group flex h-full flex-col overflow-hidden rounded-2xl border border-slate-200 bg-white transition-all hover:border-emerald-200 hover:shadow-lg">
    {{-- Image Container --}}
    <div class="relative h-48 overflow-hidden">
        <img src="{{ asset('images/' . $campaign->image) }}" 
             alt="{{ $campaign->title }}" 
             class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105">
        <span class="absolute top-3 left-3 rounded-full bg-white/90 px-2 py-1 text-[10px] font-bold uppercase tracking-wide text-emerald-700 shadow-sm">
            ✓ Verified
        </span>
    </div>

    {{-- Content --}}
    <div class="flex flex-1 flex-col p-5">
        <h3 class="line-clamp-2 text-base font-bold text-slate-800">{{ $campaign->title }}</h3>
        <p class="mt-2 line-clamp-2 text-xs text-slate-500">{{ $campaign->description }}</p>

        {{-- Progress Bar --}}
        <div class="mt-4">
            <div class="h-2 w-full overflow-hidden rounded-full bg-slate-100">
                <div class="h-2 rounded-full bg-emerald-600" style="width: {{ $campaign->percentage() }}%"></div>
            </div>
            <div class="mt-2 flex justify-between text-[11px]">
                <span class="font-bold text-slate-900">Rp {{ number_format($campaign->collected_amount, 0, ',', '.') }}</span>
                <span class="text-slate-400">{{ $campaign->percentage() }}%</span>
            </div>
        </div>
    </div>

    {{-- Footer Card --}}
    <div class="border-t border-slate-50 p-4">
        <div class="flex items-center justify-between">
            <span class="text-[10px] text-slate-500">👤 {{ $campaign->donations_count }} donatur</span>
            <a href="{{ route('campaigns.show', $campaign->slug) }}" 
               class="rounded-lg bg-emerald-600 px-3 py-2 text-[11px] font-bold text-white hover:bg-emerald-700">
                Donasi Sekarang
            </a>
        </div>
    </div>
</div>