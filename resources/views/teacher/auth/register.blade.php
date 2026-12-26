<x-entrance-layout :title="__('Register as a Teacher')">
    <x-entrance-form kind="teacher" :title="__('Create your teacher account')" :subtitle="__('It takes about a minute.')">
        <x-auth-session-status class="mt-6" :status="session('status')" />

        <form method="POST" action="{{ route('teacher.register.store') }}" class="mt-5 grid gap-x-5 gap-y-4 sm:grid-cols-2 short:!mt-3 short:!gap-y-2.5">
            @csrf

            @foreach ([
                ['name', __('Full Name'), 'text', 'name', true],
                ['phone', __('Phone Number'), 'tel', 'tel', false],
                ['email', __('Email'), 'email', 'username', false],
                ['password', __('Choose a password'), 'password', 'new-password', false],
                ['password_confirmation', __('Type the password again'), 'password', 'new-password', false],
            ] as [$name, $label, $type, $autocomplete, $wide])
                <div class="{{ $wide ? 'sm:col-span-2' : '' }}">
                    <x-input-label :for="$name" :value="$label" class="!text-base" />
                    @if ($type === 'password')
                        <x-password-input :id="$name" class="mt-1.5 h-12 short:!h-11 !text-lg" :name="$name" required :autocomplete="$autocomplete" />
                    @else
                        <x-text-input :id="$name" class="mt-1.5 h-12 short:!h-11 w-full !text-lg" :type="$type" :name="$name" :value="old($name)" required :autocomplete="$autocomplete" :dir="$type === 'text' ? 'auto' : 'ltr'" />
                    @endif
                    <x-input-error :messages="$errors->get($name)" class="mt-2 !text-base" />
                </div>
            @endforeach

            <x-primary-button class="btn-lg w-full sm:col-span-2">{{ __('Create my account') }}</x-primary-button>
        </form>

        <div class="mt-4 rounded-2xl bg-navy-50 p-3 text-center text-lg short:!mt-3 short:!py-1.5 short:!text-base text-navy-900">
            {{ __('Already registered?') }} <a href="{{ route('login', ['as' => 'teacher']) }}" class="link">{{ __('Log in') }}</a>
        </div>
        <p class="mt-3 text-center text-gray-600 short:sm:hidden">{{ __('Registering a school instead?') }} <a href="{{ route('register') }}" class="link">{{ __('Register your school') }}</a></p>
    </x-entrance-form>
</x-entrance-layout>
