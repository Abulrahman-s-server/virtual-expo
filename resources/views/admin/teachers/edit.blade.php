<x-admin-layout title="Edit Teacher">
    <x-back-link href="{{ route('admin.teachers.index') }}">Teachers</x-back-link>

    <div class="max-w-2xl space-y-6">
        <div class="card p-6">
            <h2 class="card-title">Teacher Info</h2>
            <dl class="mt-4 grid gap-3 text-sm sm:grid-cols-2">
                <div><dt class="text-gray-500">Name</dt><dd class="text-navy-900">{{ $teacher->user->name }}</dd></div>
                <div><dt class="text-gray-500">Email</dt><dd class="text-navy-900">{{ $teacher->user->email }}</dd></div>
                <div><dt class="text-gray-500">Phone</dt><dd class="text-navy-900">{{ $teacher->phone }}</dd></div>
                <div><dt class="text-gray-500">Status</dt><dd class="text-navy-900">{{ ucfirst($teacher->status) }}</dd></div>
            </dl>
        </div>

        <div>
            <h2 class="card-title"><x-icon name="shield" /> Reset Password</h2>
            <form method="POST" action="{{ route('admin.teachers.update-password', $teacher) }}" class="mt-4 card p-6">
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

        <div class="card p-6">
            <h2 class="card-title">Account</h2>
            <div class="mt-4 flex flex-wrap items-center gap-3">
                @if ($teacher->status === 'suspended')
                    <form method="POST" action="{{ route('admin.teachers.reactivate', $teacher) }}">
                        @csrf
                        <button class="btn btn-secondary">Reactivate</button>
                    </form>
                @else
                    <form method="POST" action="{{ route('admin.teachers.suspend', $teacher) }}">
                        @csrf
                        <button class="btn btn-warning-quiet">Suspend</button>
                    </form>
                @endif

                <form method="POST" action="{{ route('admin.teachers.destroy', $teacher) }}" onsubmit="return confirm('Permanently delete this teacher account?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-danger-quiet">Delete Account</button>
                </form>
            </div>
        </div>
    </div>
</x-admin-layout>
