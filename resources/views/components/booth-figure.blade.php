@props(['school', 'boothSettings' => [], 'pathId'])

@php
    $logoStyle = 'top:'.($boothSettings['booth_logo_y'] ?? 71.5).'%; left:'.($boothSettings['booth_logo_x'] ?? 50).'%; width:'.($boothSettings['booth_logo_width'] ?? 48).'%;';
    $logoHeight = $boothSettings['booth_logo_max_height'] ?? 13;
    $initials = \Illuminate\Support\Str::of($school->name)->explode(' ')->map(fn ($w) => mb_substr($w, 0, 1))->take(2)->implode('');
@endphp

<span {{ $attributes->merge(['class' => 'booth-stand booth-frame block']) }}>
    @if (! empty($boothSettings['booth_template_path']))
        <img src="{{ \App\Support\WebImage::url($boothSettings['booth_template_path']) }}" class="booth-template-img" alt="" loading="lazy">
    @else
        <x-booth-placeholder-svg class="booth-template-svg" />
    @endif

    @if ($school->logo_path)
        <img src="{{ $school->logoUrl() }}" alt="" loading="lazy" class="booth-logo" style="{{ $logoStyle }} max-height:{{ $logoHeight }}%;">
    @else
        <span class="booth-logo-placeholder" style="{{ $logoStyle }} height:{{ $logoHeight }}%; font-size: clamp(1rem, 3vw, 2.25rem);" aria-hidden="true">{{ $initials }}</span>
    @endif

    <x-booth-name-svg :name="$school->name" :path-id="$pathId" :curve="$boothSettings['booth_name_curve'] ?? 120"
        :x="$boothSettings['booth_name_x'] ?? 50" :y="$boothSettings['booth_name_y'] ?? 7.3" />
</span>
