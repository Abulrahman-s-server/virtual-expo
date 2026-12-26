@php
    $siteName = $content['site_name'] ?: 'Virtual School Expo';
    $heroImage = \App\Support\WebImage::url($content['site_background_path'] ?? null);
    $types = $schools->pluck('school_type')->filter()->unique();
    $isTeacher = (bool) auth()->user()?->isTeacher();
    $sentCount = $schools->whereIn('id', $existingApplications->keys())->count();
    $canWalk = $schools->isNotEmpty();
    $navLinks = [['top', __('Home'), 'home'], ['schools', __('Schools'), 'booth'], ['about', __('About'), 'info'], ['contact', __('Contact'), 'phone']];
    $barHeight = max(72, (int) ($content['nav_logo_height'] ?? 48) + 28);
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
<body class="show has-tab-bar bg-navy-950 font-sans text-navy-100 antialiased" data-visitor="{{ auth()->id() ?? 'guest' }}"
      style="--bar: {{ $barHeight }}px; --hero-overlay-opacity: {{ ($content['hero_overlay_opacity'] ?? 70) / 100 }};{{ $heroImage ? " --hall-photo: url('{$heroImage}');" : '' }}">
    <a href="#schools" class="btn btn-primary fixed start-4 top-4 z-50 -translate-y-24 focus:translate-y-0">{{ __('Skip to school booths') }}</a>

    <header class="sticky top-0 z-40 flex h-[var(--bar)] items-center justify-between gap-3 border-b border-white/10 bg-navy-950 px-3 sm:px-5">
        <a href="#top" class="min-w-0 rounded-lg bg-white px-3 py-1.5"><x-brand /></a>

        <div class="flex shrink-0 items-center gap-2 sm:gap-3">
            @if ($canWalk)
                <x-visit-progress :total="$schools->count()" :sent="$isTeacher ? $sentCount : null" class="hidden pe-3 lg:flex" />
            @endif
            <x-lang-switcher />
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
                <a href="{{ $dashboardRoute }}" class="flex h-11 items-center gap-2.5 rounded-lg px-2 text-sm font-semibold text-white transition-colors hover:bg-white/10">
                    <span class="flex h-9 w-9 items-center justify-center rounded-full bg-gold-300 text-navy-950"><x-icon name="user" class="h-5 w-5" /></span>
                    <span class="hidden max-w-[10rem] truncate md:block">{{ $navUserName }}</span>
                    <span class="sr-only">{{ $navUser->isTeacher() ? __('Your account') : __('Dashboard') }}</span>
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="flex h-11 w-9 items-center justify-center rounded-lg text-navy-200 transition-colors hover:bg-white/10 hover:text-white sm:w-11" aria-label="{{ __('Log out') }}" title="{{ __('Log out') }}"><x-icon name="logout" class="h-5 w-5 rtl:-scale-x-100" /></button>
                </form>
            @else
                <a href="{{ route('login') }}" class="btn bg-gold-300 text-navy-950 hover:bg-gold-200">{{ __('Login') }}</a>
            @endauth
        </div>
    </header>

    {{-- Beside the show on a computer, under the thumb on a phone. --}}
    <nav class="show-rail fixed inset-x-0 bottom-0 z-30 grid grid-cols-4 border-t border-white/10 bg-navy-950 pb-[env(safe-area-inset-bottom)] sm:inset-x-auto sm:start-0 sm:top-[var(--bar)] sm:flex sm:w-24 sm:flex-col sm:gap-2 sm:border-e sm:border-t-0 sm:px-2 sm:pt-4" aria-label="{{ __('Main menu') }}">
        @foreach ($navLinks as [$anchor, $label, $icon])
            <a href="#{{ $anchor }}" @if ($loop->first) aria-current="true" @endif
               class="flex min-h-[4rem] flex-col items-center justify-center gap-1.5 text-xs font-semibold text-navy-200 transition-colors hover:text-white aria-[current]:text-gold-300 sm:min-h-[4.5rem] sm:rounded-xl sm:text-sm sm:hover:bg-white/5 sm:aria-[current]:bg-navy-800">
                <x-icon :name="$icon" class="h-6 w-6" />{{ $label }}
            </a>
        @endforeach
    </nav>

    <main class="sm:ps-24">
        @if (session('status'))
            <p role="status" class="bg-emerald-100 px-4 py-3 text-center text-sm font-semibold text-emerald-900">{{ session('status') }}</p>
        @endif

        {{-- The stage: one booth in the lights, its neighbours waiting beside it. --}}
        <section id="top" class="show-stage relative isolate flex flex-col overflow-hidden" @if ($canWalk) data-stage @endif>
            <div class="show-hall absolute inset-y-0 -z-20">
                @unless ($heroImage)
                    <x-expo-hall class="h-full w-full" />
                @endunless
            </div>
            <div class="show-shade absolute inset-0 -z-10"></div>

            <div class="show-floor flex-1">
                <div class="show-title px-5 pt-5 sm:px-8 lg:pt-10 short:lg:pt-6">
                    @if ($isTeacher)
                        <p class="mb-2 text-lg font-semibold text-gold-300">{{ __('Hello, :name', ['name' => \Illuminate\Support\Str::of(auth()->user()->name)->before(' ')]) }}</p>
                    @endif
                    <h1 class="text-balance font-display text-[2rem] font-medium leading-[1.08] tracking-[-0.015em] text-white sm:text-4xl xl:text-5xl xl:leading-[1.05] short:xl:text-4xl">{{ $content['hero_headline'] ?: __('Discover Your Future School') }}</h1>
                    @if (! empty($content['hero_description']))
                        <p class="mt-2 max-w-md text-base leading-relaxed text-navy-100 xl:text-lg short:text-base">{{ $content['hero_description'] }}</p>
                    @endif
                    @guest
                        <a href="{{ route('teacher.register') }}" class="mt-3 inline-flex min-h-[2.75rem] items-center font-semibold text-gold-300 underline-offset-4 hover:underline">{{ __('Register as a teacher') }}</a>
                    @endguest
                </div>

                @if ($canWalk)
                    <div class="show-scene relative" data-stage-scene aria-hidden="true">
                        <span class="show-beam show-beam-a"></span>
                        <span class="show-beam show-beam-b"></span>
                    </div>

                    <div class="show-info px-5 pb-5 sm:px-8 lg:pb-8 lg:pt-6 short:lg:pb-5 short:lg:pt-4">
                        <div class="grid" aria-live="polite">
                            @foreach ($schools as $school)
                                @php $applied = $existingApplications->has($school->id); @endphp
                                <div class="show-info-item min-w-0 self-end" data-stage-info @unless ($loop->first) hidden @endunless>
                                    <h2 class="line-clamp-3 text-balance break-words text-3xl font-semibold leading-[1.1] tracking-[-0.02em] text-white rtl:tracking-normal xl:text-4xl">{{ $school->name }}</h2>
                                    <p class="mt-2 flex flex-wrap items-center gap-x-4 gap-y-1 font-semibold text-gold-300">
                                        @if ($school->school_type)<span>{{ __($school->schoolTypeLabel()) }}</span>@endif
                                        <span class="flex items-center gap-1.5 text-emerald-300 {{ $applied ? '' : '!hidden' }}" data-stage-sent><x-icon name="check" class="h-4 w-4" />{{ __('CV sent') }}</span>
                                    </p>
                                    @if ($school->full_description)
                                        <p dir="auto" class="mt-2 hidden max-w-md break-words leading-relaxed text-navy-100 rtl:text-right sm:line-clamp-2 short:sm:hidden">{{ $school->full_description }}</p>
                                    @endif
                                    @if ($school->programs->isNotEmpty())
                                        <ul class="mt-3 hidden flex-wrap gap-2 text-sm sm:flex font-medium text-white">
                                            @foreach ($school->programs->take(3) as $program)
                                                <li class="max-w-full truncate rounded-full border border-white/30 bg-navy-950/50 px-3 py-1">{{ $program->title }}</li>
                                            @endforeach
                                            @if ($school->programs->count() > 3)
                                                <li class="px-1 py-1" dir="ltr">+{{ $school->programs->count() - 3 }}</li>
                                            @endif
                                        </ul>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                        <div class="mt-4 flex items-center gap-3">
                            <button type="button" class="btn btn-lg flex-1 bg-gold-300 text-navy-950 hover:bg-gold-200 sm:min-w-[13rem] sm:flex-none" data-stage-open aria-haspopup="dialog">{{ __('Visit booth') }}</button>
                            @if ($schools->count() > 1)
                                @foreach ([[-1, __('Previous booth'), 'rotate-180 rtl:rotate-0'], [1, __('Next booth'), 'rtl:rotate-180']] as [$step, $label, $turn])
                                    <button type="button" data-stage-step="{{ $step }}" aria-label="{{ $label }}" title="{{ $label }}" class="flex h-14 w-14 shrink-0 items-center justify-center rounded-full border border-white/40 bg-navy-950/60 text-white transition-colors hover:border-gold-300 hover:text-gold-300"><x-icon name="arrow" class="h-6 w-6 {{ $turn }}" /></button>
                                @endforeach
                            @endif
                        </div>
                    </div>
                @endif
            </div>

            @if ($canWalk)
                <x-visit-progress :total="$schools->count()" :sent="$isTeacher ? $sentCount : null" class="flex px-5 pb-4 sm:px-8 lg:hidden" />
                <div class="show-dock" role="group" aria-label="{{ __('All booths') }}">
                    @foreach ($schools as $school)
                        <button type="button" class="show-tile group" data-stage-tile data-booth="school-modal-{{ $school->id }}" data-slug="{{ $school->slug }}" data-applied="{{ $existingApplications->has($school->id) ? 1 : 0 }}" @if ($loop->first) aria-current="true" @endif>
                            <span class="show-plate">
                                @if ($school->logo_path)
                                    <img src="{{ $school->logoUrl() }}" alt="" loading="lazy" class="h-full w-full object-contain">
                                @else
                                    <span class="text-lg font-semibold text-navy-900" aria-hidden="true">{{ \Illuminate\Support\Str::of($school->name)->explode(' ')->map(fn ($w) => mb_substr($w, 0, 1))->take(2)->implode('') }}</span>
                                @endif
                            </span>
                            <span class="mt-1.5 block w-full truncate text-xs font-semibold">{{ $school->name }}</span>
                            <span class="show-stamp" title="{{ __('Visited') }}"><x-icon name="check" class="h-3.5 w-3.5" stroke-width="3" /><span class="sr-only">{{ __('Visited') }}</span></span>
                        </button>
                    @endforeach
                </div>
            @endif
        </section>

        <section id="schools" class="show-section" data-booth-hall>
            <div class="flex flex-col gap-8 xl:flex-row xl:items-end xl:justify-between">
                <h2 class="max-w-2xl text-balance font-display text-4xl font-medium tracking-[-0.01em] text-white sm:text-5xl">
                    {{ $content['schools_heading_prefix'] ?: __('Welcome to the') }}
                    <span class="text-gold-300">{{ $content['schools_heading_highlight'] ?: __('Virtual School Expo') }}</span>
                </h2>
                @if ($canWalk && $allowApplications && (auth()->guest() || $isTeacher))
                    <ol class="grid shrink-0 grid-cols-3 gap-3 sm:gap-6">
                        @foreach ([['search', __('Pick a school')], ['booth', __('Look around its booth')], ['file', __('Send your CV')]] as [$icon, $step])
                            <li class="flex flex-col gap-2 sm:flex-row sm:items-center sm:gap-3">
                                <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full border border-gold-300/60 text-gold-300"><x-icon :name="$icon" class="h-5 w-5" /></span>
                                <span class="text-balance text-sm font-semibold leading-snug text-white sm:text-base">{{ $step }}</span>
                            </li>
                        @endforeach
                    </ol>
                @endif
            </div>

            @if ($canWalk)
                <div class="mt-9 flex flex-col gap-3 lg:flex-row lg:items-center">
                    <div class="relative flex-1">
                        <label for="booth-search" class="sr-only">{{ __('Search schools') }}</label>
                        <x-icon name="search" class="pointer-events-none absolute start-4 top-1/2 h-5 w-5 -translate-y-1/2 text-navy-200" />
                        <input id="booth-search" type="search" autocomplete="off" placeholder="{{ __('Search schools or programs') }}"
                               class="block h-[3.25rem] w-full rounded-xl border-navy-500 bg-navy-900 !ps-12 text-base text-white [color-scheme:dark] placeholder:text-navy-200 focus:border-gold-300 focus:ring-gold-300">
                    </div>
                    @if ($types->count() > 1 || $isTeacher)
                        @php $chip = 'btn h-[3.25rem] shrink-0 rounded-xl border border-navy-500 text-white hover:bg-white/10 aria-pressed:border-gold-300 aria-pressed:bg-gold-300 aria-pressed:text-navy-950'; @endphp
                        <div class="-mx-5 flex gap-2 overflow-x-auto px-5 [scrollbar-width:none] sm:mx-0 sm:px-0" role="group" aria-label="{{ __('School Type') }}">
                            @foreach (collect(['' => __('All')])->union(collect(['national' => __('National'), 'international' => __('International'), 'online' => __('Online')])->only($types)) as $type => $label)
                                <button type="button" data-booth-type="{{ $type }}" aria-pressed="{{ $type === '' ? 'true' : 'false' }}" class="{{ $chip }}">{{ $label }}</button>
                            @endforeach
                            @if ($isTeacher)
                                <button type="button" data-booth-type="sent" aria-pressed="false" class="{{ $chip }} {{ $sentCount ? '' : 'hidden' }}"><x-icon name="check" class="h-4 w-4" />{{ __('CV sent') }}</button>
                            @endif
                        </div>
                    @endif
                </div>
                <p class="sr-only" role="status" data-booth-count data-template="{{ __('Showing :shown of :total schools') }}"></p>

                <div class="booth-grid mt-8"
                     style="--booth-cols: {{ (int) ($boothGrid['booth_grid_columns'] ?? 2) }}; --booth-gap: {{ (float) ($boothGrid['booth_grid_gap'] ?? 2.5) }}rem;">
                    @foreach ($schools as $school)
                        <x-booth-card :school="$school" :booth-settings="$boothSettings" :applied="$existingApplications->has($school->id)" />
                    @endforeach
                </div>
                <div class="mt-14 hidden text-center" data-booth-empty>
                    <p class="text-lg text-white">{{ __('No schools match your search.') }}</p>
                    <button type="button" class="btn mt-5 border border-white/40 text-white hover:bg-white/10" data-booth-reset>{{ __('Show all schools') }}</button>
                </div>
            @else
                <p class="mt-10 max-w-xl text-lg text-navy-100">{{ __('No school booths are published yet. Please check back soon.') }}</p>
            @endif
        </section>

        <section id="about" class="show-section grid gap-6 border-t border-white/10 lg:grid-cols-12 lg:gap-12">
            <h2 class="text-balance font-display text-4xl font-medium tracking-[-0.01em] text-white lg:col-span-5">{{ __('About the Expo') }}</h2>
            @if (! empty($content['about_content']))
                <p dir="auto" class="max-w-2xl whitespace-pre-line text-lg leading-relaxed text-navy-100 rtl:text-right lg:col-span-7">{{ $content['about_content'] }}</p>
            @endif
        </section>

        <section id="contact" class="show-section border-t border-white/10">
            <div class="grid gap-4 lg:grid-cols-12 lg:gap-12">
                <h2 class="text-balance font-display text-4xl font-medium tracking-[-0.01em] text-white lg:col-span-5">{{ __('Contact & Support') }}</h2>
                @if (! empty($content['support_info']))
                    <p dir="auto" class="max-w-2xl text-lg leading-relaxed text-navy-100 rtl:text-right lg:col-span-7">{{ $content['support_info'] }}</p>
                @endif
            </div>
            <dl class="mt-8 grid gap-4 md:grid-cols-3">
                @foreach ([
                    ['mail', __('Email'), $content['contact_email'] ?? null, 'mailto:'.($content['contact_email'] ?? '')],
                    ['phone', __('Phone / WhatsApp'), $content['contact_phone'] ?? null, 'tel:'.preg_replace('/[^\d+]/', '', (string) ($content['contact_phone'] ?? ''))],
                    ['pin', __('Address'), $content['contact_address'] ?? null, null],
                ] as [$icon, $label, $value, $href])
                    @if (filled($value))
                        <div class="flex items-start gap-4 rounded-2xl bg-navy-900 p-5">
                            <x-icon :name="$icon" class="mt-0.5 h-6 w-6 shrink-0 text-gold-300" />
                            <div class="min-w-0">
                                <dt class="text-sm text-navy-200">{{ $label }}</dt>
                                <dd class="mt-0.5 break-words text-lg font-semibold text-white">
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
        </section>

        <footer class="border-t border-white/10 px-5 pb-40 pt-6 text-sm text-navy-200 sm:px-8 sm:pb-24 lg:px-12">
            {{ $content['footer_text'] ?: '© '.date('Y').' '.__('Virtual School Expo. All rights reserved.') }}
        </footer>
    </main>

    @foreach ($schools as $school)
        <x-booth-modal :school="$school" :booth-settings="$boothSettings" :allow-applications="$allowApplications" :last-cv="$lastCv" :applied-at="$existingApplications->get($school->id)" />
    @endforeach

    <x-whatsapp-button />
    <x-dev-sign-in />
</body>
</html>
