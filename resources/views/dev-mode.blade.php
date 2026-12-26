@php
    $heroImage = \App\Support\WebImage::url(\App\Models\SiteSetting::get('site_background_path'));
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="refresh" content="60">

    <title>{{ \App\Models\SiteSetting::getLocalized('site_name', 'Virtual School Expo') }}</title>
    @include('partials.favicon')
    @include('partials.fonts')

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-navy-950 font-sans text-white antialiased">
    <main class="relative isolate flex min-h-screen flex-col items-center justify-center px-6 pb-28 pt-12 text-center" style="--hero-overlay-opacity: .85;">
        @if ($heroImage)
            <img src="{{ $heroImage }}" alt="" class="absolute inset-0 -z-20 h-full w-full object-cover">
        @else
            <x-expo-hall class="absolute inset-0 -z-20 h-full w-full" />
        @endif
        <div class="absolute inset-0 -z-10 bg-navy-950/85"></div>

        <div class="rounded-xl bg-white px-5 py-3"><x-brand :show-name="false" /></div>

        <h1 class="mt-10 max-w-3xl text-balance font-display text-3xl font-medium leading-tight sm:text-5xl">{{ $message }}</h1>

        @if ($endsAt)
            <div class="countdown-wrap mt-12 grid grid-cols-4 divide-x divide-white/20 rtl:divide-x-reverse" data-seconds="{{ max(0, (int) ceil(now()->diffInSeconds($endsAt))) }}">
                @foreach (['days' => __('Days'), 'hours' => __('Hours'), 'minutes' => __('Minutes'), 'seconds' => __('Seconds')] as $unit => $label)
                    <div class="px-4 sm:px-9">
                        <span class="block font-display text-4xl font-medium tabular-nums sm:text-6xl" data-unit="{{ $unit }}">00</span>
                        <span class="mt-2 block text-sm text-navy-200">{{ $label }}</span>
                    </div>
                @endforeach
            </div>
        @endif

        @auth
            <div class="mt-12">
                @if (auth()->user()->isSchool())
                    <a href="{{ route('school.dashboard') }}" class="btn bg-white text-navy-900 hover:bg-navy-100">{{ __('Go to dashboard') }}</a>
                @else
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn border border-white/40 text-white hover:bg-white/10">{{ __('Log out') }}</button>
                    </form>
                @endif
            </div>
        @else
            <a href="{{ route('login', ['as' => 'school']) }}" class="btn mt-12 border border-white/40 text-white hover:bg-white/10">{{ __('School login') }}</a>
        @endauth
    </main>

    @if ($endsAt)
        <script>
            (function () {
                const wrap = document.querySelector('.countdown-wrap');
                if (! wrap) return;

                // Counted from the server's clock, as visitors' own clocks can be wrong.
                const target = performance.now() + wrap.dataset.seconds * 1000;
                const digits = {
                    days: wrap.querySelector('[data-unit="days"]'),
                    hours: wrap.querySelector('[data-unit="hours"]'),
                    minutes: wrap.querySelector('[data-unit="minutes"]'),
                    seconds: wrap.querySelector('[data-unit="seconds"]'),
                };
                const previous = { days: null, hours: null, minutes: null, seconds: null };

                function setDigit(el, value, key) {
                    const text = String(value).padStart(2, '0');
                    if (previous[key] === text) return;
                    previous[key] = text;
                    el.textContent = text;
                    el.classList.remove('countdown-pulse');
                    void el.offsetWidth;
                    el.classList.add('countdown-pulse');
                }

                function tick() {
                    const diff = target - performance.now();

                    if (diff <= 0) {
                        setDigit(digits.days, 0, 'days');
                        setDigit(digits.hours, 0, 'hours');
                        setDigit(digits.minutes, 0, 'minutes');
                        setDigit(digits.seconds, 0, 'seconds');
                        clearInterval(timer);
                        // Spread out, so hundreds of waiting visitors do not all load at once.
                        setTimeout(() => window.location.reload(), 1000 + Math.random() * 9000);
                        return;
                    }

                    setDigit(digits.days, Math.floor(diff / 86400000), 'days');
                    setDigit(digits.hours, Math.floor((diff % 86400000) / 3600000), 'hours');
                    setDigit(digits.minutes, Math.floor((diff % 3600000) / 60000), 'minutes');
                    setDigit(digits.seconds, Math.floor((diff % 60000) / 1000), 'seconds');
                }

                const timer = setInterval(tick, 1000);
                tick();
            })();
        </script>
    @endif
    <x-whatsapp-button />
    <x-dev-sign-in />
</body>
</html>
