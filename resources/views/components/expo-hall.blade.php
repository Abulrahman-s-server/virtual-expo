{{-- The expo hall, drawn in one-point perspective. Used until a photo is uploaded. --}}
@php
    $vx = 800;
    $vy = 400;
@endphp

<svg viewBox="0 0 1600 900" preserveAspectRatio="xMidYMid slice" aria-hidden="true" {{ $attributes }}>
    <defs>
        <linearGradient id="hallCeiling" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#1b2c4c" /><stop offset="1" stop-color="#35507c" /></linearGradient>
        <linearGradient id="hallFloor" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#6b87b2" /><stop offset="1" stop-color="#1b2c4c" /></linearGradient>
        <linearGradient id="hallCounter" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#ffffff" /><stop offset="1" stop-color="#d9e2ef" /></linearGradient>
        <radialGradient id="hallGlow"><stop offset="0" stop-color="#ecd193" stop-opacity=".75" /><stop offset="1" stop-color="#ecd193" stop-opacity="0" /></radialGradient>
        <radialGradient id="hallWindow"><stop offset="0" stop-color="#ffffff" /><stop offset="1" stop-color="#c9d5e8" /></radialGradient>
    </defs>
    <path d="M0 0H1600V400H0z" fill="url(#hallCeiling)" />
    <path d="M0 400H1600V900H0z" fill="url(#hallFloor)" />
    <path d="M690 330h220v110H690z" fill="url(#hallWindow)" />
    <path d="M727 330v110M763 330v110M800 330v110M837 330v110M873 330v110" stroke="#9db2d1" stroke-width="2" />
    <path d="M330 0 762 332h8L380 0zM1270 0 838 332h-8L1220 0z" fill="#ecd193" opacity=".85" />
    <path d="M690 440 100 900h420l208-460zM910 440l590 460h-420L872 440z" fill="#fff" opacity=".06" />
    @foreach ([7, 4.6, 3.1, 2.1, 1.42] as $z)
        @foreach ([-1, 1] as $side)
            @php
                $s = 1 / $z;
                $x = $vx + $side * 930 * $s;
                $w = 460 * $s;
                $floor = $vy + 560 * $s;
                $h = 760 * $s;
                $left = $x - $w / 2;
            @endphp
            <ellipse cx="{{ $x }}" cy="{{ $floor }}" rx="{{ $w * 0.75 }}" ry="{{ $w * 0.16 }}" fill="url(#hallGlow)" />
            <g>
                <rect x="{{ $left }}" y="{{ $floor - $h }}" width="{{ $w }}" height="{{ $h }}" rx="{{ $w * 0.03 }}" fill="#12203c" />
                <rect x="{{ $left + $w * 0.12 }}" y="{{ $floor - $h * 0.74 }}" width="{{ $w * 0.76 }}" height="{{ $h * 0.7 }}" fill="#1b2c4c" />
                <path d="M{{ $left + $w * 0.12 }} {{ $floor - $h * 0.05 }}V{{ $floor - $h * 0.6 }}Q{{ $left + $w * 0.3 }} {{ $floor - $h * 0.45 }} {{ $left + $w * 0.34 }} {{ $floor - $h * 0.05 }}zM{{ $left + $w * 0.88 }} {{ $floor - $h * 0.05 }}V{{ $floor - $h * 0.6 }}Q{{ $left + $w * 0.7 }} {{ $floor - $h * 0.45 }} {{ $left + $w * 0.66 }} {{ $floor - $h * 0.05 }}z" fill="#e6ecf5" stroke="#dcb768" stroke-width="{{ $w * 0.012 }}" />
                <rect x="{{ $left - $w * 0.04 }}" y="{{ $floor - $h }}" width="{{ $w * 1.08 }}" height="{{ $h * 0.2 }}" rx="{{ $w * 0.03 }}" fill="url(#hallCounter)" stroke="#dcb768" stroke-width="{{ $w * 0.014 }}" />
                <rect x="{{ $left + $w * 0.06 }}" y="{{ $floor - $h * 0.33 }}" width="{{ $w * 0.88 }}" height="{{ $h * 0.33 }}" rx="{{ $w * 0.05 }}" fill="#12203c" stroke="#dcb768" stroke-width="{{ $w * 0.012 }}" />
                <rect x="{{ $left + $w * 0.17 }}" y="{{ $floor - $h * 0.27 }}" width="{{ $w * 0.66 }}" height="{{ $h * 0.21 }}" rx="{{ $w * 0.03 }}" fill="url(#hallCounter)" />
            </g>
        @endforeach
    @endforeach
</svg>
