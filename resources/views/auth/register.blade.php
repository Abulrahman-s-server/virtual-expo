<x-entrance-layout :title="__('Register Your School')">
    <x-entrance-form kind="school" :title="__('Create your school account')" :subtitle="__('Next, we will help you set up your booth step by step.')">
        <x-auth-session-status class="mt-6" :status="session('status')" />

        <form method="POST" action="{{ route('register') }}" class="mt-5 grid gap-x-5 gap-y-4 sm:grid-cols-2 short:!mt-3 short:!gap-y-2">
            @csrf

            <div class="sm:col-span-2">
                <x-input-label for="school_name" :value="__('School Name')" class="!text-base" />
                <x-text-input id="school_name" class="mt-1.5 h-12 short:!h-11 w-full !text-lg" type="text" name="school_name" :value="old('school_name')" required autocomplete="organization" dir="auto" />
                <x-input-error :messages="$errors->get('school_name')" class="mt-2 !text-base" />
            </div>

            <fieldset class="sm:col-span-2">
                <legend class="field-label !text-base">{{ __('School Type') }}</legend>
                <div class="mt-2 grid gap-2 sm:grid-cols-3">
                    @foreach (['national' => __('National'), 'international' => __('International'), 'online' => __('Online')] as $type => $label)
                        <label class="relative cursor-pointer">
                            <input type="radio" name="school_type" value="{{ $type }}" required @checked(old('school_type') === $type) class="peer sr-only">
                            <span class="flex h-12 items-center short:!h-11 justify-center rounded-xl border-2 border-gray-300 px-2 font-semibold text-navy-900 transition-colors hover:border-gray-400 peer-checked:border-brand-600 peer-checked:bg-brand-50 peer-checked:text-brand-800 peer-focus-visible:outline peer-focus-visible:outline-2 peer-focus-visible:outline-offset-2 peer-focus-visible:outline-brand-500">{{ $label }}</span>
                        </label>
                    @endforeach
                </div>
                <x-input-error :messages="$errors->get('school_type')" class="mt-2 !text-base" />
            </fieldset>

            <div>
                <x-input-label for="contact_person" :value="__('Your name')" class="!text-base" />
                <x-text-input id="contact_person" class="mt-1.5 h-12 short:!h-11 w-full !text-lg" type="text" name="contact_person" :value="old('contact_person')" required autocomplete="name" dir="auto" />
                <x-input-error :messages="$errors->get('contact_person')" class="mt-2 !text-base" />
            </div>
            <div>
                <x-input-label for="email" :value="__('Email')" class="!text-base" />
                <x-text-input id="email" class="mt-1.5 h-12 short:!h-11 w-full !text-lg" type="email" name="email" :value="old('email')" required autocomplete="username" dir="ltr" />
                <x-input-error :messages="$errors->get('email')" class="mt-2 !text-base" />
            </div>
            <div>
                <x-input-label for="password" :value="__('Choose a password')" class="!text-base" />
                <x-password-input id="password" class="mt-1.5 h-12 short:!h-11 !text-lg" name="password" required autocomplete="new-password" />
                <x-input-error :messages="$errors->get('password')" class="mt-2 !text-base" />
            </div>
            <div>
                <x-input-label for="password_confirmation" :value="__('Type the password again')" class="!text-base" />
                <x-password-input id="password_confirmation" class="mt-1.5 h-12 short:!h-11 !text-lg" name="password_confirmation" required autocomplete="new-password" />
                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2 !text-base" />
            </div>

            <x-primary-button class="btn-lg w-full sm:col-span-2">{{ __('Create my account') }}</x-primary-button>
        </form>

        <div class="mt-4 rounded-2xl bg-navy-50 p-3 text-center text-lg short:!mt-3 short:!py-1.5 short:!text-base text-navy-900">
            {{ __('Already registered?') }} <a href="{{ route('login', ['as' => 'school']) }}" class="link">{{ __('Log in') }}</a>
        </div>
        <p class="mt-3 text-center text-gray-600 short:sm:hidden">{{ __('Are you a teacher?') }} <a href="{{ route('teacher.register') }}" class="link">{{ __('Register as a teacher') }}</a></p>
    </x-entrance-form>
</x-entrance-layout>
