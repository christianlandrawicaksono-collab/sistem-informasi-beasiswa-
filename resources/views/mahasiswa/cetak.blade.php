@extends('layouts.app')

@section('title', 'Kartu Pendaftaran & Hasil Seleksi - ' . $pengajuan->nomor_pendaftaran)

@section('content')
<div class="max-w-3xl mx-auto my-4 print:max-w-none print:my-0">
    <div class="mb-5 flex flex-wrap items-center justify-between gap-3 print:hidden">
        <a href="{{ route('mahasiswa.dashboard') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-[#3C1950] hover:underline">
            <svg class="size-3.5 shrink-0" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path d="m12 19-7-7 7-7"/><path d="M19 12H5"/></svg>
            <span>Balik ke <em>Dashboard</em></span>
        </a>

        <button type="button" onclick="window.print()" class="ws-btn-primary px-5 py-2 text-xs font-extrabold inline-flex items-center gap-2 cursor-pointer whitespace-nowrap">
            <svg class="size-3.5 shrink-0" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect width="12" height="8" x="6" y="14"/></svg>
            <span><em>Print</em> / Simpan PDF</span>
        </button>
    </div>

    <div class="ws-panel overflow-hidden print:shadow-none print:border-[#3C1950]/25">
        <div class="h-2 w-full kinetic-strip"></div>
        <div class="p-5 sm:p-8 print:p-6">
            <!-- Header Surat / Kartu Resmi -->
            <div class="flex flex-col sm:flex-row print:flex-row sm:items-start print:items-start justify-between gap-4 pb-6 mb-6 border-b border-[#3C1950]/15">
                <div class="min-w-0">
                    <p class="text-xs font-extrabold text-[#3C1950] mb-1">Universitas Katolik Soegijapranata</p>
                    <h1 class="font-display text-xl sm:text-2xl font-bold text-[#16121C]">Kartu Pendaftaran &amp; Hasil Seleksi SCOLA</h1>
                    <p class="text-xs text-[#5B5366] mt-1">Bukti pengajuan dan rincian nilai seleksi metode <em>Simple Additive Weighting</em> (SAW).</p>
                </div>
                <div class="sm:text-right print:text-right shrink-0">
                    <span class="text-[11px] font-semibold text-[#5B5366] block">Nomor Pendaftaran</span>
                    <p class="font-mono font-extrabold text-base text-[#3C1950] whitespace-nowrap">{{ $pengajuan->nomor_pendaftaran }}</p>
                    @php
                        $statusStyles = [
                            'draft' => 'bg-[#F5F1EB] text-[#5B5366]',
                            'submitted' => 'bg-[#F2EBF7] text-[#3C1950]',
                            'verifikasi_berkas' => 'bg-[#FFEB55] text-[#3C1950]',
                            'seleksi_saw' => 'bg-[#3C1950] text-[#FFEB55]',
                            'diterima' => 'bg-[#E5F3EE] text-[#1B7A5E]',
                            'ditolak' => 'bg-[#FDECE9] text-[#D9381E]',
                        ];
                        $stBadge = $statusStyles[$pengajuan->status_tahap] ?? 'bg-[#F5F1EB] text-[#5B5366]';
                    @endphp
                    <span class="inline-block mt-1.5 px-2.5 py-0.5 rounded-md text-[11px] font-bold uppercase whitespace-nowrap {{ $stBadge }}">
                        {{ str_replace('_', ' ', $pengajuan->status_tahap) }}
                    </span>
                </div>
            </div>

            <!-- Identitas & Detail Program -->
            <div class="grid grid-cols-1 sm:grid-cols-2 print:grid-cols-2 gap-4 sm:gap-5 mb-6">
                <div class="p-4 rounded-xl bg-[#FCFBF7] border border-[#3C1950]/12 space-y-2 text-xs">
                    <span class="text-xs font-extrabold text-[#3C1950] block mb-2">Identitas Mahasiswa</span>
                    <div class="flex justify-between gap-2"><span class="text-[#5B5366] shrink-0">Nama</span><span class="font-bold text-[#16121C] text-right min-w-0 break-words">{{ $pengajuan->profil->nama_lengkap }}</span></div>
                    <div class="flex justify-between gap-2"><span class="text-[#5B5366] shrink-0">NIM</span><span class="font-mono font-bold text-[#16121C] whitespace-nowrap">{{ $pengajuan->profil->nim }}</span></div>
                    <div class="flex justify-between gap-2"><span class="text-[#5B5366] shrink-0">Fakultas / Prodi</span><span class="font-semibold text-[#16121C] text-right min-w-0 break-words">{{ $pengajuan->profil->fakultas }} · {{ $pengajuan->profil->prodi }}</span></div>
                    <div class="flex justify-between gap-2"><span class="text-[#5B5366] shrink-0">Semester / IPK</span><span class="font-mono font-bold text-[#16121C] whitespace-nowrap">Sem {{ $pengajuan->profil->semester }} · {{ number_format($pengajuan->profil->ipk, 2) }}</span></div>
                </div>

                <div class="p-4 rounded-xl bg-[#F2EBF7]/75 border border-[#3C1950]/16 space-y-2 text-xs">
                    <span class="text-xs font-extrabold text-[#3C1950] block mb-2">Program Beasiswa</span>
                    <div class="flex justify-between gap-2"><span class="text-[#5B5366] shrink-0">Program</span><span class="font-bold text-[#16121C] text-right min-w-0 break-words">{{ $pengajuan->beasiswa->nama_program }}</span></div>
                    <div class="flex justify-between gap-2"><span class="text-[#5B5366] shrink-0">Penyelenggara</span><span class="font-semibold text-[#16121C] text-right min-w-0 break-words">{{ $pengajuan->beasiswa->penyelenggara }}</span></div>
                    <div class="flex justify-between gap-2"><span class="text-[#5B5366] shrink-0">Kuota / Min. IPK</span><span class="font-mono font-bold text-[#16121C] whitespace-nowrap">{{ $pengajuan->beasiswa->kuota }} org · {{ number_format($pengajuan->beasiswa->ipk_minimal, 2) }}</span></div>
                    <div class="flex justify-between gap-2"><span class="text-[#5B5366] shrink-0">Tanggal Daftar</span><span class="font-mono font-semibold text-[#16121C] whitespace-nowrap">{{ optional($pengajuan->tgl_pengajuan)->format('d M Y') ?? '-' }}</span></div>
                </div>
            </div>

            @if($pengajuan->catatan_admin)
                <div class="mb-6 p-4 rounded-xl bg-[#FFFBE0] border border-[#3C1950]/20 text-xs">
                    <span class="font-extrabold text-[#3C1950] block mb-1">Catatan Tim Seleksi</span>
                    <p class="text-[#16121C] font-medium leading-relaxed">{{ $pengajuan->catatan_admin }}</p>
                </div>
            @endif

            <!-- Rincian Evaluasi SAW -->
            @if($pengajuan->total_skor_saw !== null)
                <div class="mb-6">
                    <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
                        <div>
                            <h2 class="font-display text-sm font-bold text-[#3C1950]">Rincian Skor Simple Additive Weighting (SAW)</h2>
                        </div>
                        <div class="flex flex-wrap items-center gap-2">
                            @if($pengajuan->peringkat)
                                <span class="px-2.5 py-1 rounded-md bg-[#3C1950] text-[#FFEB55] text-xs font-mono font-extrabold whitespace-nowrap">
                                    <em>Rank</em> #{{ str_pad((string) $pengajuan->peringkat, 2, '0', STR_PAD_LEFT) }}
                                </span>
                            @endif
                            <span class="px-3 py-1 rounded-md bg-[#FFEB55] text-[#3C1950] border border-[#3C1950]/30 text-xs font-mono font-extrabold tabular-nums whitespace-nowrap">
                                Total Vi: {{ number_format($pengajuan->total_skor_saw, 4) }}
                            </span>
                        </div>
                    </div>

                    <div class="overflow-x-auto print:overflow-visible rounded-xl border border-[#3C1950]/14">
                        <table class="w-full text-left text-xs min-w-[520px] print:min-w-0">
                            <thead class="bg-[#F2EBF7] font-mono uppercase text-[10px] text-[#3C1950] border-b border-[#3C1950]/12">
                                <tr>
                                    <th class="px-3.5 py-2.5 whitespace-nowrap print:px-2.5">Kriteria</th>
                                    <th class="px-3.5 py-2.5 text-center whitespace-nowrap print:px-2.5">Sifat &amp; Bobot</th>
                                    <th class="px-3.5 py-2.5 text-right whitespace-nowrap print:px-2.5">Nilai Asli</th>
                                    <th class="px-3.5 py-2.5 text-right whitespace-nowrap print:px-2.5">Normalisasi (r)</th>
                                    <th class="px-3.5 py-2.5 text-right whitespace-nowrap print:px-2.5">Terbobot</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#3C1950]/8">
                                @foreach($pengajuan->penilaianSaw as $nilai)
                                    <tr>
                                        <td class="px-3.5 py-2.5 font-bold text-[#16121C] print:px-2.5">
                                            {{ $nilai->kriteria->kode_kriteria ?? '-' }} · {{ $nilai->kriteria->nama_kriteria ?? '-' }}
                                        </td>
                                        <td class="px-3.5 py-2.5 text-center font-mono whitespace-nowrap print:px-2.5">
                                            <em>{{ strtoupper($nilai->kriteria->sifat ?? '-') }}</em> · {{ (float) ($nilai->kriteria->bobot ?? 0) }}%
                                        </td>
                                        <td class="px-3.5 py-2.5 text-right font-mono tabular-nums whitespace-nowrap print:px-2.5">
                                            {{ rtrim(rtrim(number_format((float) $nilai->nilai_asli, 2), '0'), '.') }}
                                        </td>
                                        <td class="px-3.5 py-2.5 text-right font-mono tabular-nums whitespace-nowrap print:px-2.5">
                                            {{ number_format((float) $nilai->nilai_normalisasi, 4) }}
                                        </td>
                                        <td class="px-3.5 py-2.5 text-right font-mono font-extrabold text-[#3C1950] tabular-nums whitespace-nowrap print:px-2.5">
                                            {{ number_format((float) $nilai->nilai_terbobot, 4) }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif

            <div class="pt-4 border-t border-[#3C1950]/12 flex flex-col sm:flex-row print:flex-row justify-between items-start sm:items-center print:items-center gap-2 text-[11px] text-[#5B5366]">
                <span>Dicetak melalui Sistem Informasi Beasiswa SCOLA UNIKA</span>
                <span class="font-mono">Tanggal cetak: {{ now()->format('d M Y, H:i') }} WIB</span>
            </div>
        </div>
    </div>
</div>
@endsection
