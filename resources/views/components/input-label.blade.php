@props(['value' => null])

<label {{ $attributes->merge(['class' => 'field-label']) }}>
    {{ $value ?? $slot }}
</label>
