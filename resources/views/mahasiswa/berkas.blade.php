@extends('layouts.app')

@section('title', 'Kelola Berkas Pengajuan')

@section('content')
<div class="max-w-4xl mx-auto my-4">
    <div data-motion="hero-item" class="mb-6 flex flex-col sm:flex-row sm:items-end justify-between gap-4">
        <div>
            <a href="{{ route('mahasiswa.dashboard') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-[#3C1950] hover:underline mb-3">
                <svg class="size-3.5" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m12 19-7-7 7-7"/><path d="M19 12H5"/></svg>
                <span>Balik ke <em>Dashboard</em></span>
            </a>
            <h1 class="font-display text-2xl font-bold text-[#3C1950]"><em>Upload</em> Berkas Persyaratan</h1>
            <p class="text-xs text-[#5B5366] mt-1">Program: <strong class="text-[#16121C]">{{ $pengajuan->beasiswa->nama_program }}</strong></p>
        </div>
        <div class="px-4 py-2 rounded-xl bg-[#3C1950] text-[#FCFBF7] border border-[#3C1950] shadow-[3px_3px_0_#FFEB55]">
            <span class="text-[11px] font-semibold text-[#FCFBF7]/75 block">No. Pendaftaran</span>
            <span class="font-mono font-extrabold text-sm text-[#FFEB55]">{{ $pengajuan->nomor_pendaftaran }}</span>
        </div>
    </div>

    <!-- Upload Form -->
    <div data-motion="hero-item" class="ws-panel p-5 sm:p-6 mb-6">
        <h2 class="font-display text-base font-bold text-[#3C1950] mb-4"><em>Upload</em> Dokumen Baru</h2>

        <form action="{{ route('mahasiswa.berkas.upload', $pengajuan->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="doc-type" class="block text-xs font-bold text-[#3C1950] mb-1.5">Jenis Dokumen</label>
                    <select id="doc-type" name="nama_dokumen" required class="ws-input px-3.5 py-2.5 text-sm">
                        @foreach($dokumenWajib as $dok)
                            <option value="{{ $dok }}" {{ old('nama_dokumen') === $dok ? 'selected' : '' }}>{{ $dok }}</option>
                        @endforeach
                    </select>
                    @error('nama_dokumen')
                        <p class="text-xs text-[#D9381E] mt-1.5 font-semibold">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="doc-file" class="block text-xs font-bold text-[#3C1950] mb-1.5">Pilih <em>File</em> (PDF / JPG / PNG · Maks. 3 MB)</label>
                    <input id="doc-file" type="file" name="file" required accept=".pdf,.jpg,.jpeg,.png" onchange="previewUploadFile(this)" class="ws-input px-3 py-1.5 text-sm file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-extrabold file:bg-[#3C1950] file:text-[#FFEB55] hover:file:bg-[#220D30] cursor-pointer">
                    @error('file')
                        <p class="text-xs text-[#D9381E] mt-1.5 font-semibold">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Live Client Format Detection & Preview -->
            <div id="file-preview-box" class="hidden p-3.5 rounded-xl bg-[#FCFBF7] border border-[#3C1950]/16 flex items-center justify-between gap-4">
                <div class="flex items-center gap-3 min-w-0">
                    <img id="file-preview-thumb" src="" alt="Preview gambar" class="hidden size-12 rounded-lg object-cover border border-[#3C1950]/15 shrink-0">
                    <div id="file-preview-icon" class="size-12 rounded-lg bg-[#F2EBF7] text-[#3C1950] flex items-center justify-center shrink-0">
                        <svg class="size-5" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true"><path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z"/><polyline points="14 2 14 8 20 8"/></svg>
                    </div>
                    <div class="min-w-0">
                        <div class="flex items-center gap-2 mb-0.5">
                            <span id="file-preview-badge" class="px-2 py-0.5 rounded-md text-[10px] font-mono font-bold uppercase">PDF</span>
                            <span id="file-preview-size" class="text-xs font-mono text-[#5B5366] tabular-nums">0 KB</span>
                        </div>
                        <p id="file-preview-name" class="text-xs font-bold text-[#16121C] truncate">nama-file.pdf</p>
                        <p id="file-preview-warn" class="hidden text-[11px] font-semibold text-[#D9381E] mt-0.5"></p>
                    </div>
                </div>
            </div>

            <div class="flex justify-end pt-1">
                <button type="submit" class="ws-btn-primary px-5 py-2.5 font-extrabold text-xs cursor-pointer inline-flex items-center gap-2">
                    <svg class="size-4" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" x2="12" y1="3" y2="15"/></svg>
                    <span><em>Upload</em> Dokumen</span>
                </button>
            </div>
        </form>
    </div>

    <!-- Uploaded List -->
    <div data-motion="reveal" class="ws-panel overflow-hidden mb-6">
        <div class="p-5 sm:p-6 border-b border-[#3C1950]/12">
            <h2 class="font-display text-base font-bold text-[#3C1950]">Dokumen yang Sudah Di-<em>upload</em></h2>
        </div>

        <div class="divide-y divide-[#3C1950]/8">
            @forelse($pengajuan->berkas as $b)
                <div class="p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4 hover:bg-[#FCFBF7] transition">
                    <div class="flex items-start gap-3.5">
                        @php $isImg = in_array(strtolower((string) $b->file_type), ['png', 'jpg', 'jpeg']); @endphp
                        @if($isImg)
                            <a href="{{ route('berkas.lihat', $b->id) }}" target="_blank" class="size-11 rounded-lg overflow-hidden border border-[#3C1950]/15 shrink-0 block">
                                <img src="{{ route('berkas.lihat', $b->id) }}" alt="{{ $b->nama_dokumen }}" class="size-full object-cover">
                            </a>
                        @else
                            <div class="size-11 rounded-lg bg-[#F2EBF7] text-[#3C1950] flex items-center justify-center shrink-0">
                                <svg class="size-5" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z"/><polyline points="14 2 14 8 20 8"/></svg>
                            </div>
                        @endif
                        <div>
                            <div class="flex flex-wrap items-center gap-2">
                                <h3 class="font-bold text-[#16121C] text-sm">{{ $b->nama_dokumen }}</h3>
                                <x-file-badge :type="$b->file_type" :size="$b->file_size" />
                            </div>
                            @if($b->catatan_verifikasi)
                                <p class="text-xs text-[#9B2210] mt-1.5 font-medium bg-[#FDECE9] px-3 py-1 rounded-lg">
                                    Catatan Admin: {{ $b->catatan_verifikasi }}
                                </p>
                            @endif
                        </div>
                    </div>

                    <div class="flex items-center gap-3">
                        @php
                            $bStatus = [
                                'pending' => ['dot' => 'bg-[#5B5366]', 'text' => 'text-[#5B5366]', 'txt' => 'Nunggu dicek'],
                                'valid' => ['dot' => 'bg-[#1B7A5E]', 'text' => 'text-[#1B7A5E]', 'txt' => 'Valid'],
                                'perlu_revisi' => ['dot' => 'bg-[#D9381E]', 'text' => 'text-[#D9381E]', 'txt' => 'Perlu revisi'],
                                'ditolak' => ['dot' => 'bg-[#D9381E]', 'text' => 'text-[#D9381E]', 'txt' => 'Ditolak'],
                            ];
                            $bs = $bStatus[$b->status_verifikasi] ?? ['dot' => 'bg-[#5B5366]', 'text' => 'text-[#5B5366]', 'txt' => '-'];
                        @endphp
                        <span class="inline-flex items-center gap-1.5 text-xs font-bold whitespace-nowrap {{ $bs['text'] }}">
                            <span class="size-1.5 rounded-full {{ $bs['dot'] }}"></span>
                            {{ $bs['txt'] }}
                        </span>

                        <a href="{{ route('berkas.lihat', $b->id) }}" target="_blank" class="text-xs font-bold text-[#3C1950] hover:bg-[#FFEB55] px-3 py-1.5 border border-[#3C1950]/20 rounded-lg bg-white transition whitespace-nowrap">
                            Lihat <em>File</em>
                        </a>
                    </div>
                </div>
            @empty
                <div class="p-8 text-center text-xs text-[#5B5366]">
                    Belum ada dokumen yang di-<em>upload</em>. Pilih jenis dokumen lalu unggah <em>file</em>-mu di atas ya.
                </div>
            @endforelse
        </div>
    </div>

    @if($pengajuan->status_tahap === 'draft')
        <div data-motion="reveal" class="p-5 rounded-2xl bg-[#3C1950] text-[#FCFBF7] border-[1.5px] border-[#3C1950] shadow-[5px_5px_0_#FFEB55] flex flex-col sm:flex-row items-center justify-between gap-4">
            <div>
                <h3 class="font-display font-bold text-[#FFEB55] text-base">Kirim Pengajuan Sekarang</h3>
                <p class="text-xs text-[#FCFBF7]/80 mt-0.5">Pastikan semua dokumen wajib udah lengkap sebelum klik <em>submit</em> ya.</p>
            </div>
            <form action="{{ route('mahasiswa.submit', $pengajuan->id) }}" method="POST">
                @csrf
                <button type="submit" onclick="return confirm('Yakin semua berkas sudah lengkap dan mau dikirim?')" class="ws-btn-primary px-5 py-2.5 font-extrabold text-xs cursor-pointer shrink-0 whitespace-nowrap">
                    Kirim Pengajuan (<em>Submit</em>)
                </button>
            </form>
        </div>
    @endif
</div>

<script>
    function previewUploadFile(input) {
        const box = document.getElementById('file-preview-box');
        const thumb = document.getElementById('file-preview-thumb');
        const icon = document.getElementById('file-preview-icon');
        const badge = document.getElementById('file-preview-badge');
        const nameEl = document.getElementById('file-preview-name');
        const sizeEl = document.getElementById('file-preview-size');
        const warnEl = document.getElementById('file-preview-warn');

        if (!input.files || !input.files[0]) {
            box.classList.add('hidden');
            return;
        }

        const file = input.files[0];
        const ext = (file.name.split('.').pop() || '').toUpperCase();
        const sizeKB = Math.round(file.size / 1024);
        const allowed = ['PDF', 'PNG', 'JPG', 'JPEG'];

        box.classList.remove('hidden');
        nameEl.textContent = file.name;
        sizeEl.textContent = sizeKB >= 1024 ? (sizeKB / 1024).toFixed(2) + ' MB' : sizeKB + ' KB';
        badge.textContent = ext || 'FILE';

        badge.className = 'px-2.5 py-0.5 rounded-md text-[10px] font-mono font-bold uppercase ' + (
            ext === 'PDF' ? 'bg-[#FDECE9] text-[#D9381E]' :
            ext === 'PNG' ? 'bg-[#F2EBF7] text-[#3C1950]' :
            (ext === 'JPG' || ext === 'JPEG') ? 'bg-[#E5F3EE] text-[#1B7A5E]' :
            'bg-[#F5F1EB] text-[#5B5366]'
        );

        if (['PNG', 'JPG', 'JPEG'].includes(ext)) {
            thumb.src = URL.createObjectURL(file);
            thumb.classList.remove('hidden');
            icon.classList.add('hidden');
        } else {
            thumb.classList.add('hidden');
            icon.classList.remove('hidden');
        }

        if (!allowed.includes(ext)) {
            warnEl.textContent = 'Format .' + ext.toLowerCase() + ' tidak didukung. Gunakan PDF, JPG, atau PNG.';
            warnEl.classList.remove('hidden');
        } else if (file.size > 3 * 1024 * 1024) {
            warnEl.textContent = 'Ukuran file melebihi batas maksimal 3 MB.';
            warnEl.classList.remove('hidden');
        } else {
            warnEl.classList.add('hidden');
        }
    }
</script>
@endsection
