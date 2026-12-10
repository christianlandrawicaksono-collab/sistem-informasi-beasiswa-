@extends('layouts.app')

@section('title', 'Profil & Data Akademik')

@section('content')
<div class="max-w-3xl mx-auto my-4">
    <div data-motion="hero-item" class="mb-6">
        <a href="{{ route('mahasiswa.dashboard') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-[#3C1950] hover:underline mb-3">
            <svg class="size-3.5" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m12 19-7-7 7-7"/><path d="M19 12H5"/></svg>
            <span>Balik ke <em>Dashboard</em></span>
        </a>
        <h1 class="font-display text-2xl font-bold text-[#3C1950]">Profil &amp; Data Seleksi</h1>
        <p class="text-xs text-[#5B5366] mt-1">Pastikan data akademik dan ekonomi sesuai berkas KHS/Slip Gaji ya, soalnya dipakai langsung buat perhitungan SAW.</p>
    </div>

    <div data-motion="hero-item" class="ws-panel p-6 sm:p-7">
        <form action="{{ route('mahasiswa.profil.update') }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <div>
                <h2 class="text-xs font-extrabold text-[#3C1950] pb-2 mb-3.5 border-b border-[#3C1950]/12">Data Diri Mahasiswa</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="prof-nama" class="block text-xs font-bold text-[#3C1950] mb-1.5">Nama Lengkap</label>
                        <input id="prof-nama" type="text" name="nama_lengkap" value="{{ old('nama_lengkap', $profil->nama_lengkap) }}" required class="ws-input px-3.5 py-2.5 text-sm">
                    </div>
                    <div>
                        <label for="prof-nim" class="block text-xs font-bold text-[#3C1950] mb-1.5">NIM</label>
                        <input id="prof-nim" type="text" value="{{ $profil->nim }}" disabled class="ws-input px-3.5 py-2.5 text-sm font-mono">
                    </div>
                    <div>
                        <label for="prof-fak" class="block text-xs font-bold text-[#3C1950] mb-1.5">Fakultas</label>
                        <input id="prof-fak" type="text" name="fakultas" value="{{ old('fakultas', $profil->fakultas) }}" required class="ws-input px-3.5 py-2.5 text-sm">
                    </div>
                    <div>
                        <label for="prof-prodi" class="block text-xs font-bold text-[#3C1950] mb-1.5">Program Studi</label>
                        <input id="prof-prodi" type="text" name="prodi" value="{{ old('prodi', $profil->prodi) }}" required class="ws-input px-3.5 py-2.5 text-sm">
                    </div>
                </div>
            </div>

            <div class="p-4 sm:p-5 rounded-xl bg-[#FCFBF7] border-[1.5px] border-[#3C1950]/15">
                <div class="flex flex-wrap items-center justify-between gap-2 mb-3.5 pb-2 border-b border-[#3C1950]/12">
                    <h2 class="text-xs font-extrabold text-[#3C1950]">Data untuk Perhitungan SAW</h2>
                    @if($isSawLocked ?? false)
                        <span class="text-[11px] font-bold px-2.5 py-0.5 rounded-md bg-[#FDECE9] text-[#D9381E]">
                            Terkunci (sudah diverifikasi)
                        </span>
                    @endif
                </div>
                @if($isSawLocked ?? false)
                    <p class="text-xs text-[#9B2210] bg-[#FDECE9] border border-[#D9381E]/20 px-3.5 py-2.5 rounded-lg mb-4 font-medium">
                        Data IPK, penghasilan orang tua, dan jumlah tanggungan sementara dikunci karena pengajuanmu udah masuk tahap verifikasi/seleksi. Kalau ada salah ketik, hubungi Admin biar dikoreksi sesuai KHS.
                    </p>
                @endif
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="prof-ipk" class="block text-xs font-bold text-[#3C1950] mb-1.5">IPK Terakhir (C1)</label>
                        <input id="prof-ipk" type="number" step="0.01" min="0" max="4.00" name="ipk" value="{{ old('ipk', $profil->ipk) }}" {{ ($isSawLocked ?? false) ? 'disabled' : 'required' }} class="ws-input px-3.5 py-2.5 text-sm font-mono">
                        <p class="text-[11px] text-[#5B5366] mt-1">Skala 0.00 – 4.00 sesuai KHS</p>
                    </div>
                    <div>
                        <label for="prof-gaji" class="block text-xs font-bold text-[#3C1950] mb-1.5">Penghasilan Orang Tua (C2)</label>
                        <input id="prof-gaji" type="number" step="1000" name="penghasilan_ortu" value="{{ old('penghasilan_ortu', (int)$profil->penghasilan_ortu) }}" {{ ($isSawLocked ?? false) ? 'disabled' : 'required' }} class="ws-input px-3.5 py-2.5 text-sm font-mono">
                        <p class="text-[11px] text-[#5B5366] mt-1">Total pendapatan per bulan (Rp)</p>
                    </div>
                    <div>
                        <label for="prof-tanggungan" class="block text-xs font-bold text-[#3C1950] mb-1.5">Jumlah Tanggungan Keluarga (C3)</label>
                        <input id="prof-tanggungan" type="number" name="jumlah_tanggungan" value="{{ old('jumlah_tanggungan', $profil->jumlah_tanggungan) }}" {{ ($isSawLocked ?? false) ? 'disabled' : 'required' }} min="0" max="15" class="ws-input px-3.5 py-2.5 text-sm font-mono">
                    </div>
                    <div>
                        <span class="block text-xs font-bold text-[#3C1950] mb-1.5">Skor Prestasi (C4)</span>
                        <div class="w-full px-3.5 py-2.5 rounded-[10px] border-[1.5px] border-[#3C1950]/18 bg-[#F2EBF7]/75 flex items-center justify-between gap-2">
                            <span class="text-sm font-mono font-extrabold text-[#3C1950] tabular-nums">{{ (int)$profil->skor_prestasi }} <span class="text-xs font-normal text-[#5B5366]">/ 100</span></span>
                            <span class="text-[11px] font-bold px-2 py-0.5 rounded bg-[#FFEB55] text-[#3C1950]">Diisi <em>Reviewer</em></span>
                        </div>
                        <p class="text-[11px] text-[#5B5366] mt-1">Nilai ini dikunci biar aman; nanti Admin/<em>Reviewer</em> yang isi dari sertifikat yang kamu <em>upload</em>.</p>
                    </div>
                </div>
            </div>

            <div>
                <h2 class="text-xs font-extrabold text-[#3C1950] pb-2 mb-3.5 border-b border-[#3C1950]/12">Kontak &amp; Domisili</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="prof-hp" class="block text-xs font-bold text-[#3C1950] mb-1.5">Nomor WhatsApp / HP</label>
                        <input id="prof-hp" type="text" name="no_hp" value="{{ old('no_hp', $profil->no_hp) }}" class="ws-input px-3.5 py-2.5 text-sm">
                    </div>
                    <div>
                        <label for="prof-sem" class="block text-xs font-bold text-[#3C1950] mb-1.5">Semester Sekarang</label>
                        <input id="prof-sem" type="number" name="semester" value="{{ old('semester', $profil->semester) }}" min="1" max="14" class="ws-input px-3.5 py-2.5 text-sm">
                    </div>
                    <div class="sm:col-span-2">
                        <label for="prof-alamat" class="block text-xs font-bold text-[#3C1950] mb-1.5">Alamat Sekarang</label>
                        <textarea id="prof-alamat" name="alamat" rows="2" class="ws-input px-3.5 py-2.5 text-sm">{{ old('alamat', $profil->alamat) }}</textarea>
                    </div>
                </div>
            </div>

            <div class="flex justify-end pt-4 border-t border-[#3C1950]/12">
                <button type="submit" class="ws-btn-primary px-6 py-2.5 font-extrabold text-sm cursor-pointer">
                    Simpan Profil
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
