@props(['school'])

<span {{ $attributes->merge(['class' => 'flex h-10 w-10 shrink-0 items-center justify-center overflow-hidden rounded-lg border border-gray-200 bg-white text-xs font-semibold text-navy-900']) }} aria-hidden="true">
    @if ($school->logo_path)
        <img src="{{ $school->logoUrl() }}" alt="" loading="lazy" class="h-full w-full object-contain p-0.5">
    @else
        {{ \Illuminate\Support\Str::of($school->name)->explode(' ')->map(fn ($w) => mb_substr($w, 0, 1))->take(2)->implode('') }}
    @endif
</span>
