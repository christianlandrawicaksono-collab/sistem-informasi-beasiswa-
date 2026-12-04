@extends('layouts.app')

@section('title', 'Kartu Pendaftaran & Hasil Seleksi - ' . $pengajuan->nomor_pendaftaran)

@section('content')
<div class="max-w-3xl mx-auto my-4">
    <div class="mb-5 flex flex-wrap items-center justify-between gap-3 print:hidden">
        <a href="{{ route('mahasiswa.dashboard') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#5B6573] hover:text-[#FF7448] transition">
            <svg class="size-3.5" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="m12 19-7-7 7-7"/><path d="M19 12H5"/></svg>
            <span>Kembali ke Portal Mahasiswa</span>
        </a>

        <button type="button" onclick="window.print()" data-motion="pill-press" class="nomu-cta-btn px-5 py-2.5 rounded-full text-xs font-bold inline-flex items-center gap-2 cursor-pointer">
            <svg class="size-3.5" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect width="12" height="8" x="6" y="14"/></svg>
            <span>Cetak / Simpan PDF</span>
        </button>
    </div>

    <div class="nomu-panel p-6 sm:p-8 print:shadow-none print:border-[#0F151D]/20">
        <!-- Header Surat / Kartu Resmi -->
        <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-4 pb-6 mb-6 border-b border-[#0F151D]/12">
            <div>
                <span class="nomu-label text-[#FF7448] block mb-1">Universitas Katolik Soegijapranata</span>
                <h1 class="text-xl sm:text-2xl font-extrabold text-[#0F151D]">Kartu Pendaftaran &amp; Hasil Seleksi SCOLA</h1>
                <p class="text-xs text-[#5B6573] mt-1">Dokumen resmi bukti pengajuan dan evaluasi metode Simple Additive Weighting (SAW).</p>
            </div>
            <div class="sm:text-right shrink-0">
                <span class="nomu-label text-[#5B6573] block">Nomor Pendaftaran</span>
                <p class="font-mono font-extrabold text-base text-[#0F151D]">{{ $pengajuan->nomor_pendaftaran }}</p>
                @php
                    $statusStyles = [
                        'draft' => 'bg-[#F1EBE9] text-[#5B6573]',
                        'submitted' => 'bg-[#E4EDFF] text-[#243C61]',
                        'verifikasi_berkas' => 'bg-[#FFEAE3] text-[#B83209]',
                        'seleksi_saw' => 'bg-[#D3E1FF] text-[#243C61]',
                        'diterima' => 'bg-[#E5F3EE] text-[#237C65]',
                        'ditolak' => 'bg-[#FFEAE3] text-[#B83209]',
                    ];
                    $stBadge = $statusStyles[$pengajuan->status_tahap] ?? 'bg-[#F1EBE9] text-[#5B6573]';
                @endphp
                <span class="inline-block mt-1.5 px-3 py-1 rounded-full text-[11px] font-bold uppercase {{ $stBadge }}">
                    {{ str_replace('_', ' ', $pengajuan->status_tahap) }}
                </span>
            </div>
        </div>

        <!-- Identitas & Detail Program -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 mb-6">
            <div class="p-4 rounded-2xl bg-[#FFF9F6] border border-[#0F151D]/8 space-y-2 text-xs">
                <span class="nomu-label text-[#526991] block mb-2">Identitas Pendaftar</span>
                <div class="flex justify-between gap-2"><span class="text-[#5B6573]">Nama</span><span class="font-bold text-[#0F151D] text-right">{{ $pengajuan->profil->nama_lengkap }}</span></div>
                <div class="flex justify-between gap-2"><span class="text-[#5B6573]">NIM</span><span class="font-mono font-bold text-[#0F151D]">{{ $pengajuan->profil->nim }}</span></div>
                <div class="flex justify-between gap-2"><span class="text-[#5B6573]">Fakultas / Prodi</span><span class="font-semibold text-[#0F151D] text-right">{{ $pengajuan->profil->fakultas }} · {{ $pengajuan->profil->prodi }}</span></div>
                <div class="flex justify-between gap-2"><span class="text-[#5B6573]">Semester / IPK</span><span class="font-mono font-bold text-[#0F151D]">Sem {{ $pengajuan->profil->semester }} · {{ number_format($pengajuan->profil->ipk, 2) }}</span></div>
            </div>

            <div class="p-4 rounded-2xl bg-[#E4EDFF]/45 border border-[#526991]/15 space-y-2 text-xs">
                <span class="nomu-label text-[#243C61] block mb-2">Program Beasiswa</span>
                <div class="flex justify-between gap-2"><span class="text-[#5B6573]">Program</span><span class="font-bold text-[#0F151D] text-right">{{ $pengajuan->beasiswa->nama_program }}</span></div>
                <div class="flex justify-between gap-2"><span class="text-[#5B6573]">Penyelenggara</span><span class="font-semibold text-[#0F151D] text-right">{{ $pengajuan->beasiswa->penyelenggara }}</span></div>
                <div class="flex justify-between gap-2"><span class="text-[#5B6573]">Kuota / Min. IPK</span><span class="font-mono font-bold text-[#0F151D]">{{ $pengajuan->beasiswa->kuota }} org · {{ number_format($pengajuan->beasiswa->ipk_minimal, 2) }}</span></div>
                <div class="flex justify-between gap-2"><span class="text-[#5B6573]">Tanggal Daftar</span><span class="font-mono font-semibold text-[#0F151D]">{{ optional($pengajuan->tgl_pengajuan)->format('d M Y') ?? '-' }}</span></div>
            </div>
        </div>

        @if($pengajuan->catatan_admin)
            <div class="mb-6 p-4 rounded-2xl bg-[#FFF9F6] border border-[#FF7448]/25 text-xs">
                <span class="nomu-label text-[#FF7448] block mb-1">Catatan Keputusan Tim Seleksi</span>
                <p class="text-[#0F151D] font-medium leading-relaxed">{{ $pengajuan->catatan_admin }}</p>
            </div>
        @endif

        <!-- Rincian Evaluasi SAW -->
        @if($pengajuan->total_skor_saw !== null)
            <div class="mb-6">
                <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
                    <div>
                        <span class="nomu-label text-[#526991] block">Transparansi Penilaian SPK</span>
                        <h2 class="text-sm font-extrabold text-[#0F151D]">Rincian Skor Simple Additive Weighting (SAW)</h2>
                    </div>
                    <div class="flex items-center gap-2">
                        @if($pengajuan->peringkat)
                            <span class="px-3 py-1 rounded-full bg-[#0F151D] text-white text-xs font-mono font-bold">
                                Peringkat #{{ str_pad((string) $pengajuan->peringkat, 2, '0', STR_PAD_LEFT) }}
                            </span>
                        @endif
                        <span class="px-3.5 py-1 rounded-full bg-[#D3E1FF] text-[#243C61] text-xs font-mono font-extrabold tabular-nums">
                            Total Vi: {{ number_format($pengajuan->total_skor_saw, 4) }}
                        </span>
                    </div>
                </div>

                <div class="overflow-x-auto rounded-2xl border border-[#0F151D]/10">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-[#FFF9F6] font-mono uppercase text-[10px] text-[#5B6573] border-b border-[#0F151D]/8">
                            <tr>
                                <th class="px-4 py-2.5">Kriteria</th>
                                <th class="px-4 py-2.5 text-center">Sifat &amp; Bobot</th>
                                <th class="px-4 py-2.5 text-right">Nilai Asli</th>
                                <th class="px-4 py-2.5 text-right">Normalisasi (r)</th>
                                <th class="px-4 py-2.5 text-right">Terbobot</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#0F151D]/6">
                            @foreach($pengajuan->penilaianSaw as $nilai)
                                <tr>
                                    <td class="px-4 py-2.5 font-bold text-[#0F151D]">
                                        {{ $nilai->kriteria->kode_kriteria ?? '-' }} · {{ $nilai->kriteria->nama_kriteria ?? '-' }}
                                    </td>
                                    <td class="px-4 py-2.5 text-center font-mono">
                                        {{ strtoupper($nilai->kriteria->sifat ?? '-') }} · {{ (float) ($nilai->kriteria->bobot ?? 0) }}%
                                    </td>
                                    <td class="px-4 py-2.5 text-right font-mono tabular-nums">
                                        {{ rtrim(rtrim(number_format((float) $nilai->nilai_asli, 2), '0'), '.') }}
                                    </td>
                                    <td class="px-4 py-2.5 text-right font-mono tabular-nums">
                                        {{ number_format((float) $nilai->nilai_normalisasi, 4) }}
                                    </td>
                                    <td class="px-4 py-2.5 text-right font-mono font-bold text-[#243C61] tabular-nums">
                                        {{ number_format((float) $nilai->nilai_terbobot, 4) }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif

        <div class="pt-4 border-t border-[#0F151D]/10 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-2 text-[11px] text-[#5B6573]">
            <span>Dicetak melalui Sistem Informasi Beasiswa SCOLA UNIKA</span>
            <span class="font-mono">Tanggal cetak: {{ now()->format('d M Y, H:i') }} WIB</span>
        </div>
    </div>
</div>
@endsection
