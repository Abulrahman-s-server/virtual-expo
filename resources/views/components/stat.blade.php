@props(['label', 'value', 'href' => null])

@php $tag = $href ? 'a' : 'div'; @endphp

<{{ $tag }} @if ($href) href="{{ $href }}" @endif {{ $attributes->merge(['class' => 'block bg-white px-6 py-5'.($href ? ' transition-colors hover:bg-gray-50' : '')]) }}>
    <span class="block text-sm font-medium text-gray-600">{{ $label }}</span>
    <span class="mt-1 block text-3xl font-semibold tabular-nums text-navy-900">{{ $value }}</span>
    @if ($slot->isNotEmpty())
        <span class="mt-1 block text-sm text-gray-500">{{ $slot }}</span>
    @endif
</{{ $tag }}>
