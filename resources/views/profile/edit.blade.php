@php
    $layout = auth()->user()->isAdmin() ? 'admin-layout' : 'school-layout';
@endphp
<x-dynamic-component :component="$layout" :title="__('Your account')">
    <div class="mx-auto max-w-xl space-y-6">
        @unless (auth()->user()->isAdmin())
            <h1 class="text-2xl font-semibold tracking-tight text-navy-900 sm:text-3xl">{{ __('Your account') }}</h1>
        @endunless

        <div class="card p-6">
            @include('profile.partials.update-profile-information-form')
        </div>

        <div class="card p-6">
            @include('profile.partials.update-password-form')
        </div>

        <div class="card p-6">
            @include('profile.partials.logout-form')
        </div>

        <div class="card p-6">
            @include('profile.partials.delete-user-form')
        </div>
    </div>
</x-dynamic-component>
