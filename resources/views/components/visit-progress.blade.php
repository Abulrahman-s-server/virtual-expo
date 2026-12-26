@props(['total', 'sent' => null])

{{-- How far this visitor has walked. The visited booths are remembered in their own browser. --}}
<div {{ $attributes->merge(['class' => 'items-center gap-3 text-sm text-navy-200']) }}>
    <svg viewBox="0 0 36 36" class="h-9 w-9 shrink-0 -rotate-90" aria-hidden="true">
        <circle cx="18" cy="18" r="15" fill="none" stroke="#2a4066" stroke-width="4" />
        <circle cx="18" cy="18" r="15" fill="none" stroke="#dcb768" stroke-width="4" pathLength="100" stroke-dasharray="0 200" data-visit-ring />
    </svg>
    <p class="leading-tight">
        <span class="block font-semibold text-white" data-visit-count data-template="{{ __(':done of :total booths visited') }}">{{ __(':done of :total booths visited', ['done' => 0, 'total' => $total]) }}</span>
        @if ($sent !== null)
            <span class="block" data-sent-count="{{ $sent }}" data-template="{{ __('CVs sent: :count') }}">{{ __('CVs sent: :count', ['count' => $sent]) }}</span>
        @endif
    </p>
</div>
