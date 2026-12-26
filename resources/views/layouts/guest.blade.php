@php
    $heroImage = \App\Support\WebImage::url(\App\Models\SiteSetting::get('site_background_path'));
    $headline = \App\Models\SiteSetting::getLocalized('hero_headline') ?: __('Discover Your Future School');
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ \App\Models\SiteSetting::getLocalized('site_name', 'Virtual School Expo') }}</title>
    @include('partials.favicon')
    @include('partials.social-meta')
    @include('partials.fonts')

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-white font-sans text-gray-700 antialiased">
    <div class="lg:grid lg:min-h-screen {{ $wide ? 'lg:grid-cols-[minmax(0,2fr)_minmax(0,3fr)]' : 'lg:grid-cols-2' }}">
        <div class="relative isolate hidden overflow-hidden bg-navy-950 lg:block" style="--hero-overlay-opacity: .6;">
            <div class="sticky top-0 flex h-screen flex-col justify-end p-12 xl:p-16">
                @if ($heroImage)
                    <img src="{{ $heroImage }}" alt="" class="absolute inset-0 -z-20 h-full w-full object-cover">
                @else
                    <x-expo-hall class="absolute inset-0 -z-20 h-full w-full" />
                @endif
                <div class="absolute inset-0 -z-10 bg-gradient-to-t from-navy-950 via-navy-950/60 to-navy-950/20"></div>
                <p class="max-w-lg text-balance font-display text-4xl font-medium leading-tight tracking-[-0.01em] text-white xl:text-5xl">{{ $headline }}</p>
            </div>
        </div>

        <div class="flex min-h-screen flex-col px-5 pb-28 pt-5 sm:px-10 lg:pb-10">
            <div class="flex items-center justify-between gap-4">
                <x-brand />
                <x-lang-switcher />
            </div>

            <main class="mx-auto flex w-full flex-1 flex-col justify-center py-10 {{ $wide ? 'max-w-2xl' : 'max-w-md' }}">
                {{ $slot }}
            </main>
        </div>
    </div>
    <x-whatsapp-button />
    <x-dev-sign-in />
</body>
</html>
