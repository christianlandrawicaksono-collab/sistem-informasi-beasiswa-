@extends('layouts.app')

@section('title', 'Edit Beasiswa & Bobot SAW')

@section('content')
<div class="max-w-3xl mx-auto my-4">
    <div data-motion="hero-item" class="mb-6">
        <a href="{{ route('admin.beasiswa.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#5B6573] hover:text-[#FF7448] transition mb-3">
            <svg class="size-3.5" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="m12 19-7-7 7-7"/><path d="M19 12H5"/></svg>
            <span>Balik ke Daftar Beasiswa</span>
        </a>
        <h1 class="text-2xl font-extrabold text-[#0F151D]">Edit Program &amp; Bobot SAW</h1>
        <p class="text-xs text-[#5B6573] mt-1">Ubah kuota, status buka/tutup, syarat IPK minimal, atau komposisi bobot C1–C4 (total harus pas 100%).</p>
    </div>

    <div data-motion="hero-item" class="ws-panel p-6 sm:p-7">
        <form action="{{ route('admin.beasiswa.update', $beasiswa->id) }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label for="edit-nama" class="block text-xs font-bold text-[#0F151D] mb-1.5">Nama Program Beasiswa</label>
                <input id="edit-nama" type="text" name="nama_program" required value="{{ old('nama_program', $beasiswa->nama_program) }}" class="ws-input px-3.5 py-2.5 text-sm">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label for="edit-kat" class="block text-xs font-bold text-[#0F151D] mb-1.5">Kategori</label>
                    <select id="edit-kat" name="kategori" required class="ws-input px-3.5 py-2.5 text-sm">
                        <option value="Prestasi Akademik" {{ old('kategori', $beasiswa->kategori) === 'Prestasi Akademik' ? 'selected' : '' }}>Prestasi Akademik</option>
                        <option value="Bantuan Ekonomi" {{ old('kategori', $beasiswa->kategori) === 'Bantuan Ekonomi' ? 'selected' : '' }}>Bantuan Ekonomi</option>
                        <option value="Eksternal" {{ old('kategori', $beasiswa->kategori) === 'Eksternal' ? 'selected' : '' }}>Eksternal</option>
                    </select>
                </div>
                <div>
                    <label for="edit-penyelenggara" class="block text-xs font-bold text-[#0F151D] mb-1.5">Penyelenggara</label>
                    <input id="edit-penyelenggara" type="text" name="penyelenggara" required value="{{ old('penyelenggara', $beasiswa->penyelenggara) }}" class="ws-input px-3.5 py-2.5 text-sm">
                </div>
                <div>
                    <label for="edit-status" class="block text-xs font-bold text-[#0F151D] mb-1.5">Status Pendaftaran</label>
                    <select id="edit-status" name="status" required class="ws-input px-3.5 py-2.5 text-sm font-bold">
                        <option value="buka" {{ old('status', $beasiswa->status) === 'buka' ? 'selected' : '' }}>Buka (Aktif)</option>
                        <option value="tutup" {{ old('status', $beasiswa->status) === 'tutup' ? 'selected' : '' }}>Tutup</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
                <div>
                    <label for="edit-kuota" class="block text-xs font-bold text-[#0F151D] mb-1.5">Kuota</label>
                    <input id="edit-kuota" type="number" name="kuota" required min="1" value="{{ old('kuota', $beasiswa->kuota) }}" class="ws-input px-3.5 py-2.5 text-sm font-mono">
                </div>
                <div>
                    <label for="edit-ipk" class="block text-xs font-bold text-[#0F151D] mb-1.5">Minimal IPK</label>
                    <input id="edit-ipk" type="number" step="0.01" name="ipk_minimal" required min="0" max="4.00" value="{{ old('ipk_minimal', $beasiswa->ipk_minimal) }}" class="ws-input px-3.5 py-2.5 text-sm font-mono">
                </div>
                <div>
                    <label for="edit-buka" class="block text-xs font-bold text-[#0F151D] mb-1.5">Tanggal Buka</label>
                    <input id="edit-buka" type="date" name="tgl_buka" required value="{{ old('tgl_buka', $beasiswa->tgl_buka->toDateString()) }}" class="ws-input px-3.5 py-2.5 text-sm font-mono">
                </div>
                <div>
                    <label for="edit-tutup" class="block text-xs font-bold text-[#0F151D] mb-1.5"><em>Deadline</em></label>
                    <input id="edit-tutup" type="date" name="tgl_tutup" required value="{{ old('tgl_tutup', $beasiswa->tgl_tutup->toDateString()) }}" class="ws-input px-3.5 py-2.5 text-sm font-mono">
                </div>
            </div>

            <div>
                <label for="edit-desc" class="block text-xs font-bold text-[#0F151D] mb-1.5">Deskripsi Program</label>
                <textarea id="edit-desc" name="deskripsi" rows="3" class="ws-input px-3.5 py-2.5 text-sm">{{ old('deskripsi', $beasiswa->deskripsi) }}</textarea>
            </div>

            <div>
                <label for="edit-syarat" class="block text-xs font-bold text-[#0F151D] mb-1.5">Syarat &amp; Ketentuan</label>
                <textarea id="edit-syarat" name="persyaratan" rows="3" class="ws-input px-3.5 py-2.5 text-sm">{{ old('persyaratan', $beasiswa->persyaratan) }}</textarea>
            </div>

            <!-- Bobot Kriteria SAW -->
            <div class="p-4 sm:p-5 rounded-xl bg-[#FAF7F5] border border-[#0F151D]/10 space-y-4">
                <div class="flex flex-wrap items-center justify-between gap-2 pb-2 border-b border-[#0F151D]/8">
                    <div>
                        <h2 class="text-sm font-extrabold text-[#0F151D]">Atur Bobot Kriteria SAW (C1–C4)</h2>
                        <p class="text-[11px] text-[#5B6573]">Pastikan total persentasenya tepat 100% ya.</p>
                    </div>
                    <span id="total-bobot-pill" class="px-3 py-1 rounded-md text-xs font-mono font-extrabold bg-[#E5F3EE] text-[#237C65] tabular-nums">
                        Total: 100%
                    </span>
                </div>

                @error('kriteria')
                    <p class="text-xs text-[#B83209] bg-[#FFEAE3] px-3.5 py-2 rounded-lg font-semibold">{{ $message }}</p>
                @enderror

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    @foreach($beasiswa->kriteria as $crit)
                        <div class="p-3.5 rounded-xl bg-white border border-[#0F151D]/8 space-y-2">
                            <span class="font-bold text-xs text-[#0F151D] block">{{ $crit->kode_kriteria }} · {{ $crit->nama_kriteria }}</span>
                            <div class="grid grid-cols-2 gap-2">
                                <div>
                                    <label class="text-[11px] font-semibold text-[#5B6573] block mb-1">Bobot (%)</label>
                                    <input type="number" step="0.01" min="0" max="100" required
                                        name="kriteria[{{ $crit->id }}][bobot]"
                                        value="{{ old("kriteria.{$crit->id}.bobot", (float) $crit->bobot) }}"
                                        data-bobot-input
                                        class="ws-input px-2.5 py-1.5 text-xs font-mono font-bold">
                                </div>
                                <div>
                                    <label class="text-[11px] font-semibold text-[#5B6573] block mb-1">Sifat</label>
                                    <select name="kriteria[{{ $crit->id }}][sifat]" class="ws-input px-2.5 py-1.5 text-xs font-semibold">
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
                <a href="{{ route('admin.beasiswa.index') }}" class="px-4 py-2.5 ws-btn bg-[#FAF7F5] border border-[#0F151D]/12 hover:bg-[#E4EDFF] text-[#0F151D] text-xs font-bold">
                    Batal
                </a>
                <button type="submit" class="ws-btn-primary px-6 py-2.5 font-bold text-sm cursor-pointer">
                    Simpan Perubahan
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
                pill.className = 'px-3 py-1 rounded-md text-xs font-mono font-extrabold bg-[#E5F3EE] text-[#237C65] tabular-nums';
            } else {
                pill.className = 'px-3 py-1 rounded-md text-xs font-mono font-extrabold bg-[#FFEAE3] text-[#B83209] tabular-nums';
            }
        }
        inputs.forEach((el) => el.addEventListener('input', refreshTotal));
        refreshTotal();
    })();
</script>
@endsection
