@extends('layouts.app')

@section('title', 'Kelola Program Beasiswa')

@section('content')
<div data-motion="hero-item" class="mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
    <div>
        <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#5B6573] hover:text-[#FF7448] transition mb-2">
            <svg class="size-3.5" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="m12 19-7-7 7-7"/><path d="M19 12H5"/></svg>
            <span>Balik ke <em>Dashboard</em> Admin</span>
        </a>
        <h1 class="text-2xl font-extrabold text-[#0F151D]">Kelola Program Beasiswa</h1>
        <p class="text-xs text-[#5B6573] mt-0.5">Atur kuota, <em>deadline</em>, status buka/tutup, dan bobot kriteria SAW per program.</p>
    </div>

    <a href="{{ route('admin.beasiswa.create') }}" class="ws-btn-primary px-4 py-2.5 text-xs font-bold inline-flex items-center gap-1.5 shrink-0">
        <svg class="size-3.5" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><line x1="12" x2="12" y1="5" y2="19"/><line x1="5" x2="19" y1="12" y2="12"/></svg>
        <span>Tambah Program</span>
    </a>
</div>

<div data-motion="reveal" class="ws-panel overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-[#FAF7F5] text-[11px] font-mono uppercase tracking-wider text-[#5B6573] border-b border-[#0F151D]/8">
                <tr>
                    <th class="px-5 py-3">Program Beasiswa</th>
                    <th class="px-5 py-3">Kategori</th>
                    <th class="px-5 py-3 text-center">Kuota</th>
                    <th class="px-5 py-3 text-center">Min IPK</th>
                    <th class="px-5 py-3 text-center">Pelamar</th>
                    <th class="px-5 py-3"><em>Deadline</em></th>
                    <th class="px-5 py-3 text-center">Status</th>
                    <th class="px-5 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#0F151D]/6">
                @foreach($beasiswas as $b)
                    <tr class="hover:bg-[#FAF7F5]/60 transition">
                        <td class="px-5 py-3.5">
                            <span class="font-bold text-[#0F151D] block">{{ $b->nama_program }}</span>
                            <span class="text-xs text-[#5B6573]">{{ $b->penyelenggara }}</span>
                        </td>
                        <td class="px-5 py-3.5 text-xs text-[#0F151D]">{{ $b->kategori }}</td>
                        <td class="px-5 py-3.5 text-center font-mono font-bold tabular-nums">
                            @php $kuotaPenuh = ($b->diterima_count ?? 0) >= $b->kuota; @endphp
                            <span class="{{ $kuotaPenuh ? 'text-[#237C65]' : 'text-[#0F151D]' }}">
                                {{ $b->diterima_count ?? 0 }}/{{ $b->kuota }}
                            </span>
                            @if($kuotaPenuh)
                                <span class="block text-[10px] font-sans font-bold text-[#237C65]">Penuh</span>
                            @endif
                        </td>
                        <td class="px-5 py-3.5 text-center font-mono font-bold text-[#FF7448] tabular-nums">{{ number_format($b->ipk_minimal, 2) }}</td>
                        <td class="px-5 py-3.5 text-center font-mono text-xs font-bold text-[#243C61] tabular-nums">
                            {{ $b->pengajuan_count }} orang
                        </td>
                        <td class="px-5 py-3.5 text-xs font-mono tabular-nums">{{ $b->tgl_tutup->format('d M Y') }}</td>
                        <td class="px-5 py-3.5 text-center">
                            <span class="inline-flex items-center gap-1.5 text-xs font-bold uppercase {{ $b->status === 'buka' ? 'text-[#237C65]' : 'text-[#5B6573]' }}">
                                <span class="size-1.5 rounded-full {{ $b->status === 'buka' ? 'bg-[#237C65]' : 'bg-[#5B6573]' }}"></span>
                                {{ $b->status }}
                            </span>
                        </td>
                        <td class="px-5 py-3.5 text-right">
                            <div class="inline-flex flex-wrap items-center justify-end gap-1.5">
                                @if($kuotaPenuh)
                                    <form action="{{ route('admin.beasiswa.tolak-sisa', $b->id) }}" method="POST"
                                        onsubmit="return confirm('Kuota {{ addslashes($b->nama_program) }} sudah penuh. Tetapkan semua sisa kandidat di tahap verifikasi/SAW menjadi tidak lolos?');">
                                        @csrf
                                        <button type="submit" class="px-3 py-1.5 ws-btn bg-[#FFEAE3] hover:bg-[#F13F07] text-[#B83209] hover:text-white border border-[#F13F07]/20 text-xs font-bold cursor-pointer">
                                            Tolak Sisa
                                        </button>
                                    </form>
                                @else
                                    <form action="{{ route('admin.beasiswa.approve-kuota', $b->id) }}" method="POST"
                                        onsubmit="return confirm('Tetapkan pelamar teratas sesuai kuota ({{ $b->kuota }} kursi) untuk {{ addslashes($b->nama_program) }}? Hanya kandidat memenuhi syarat IPK dengan skor SAW yang akan diproses.');">
                                        @csrf
                                        <button type="submit" class="px-3 py-1.5 ws-btn bg-[#E5F3EE] hover:bg-[#237C65] text-[#237C65] hover:text-white border border-[#237C65]/20 text-xs font-bold cursor-pointer">
                                            Tetapkan <em>Top</em> Kuota
                                        </button>
                                    </form>
                                @endif

                                <a href="{{ route('admin.beasiswa.edit', $b->id) }}" class="inline-block px-3 py-1.5 ws-btn bg-[#0F151D] hover:bg-[#FF7448] text-white text-xs font-bold">
                                    Edit &amp; Bobot
                                </a>

                                <form action="{{ route('admin.beasiswa.destroy', $b->id) }}" method="POST"
                                    onsubmit="return confirm('Yakin ingin menghapus program {{ addslashes($b->nama_program) }}? Program yang sudah punya pelamar tidak bisa dihapus.');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-3 py-1.5 ws-btn bg-white border border-[#F13F07]/25 hover:bg-[#FFEAE3] text-[#B83209] text-xs font-bold cursor-pointer">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    @if($beasiswas->hasPages())
        <div class="p-4 border-t border-[#0F151D]/8">
            {{ $beasiswas->links() }}
        </div>
    @endif
</div>
@endsection
