<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Admin' }} — {{ \App\Models\SiteSetting::get('site_name', 'Virtual School Expo') }}</title>
    @include('partials.favicon')
    @include('partials.social-meta')
    @include('partials.fonts')

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 font-sans text-gray-700 antialiased" x-data="{ sidebarOpen: false, bellOpen: false }" @keydown.escape.window="sidebarOpen = false; bellOpen = false">
    @php
        $groups = [
            'Expo' => [
                ['admin.dashboard', 'Dashboard', 'grid', ['admin.dashboard']],
                ['admin.schools.index', 'Schools', 'school', ['admin.schools.*']],
                ['admin.teachers.index', 'Teachers', 'users', ['admin.teachers.*']],
                ['admin.applications.index', 'Applications', 'file', ['admin.applications.*']],
            ],
            'Insight' => [
                ['admin.teacher-activity.index', 'Teacher Activity', 'chart', ['admin.teacher-activity.*']],
                ['admin.activity.index', 'Activity Log', 'clock', ['admin.activity.*']],
            ],
            'Website' => [
                ['admin.homepage.edit', 'Homepage Content', 'home', ['admin.homepage.*']],
                ['admin.booth-settings.edit', 'Booth Settings', 'booth', ['admin.booth-settings.*']],
                ['admin.settings.edit', 'General Settings', 'settings', ['admin.settings.*']],
            ],
        ];
        $adminUnread = $adminUnreadCount ?? 0;
    @endphp

    <div class="min-h-screen lg:ps-64">
        <div x-show="sidebarOpen" x-cloak x-transition.opacity @click="sidebarOpen = false" class="fixed inset-0 z-30 bg-navy-950/60 lg:hidden"></div>

        <aside class="fixed inset-y-0 start-0 z-40 flex w-64 -translate-x-full flex-col overflow-y-auto bg-navy-900 transition-transform duration-200 scrollbar-thin lg:translate-x-0"
               :class="{ '!translate-x-0': sidebarOpen }">
            <a href="{{ route('home') }}" class="flex min-h-[4.5rem] items-center border-b border-e border-gray-200 bg-white px-5 py-2" title="View the public site">
                <x-brand />
            </a>

            <nav class="flex-1 space-y-7 px-3 py-6" aria-label="Admin">
                @foreach ($groups as $heading => $links)
                    <div>
                        <p class="px-3 text-xs font-semibold text-navy-300">{{ $heading }}</p>
                        <div class="mt-2 space-y-0.5">
                            @foreach ($links as [$route, $label, $icon, $patterns])
                                @php $isActive = request()->routeIs(...$patterns); @endphp
                                <a href="{{ route($route) }}" @if ($isActive) aria-current="page" @endif
                                   class="flex min-h-[2.75rem] items-center gap-3 rounded-lg px-3 text-sm font-medium transition-colors {{ $isActive ? 'bg-white/10 text-white' : 'text-navy-200 hover:bg-white/5 hover:text-white' }}">
                                    <x-icon :name="$icon" class="h-5 w-5 {{ $isActive ? 'text-gold-300' : 'text-navy-300' }}" />
                                    {{ $label }}
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </nav>

            <div class="space-y-0.5 border-t border-white/10 p-3">
                <a href="{{ route('home') }}" class="flex min-h-[2.75rem] items-center gap-3 rounded-lg px-3 text-sm font-medium text-navy-200 transition-colors hover:bg-white/5 hover:text-white">
                    <x-icon name="external" class="h-5 w-5 text-navy-300" /> View site
                </a>
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button class="flex min-h-[2.75rem] w-full items-center gap-3 rounded-lg px-3 text-sm font-medium text-navy-200 transition-colors hover:bg-white/5 hover:text-white">
                        <x-icon name="logout" class="h-5 w-5 text-navy-300" /> Log out
                    </button>
                </form>
            </div>
        </aside>

        <header class="sticky top-0 z-20 flex min-h-[4.5rem] items-center gap-3 border-b border-gray-200 bg-white px-4 sm:px-6 lg:px-8">
            <button class="-ms-2 flex h-11 w-11 items-center justify-center rounded-lg text-navy-900 hover:bg-gray-100 lg:hidden" @click="sidebarOpen = true" aria-label="Open menu">
                <x-icon name="menu" class="h-6 w-6" />
            </button>

            <h1 class="min-w-0 flex-1 truncate text-xl font-semibold text-navy-900">{{ $title ?? 'Dashboard' }}</h1>

            <div class="relative" @click.outside="bellOpen = false">
                <button @click="bellOpen = !bellOpen" :aria-expanded="bellOpen" class="relative flex h-11 w-11 items-center justify-center rounded-lg text-navy-900 hover:bg-gray-100"
                        aria-label="Notifications{{ $adminUnread ? ', '.$adminUnread.' unread' : '' }}">
                    <x-icon name="bell" class="h-6 w-6" />
                    @if ($adminUnread)
                        <span class="absolute end-0.5 top-0.5 inline-flex h-5 min-w-5 items-center justify-center rounded-full bg-red-700 px-1 text-xs font-semibold tabular-nums text-white ring-2 ring-white">{{ $adminUnread > 99 ? '99+' : $adminUnread }}</span>
                    @endif
                </button>

                <div x-show="bellOpen" x-cloak x-transition.origin.top.right class="absolute end-0 z-40 mt-2 w-[min(22rem,calc(100vw-2rem))] overflow-hidden rounded-xl border border-gray-200 bg-white shadow-lift">
                    <div class="flex items-center justify-between border-b border-gray-100 px-4 py-3">
                        <span class="text-sm font-semibold text-navy-900">Notifications</span>
                        <form method="POST" action="{{ route('admin.notifications.read-all') }}">
                            @csrf
                            <button class="link text-sm">Mark all read</button>
                        </form>
                    </div>
                    <div class="max-h-96 overflow-y-auto scrollbar-thin">
                        @forelse ($adminRecentNotifications ?? [] as $notification)
                            <a href="{{ route('admin.notifications.read', $notification->id) }}" class="flex gap-3 border-b border-gray-100 px-4 py-3 text-sm last:border-0 hover:bg-gray-50">
                                <span class="mt-1.5 h-2 w-2 shrink-0 rounded-full {{ $notification->read_at ? 'bg-gray-200' : 'bg-brand-500' }}"></span>
                                <span class="min-w-0">
                                    <span class="block break-words {{ $notification->read_at ? 'text-gray-600' : 'font-medium text-navy-900' }}">{{ $notification->data['description'] ?? 'Notification' }}</span>
                                    <span class="mt-0.5 block text-gray-500">{{ $notification->created_at->diffForHumans() }}</span>
                                </span>
                            </a>
                        @empty
                            <p class="empty">No notifications yet.</p>
                        @endforelse
                    </div>
                    <a href="{{ route('admin.notifications.index') }}" class="link block border-t border-gray-100 px-4 py-3 text-center text-sm">View all notifications</a>
                </div>
            </div>

            <a href="{{ route('profile.edit') }}" class="flex h-11 items-center gap-2.5 rounded-lg px-2 text-sm font-semibold text-navy-900 hover:bg-gray-100" title="Your account">
                <span class="flex h-8 w-8 items-center justify-center rounded-full bg-navy-900 text-white"><x-icon name="user" class="h-4 w-4" /></span>
                <span class="hidden max-w-[10rem] truncate sm:block">{{ auth()->user()?->name }}</span>
            </a>
        </header>

        <main class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8 lg:py-8">
            @if (\App\Support\Maintenance::isOn())
                <p class="mb-6 flex flex-wrap items-center gap-x-3 gap-y-1 rounded-xl border border-amber-300 bg-amber-50 px-4 py-3 text-sm font-medium text-amber-900">
                    <x-icon name="alert" class="h-5 w-5 text-amber-700" />
                    Maintenance mode is on. Teachers and visitors see the maintenance page{{ ($back = \App\Support\Maintenance::endsAt()) ? ' until '.\App\Support\LocalTime::current()->local($back)->format('j F, H:i') : '' }}.
                    <a href="{{ route('admin.settings.edit') }}#maintenance" class="link">Change</a>
                </p>
            @endif
            @include('partials.flash')

            {{ $slot }}
        </main>
    </div>
    <x-dev-sign-in />
</body>
</html>
