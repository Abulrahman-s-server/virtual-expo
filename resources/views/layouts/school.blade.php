<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Home' }} — {{ \App\Models\SiteSetting::getLocalized('site_name', 'Virtual School Expo') }}</title>
    @include('partials.favicon')
    @include('partials.social-meta')
    @include('partials.fonts')

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
@php
    $isSchool = auth()->user()->isSchool();
    $links = [
        ['school.dashboard', 'Home', 'home'],
        ['school.booth.edit', 'My booth', 'booth'],
        ['school.programs.index', 'Programs', 'list'],
        ['school.gallery.index', 'Photos', 'image'],
        ['school.applications.index', 'CVs', 'file'],
    ];
    $newCvs = $isSchool ? auth()->user()->school?->applications()->whereNull('viewed_at')->count() : 0;
@endphp
<body class="bg-gray-50 font-sans text-gray-700 antialiased {{ $fit ? 'flex min-h-svh flex-col md:h-svh md:min-h-[36rem]' : '' }} {{ $isSchool ? 'has-tab-bar' : '' }}">
    <header class="shrink-0 border-b border-gray-200 bg-white">
        <div class="mx-auto flex min-h-[4rem] max-w-6xl items-center justify-between gap-4 px-4 py-1.5 sm:px-6 lg:px-8">
            <a href="{{ route('home') }}" class="min-w-0"><x-brand /></a>

            <div class="flex shrink-0 items-center gap-1 sm:gap-2">
                <a href="{{ route('home') }}" class="btn btn-secondary !px-3.5 sm:!px-5"><x-icon name="external" class="h-5 w-5" /><span class="hidden sm:inline">{{ $isSchool ? __('View expo') : __('Back to all schools') }}</span><span class="sr-only sm:hidden">{{ __('View expo') }}</span></a>
                @if ($isSchool)
                    <a href="{{ route('profile.edit') }}" class="flex h-11 w-11 items-center justify-center rounded-lg text-navy-900 hover:bg-gray-100" aria-label="{{ __('Your account') }}" title="{{ __('Your account') }}"><x-icon name="user" class="h-6 w-6" /></a>
                @endif
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="flex h-11 w-11 items-center justify-center rounded-lg text-navy-900 hover:bg-gray-100" aria-label="{{ __('Log out') }}" title="{{ __('Log out') }}"><x-icon name="logout" class="h-6 w-6 rtl:-scale-x-100" /></button>
                </form>
            </div>
        </div>
    </header>

    @if ($isSchool)
        {{-- Along the top on a computer, under the thumb on a phone. --}}
        <nav class="fixed inset-x-0 bottom-0 z-30 shrink-0 border-t border-gray-200 bg-white pb-[env(safe-area-inset-bottom)] sm:sticky sm:bottom-auto sm:top-0 sm:border-t-0 sm:bg-navy-900 sm:pb-0" aria-label="Main">
            <div class="mx-auto grid max-w-6xl grid-cols-5 sm:flex sm:gap-2 sm:px-4 lg:px-6">
                @foreach ($links as [$route, $label, $icon])
                    <a href="{{ route($route) }}" @if (request()->routeIs($route)) aria-current="page" @endif
                       class="group relative flex min-h-[4rem] flex-col items-center justify-center gap-1 text-xs font-semibold text-gray-600 transition-colors aria-[current]:text-brand-700 sm:min-h-[3.25rem] sm:flex-row sm:gap-2.5 sm:border-b-[3px] sm:border-transparent sm:px-4 sm:text-base sm:text-navy-200 sm:hover:text-white sm:aria-[current]:border-gold-400 sm:aria-[current]:text-white">
                        <x-icon :name="$icon" class="h-6 w-6 sm:h-5 sm:w-5" />{{ $label }}
                        @if ($route === 'school.applications.index' && $newCvs)
                            <span class="absolute end-3 top-1.5 min-w-[1.25rem] rounded-full bg-red-700 px-1.5 text-center text-xs font-semibold leading-5 text-white sm:static">{{ $newCvs > 99 ? '99+' : $newCvs }}<span class="sr-only"> new</span></span>
                        @endif
                    </a>
                @endforeach
            </div>
        </nav>
    @endif

    <main class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8 {{ $fit ? 'flex min-h-0 w-full flex-1 flex-col pb-[4.75rem] pt-4 sm:pb-20 sm:pt-5' : 'py-8 pb-44 sm:py-10 sm:pb-28' }}">
        @include('partials.flash')

        {{ $slot }}
    </main>
    <x-whatsapp-button />
    <x-dev-sign-in />
</body>
</html>
