@props(['title' => null])

{{-- The front door of the expo: sign-in and registration happen inside the hall. --}}
@php
    $heroImage = \App\Support\WebImage::url(\App\Models\SiteSetting::get('site_background_path'));
    $siteName = \App\Models\SiteSetting::getLocalized('site_name', 'Virtual School Expo');
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ? $title.' — ' : '' }}{{ $siteName }}</title>
    @include('partials.favicon')
    @include('partials.social-meta')
    @include('partials.fonts')

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body {{ $attributes->merge(['class' => 'entrance bg-navy-950 font-sans text-gray-700 antialiased', 'data-step' => 'form']) }}>
    <div class="fixed inset-0 -z-10 overflow-hidden" aria-hidden="true">
        <div class="entrance-hall absolute inset-0">
            @if ($heroImage)
                <img src="{{ $heroImage }}" alt="" fetchpriority="high" class="h-full w-full object-cover">
            @else
                <x-expo-hall class="h-full w-full" />
            @endif
        </div>
        <div class="entrance-shade absolute inset-0"></div>
    </div>

    <div class="flex min-h-svh flex-col">
        <header class="flex items-center justify-between gap-4 px-4 py-3 sm:px-8 sm:py-5 short:!py-2.5">
            <a href="{{ route('login') }}" class="min-w-0 rounded-xl bg-white px-3 py-1.5 shadow-lift"><x-brand /></a>
            <x-lang-switcher />
        </header>

        <main class="mx-auto flex w-full max-w-6xl flex-1 flex-col justify-center px-4 pb-20 pt-1 sm:px-8 sm:pb-8 short:sm:!pb-3">
            {{ $slot }}
        </main>
    </div>
    <x-whatsapp-button />
    <x-dev-sign-in />
</body>
</html>
