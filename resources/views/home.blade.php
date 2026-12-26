@php
    $siteName = $content['site_name'] ?: 'Virtual School Expo';
    $heroImage = \App\Support\WebImage::url($content['site_background_path'] ?? null);
    $types = $schools->pluck('school_type')->filter()->unique();
    $isTeacher = (bool) auth()->user()?->isTeacher();
    $sentCount = $schools->whereIn('id', $existingApplications->keys())->count();
    $navLinks = ['#top' => __('Home'), '#schools' => __('Schools'), '#about' => __('About'), '#contact' => __('Contact')];
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $siteName }}</title>
    <meta name="description" content="{{ $content['hero_description'] ?? '' }}">
    @include('partials.favicon')
    @include('partials.social-meta')
    @include('partials.fonts')

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-white font-sans text-gray-700 antialiased">
    <a href="#schools" class="btn btn-primary fixed start-4 top-4 z-50 -translate-y-24 focus:translate-y-0">{{ __('Skip to school booths') }}</a>

    <header class="sticky top-0 z-40 border-b border-gray-200 bg-white" x-data="{ open: false }" @keydown.escape="open = false">
        <div class="mx-auto flex min-h-[4.5rem] max-w-7xl items-center justify-between gap-4 px-4 py-2 sm:px-6 lg:px-8">
            <a href="#top" class="min-w-0"><x-brand /></a>

            <nav class="hidden items-center gap-1 lg:flex" aria-label="{{ __('Main menu') }}">
                @foreach ($navLinks as $href => $label)
                    <a href="{{ $href }}" class="rounded-lg px-3.5 py-2.5 text-sm font-semibold text-gray-700 transition-colors hover:bg-gray-100 hover:text-navy-900">{{ $label }}</a>
                @endforeach
            </nav>

            <div class="flex shrink-0 items-center gap-2">
                <div class="hidden sm:block"><x-lang-switcher /></div>
                @auth
                    @php
                        $navUser = auth()->user();
                        $dashboardRoute = match (true) {
                            $navUser->isAdmin() => route('admin.dashboard'),
                            $navUser->isSchool() => route('school.dashboard'),
                            default => route('profile.edit'),
                        };
                        $navUserName = $navUser->isSchool() ? ($navUser->school->name ?? $navUser->name) : $navUser->name;
                    @endphp
                    <a href="{{ $dashboardRoute }}" class="flex h-11 items-center gap-2.5 rounded-lg px-2 text-sm font-semibold text-navy-900 transition-colors hover:bg-gray-100">
                        <span class="flex h-8 w-8 items-center justify-center rounded-full bg-navy-900 text-white"><x-icon name="user" class="h-4 w-4" /></span>
                        <span class="hidden max-w-[10rem] truncate md:block">{{ $navUserName }}</span>
                        <span class="sr-only">{{ $navUser->isTeacher() ? __('Your account') : __('Dashboard') }}</span>
                    </a>
                    <form method="POST" action="{{ route('logout') }}" class="hidden sm:block">
                        @csrf
                        <button type="submit" class="flex h-11 w-11 items-center justify-center rounded-lg text-gray-600 transition-colors hover:bg-gray-100 hover:text-navy-900" aria-label="{{ __('Log out') }}" title="{{ __('Log out') }}"><x-icon name="logout" class="h-5 w-5 rtl:-scale-x-100" /></button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn btn-navy">{{ __('Login') }}</a>
                @endauth
                <button type="button" class="-me-2 flex h-11 w-11 items-center justify-center rounded-lg text-navy-900 hover:bg-gray-100 lg:hidden" @click="open = !open" :aria-expanded="open" aria-controls="mobile-menu" aria-label="{{ __('Main menu') }}">
                    <x-icon name="menu" class="h-6 w-6" x-show="!open" />
                    <x-icon name="close" class="h-6 w-6" x-show="open" x-cloak />
                </button>
            </div>
        </div>

        <div id="mobile-menu" x-show="open" x-cloak class="border-t border-gray-100 px-4 py-3 lg:hidden">
            @foreach ($navLinks as $href => $label)
                <a href="{{ $href }}" @click="open = false" class="flex min-h-[2.75rem] items-center rounded-lg px-3 font-semibold text-navy-900 hover:bg-gray-50">{{ $label }}</a>
            @endforeach
            <div class="mt-3 flex items-center justify-between border-t border-gray-100 px-3 pt-4 sm:hidden">
                <x-lang-switcher />
                @auth
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="link min-h-[2.75rem] text-sm">{{ __('Log out') }}</button>
                    </form>
                @endauth
            </div>
        </div>
    </header>

    <main>
        @if (session('status'))
            <p role="status" class="border-b border-emerald-200 bg-emerald-50 px-4 py-3 text-center text-sm font-medium text-emerald-900">{{ session('status') }}</p>
        @endif
        <section class="relative isolate flex min-h-[34rem] items-center overflow-hidden bg-navy-950 {{ $isTeacher ? 'lg:min-h-[30rem]' : 'lg:min-h-[min(44rem,calc(100vh-4.5rem))]' }}"
                 style="--hero-overlay-opacity: {{ ($content['hero_overlay_opacity'] ?? 70) / 100 }};">
            @if ($heroImage)
                <img src="{{ $heroImage }}" alt="" fetchpriority="high" class="absolute inset-0 -z-20 h-full w-full object-cover">
            @else
                <x-expo-hall class="absolute inset-0 -z-20 h-full w-full" />
            @endif
            <div class="hero-overlay absolute inset-0 -z-10"></div>

            <div class="mx-auto w-full max-w-7xl px-4 pb-32 pt-20 sm:px-6 lg:px-8 lg:pb-36">
                <div class="max-w-2xl">
                    @if ($isTeacher)
                        <p class="mb-4 text-lg font-semibold text-gold-300 sm:text-xl">{{ __('Hello, :name', ['name' => \Illuminate\Support\Str::of(auth()->user()->name)->before(' ')]) }}</p>
                    @endif
                    <h1 class="text-balance font-display text-[2.75rem] font-medium leading-[1.04] tracking-[-0.02em] text-white sm:text-6xl lg:text-7xl">
                        {{ $content['hero_headline'] ?: __('Discover Your Future School') }}
                    </h1>
                    @if (! empty($content['hero_description']))
                        <p class="mt-6 max-w-xl text-lg leading-relaxed text-navy-100 sm:text-xl">{{ $content['hero_description'] }}</p>
                    @endif
                    <div class="mt-9 flex flex-wrap gap-3">
                        <a href="#schools" class="btn btn-lg bg-white text-navy-900 hover:bg-navy-100">{{ __('Visit the booths') }}</a>
                        @guest
                            <a href="{{ route('teacher.register') }}" class="btn btn-lg border border-white/50 text-white hover:bg-white/10">{{ __('Register as a teacher') }}</a>
                        @endguest
                    </div>
                </div>
            </div>
        </section>

        <section id="schools" class="hall pb-24 lg:pb-32" data-booth-hall>
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                @if ($schools->isNotEmpty())
                    <div class="relative z-10 -mt-16 rounded-2xl bg-white p-4 shadow-lift sm:p-5">
                        <div class="flex flex-col gap-3 lg:flex-row lg:items-center">
                            <div class="relative flex-1">
                                <label for="booth-search" class="sr-only">{{ __('Search schools') }}</label>
                                <x-icon name="search" class="pointer-events-none absolute start-4 top-1/2 h-5 w-5 -translate-y-1/2 text-gray-500" />
                                <input id="booth-search" type="search" autocomplete="off" placeholder="{{ __('Search schools or programs') }}" class="field h-[3.25rem] w-full !ps-12 !text-base">
                            </div>
                            @if ($types->count() > 1 || $isTeacher)
                                <div class="flex gap-2 overflow-x-auto [scrollbar-width:none]" role="group" aria-label="{{ __('School Type') }}">
                                    @foreach (collect(['' => __('All')])->union(collect(['national' => __('National'), 'international' => __('International'), 'online' => __('Online')])->only($types)) as $type => $label)
                                        <button type="button" data-booth-type="{{ $type }}" aria-pressed="{{ $type === '' ? 'true' : 'false' }}"
                                                class="btn h-[3.25rem] shrink-0 border border-gray-300 text-navy-900 hover:bg-gray-50 aria-pressed:border-navy-900 aria-pressed:bg-navy-900 aria-pressed:text-white">{{ $label }}</button>
                                    @endforeach
                                    @if ($isTeacher)
                                        <button type="button" data-booth-type="sent" aria-pressed="false" class="btn h-[3.25rem] shrink-0 border border-gray-300 text-navy-900 hover:bg-gray-50 aria-pressed:border-navy-900 aria-pressed:bg-navy-900 aria-pressed:text-white {{ $sentCount ? '' : 'hidden' }}"><x-icon name="check" class="h-4 w-4" />{{ __('CV sent') }}</button>
                                    @endif
                                </div>
                            @endif
                        </div>
                    </div>
                @endif

                <div class="mx-auto max-w-3xl pt-16 text-center lg:pt-20">
                    <h2 class="text-balance font-display text-4xl font-medium tracking-[-0.01em] text-white sm:text-5xl">
                        {{ $content['schools_heading_prefix'] ?: __('Welcome to the') }}
                        <span class="text-gold-300">{{ $content['schools_heading_highlight'] ?: __('Virtual School Expo') }}</span>
                    </h2>
                </div>

                @if ($schools->isNotEmpty())
                    @if ($allowApplications && (auth()->guest() || $isTeacher))
                        <ol class="mx-auto mt-10 grid max-w-3xl grid-cols-3 gap-3 text-center sm:gap-8">
                            @foreach ([['search', __('Pick a school')], ['booth', __('Look around its booth')], ['file', __('Send your CV')]] as [$icon, $step])
                                <li class="relative flex flex-col items-center">
                                    @unless ($loop->last)
                                        <span class="absolute start-[calc(50%+2.5rem)] top-7 hidden h-px w-[calc(100%-3rem)] bg-gold-300/50 sm:block" aria-hidden="true"></span>
                                    @endunless
                                    <span class="flex h-14 w-14 items-center justify-center rounded-full border border-gold-300/60 bg-navy-900 text-gold-300"><x-icon :name="$icon" class="h-6 w-6" /></span>
                                    <span class="mt-3 text-balance text-sm font-semibold leading-snug text-white sm:text-lg">{{ $step }}</span>
                                </li>
                            @endforeach
                        </ol>
                    @endif
                    <p class="sr-only" role="status" data-booth-count data-template="{{ __('Showing :shown of :total schools') }}"></p>
                @endif

                @if ($schools->isEmpty())
                    <p class="mx-auto mt-12 max-w-md rounded-2xl border border-white/15 px-6 py-12 text-center text-navy-100">{{ __('No school booths are published yet. Please check back soon.') }}</p>
                @else
                    <div class="booth-grid mt-14 lg:mt-16"
                         style="--booth-cols: {{ (int) ($boothGrid['booth_grid_columns'] ?? 2) }}; --booth-gap: {{ (float) ($boothGrid['booth_grid_gap'] ?? 2.5) }}rem;">
                        @foreach ($schools as $school)
                            <x-booth-card :school="$school" :booth-settings="$boothSettings" :applied="$existingApplications->has($school->id)" />
                        @endforeach
                    </div>
                    <div class="mt-14 hidden text-center" data-booth-empty>
                        <p class="text-lg text-white">{{ __('No schools match your search.') }}</p>
                        <button type="button" class="btn mt-5 border border-white/40 text-white hover:bg-white/10" data-booth-reset>{{ __('Show all schools') }}</button>
                    </div>
                @endif
            </div>
        </section>

        <section id="about" class="py-20 lg:py-28">
            <div class="mx-auto grid max-w-7xl gap-8 px-4 sm:px-6 lg:grid-cols-12 lg:gap-12 lg:px-8">
                <h2 class="text-balance font-display text-4xl font-medium tracking-[-0.01em] text-navy-900 sm:text-5xl lg:col-span-5">{{ __('About the Expo') }}</h2>
                @if (! empty($content['about_content']))
                    <p dir="auto" class="rtl:text-right max-w-2xl whitespace-pre-line text-lg leading-relaxed text-gray-700 lg:col-span-7">{{ $content['about_content'] }}</p>
                @endif
            </div>
        </section>

        <section id="contact" class="border-t border-gray-200 bg-navy-50 py-20 lg:py-28">
            <div class="mx-auto grid max-w-7xl gap-10 px-4 sm:px-6 lg:grid-cols-12 lg:gap-12 lg:px-8">
                <div class="lg:col-span-5">
                    <h2 class="text-balance font-display text-4xl font-medium tracking-[-0.01em] text-navy-900 sm:text-5xl">{{ __('Contact & Support') }}</h2>
                    @if (! empty($content['support_info']))
                        <p dir="auto" class="rtl:text-right mt-5 max-w-md text-lg leading-relaxed text-gray-700">{{ $content['support_info'] }}</p>
                    @endif
                </div>
                <dl class="divide-y divide-navy-200 border-y border-navy-200 lg:col-span-7">
                    @foreach ([
                        ['mail', __('Email'), $content['contact_email'] ?? null, 'mailto:'.($content['contact_email'] ?? '')],
                        ['phone', __('Phone / WhatsApp'), $content['contact_phone'] ?? null, 'tel:'.preg_replace('/[^\d+]/', '', (string) ($content['contact_phone'] ?? ''))],
                        ['pin', __('Address'), $content['contact_address'] ?? null, null],
                    ] as [$icon, $label, $value, $href])
                        @if (filled($value))
                            <div class="flex items-start gap-4 py-5">
                                <x-icon :name="$icon" class="mt-0.5 h-6 w-6 text-brand-600" />
                                <div class="min-w-0">
                                    <dt class="text-sm font-medium text-gray-600">{{ $label }}</dt>
                                    <dd class="mt-0.5 break-words text-lg font-semibold text-navy-900">
                                        @if ($href)
                                            <a href="{{ $href }}" class="underline-offset-4 hover:underline"><bdi>{{ $value }}</bdi></a>
                                        @else
                                            {{ $value }}
                                        @endif
                                    </dd>
                                </div>
                            </div>
                        @endif
                    @endforeach
                </dl>
            </div>
        </section>
    </main>

    <footer class="bg-navy-950 pb-28 pt-10 text-sm text-navy-200 sm:pb-10">
        <div class="mx-auto flex max-w-7xl flex-col gap-5 px-4 sm:px-6 md:flex-row md:items-center md:justify-between lg:px-8 lg:pe-56">
            <p>{{ $content['footer_text'] ?: '© '.date('Y').' '.__('Virtual School Expo. All rights reserved.') }}</p>
            <nav class="flex flex-wrap gap-x-6 gap-y-2" aria-label="{{ __('Footer') }}">
                @foreach ($navLinks as $href => $label)
                    <a href="{{ $href }}" class="font-medium text-white underline-offset-4 hover:underline">{{ $label }}</a>
                @endforeach
            </nav>
        </div>
    </footer>

    @foreach ($schools as $school)
        <x-booth-modal :school="$school" :booth-settings="$boothSettings" :allow-applications="$allowApplications" :last-cv="$lastCv" :applied-at="$existingApplications->get($school->id)" />
    @endforeach

    <x-whatsapp-button />
    <x-dev-sign-in />
</body>
</html>
