@props(['name', 'label', 'hint' => null, 'checked' => false])

<label class="flex cursor-pointer items-start justify-between gap-6">
    <span class="min-w-0">
        <span class="block text-sm font-semibold text-navy-900">{{ $label }}</span>
        @if ($hint)
            <span class="hint mt-0.5 block">{{ $hint }}</span>
        @endif
    </span>
    <span class="relative mt-0.5 inline-flex shrink-0">
        <input type="checkbox" name="{{ $name }}" value="1" @checked($checked) class="peer sr-only">
        <span class="h-6 w-11 rounded-full bg-gray-300 transition-colors peer-checked:bg-brand-600 peer-focus-visible:outline peer-focus-visible:outline-2 peer-focus-visible:outline-offset-2 peer-focus-visible:outline-brand-500"></span>
        <span class="absolute start-1 top-1 h-4 w-4 rounded-full bg-white shadow transition-transform peer-checked:translate-x-5 rtl:peer-checked:-translate-x-5"></span>
    </span>
</label>
