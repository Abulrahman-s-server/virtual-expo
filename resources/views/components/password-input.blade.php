<div class="relative" x-data="{ shown: false }">
    <input type="password" :type="shown ? 'text' : 'password'" {{ $attributes->merge(['class' => 'field w-full !pe-14']) }}>
    <button type="button" @click="shown = ! shown" :aria-pressed="shown" aria-label="{{ __('Show password') }}" title="{{ __('Show password') }}"
            class="absolute inset-y-0 end-0 flex w-14 items-center justify-center rounded-lg text-gray-600 hover:text-navy-900">
        <x-icon name="eye" class="h-6 w-6" x-show="! shown" />
        <x-icon name="eye-off" class="h-6 w-6" x-show="shown" x-cloak />
    </button>
</div>
