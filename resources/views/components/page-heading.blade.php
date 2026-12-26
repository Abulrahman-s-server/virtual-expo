@props(['title', 'subtitle' => null])

<div class="mb-8 flex flex-wrap items-end justify-between gap-4">
    <div class="min-w-0">
        <h1 class="text-balance break-words text-2xl font-semibold tracking-tight text-navy-900 sm:text-3xl">{{ $title }}</h1>
        @if ($subtitle)
            <p class="mt-1.5 text-gray-600">{{ $subtitle }}</p>
        @endif
    </div>
    @if ($slot->isNotEmpty())
        <div class="flex flex-wrap items-center gap-3">{{ $slot }}</div>
    @endif
</div>
