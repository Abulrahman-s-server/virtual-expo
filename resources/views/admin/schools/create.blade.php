<x-admin-layout title="Add School">
    <x-back-link :href="route('admin.schools.index')">Schools</x-back-link>

    <form method="POST" action="{{ route('admin.schools.store') }}" class="max-w-xl space-y-6">
        @csrf

        <div class="card p-6">
            <div class="space-y-4">
                <div>
                    <label for="f-school_name" class="field-label">School Name</label>
                    <input id="f-school_name" type="text" name="school_name" value="{{ old('school_name') }}" required autofocus class="mt-1 w-full field">
                    @error('school_name') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="f-contact_person" class="field-label">Contact Person Name</label>
                    <input id="f-contact_person" type="text" name="contact_person" value="{{ old('contact_person') }}" required class="mt-1 w-full field">
                    @error('contact_person') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="f-school_type" class="field-label">School Type</label>
                    <select id="f-school_type" name="school_type" required class="mt-1 w-full field">
                        <option value="" disabled @selected(! old('school_type'))>Select a type</option>
                        <option value="national" @selected(old('school_type') === 'national')>National</option>
                        <option value="international" @selected(old('school_type') === 'international')>International</option>
                        <option value="online" @selected(old('school_type') === 'online')>Online</option>
                    </select>
                    @error('school_type') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="f-email" class="field-label">Login Email</label>
                    <input id="f-email" type="email" name="email" value="{{ old('email') }}" required class="mt-1 w-full field">
                    @error('email') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="f-password" class="field-label">Password</label>
                    <input id="f-password" type="password" name="password" required class="mt-1 w-full field">
                    @error('password') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="f-password_confirmation" class="field-label">Confirm Password</label>
                    <input id="f-password_confirmation" type="password" name="password_confirmation" required class="mt-1 w-full field">
                </div>
            </div>
        </div>

        <button class="btn btn-primary">Create School</button>
    </form>
</x-admin-layout>
