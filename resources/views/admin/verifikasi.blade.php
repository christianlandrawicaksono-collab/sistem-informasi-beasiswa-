@extends('layouts.app')

@section('title', 'Verifikasi Berkas Pelamar')

@section('content')
<div class="max-w-4xl mx-auto my-4">
    <div data-motion="hero-item" class="mb-6 flex flex-col sm:flex-row sm:items-end justify-between gap-4">
        <div>
            <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#5B6573] hover:text-[#FF7448] transition mb-3">
                <svg class="size-3.5" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m12 19-7-7 7-7"/><path d="M19 12H5"/></svg>
                <span>Kembali ke Dashboard Admin</span>
            </a>
            <span class="nomu-label text-[#FF7448] block">Desk Screening</span>
            <h1 class="text-2xl font-extrabold text-[#0F151D]">Verifikasi Berkas Mahasiswa</h1>
        </div>
        <div class="px-4 py-2 rounded-2xl bg-white border border-[#0F151D]/8">
            <span class="nomu-label text-[#5B6573] block">No. Pendaftaran</span>
            <span class="font-mono font-bold text-sm text-[#0F151D]">{{ $pengajuan->nomor_pendaftaran }}</span>
        </div>
    </div>

    <!-- Info Mahasiswa -->
    @php
        $isEligibleIpk = (float) $pengajuan->profil->ipk >= (float) $pengajuan->beasiswa->ipk_minimal;
        $c4Crit = $pengajuan->beasiswa->kriteria->firstWhere('kode_kriteria', 'C4');
        $c4Weight = $c4Crit ? (int) $c4Crit->bobot : 10;
    @endphp
    @if(!$isEligibleIpk)
        <div data-motion="hero-item" class="mb-5 p-4 rounded-[20px] bg-[#FFEAE3] border border-[#FF7448]/35 text-xs text-[#B83209] flex items-start gap-3">
            <span class="font-extrabold uppercase tracking-wider px-2.5 py-0.5 rounded-full bg-white text-[#B83209] shrink-0">Tidak Eligible IPK</span>
            <p class="leading-relaxed">
                IPK mahasiswa (<strong>{{ number_format($pengajuan->profil->ipk, 2) }}</strong>) berada di bawah syarat minimal <strong>{{ $pengajuan->beasiswa->nama_program }}</strong> (<strong>{{ number_format($pengajuan->beasiswa->ipk_minimal, 2) }}</strong>). Sistem melarang penetapan status <strong>Diterima</strong> untuk kandidat ini.
            </p>
        </div>
    @endif
    <div data-motion="hero-item" class="nomu-card p-6 mb-6 grid grid-cols-2 sm:grid-cols-4 gap-4 text-xs">
        <div>
            <span class="nomu-label text-[#5B6573] block mb-1">Mahasiswa</span>
            <span class="font-bold text-[#0F151D] text-sm">{{ $pengajuan->profil->nama_lengkap }}</span>
        </div>
        <div>
            <span class="nomu-label text-[#5B6573] block mb-1">NIM</span>
            <span class="font-bold text-[#0F151D] font-mono text-sm">{{ $pengajuan->profil->nim }}</span>
        </div>
        <div>
            <span class="nomu-label text-[#5B6573] block mb-1">Program Studi</span>
            <span class="font-bold text-[#0F151D]">{{ $pengajuan->profil->prodi }}</span>
        </div>
        <div>
            <span class="nomu-label text-[#5B6573] block mb-1">IPK</span>
            <span class="font-extrabold text-[#FF7448] font-mono text-sm">{{ number_format($pengajuan->profil->ipk, 2) }}</span>
        </div>
    </div>

    <!-- Koreksi / Verifikasi Data Akademik & Ekonomi sesuai KHS & Slip Gaji -->
    <div data-motion="reveal" class="nomu-panel p-6 sm:p-7 mb-6">
        <span class="nomu-label text-[#526991] block mb-1">Sinkronisasi Data KHS &amp; Ekonomi</span>
        <h2 class="text-base font-extrabold text-[#0F151D] mb-1">Verifikasi / Koreksi Parameter SAW Pelamar</h2>
        <p class="text-xs text-[#5B6573] mb-4">Cocokkan nilai yang diinput mahasiswa dengan KHS &amp; Slip Gaji/KK. Admin dapat mengoreksi langsung jika terdapat perbedaan.</p>

        <form action="{{ route('admin.pengajuan.data-saw', $pengajuan->id) }}" method="POST" class="grid grid-cols-1 sm:grid-cols-4 gap-3 items-end">
            @csrf
            @method('PATCH')
            <div>
                <label for="adm-ipk" class="nomu-label text-[#0F151D] block mb-1.5">IPK (C1)</label>
                <input id="adm-ipk" type="number" step="0.01" min="0" max="4.00" name="ipk" required value="{{ old('ipk', $pengajuan->profil->ipk) }}" class="w-full px-4 py-2.5 rounded-full border border-[#0F151D]/12 bg-[#FFF9F6]/60 focus:bg-white text-xs font-mono font-bold focus:outline-none">
            </div>
            <div>
                <label for="adm-gaji" class="nomu-label text-[#0F151D] block mb-1.5">Penghasilan Ortu (C2)</label>
                <input id="adm-gaji" type="number" step="1000" min="0" name="penghasilan_ortu" required value="{{ old('penghasilan_ortu', (int) $pengajuan->profil->penghasilan_ortu) }}" class="w-full px-4 py-2.5 rounded-full border border-[#0F151D]/12 bg-[#FFF9F6]/60 focus:bg-white text-xs font-mono font-bold focus:outline-none">
            </div>
            <div>
                <label for="adm-tanggungan" class="nomu-label text-[#0F151D] block mb-1.5">Tanggungan (C3)</label>
                <input id="adm-tanggungan" type="number" min="0" max="20" name="jumlah_tanggungan" required value="{{ old('jumlah_tanggungan', $pengajuan->profil->jumlah_tanggungan) }}" class="w-full px-4 py-2.5 rounded-full border border-[#0F151D]/12 bg-[#FFF9F6]/60 focus:bg-white text-xs font-mono font-bold focus:outline-none">
            </div>
            <button type="submit" data-motion="pill-press" class="px-5 py-2.5 rounded-full bg-[#0F151D] hover:bg-[#FF7448] text-white text-xs font-bold transition cursor-pointer">
                Simpan Koreksi Data
            </button>
        </form>
    </div>

    <!-- Daftar Dokumen -->
    <div data-motion="reveal" class="nomu-panel overflow-hidden mb-6">
        <div class="p-6 border-b border-[#0F151D]/8">
            <h2 class="text-base font-extrabold text-[#0F151D]">Dokumen yang Diunggah</h2>
        </div>

        <div class="divide-y divide-[#0F151D]/6">
            @forelse($pengajuan->berkas as $dok)
                <div class="p-6 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                    <div class="flex items-start gap-3.5">
                        @php $isImg = in_array(strtolower((string) $dok->file_type), ['png', 'jpg', 'jpeg']); @endphp
                        @if($isImg)
                            <a href="{{ route('berkas.lihat', $dok->id) }}" target="_blank" class="size-12 rounded-2xl overflow-hidden border border-[#0F151D]/10 shrink-0 block" title="Klik untuk perbesar gambar">
                                <img src="{{ route('berkas.lihat', $dok->id) }}" alt="{{ $dok->nama_dokumen }}" class="size-full object-cover">
                            </a>
                        @endif
                        <div>
                            <div class="flex flex-wrap items-center gap-2">
                                <h3 class="font-bold text-[#0F151D] text-sm">{{ $dok->nama_dokumen }}</h3>
                                <span class="text-[10px] font-bold px-2.5 py-0.5 rounded-full {{ $dok->wajib ? 'bg-[#FFEAE3] text-[#B83209]' : 'bg-[#F1EBE9] text-[#5B6573]' }}">
                                    {{ $dok->wajib ? 'Wajib' : 'Opsional' }}
                                </span>
                                <x-file-badge :type="$dok->file_type" :size="$dok->file_size" />
                            </div>
                            @if($dok->catatan_verifikasi)
                                <p class="text-xs text-[#B83209] bg-[#FFEAE3] px-3 py-1.5 rounded-xl mt-2 font-medium">Catatan: {{ $dok->catatan_verifikasi }}</p>
                            @endif
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center gap-2.5">
                        <a href="{{ route('berkas.lihat', $dok->id) }}" target="_blank" class="px-4 py-2 rounded-full bg-[#F1EBE9] hover:bg-[#E4EDFF] text-[#0F151D] text-xs font-bold transition">
                            Buka File
                        </a>

                        <form action="{{ route('admin.berkas.status', $dok->id) }}" method="POST" class="flex flex-wrap items-center gap-2">
                            @csrf
                            @method('PATCH')
                            <select name="status_verifikasi" aria-label="Status verifikasi berkas" class="text-xs font-semibold px-3 py-2 rounded-full border border-[#0F151D]/12 bg-white focus:outline-none">
                                <option value="valid" {{ $dok->status_verifikasi === 'valid' ? 'selected' : '' }}>Valid</option>
                                <option value="perlu_revisi" {{ $dok->status_verifikasi === 'perlu_revisi' ? 'selected' : '' }}>Perlu Revisi</option>
                                <option value="ditolak" {{ $dok->status_verifikasi === 'ditolak' ? 'selected' : '' }}>Tolak</option>
                            </select>
                            <input type="text" name="catatan_verifikasi" placeholder="Catatan revisi..." value="{{ $dok->catatan_verifikasi }}" class="text-xs px-3 py-2 rounded-full border border-[#0F151D]/12 bg-[#FFF9F6]/60 focus:bg-white focus:outline-none">
                            <button type="submit" data-motion="pill-press" class="px-4 py-2 rounded-full bg-[#0F151D] hover:bg-[#FF7448] text-white text-xs font-bold transition cursor-pointer">
                                Simpan
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="p-10 text-center text-xs text-[#5B6573]">
                    Mahasiswa belum mengunggah dokumen persyaratan.
                </div>
            @endforelse
        </div>
    </div>

    <!-- Penilaian Skor Prestasi (Preset Rubrik + Opsi A Input Angka 0-100) -->
    <div data-motion="reveal" class="nomu-panel p-6 sm:p-7 mb-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-4">
            <div>
                <span class="nomu-label text-[#526991] block mb-1">Verifikasi Substantif · Anti-Pemalsuan</span>
                <h3 class="text-base font-extrabold text-[#0F151D]">Penilaian Skor Prestasi (C4 · Bobot {{ $c4Weight }}%)</h3>
                <p class="text-xs text-[#5B6573] mt-0.5">Periksa sertifikat mahasiswa di atas, lalu pilih preset rubrik atau sesuaikan angka skor (0–100).</p>
            </div>
            <span class="px-3.5 py-1.5 rounded-full bg-[#E4EDFF] text-[#243C61] text-xs font-mono font-bold tabular-nums self-start sm:self-auto">
                Skor Saat Ini: {{ (int) $pengajuan->profil->skor_prestasi }}
            </span>
        </div>

        @php
            $rubrikPresets = [
                ['label' => 'Tidak Ada', 'val' => 0],
                ['label' => 'Fakultas', 'val' => 30],
                ['label' => 'Universitas', 'val' => 50],
                ['label' => 'Regional', 'val' => 70],
                ['label' => 'Nasional', 'val' => 85],
                ['label' => 'Internasional', 'val' => 100],
            ];
        @endphp

        <div class="mb-4">
            <span class="nomu-label text-[#5B6573] block mb-2">Preset Rubrik Cepat (Klik untuk Isi Otomatis):</span>
            <div class="flex flex-wrap gap-2">
                @foreach($rubrikPresets as $preset)
                    <button type="button"
                        onclick="setAdminPrestasi({{ $preset['val'] }}, this)"
                        data-preset-btn
                        class="px-3.5 py-2 rounded-full text-xs font-semibold border border-[#0F151D]/10 bg-[#FFF9F6] hover:bg-[#E4EDFF] hover:border-[#526991]/30 text-[#0F151D] transition cursor-pointer">
                        {{ $preset['label'] }} <span class="font-mono font-bold text-[#FF7448] ml-1">{{ $preset['val'] }}</span>
                    </button>
                @endforeach
            </div>
        </div>

        <form action="{{ route('reviewer.skor.prestasi', $pengajuan->id) }}" method="POST" class="flex flex-col sm:flex-row items-stretch sm:items-end gap-3">
            @csrf
            @method('PATCH')

            <div class="flex-1">
                <label for="admin-skor-prestasi" class="nomu-label text-[#0F151D] block mb-1.5">Skor Akhir Prestasi (0 – 100)</label>
                <input id="admin-skor-prestasi" type="number" name="skor_prestasi" min="0" max="100" step="1" required
                    value="{{ old('skor_prestasi', (int) $pengajuan->profil->skor_prestasi) }}"
                    class="w-full px-4 py-3 rounded-full border border-[#0F151D]/12 bg-[#FFF9F6]/60 focus:bg-white focus:border-[#FF7448] text-sm font-mono font-bold focus:outline-none">
                @error('skor_prestasi')
                    <p class="text-xs text-[#B83209] mt-1">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit" data-motion="pill-press" class="px-6 py-3 rounded-full bg-[#0F151D] hover:bg-[#FF7448] text-white font-bold text-sm transition cursor-pointer shrink-0">
                Simpan Skor Prestasi
            </button>
        </form>

        <p class="text-[11px] text-[#5B6573] mt-3 pt-3 border-t border-[#0F151D]/8">
            <strong>Panduan Rubrik (Opsi A + Preset):</strong>
            0 = Tanpa sertifikat · 30 = Fakultas · 50 = Universitas · 70 = Regional/Provinsi · 85 = Nasional · 100 = Internasional (dapat disesuaikan +5/+10 jika memiliki lebih dari satu prestasi).
        </p>
    </div>

    <!-- Penetapan Status Akhir -->
    <div data-motion="reveal" class="nomu-panel p-6 sm:p-7">
        <span class="nomu-label text-[#FF7448] block mb-1">Keputusan Tahap</span>
        <h3 class="text-base font-extrabold text-[#0F151D] mb-1">Penetapan Status Pendaftaran</h3>
        <p class="text-xs text-[#5B6573] mb-4">Kirim pelamar ke tahap seleksi SAW atau tetapkan status kelulusan akhir.</p>

        <form action="{{ route('admin.pengajuan.status', $pengajuan->id) }}" method="POST" class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
            @csrf
            @method('PATCH')

            <select name="status_tahap" class="px-4 py-3 rounded-full border border-[#0F151D]/12 bg-[#FFF9F6]/60 text-sm font-semibold focus:outline-none">
                <option value="seleksi_saw" {{ $pengajuan->status_tahap === 'seleksi_saw' ? 'selected' : '' }}>Kirim ke Seleksi SAW</option>
                <option value="diterima" {{ $pengajuan->status_tahap === 'diterima' ? 'selected' : '' }}>Diterima (Lolos Beasiswa)</option>
                <option value="ditolak" {{ $pengajuan->status_tahap === 'ditolak' ? 'selected' : '' }}>Tidak Lolos (Ditolak)</option>
            </select>

            <input type="text" name="catatan_admin" placeholder="Catatan pengumuman untuk mahasiswa..." value="{{ $pengajuan->catatan_admin }}" class="flex-1 px-4 py-3 rounded-full border border-[#0F151D]/12 bg-[#FFF9F6]/60 focus:bg-white text-sm focus:outline-none">

            <button type="submit" data-motion="pill-press" class="nomu-cta-btn px-6 py-3 rounded-full font-bold text-sm cursor-pointer shrink-0">
                Perbarui Status
            </button>
        </form>
    </div>
</div>

<script>
    function setAdminPrestasi(val, btn) {
        const input = document.getElementById('admin-skor-prestasi');
        if (input) input.value = val;
        document.querySelectorAll('[data-preset-btn]').forEach((el) => {
            el.classList.remove('bg-[#E4EDFF]', 'border-[#526991]');
            el.classList.add('bg-[#FFF9F6]');
        });
        if (btn) {
            btn.classList.remove('bg-[#FFF9F6]');
            btn.classList.add('bg-[#E4EDFF]', 'border-[#526991]');
        }
    }
</script>
@endsection
