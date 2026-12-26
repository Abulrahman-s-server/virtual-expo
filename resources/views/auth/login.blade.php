@php
    // Printed inside an Alpine expression below, so only known values may pass.
    $who = in_array(old('tab', request('as')), ['teacher', 'school'], true) ? old('tab', request('as')) : '';
    $doors = [
        'teacher' => ['label' => __("I'm a teacher"), 'hint' => __('Visit schools and send your CV'),
            'title' => __('Welcome, teacher'), 'action' => route('teacher.login.store'), 'ask' => __('First time here?'), 'register' => route('teacher.register')],
        'school' => ['label' => __("I'm a school"), 'hint' => __('Open your booth and meet teachers'),
            'title' => __('Welcome, school'), 'action' => route('login'), 'ask' => __('First time here?'), 'register' => route('register')],
    ];
@endphp

<x-entrance-layout :title="__('Log in')" :data-step="$who ? 'form' : 'choose'" x-data="entrance('{{ $who }}')" ::data-step="who ? 'form' : 'choose'" @popstate.window="follow()">
    <x-auth-session-status class="mx-auto mb-6 w-full max-w-xl" :status="session('status')" />

    <div x-show="! who" @if ($who) x-cloak @endif class="text-center">
        <h1 class="text-balance font-display text-4xl font-medium leading-tight tracking-[-0.02em] text-white sm:text-5xl lg:text-6xl short:lg:text-5xl">
            {{ __('Welcome to the') }} <span class="text-gold-300">{{ \App\Models\SiteSetting::getLocalized('site_name', 'Virtual School Expo') }}</span>
        </h1>
        <p class="mt-3 text-lg text-white sm:text-xl short:!mt-1.5">{{ __('Who is visiting today?') }}</p>

        <div class="mx-auto mt-7 grid max-w-3xl grid-cols-2 gap-3 sm:gap-7 lg:mt-9 short:!mt-5">
            @foreach ($doors as $key => $door)
                <a href="{{ route('login', ['as' => $key]) }}" @click.prevent="go('{{ $key }}')" data-door="{{ $key }}"
                   class="entrance-door group flex flex-col items-center rounded-3xl px-2.5 pb-5 pt-5 focus-visible:outline-offset-4 focus-visible:outline-gold-300 sm:px-8 sm:pb-8 sm:pt-7 short:!pb-5 short:!pt-4">
                    <x-entrance-art :kind="$key" class="h-auto w-full max-w-[6.5rem] py-3 transition-transform duration-500 group-hover:scale-105 sm:max-w-[10rem] sm:py-6 short:!max-w-[7.5rem] short:!py-3" />
                    <span class="mt-3 text-balance font-display text-xl font-medium text-white sm:mt-5 sm:text-4xl short:!mt-2 short:sm:!text-3xl">{{ $door['label'] }}</span>
                    <span class="mt-1.5 text-balance text-sm leading-snug text-navy-100 sm:text-lg">{{ $door['hint'] }}</span>
                    <span class="mt-auto pt-4 sm:pt-6 short:!pt-3"><span class="flex h-11 w-16 items-center justify-center rounded-full bg-gold-300 text-navy-950 transition-colors group-hover:bg-white sm:h-12 sm:w-20"><x-icon name="arrow" class="h-6 w-6 rtl:rotate-180" /></span></span>
                </a>
            @endforeach
        </div>
    </div>

    @foreach ($doors as $key => $door)
        <x-entrance-form :kind="$key" :title="$door['title']" :subtitle="__('Sign in to visit the expo.')" x-show="who === '{{ $key }}'" :x-cloak="$who !== $key" data-panel="{{ $key }}">
            <x-input-error :messages="$errors->get('registration')" class="mt-6 !text-base" />

            <form method="POST" action="{{ $door['action'] }}" class="mt-6 space-y-5 short:!mt-4 short:!space-y-3">
                @csrf
                <input type="hidden" name="tab" value="{{ $key }}">

                <div>
                    <x-input-label for="{{ $key }}_email" :value="__('Email')" class="!text-base" />
                    <x-text-input id="{{ $key }}_email" class="mt-1.5 h-12 short:!h-11 w-full !text-lg" type="email" name="email" :value="old('tab') === $key ? old('email') : null" required autocomplete="username" dir="ltr" />
                    @if ($who === $key)
                        <x-input-error :messages="$errors->get('email')" class="mt-2 !text-base" />
                    @endif
                </div>

                <div>
                    <x-input-label for="{{ $key }}_password" :value="__('Password')" class="!text-base" />
                    <x-password-input id="{{ $key }}_password" class="mt-1.5 h-12 short:!h-11 !text-lg" name="password" required autocomplete="current-password" />
                    @if ($who === $key)
                        <x-input-error :messages="$errors->get('password')" class="mt-2 !text-base" />
                    @endif
                </div>

                @if ($key === 'school')
                    <label for="remember_me" class="inline-flex min-h-[2.75rem] cursor-pointer items-center gap-3 text-base">
                        <input id="remember_me" type="checkbox" class="h-6 w-6 rounded border-gray-300 text-brand-600 focus:ring-brand-500" name="remember">
                        {{ __('Keep me signed in') }}
                    </label>
                @endif

                <x-primary-button class="btn-lg w-full">{{ __('Log in') }}</x-primary-button>
            </form>

            <div class="mt-4 rounded-2xl bg-navy-50 p-3 text-center text-lg short:!mt-3 short:!py-1.5 short:!text-base text-navy-900">
                {{ $door['ask'] }} <a href="{{ $door['register'] }}" class="link whitespace-nowrap">{{ __('Create an account') }}</a>
            </div>

            <div class="mt-3 flex flex-wrap items-center short:!mt-1 short:text-sm justify-between gap-x-6 gap-y-1 text-gray-600">
                <p>{{ __('Forgot your password? Please contact the administrator to set a new one.') }}</p>
                <a href="{{ route('login') }}" @click.prevent="go('')" class="link inline-flex min-h-[2.75rem] items-center gap-2"><x-icon name="arrow" class="h-5 w-5 rotate-180 rtl:rotate-0" />{{ __('Back') }}</a>
            </div>
        </x-entrance-form>
    @endforeach
</x-entrance-layout>
