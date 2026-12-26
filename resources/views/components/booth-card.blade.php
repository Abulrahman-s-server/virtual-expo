@props(['school', 'boothSettings', 'applied' => false])

@php
    $facts = array_filter([
        $school->school_type ? __($school->schoolTypeLabel()) : null,
        $school->programs->isNotEmpty() ? trans_choice('{1} :count program|[2,*] :count programs', $school->programs->count()) : null,
    ]);
@endphp

<button type="button"
    class="booth-card-trigger group flex w-full flex-col rounded-2xl text-center focus-visible:outline-offset-8 focus-visible:outline-gold-300"
    data-modal-target="school-modal-{{ $school->id }}"
    data-booth-search="{{ mb_strtolower($school->name.' '.$school->programs->pluck('title')->implode(' ')) }}"
    data-booth-type-value="{{ $school->school_type }}"
    data-applied="{{ $applied ? 1 : 0 }}"
    aria-haspopup="dialog">
    <x-booth-figure :school="$school" :booth-settings="$boothSettings" :path-id="'booth-name-path-'.$school->id" />

    <span class="relative mt-5 flex w-full flex-1 flex-col items-center">
        <span class="block text-balance break-words font-display text-lg font-medium leading-snug text-white sm:text-2xl">{{ $school->name }}</span>
        @if ($facts)
            <span class="mt-1 block text-sm text-navy-200 sm:text-base">{{ implode(' · ', $facts) }}</span>
        @endif
        <span class="booth-applied mt-2 inline-flex items-center gap-1.5 font-semibold text-emerald-300 {{ $applied ? '' : 'hidden' }}"><x-icon name="check" class="h-5 w-5" />{{ __('CV sent') }}</span>
        <span class="mt-auto pt-4"><span class="inline-flex min-h-[2.75rem] items-center rounded-full border border-gold-300/70 px-5 text-sm font-semibold text-gold-200 transition-colors group-hover:border-gold-300 group-hover:bg-gold-300 group-hover:text-navy-950 sm:px-7 sm:text-base">{{ __('Visit booth') }}</span></span>
    </span>
</button>
