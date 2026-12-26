@props(['kind'])

{{-- A few plain gold shapes; the card around them carries the hall's look. --}}
@php $gold = 'gold-'.\Illuminate\Support\Str::random(6); @endphp

<svg viewBox="0 0 120 96" fill="url(#{{ $gold }})" aria-hidden="true" {{ $attributes }}>
    <defs>
        <linearGradient id="{{ $gold }}" gradientUnits="userSpaceOnUse" x1="20" y1="8" x2="100" y2="92"><stop stop-color="#fbe9bd" /><stop offset="1" stop-color="#d0a555" /></linearGradient>
    </defs>

    @if ($kind === 'school')
        {{-- Flag, gabled hall with a door, and two wings with windows --}}
        <path d="M58 6a2 2 0 012-2h17a1.500 1.500 0 011.200 2.400L75 10.500l3.200 4.100A1.500 1.500 0 0177 17H62v9.500l22 14.300a4 4 0 012 3.400V88H70V72a10 10 0 00-20 0v16H34V44.200a4 4 0 012-3.400l22-14.300z" />
        <path fill-rule="evenodd" d="M10 52h20v36H10a4 4 0 01-4-4V56a4 4 0 014-4zm4 10v12h9V62zM90 52h20a4 4 0 014 4v28a4 4 0 01-4 4H90zm7 10v12h9V62z" />
    @else
        <path d="M57.500 15.900a6 6 0 015 0L110 37.300a3 3 0 010 5.400L62.500 64.100a6 6 0 01-5 0L10 42.700a3 3 0 010-5.400z" />
        <path d="M30 58l25 11.300a12 12 0 0010 0L90 58v14c0 8-14 14-30 14s-30-6-30-14z" />
        <path d="M104 48v24" fill="none" stroke="url(#{{ $gold }})" stroke-width="4" stroke-linecap="round" />
        <circle cx="104" cy="77" r="5" />
    @endif
</svg>
