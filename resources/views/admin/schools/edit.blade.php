<x-admin-layout title="Edit School">
    <x-back-link href="{{ route('admin.schools.index') }}">Schools</x-back-link>

    @include('partials.booth-editor', [
        'school' => $school,
        'boothSettings' => $boothSettings,
        'updateUrl' => route('admin.schools.update', $school),
        'previewNamePathId' => 'admin-edit-preview-name-path',
    ])

    <div class="mt-8 max-w-2xl">
        <h2 class="card-title"><x-icon name="shield" /> Change Password</h2>
        <p class="mt-1 text-sm text-gray-500">Set a new login password for this school's account.</p>
        <form method="POST" action="{{ route('admin.schools.update-password', $school) }}" class="mt-4 card p-6">
            @csrf
            @method('PUT')
            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="f-password" class="field-label">New Password</label>
                    <input id="f-password" type="password" name="password" required autocomplete="new-password" class="mt-1 w-full field">
                    @error('password') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="f-password_confirmation" class="field-label">Confirm Password</label>
                    <input id="f-password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" class="mt-1 w-full field">
                </div>
            </div>
            <button class="mt-5 btn btn-primary">Update Password</button>
        </form>
    </div>
</x-admin-layout>
