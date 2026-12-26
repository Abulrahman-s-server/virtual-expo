<x-guest-layout>
    <h1 class="font-display text-4xl font-medium tracking-[-0.01em] text-navy-900">Admin Login</h1>

    <x-auth-session-status class="mt-6" :status="session('status')" />

    <form method="POST" action="{{ route('admin.login.store') }}" class="mt-8 space-y-5">
        @csrf

        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="mt-1.5 h-12 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input id="password" class="mt-1.5 h-12 w-full" type="password" name="password" required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <x-primary-button class="h-12 w-full text-base">{{ __('Log in') }}</x-primary-button>
    </form>
</x-guest-layout>
