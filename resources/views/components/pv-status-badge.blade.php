@props(['status'])

@php
    $isSoumis = $status === \App\Models\DeliberationPv::STATUS_SOUMIS || $status === 'soumis';
@endphp

@if($isSoumis)
    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-[12px] font-medium bg-[#E0F2FE] text-[#0369A1]">
        <span class="w-1.5 h-1.5 rounded-full bg-[#0284C7]"></span>
        Soumis
    </span>
@else
    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-[12px] font-medium bg-[#A7F3D0]/60 text-[#065F46]">
        <span class="w-1.5 h-1.5 rounded-full bg-[#059669]"></span>
        Archivé
    </span>
@endif
