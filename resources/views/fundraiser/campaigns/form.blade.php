@extends('layouts.app')

@section('page-title', ($campaign->exists ? 'Edit' : 'Buat').' Campaign')

@section('content')
@php($isAdmin = $adminMode ?? false)
<form class="card mx-auto max-w-5xl" method="post" enctype="multipart/form-data" action="{{ $campaign->exists ? ($isAdmin ? route('admin.campaigns.update',$campaign) : route('fundraiser.campaigns.update',$campaign)) : ($isAdmin ? route('admin.campaigns.store') : route('fundraiser.campaigns.store')) }}">
    @csrf
    @if($campaign->exists) @method('put') @endif
    <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
        <div><h1 class="text-2xl font-extrabold text-slate-900">{{ $campaign->exists ? 'Edit' : 'Buat' }} Campaign</h1><p class="text-sm text-slate-500">Wizard multi-step untuk memastikan data campaign lengkap sebelum diajukan.</p></div>
        <button class="btn-primary">{{ $isAdmin ? 'Simpan Campaign' : 'Ajukan Campaign' }}</button>
    </div>

    <div class="mb-6 grid gap-2 md:grid-cols-5">
        @foreach([1=>'Kategori',2=>'Cerita',3=>'Upload',4=>'Rekening',5=>'Preview'] as $step => $label)
            <button type="button" onclick="showWizardStep({{ $step }})" id="wizard-tab-{{ $step }}" class="rounded-2xl px-3 py-3 text-sm font-bold {{ $step === 1 ? 'bg-emerald-600 text-white' : 'bg-slate-100 text-slate-600' }}">{{ $step }}. {{ $label }}</button>
        @endforeach
    </div>

    <section data-wizard-step="1" class="wizard-step grid gap-4 md:grid-cols-2">
        <label class="font-semibold text-slate-700">Kategori<select class="input" name="category_id" required>@foreach($categories as $category)<option value="{{ $category->id }}" @selected(old('category_id',$campaign->category_id)==$category->id)>{{ $category->name }}</option>@endforeach</select></label>
        <label class="font-semibold text-slate-700">Target Dana<input class="input" name="target_amount" type="number" value="{{ old('target_amount',$campaign->target_amount) }}" placeholder="Target dana" required></label>
        <label class="font-semibold text-slate-700">Mulai<input class="input" name="starts_at" type="date" value="{{ old('starts_at', optional($campaign->starts_at)->format('Y-m-d')) }}"></label>
        <label class="font-semibold text-slate-700">Deadline<input class="input" name="ends_at" type="date" value="{{ old('ends_at', optional($campaign->ends_at)->format('Y-m-d')) }}"></label>
        <label class="font-semibold text-slate-700 md:col-span-2">Lokasi<input class="input" name="location" value="{{ old('location',$campaign->location ?: 'Sumatera Selatan') }}" placeholder="Lokasi" required></label>
    </section>

    <section data-wizard-step="2" class="wizard-step hidden space-y-4">
        <label class="font-semibold text-slate-700">Judul Campaign<input class="input" name="title" value="{{ old('title',$campaign->title) }}" placeholder="Judul" required></label>
        <label class="font-semibold text-slate-700">Deskripsi Singkat<textarea class="input" name="short_description" maxlength="300" placeholder="Deskripsi singkat" required>{{ old('short_description',$campaign->short_description) }}</textarea></label>
        <label class="font-semibold text-slate-700">Cerita Lengkap / Rich Text<textarea class="input" rows="9" name="story" placeholder="Ceritakan latar belakang, penerima manfaat, dan urgensi bantuan" required>{{ old('story',$campaign->story) }}</textarea></label>
        <label class="font-semibold text-slate-700">Rencana Penggunaan Dana<textarea class="input" rows="5" name="usage_plan" placeholder="Contoh: 60% kebutuhan pokok, 30% operasional lapangan, 10% dokumentasi"></textarea></label>
    </section>

    <section data-wizard-step="3" class="wizard-step hidden grid gap-4 md:grid-cols-2">
        <label class="font-semibold text-slate-700">Thumbnail<input class="input" name="thumbnail" type="file" accept="image/*"></label>
        <label class="font-semibold text-slate-700">Gallery Foto<input class="input" name="gallery[]" type="file" accept="image/*" multiple></label>
        <label class="font-semibold text-slate-700 md:col-span-2">Dokumen Pendukung<input class="input" name="supporting_document" type="file" accept="image/*,application/pdf"></label>
    </section>

    <section data-wizard-step="4" class="wizard-step hidden grid gap-4 md:grid-cols-3">
        <label class="font-semibold text-slate-700">Nama Bank<input class="input" name="bank_name" placeholder="BCA / Mandiri / BRI"></label>
        <label class="font-semibold text-slate-700">Nomor Rekening<input class="input" name="bank_account_number" placeholder="Nomor rekening"></label>
        <label class="font-semibold text-slate-700">Nama Pemilik<input class="input" name="bank_account_name" placeholder="Nama pemilik rekening"></label>
        @if($isAdmin)
            <label class="font-semibold text-slate-700 md:col-span-3">Status<select class="input" name="status"><option value="active" @selected(old('status',$campaign->status)==='active')>Active</option><option value="pending" @selected(old('status',$campaign->status)==='pending')>Pending</option><option value="completed" @selected(old('status',$campaign->status)==='completed')>Completed</option><option value="rejected" @selected(old('status',$campaign->status)==='rejected')>Rejected</option></select></label>
        @endif
    </section>

    <section data-wizard-step="5" class="wizard-step hidden">
        <div class="rounded-3xl border border-emerald-100 bg-emerald-50 p-6">
            <p class="text-sm font-bold uppercase tracking-wide text-emerald-700">Preview Campaign</p>
            <h2 class="mt-2 text-2xl font-extrabold text-slate-900">Cek ulang kategori, target dana, cerita, foto, dokumen, dan rekening pencairan sebelum menekan tombol submit.</h2>
            <p class="mt-3 text-slate-600">Campaign fundraiser akan masuk status <strong>Menunggu Verifikasi Admin</strong>. Admin dapat langsung mengaktifkan campaign dari panel admin.</p>
        </div>
    </section>

    <div class="mt-6 flex justify-between border-t pt-4"><button type="button" onclick="moveWizard(-1)" class="btn-secondary">Sebelumnya</button><button type="button" onclick="moveWizard(1)" class="btn-secondary">Selanjutnya</button><button class="btn-primary">{{ $isAdmin ? 'Simpan Campaign' : 'Ajukan Campaign' }}</button></div>

    @if($errors->any())<ul class="mt-4 rounded-2xl bg-red-50 p-4 text-sm text-red-600">@foreach($errors->all() as $error)<li>• {{ $error }}</li>@endforeach</ul>@endif
</form>

<script>
let wizardStep = 1;
function showWizardStep(step){ wizardStep = Math.max(1, Math.min(5, step)); document.querySelectorAll('.wizard-step').forEach(el => el.classList.toggle('hidden', Number(el.dataset.wizardStep) !== wizardStep)); for(let i=1;i<=5;i++){ const tab=document.getElementById('wizard-tab-'+i); tab.className='rounded-2xl px-3 py-3 text-sm font-bold '+(i===wizardStep?'bg-emerald-600 text-white':'bg-slate-100 text-slate-600'); } }
function moveWizard(delta){ showWizardStep(wizardStep + delta); }
</script>
@endsection
