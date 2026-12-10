@extends('layouts.app')

@section('title', 'Verifikasi Berkas Pelamar')

@section('content')
<div class="max-w-4xl mx-auto my-4">
    <div data-motion="hero-item" class="mb-6 flex flex-col sm:flex-row sm:items-end justify-between gap-4">
        <div>
            <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#5B6573] hover:text-[#FF7448] transition mb-3">
                <svg class="size-3.5" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m12 19-7-7 7-7"/><path d="M19 12H5"/></svg>
                <span>Balik ke <em>Dashboard</em> Admin</span>
            </a>
            <h1 class="text-2xl font-extrabold text-[#0F151D]">Cek Berkas &amp; Data Pelamar</h1>
            <p class="text-xs text-[#5B6573] mt-0.5">{{ $pengajuan->beasiswa->nama_program }}</p>
        </div>
        <div class="px-4 py-2 rounded-xl bg-white border border-[#0F151D]/10">
            <span class="text-[11px] font-semibold text-[#5B6573] block">No. Daftar</span>
            <span class="font-mono font-bold text-sm text-[#0F151D]">{{ $pengajuan->nomor_pendaftaran }}</span>
        </div>
    </div>

    @php
        $isEligibleIpk = (float) $pengajuan->profil->ipk >= (float) $pengajuan->beasiswa->ipk_minimal;
        $c4Crit = $pengajuan->beasiswa->kriteria->firstWhere('kode_kriteria', 'C4');
        $c4Weight = $c4Crit ? (int) $c4Crit->bobot : 10;
    @endphp

    @if(!$isEligibleIpk)
        <div data-motion="hero-item" class="mb-5 p-4 rounded-xl bg-[#FFEAE3] border border-[#FF7448]/35 text-xs text-[#B83209] flex items-start gap-3">
            <span class="font-extrabold uppercase px-2 py-0.5 rounded-md bg-white text-[#B83209] shrink-0">IPK Belum Cukup</span>
            <p class="leading-relaxed">
                IPK mahasiswa ini (<strong>{{ number_format($pengajuan->profil->ipk, 2) }}</strong>) masih di bawah syarat minimal program (<strong>{{ number_format($pengajuan->beasiswa->ipk_minimal, 2) }}</strong>). Sistem otomatis memblokir status <strong>Diterima</strong> buat kandidat ini.
            </p>
        </div>
    @endif

    <!-- Ringkasan Info Mahasiswa -->
    <div data-motion="hero-item" class="ws-card p-5 mb-5 grid grid-cols-2 sm:grid-cols-4 gap-4 text-xs">
        <div>
            <span class="text-[#5B6573] block mb-0.5">Mahasiswa</span>
            <span class="font-bold text-[#0F151D] text-sm">{{ $pengajuan->profil->nama_lengkap }}</span>
        </div>
        <div>
            <span class="text-[#5B6573] block mb-0.5">NIM</span>
            <span class="font-bold text-[#0F151D] font-mono text-sm">{{ $pengajuan->profil->nim }}</span>
        </div>
        <div>
            <span class="text-[#5B6573] block mb-0.5">Prodi</span>
            <span class="font-bold text-[#0F151D]">{{ $pengajuan->profil->prodi }}</span>
        </div>
        <div>
            <span class="text-[#5B6573] block mb-0.5">IPK</span>
            <span class="font-extrabold text-[#FF7448] font-mono text-sm">{{ number_format($pengajuan->profil->ipk, 2) }}</span>
        </div>
    </div>

    <!-- Koreksi Data Akademik & Ekonomi -->
    <div data-motion="reveal" class="ws-panel p-5 sm:p-6 mb-5">
        <h2 class="text-base font-extrabold text-[#0F151D] mb-1">Cocokkan Data KHS &amp; Slip Gaji</h2>
        <p class="text-xs text-[#5B6573] mb-4">Kalau angka yang diisi mahasiswa beda sama bukti berkasnya, Admin bisa langsung koreksi di sini.</p>

        <form action="{{ route('admin.pengajuan.data-saw', $pengajuan->id) }}" method="POST" class="grid grid-cols-1 sm:grid-cols-4 gap-3 items-end">
            @csrf
            @method('PATCH')
            <div>
                <label for="adm-ipk" class="block text-xs font-bold text-[#0F151D] mb-1">IPK (C1)</label>
                <input id="adm-ipk" type="number" step="0.01" min="0" max="4.00" name="ipk" required value="{{ old('ipk', $pengajuan->profil->ipk) }}" class="ws-input px-3 py-2 text-xs font-mono font-bold">
            </div>
            <div>
                <label for="adm-gaji" class="block text-xs font-bold text-[#0F151D] mb-1">Gaji Ortu (C2)</label>
                <input id="adm-gaji" type="number" step="1000" min="0" name="penghasilan_ortu" required value="{{ old('penghasilan_ortu', (int) $pengajuan->profil->penghasilan_ortu) }}" class="ws-input px-3 py-2 text-xs font-mono font-bold">
            </div>
            <div>
                <label for="adm-tanggungan" class="block text-xs font-bold text-[#0F151D] mb-1">Tanggungan (C3)</label>
                <input id="adm-tanggungan" type="number" min="0" max="20" name="jumlah_tanggungan" required value="{{ old('jumlah_tanggungan', $pengajuan->profil->jumlah_tanggungan) }}" class="ws-input px-3 py-2 text-xs font-mono font-bold">
            </div>
            <button type="submit" class="px-4 py-2.5 ws-btn bg-[#0F151D] hover:bg-[#FF7448] text-white text-xs font-bold cursor-pointer">
                Simpan Koreksi Data
            </button>
        </form>
    </div>

    <!-- Daftar Dokumen -->
    <div data-motion="reveal" class="ws-panel overflow-hidden mb-5">
        <div class="p-5 sm:p-6 border-b border-[#0F151D]/8 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <h2 class="text-base font-extrabold text-[#0F151D]">Dokumen yang Di-<em>upload</em></h2>
            @if($pengajuan->berkas->isNotEmpty() && $pengajuan->berkas->contains(fn ($b) => $b->status_verifikasi !== 'valid'))
                <form action="{{ route('admin.pengajuan.berkas-valid-semua', $pengajuan->id) }}" method="POST"
                    onsubmit="return confirm('Tandai semua dokumen yang di-upload pelamar ini sebagai valid sekaligus?');">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="px-3.5 py-2 ws-btn bg-[#E5F3EE] hover:bg-[#237C65] text-[#237C65] hover:text-white border border-[#237C65]/20 text-xs font-bold cursor-pointer">
                        Tandai Semua Valid
                    </button>
                </form>
            @endif
        </div>

        <div class="divide-y divide-[#0F151D]/6">
            @forelse($pengajuan->berkas as $dok)
                <div class="p-5 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                    <div class="flex items-start gap-3">
                        @php $isImg = in_array(strtolower((string) $dok->file_type), ['png', 'jpg', 'jpeg']); @endphp
                        @if($isImg)
                            <a href="{{ route('berkas.lihat', $dok->id) }}" target="_blank" class="size-11 rounded-lg overflow-hidden border border-[#0F151D]/10 shrink-0 block" title="Klik buat perbesar">
                                <img src="{{ route('berkas.lihat', $dok->id) }}" alt="{{ $dok->nama_dokumen }}" class="size-full object-cover">
                            </a>
                        @endif
                        <div>
                            <div class="flex flex-wrap items-center gap-2">
                                <h3 class="font-bold text-[#0F151D] text-sm">{{ $dok->nama_dokumen }}</h3>
                                <x-file-badge :type="$dok->file_type" :size="$dok->file_size" />
                                @if($dok->wajib)
                                    <span class="text-[11px] font-semibold text-[#B83209]">· Wajib</span>
                                @endif
                            </div>
                            @if($dok->catatan_verifikasi)
                                <p class="text-xs text-[#B83209] bg-[#FFEAE3] px-3 py-1 rounded-lg mt-1.5 font-medium">Catatan: {{ $dok->catatan_verifikasi }}</p>
                            @endif
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center gap-2">
                        <a href="{{ route('berkas.lihat', $dok->id) }}" target="_blank" class="px-3 py-2 ws-btn bg-[#FAF7F5] border border-[#0F151D]/10 hover:bg-[#E4EDFF] text-[#0F151D] text-xs font-bold">
                            Buka <em>File</em>
                        </a>

                        <form action="{{ route('admin.berkas.status', $dok->id) }}" method="POST" class="flex flex-wrap items-center gap-2">
                            @csrf
                            @method('PATCH')
                            <select name="status_verifikasi" aria-label="Status verifikasi berkas" class="ws-input !w-auto px-3 py-2 text-xs font-semibold">
                                <option value="valid" {{ $dok->status_verifikasi === 'valid' ? 'selected' : '' }}>Valid</option>
                                <option value="perlu_revisi" {{ $dok->status_verifikasi === 'perlu_revisi' ? 'selected' : '' }}>Perlu Revisi</option>
                                <option value="ditolak" {{ $dok->status_verifikasi === 'ditolak' ? 'selected' : '' }}>Tolak</option>
                            </select>
                            <input type="text" name="catatan_verifikasi" placeholder="Catatan revisi..." value="{{ $dok->catatan_verifikasi }}" class="ws-input !w-auto px-3 py-2 text-xs">
                            <button type="submit" class="px-3.5 py-2 ws-btn bg-[#0F151D] hover:bg-[#FF7448] text-white text-xs font-bold cursor-pointer">
                                Simpan
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="p-8 text-center text-xs text-[#5B6573]">
                    Mahasiswa belum <em>upload</em> dokumen apa pun.
                </div>
            @endforelse
        </div>
    </div>

    <!-- Penilaian Skor Prestasi (Preset Rubrik + Angka 0-100) -->
    <div data-motion="reveal" class="ws-panel p-5 sm:p-6 mb-5">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-4">
            <div>
                <h3 class="text-base font-extrabold text-[#0F151D]">Penilaian Skor Prestasi (C4 · Bobot {{ $c4Weight }}%)</h3>
                <p class="text-xs text-[#5B6573] mt-0.5">Cek sertifikat di atas, lalu pilih <em>preset</em> rubrik atau atur nilainya (0–100).</p>
            </div>
            <span class="px-3 py-1 rounded-lg bg-[#E4EDFF] text-[#243C61] text-xs font-mono font-bold tabular-nums self-start sm:self-auto">
                Skor Saat Ini: {{ (int) $pengajuan->profil->skor_prestasi }}
            </span>
        </div>

        @php
            $rubrikPresets = [
                ['label' => 'Kosong', 'val' => 0],
                ['label' => 'Fakultas', 'val' => 30],
                ['label' => 'Universitas', 'val' => 50],
                ['label' => 'Regional', 'val' => 70],
                ['label' => 'Nasional', 'val' => 85],
                ['label' => 'Internasional', 'val' => 100],
            ];
        @endphp

        <div class="mb-4">
            <span class="text-xs font-semibold text-[#5B6573] block mb-2"><em>Preset</em> cepat:</span>
            <div class="flex flex-wrap gap-2">
                @foreach($rubrikPresets as $preset)
                    <button type="button"
                        onclick="setAdminPrestasi({{ $preset['val'] }}, this)"
                        data-preset-btn
                        class="px-3 py-1.5 rounded-lg text-xs font-semibold border border-[#0F151D]/12 bg-[#FAF7F5] hover:bg-[#E4EDFF] text-[#0F151D] transition cursor-pointer">
                        {{ $preset['label'] }} <span class="font-mono font-bold text-[#FF7448] ml-1">{{ $preset['val'] }}</span>
                    </button>
                @endforeach
            </div>
        </div>

        <form action="{{ route('reviewer.skor.prestasi', $pengajuan->id) }}" method="POST" class="flex flex-col sm:flex-row items-stretch sm:items-end gap-3">
            @csrf
            @method('PATCH')

            <div class="flex-1">
                <label for="admin-skor-prestasi" class="block text-xs font-bold text-[#0F151D] mb-1.5">Nilai Akhir Prestasi (0 – 100)</label>
                <input id="admin-skor-prestasi" type="number" name="skor_prestasi" min="0" max="100" step="1" required
                    value="{{ old('skor_prestasi', (int) $pengajuan->profil->skor_prestasi) }}"
                    class="ws-input px-3.5 py-2.5 text-sm font-mono font-bold">
                @error('skor_prestasi')
                    <p class="text-xs text-[#B83209] mt-1">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit" class="px-5 py-2.5 ws-btn bg-[#0F151D] hover:bg-[#FF7448] text-white font-bold text-xs cursor-pointer shrink-0">
                Simpan Skor Prestasi
            </button>
        </form>
    </div>

    <!-- Penetapan Status Akhir -->
    <div data-motion="reveal" class="ws-panel p-5 sm:p-6">
        <h3 class="text-base font-extrabold text-[#0F151D] mb-1">Update Status Pendaftaran</h3>
        <p class="text-xs text-[#5B6573] mb-4">Kirim pelamar ke tahap <em>ranking</em> SAW atau langsung tentukan status lulus/tidak.</p>

        <form action="{{ route('admin.pengajuan.status', $pengajuan->id) }}" method="POST" class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
            @csrf
            @method('PATCH')

            <select name="status_tahap" class="ws-input !w-auto px-3.5 py-2.5 text-sm font-semibold">
                <option value="seleksi_saw" {{ $pengajuan->status_tahap === 'seleksi_saw' ? 'selected' : '' }}>Lanjut ke Seleksi SAW</option>
                <option value="diterima" {{ $pengajuan->status_tahap === 'diterima' ? 'selected' : '' }}>Diterima (Lolos)</option>
                <option value="ditolak" {{ $pengajuan->status_tahap === 'ditolak' ? 'selected' : '' }}>Tidak Lolos (Ditolak)</option>
            </select>

            <input type="text" name="catatan_admin" placeholder="Catatan pengumuman buat mahasiswa..." value="{{ $pengajuan->catatan_admin }}" class="ws-input flex-1 px-3.5 py-2.5 text-sm">

            <button type="submit" class="ws-btn-primary px-5 py-2.5 font-bold text-sm cursor-pointer shrink-0">
                Simpan Status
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
            el.classList.add('bg-[#FAF7F5]');
        });
        if (btn) {
            btn.classList.remove('bg-[#FAF7F5]');
            btn.classList.add('bg-[#E4EDFF]', 'border-[#526991]');
        }
    }
</script>
@endsection
