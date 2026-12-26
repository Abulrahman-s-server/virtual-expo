@props(['showName' => null])

@php
    $brandLogo = \App\Models\SiteSetting::get('expo_logo_path');
    $brandName = \App\Models\SiteSetting::getLocalized('site_name', 'Virtual School Expo');
    $brandHeight = (int) \App\Models\SiteSetting::get('nav_logo_height', 48);
    $brandShowName = $showName ?? \App\Models\SiteSetting::get('show_site_name_in_nav', true);
@endphp

<span {{ $attributes->merge(['class' => 'flex min-w-0 items-center gap-3 text-navy-900']) }}>
    @if ($brandLogo)
        <img src="{{ \App\Support\WebImage::url($brandLogo) }}" alt="{{ $brandName }}" style="height: {{ $brandHeight }}px;" class="w-auto min-w-0 max-w-full object-contain">
    @else
        <span class="flex shrink-0 items-center justify-center rounded-lg bg-navy-900 font-semibold text-gold-300" style="height: {{ $brandHeight }}px; width: {{ $brandHeight }}px; font-size: {{ max(10, $brandHeight * 0.35) }}px;" aria-hidden="true">VE</span>
    @endif
    @if ($brandShowName)
        <span class="truncate text-base font-semibold">{{ $brandName }}</span>
    @endif
</span>
