@extends('layouts.app')

@section('page-title', 'Sertifikat Donasi')

@section('content')
<section class="card">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-900">Sertifikat Donasi</h1>
            <p class="text-sm text-slate-500">Generate otomatis setelah donasi berhasil, download ulang, dan kirim email sertifikat.</p>
        </div>
    </div>

    <div class="mt-6 overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                <tr><th class="px-4 py-3">Nomor</th><th>Donatur</th><th>Campaign</th><th>Nominal</th><th>Tanggal</th><th>Aksi</th></tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($certificates as $certificate)
                    <tr>
                        <td class="px-4 py-3 font-bold text-slate-800">{{ $certificate->certificate_number }}</td>
                        <td>{{ $certificate->donation->donor_name }}</td>
                        <td>{{ $certificate->donation->campaign->title }}</td>
                        <td>Rp {{ number_format($certificate->donation->amount, 0, ',', '.') }}</td>
                        <td>{{ $certificate->issued_at->format('d M Y') }}</td>
                        <td class="flex flex-wrap gap-2 py-3">
                            <a class="btn-secondary text-xs" href="{{ route('certificates.download', $certificate) }}">Download PDF</a>
                            <form method="post" action="{{ route('admin.certificates.regenerate', $certificate) }}">@csrf<button class="btn-secondary text-xs">Generate Ulang</button></form>
                            <form method="post" action="{{ route('admin.certificates.email', $certificate) }}">@csrf<button class="btn-primary text-xs">Email</button></form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-4 py-6 text-center text-slate-500">Belum ada sertifikat.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $certificates->links() }}</div>
</section>

<section class="card mt-6">
    <h2 class="text-xl font-extrabold text-slate-900">Donasi Terverifikasi Tanpa Sertifikat</h2>
    <div class="mt-4 space-y-3">
        @forelse($verifiedWithoutCertificate as $donation)
            <div class="flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-slate-200 p-4">
                <div><p class="font-bold">{{ $donation->donor_name }} · Rp {{ number_format($donation->amount, 0, ',', '.') }}</p><p class="text-sm text-slate-500">{{ $donation->campaign->title }}</p></div>
                <form method="post" action="{{ route('admin.certificates.generate', $donation) }}">@csrf<button class="btn-primary">Generate Sertifikat</button></form>
            </div>
        @empty
            <p class="rounded-2xl bg-slate-50 p-4 text-slate-500">Semua donasi terverifikasi sudah memiliki sertifikat.</p>
        @endforelse
    </div>
</section>
@endsection
