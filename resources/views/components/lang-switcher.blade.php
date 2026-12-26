@php
    $currentLocale = app()->getLocale();
@endphp

<div class="inline-flex shrink-0 items-center rounded-lg border border-gray-200 bg-gray-50 p-0.5 text-sm font-semibold" role="group" aria-label="{{ __('Language') }}">
    @foreach (['en' => ['EN', 'English'], 'ar' => ['AR', 'العربية']] as $locale => [$short, $label])
        <a href="{{ route('lang.switch', $locale) }}" lang="{{ $locale }}" aria-label="{{ $label }}"
           @if ($currentLocale === $locale) aria-current="true" @endif
           class="rounded-md px-3 py-1.5 transition-colors {{ $currentLocale === $locale ? 'bg-white text-navy-900 shadow-sm' : 'text-gray-600 hover:text-navy-900' }}">{{ $short }}</a>
    @endforeach
</div>
