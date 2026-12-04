@props(['type' => '', 'size' => null])

@php
    $ext = strtoupper(trim((string) $type));
    $styles = match ($ext) {
        'PDF' => 'bg-[#FFEAE3] text-[#B83209] border-[#F13F07]/15',
        'PNG' => 'bg-[#E4EDFF] text-[#243C61] border-[#526991]/20',
        'JPG', 'JPEG' => 'bg-[#E5F3EE] text-[#237C65] border-[#237C65]/20',
        default => 'bg-[#F1EBE9] text-[#5B6573] border-[#0F151D]/10',
    };
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full border text-[10px] font-mono font-bold tracking-wider uppercase {$styles}"]) }}>
    @if($ext === 'PDF')
        <svg class="size-3 shrink-0" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z"/>
            <polyline points="14 2 14 8 20 8"/>
        </svg>
    @else
        <svg class="size-3 shrink-0" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <rect width="18" height="18" x="3" y="3" rx="2" ry="2"/>
            <circle cx="9" cy="9" r="2"/>
            <path d="m21 15-3.086-3.086a2 2 0 0 0-2.828 0L6 21"/>
        </svg>
    @endif
    <span>{{ $ext ?: 'FILE' }}</span>
    @if(!is_null($size))
        <span class="opacity-70 font-normal">· {{ $size }} KB</span>
    @endif
</span>
