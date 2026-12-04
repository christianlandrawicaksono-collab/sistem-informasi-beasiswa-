@extends('layouts.app')

@section('title', 'Edit Beasiswa & Bobot SAW')

@section('content')
<div class="max-w-3xl mx-auto my-4">
    <div data-motion="hero-item" class="mb-6">
        <a href="{{ route('admin.beasiswa.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#5B6573] hover:text-[#FF7448] transition mb-3">
            <svg class="size-3.5" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="m12 19-7-7 7-7"/><path d="M19 12H5"/></svg>
            <span>Kembali ke Daftar Beasiswa</span>
        </a>
        <span class="nomu-label text-[#FF7448] block">Manajemen Program &amp; SPK</span>
        <h1 class="text-2xl sm:text-3xl font-extrabold text-[#0F151D]">Edit Program Beasiswa</h1>
        <p class="text-xs text-[#5B6573] mt-1">Perbarui kuota, status buka/tutup, syarat IPK minimal, dan komposisi bobot kriteria SAW (harus berjumlah 100%).</p>
    </div>

    <div data-motion="hero-item" class="nomu-panel p-6 sm:p-8">
        <form action="{{ route('admin.beasiswa.update', $beasiswa->id) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <div>
                <label for="edit-nama" class="nomu-label text-[#0F151D] block mb-1.5">Nama Program Beasiswa</label>
                <input id="edit-nama" type="text" name="nama_program" required value="{{ old('nama_program', $beasiswa->nama_program) }}" class="w-full px-4 py-3 rounded-2xl border border-[#0F151D]/12 bg-[#FFF9F6]/60 focus:bg-white focus:border-[#FF7448] text-sm focus:outline-none">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label for="edit-kat" class="nomu-label text-[#0F151D] block mb-1.5">Kategori</label>
                    <select id="edit-kat" name="kategori" required class="w-full px-4 py-3 rounded-2xl border border-[#0F151D]/12 bg-[#FFF9F6]/60 focus:bg-white text-sm focus:outline-none">
                        <option value="Prestasi Akademik" {{ old('kategori', $beasiswa->kategori) === 'Prestasi Akademik' ? 'selected' : '' }}>Prestasi Akademik</option>
                        <option value="Bantuan Ekonomi" {{ old('kategori', $beasiswa->kategori) === 'Bantuan Ekonomi' ? 'selected' : '' }}>Bantuan Ekonomi</option>
                        <option value="Eksternal" {{ old('kategori', $beasiswa->kategori) === 'Eksternal' ? 'selected' : '' }}>Eksternal</option>
                    </select>
                </div>
                <div>
                    <label for="edit-penyelenggara" class="nomu-label text-[#0F151D] block mb-1.5">Penyelenggara</label>
                    <input id="edit-penyelenggara" type="text" name="penyelenggara" required value="{{ old('penyelenggara', $beasiswa->penyelenggara) }}" class="w-full px-4 py-3 rounded-2xl border border-[#0F151D]/12 bg-[#FFF9F6]/60 focus:bg-white text-sm focus:outline-none">
                </div>
                <div>
                    <label for="edit-status" class="nomu-label text-[#0F151D] block mb-1.5">Status Pendaftaran</label>
                    <select id="edit-status" name="status" required class="w-full px-4 py-3 rounded-2xl border border-[#0F151D]/12 bg-[#FFF9F6]/60 focus:bg-white text-sm font-bold focus:outline-none">
                        <option value="buka" {{ old('status', $beasiswa->status) === 'buka' ? 'selected' : '' }}>Buka (Aktif)</option>
                        <option value="tutup" {{ old('status', $beasiswa->status) === 'tutup' ? 'selected' : '' }}>Tutup</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
                <div>
                    <label for="edit-kuota" class="nomu-label text-[#0F151D] block mb-1.5">Kuota</label>
                    <input id="edit-kuota" type="number" name="kuota" required min="1" value="{{ old('kuota', $beasiswa->kuota) }}" class="w-full px-4 py-3 rounded-2xl border border-[#0F151D]/12 bg-[#FFF9F6]/60 text-sm font-mono focus:outline-none">
                </div>
                <div>
                    <label for="edit-ipk" class="nomu-label text-[#0F151D] block mb-1.5">Minimal IPK</label>
                    <input id="edit-ipk" type="number" step="0.01" name="ipk_minimal" required min="0" max="4.00" value="{{ old('ipk_minimal', $beasiswa->ipk_minimal) }}" class="w-full px-4 py-3 rounded-2xl border border-[#0F151D]/12 bg-[#FFF9F6]/60 text-sm font-mono focus:outline-none">
                </div>
                <div>
                    <label for="edit-buka" class="nomu-label text-[#0F151D] block mb-1.5">Tanggal Buka</label>
                    <input id="edit-buka" type="date" name="tgl_buka" required value="{{ old('tgl_buka', $beasiswa->tgl_buka->toDateString()) }}" class="w-full px-4 py-3 rounded-2xl border border-[#0F151D]/12 bg-[#FFF9F6]/60 text-sm font-mono focus:outline-none">
                </div>
                <div>
                    <label for="edit-tutup" class="nomu-label text-[#0F151D] block mb-1.5">Tanggal Tutup</label>
                    <input id="edit-tutup" type="date" name="tgl_tutup" required value="{{ old('tgl_tutup', $beasiswa->tgl_tutup->toDateString()) }}" class="w-full px-4 py-3 rounded-2xl border border-[#0F151D]/12 bg-[#FFF9F6]/60 text-sm font-mono focus:outline-none">
                </div>
            </div>

            <div>
                <label for="edit-desc" class="nomu-label text-[#0F151D] block mb-1.5">Deskripsi Program</label>
                <textarea id="edit-desc" name="deskripsi" rows="3" class="w-full px-4 py-3 rounded-2xl border border-[#0F151D]/12 bg-[#FFF9F6]/60 focus:bg-white text-sm focus:outline-none">{{ old('deskripsi', $beasiswa->deskripsi) }}</textarea>
            </div>

            <div>
                <label for="edit-syarat" class="nomu-label text-[#0F151D] block mb-1.5">Persyaratan &amp; Ketentuan</label>
                <textarea id="edit-syarat" name="persyaratan" rows="3" class="w-full px-4 py-3 rounded-2xl border border-[#0F151D]/12 bg-[#FFF9F6]/60 focus:bg-white text-sm focus:outline-none">{{ old('persyaratan', $beasiswa->persyaratan) }}</textarea>
            </div>

            <!-- Bobot Kriteria SAW -->
            <div class="p-5 rounded-[22px] bg-[#E4EDFF]/45 border border-[#526991]/15 space-y-4">
                <div class="flex flex-wrap items-center justify-between gap-2 pb-2 border-b border-[#526991]/15">
                    <div>
                        <span class="nomu-label text-[#526991] block">Matriks Pembobotan</span>
                        <h2 class="text-sm font-extrabold text-[#0F151D]">Pengaturan Bobot Kriteria SAW (C1–C4)</h2>
                    </div>
                    <span id="total-bobot-pill" class="px-3.5 py-1 rounded-full text-xs font-mono font-extrabold bg-[#E5F3EE] text-[#237C65] tabular-nums">
                        Total: 100%
                    </span>
                </div>

                @error('kriteria')
                    <p class="text-xs text-[#B83209] bg-[#FFEAE3] px-3.5 py-2.5 rounded-xl font-semibold">{{ $message }}</p>
                @enderror

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                    @foreach($beasiswa->kriteria as $crit)
                        <div class="p-4 rounded-2xl bg-white border border-[#0F151D]/8 space-y-2.5">
                            <div class="flex items-center justify-between">
                                <span class="font-bold text-xs text-[#0F151D]">{{ $crit->kode_kriteria }} · {{ $crit->nama_kriteria }}</span>
                            </div>
                            <div class="grid grid-cols-2 gap-2">
                                <div>
                                    <label class="text-[11px] font-semibold text-[#5B6573] block mb-1">Bobot (%)</label>
                                    <input type="number" step="0.01" min="0" max="100" required
                                        name="kriteria[{{ $crit->id }}][bobot]"
                                        value="{{ old("kriteria.{$crit->id}.bobot", (float) $crit->bobot) }}"
                                        data-bobot-input
                                        class="w-full px-3 py-2 rounded-xl border border-[#0F151D]/12 bg-[#FFF9F6] text-xs font-mono font-bold focus:border-[#FF7448] focus:outline-none">
                                </div>
                                <div>
                                    <label class="text-[11px] font-semibold text-[#5B6573] block mb-1">Sifat</label>
                                    <select name="kriteria[{{ $crit->id }}][sifat]" class="w-full px-3 py-2 rounded-xl border border-[#0F151D]/12 bg-[#FFF9F6] text-xs font-semibold focus:outline-none">
                                        <option value="benefit" {{ old("kriteria.{$crit->id}.sifat", $crit->sifat) === 'benefit' ? 'selected' : '' }}>Benefit (Max)</option>
                                        <option value="cost" {{ old("kriteria.{$crit->id}.sifat", $crit->sifat) === 'cost' ? 'selected' : '' }}>Cost (Min)</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="flex justify-end gap-2.5 pt-4 border-t border-[#0F151D]/8">
                <a href="{{ route('admin.beasiswa.index') }}" class="px-5 py-3 rounded-full bg-[#F1EBE9] hover:bg-[#E4EDFF] text-[#0F151D] text-xs font-bold transition">
                    Batal
                </a>
                <button type="submit" data-motion="pill-press" class="nomu-cta-btn px-7 py-3 rounded-full font-bold text-sm cursor-pointer">
                    Simpan Perubahan Program
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    (function () {
        const inputs = document.querySelectorAll('[data-bobot-input]');
        const pill = document.getElementById('total-bobot-pill');
        function refreshTotal() {
            let sum = 0;
            inputs.forEach((el) => { sum += parseFloat(el.value || '0') || 0; });
            const rounded = Math.round(sum * 100) / 100;
            pill.textContent = 'Total: ' + rounded + '%';
            if (Math.abs(rounded - 100) <= 0.01) {
                pill.className = 'px-3.5 py-1 rounded-full text-xs font-mono font-extrabold bg-[#E5F3EE] text-[#237C65] tabular-nums';
            } else {
                pill.className = 'px-3.5 py-1 rounded-full text-xs font-mono font-extrabold bg-[#FFEAE3] text-[#B83209] tabular-nums';
            }
        }
        inputs.forEach((el) => el.addEventListener('input', refreshTotal));
        refreshTotal();
    })();
</script>
@endsection
