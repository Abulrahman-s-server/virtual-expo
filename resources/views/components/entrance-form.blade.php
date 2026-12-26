@props(['kind', 'title', 'subtitle' => null])

<div {{ $attributes->merge(['class' => 'entrance-card mx-auto w-full max-w-xl overflow-hidden rounded-3xl bg-white shadow-lift']) }}>
    <div class="entrance-head flex items-center gap-4 px-6 py-4 sm:gap-6 sm:px-10 sm:py-5 short:!py-2.5">
        <x-entrance-art :kind="$kind" class="h-14 w-[4.375rem] shrink-0 sm:h-16 sm:w-20 short:!h-12 short:!w-[3.75rem]" />
        <div class="min-w-0">
            <h1 class="text-balance font-display text-2xl font-medium leading-tight tracking-[-0.01em] text-white sm:text-3xl">{{ $title }}</h1>
            @if ($subtitle)
                <p class="mt-1 text-navy-100 sm:text-lg short:!text-base">{{ $subtitle }}</p>
            @endif
        </div>
    </div>
    <div class="px-6 pb-6 sm:px-10 sm:pb-8 short:!pb-4">{{ $slot }}</div>
</div>
