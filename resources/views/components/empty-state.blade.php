@props([
    'title' => 'Aucun procès-verbal trouvé',
    'message' => 'Aucun document ne correspond aux filtres sélectionnés.',
    'actionUrl' => null,
    'actionText' => null,
])

<div class="w-full py-12 px-6 flex flex-col items-center justify-center text-center bg-slate-50/60 border border-dashed border-slate-200 rounded-2xl">
    <div class="w-11 h-11 rounded-xl bg-white border border-slate-200 flex items-center justify-center mb-3 text-[#1438B8] shadow-2xs">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
        </svg>
    </div>
    <h3 class="text-[16px] font-semibold text-slate-900 mb-1">{{ $title }}</h3>
    <p class="text-[13px] text-slate-500 max-w-sm mb-4">{{ $message }}</p>
    @if($actionUrl && $actionText)
        <a href="{{ $actionUrl }}" class="inline-flex items-center gap-1.5 text-[13px] font-semibold text-[#1438B8] hover:underline">
            <span>{{ $actionText }}</span>
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
            </svg>
        </a>
    @endif
</div>
