@php
    $previewNamePathId = $previewNamePathId ?? 'booth-editor-preview-name-path';
@endphp

<div class="grid gap-8 lg:grid-cols-3">
    <form method="POST" action="{{ $updateUrl }}" enctype="multipart/form-data" class="space-y-6 lg:col-span-2">
        @csrf
        @method('PUT')

        <div class="card p-6">
            <h2 class="card-title"><x-icon name="user" /> Basics</h2>

            <div class="mt-5">
                <label for="preview-name" class="field-label">School Name</label>
                <input type="text" name="name" id="preview-name" aria-label="School Name" value="{{ old('name', $school->name) }}" required class="mt-1 w-full field">
            </div>

            <div class="mt-4">
                <label for="f-school_type" class="field-label">School Type</label>
                <select id="f-school_type" name="school_type" required class="mt-1 w-full field">
                    <option value="" disabled @selected(! old('school_type', $school->school_type))>Select a type</option>
                    <option value="national" @selected(old('school_type', $school->school_type) === 'national')>National</option>
                    <option value="international" @selected(old('school_type', $school->school_type) === 'international')>International</option>
                    <option value="online" @selected(old('school_type', $school->school_type) === 'online')>Online</option>
                </select>
            </div>

            <div class="mt-4">
                <label for="logo-input" class="field-label">Logo</label>
                @if ($school->logo_path)
                    <div class="mt-1 mb-3 flex items-center gap-3">
                        <img src="{{ $school->logoUrl() }}" alt="" class="h-14 w-14 shrink-0 rounded-lg object-contain ring-1 ring-gray-200">
                        <a href="{{ route('schools.logo.download', $school) }}" class="btn btn-sm btn-secondary"
                           title="Download the current logo">Download current logo
                        </a>
                    </div>
                @endif
                <input type="file" name="logo" id="logo-input" accept="image/*" class="mt-1 w-full field-file">
                <p class="mt-1 text-sm text-gray-500">PNG or JPG, up to 2 MB. It appears on your booth counter.</p>
            </div>
        </div>

        <div class="card p-6">
            <h2 class="card-title"><x-icon name="list" /> About</h2>
            <label for="booth-about" class="hint mt-1 block">Introduce your school: curriculum, community, what makes it a good place to teach.</label>
            <textarea id="booth-about" name="full_description" rows="7" class="mt-3 w-full field">{{ old('full_description', $school->full_description) }}</textarea>
        </div>

        <div class="card p-6">
            <h2 class="card-title"><x-icon name="link" /> Media &amp; Links</h2>
            <div class="mt-5 grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="f-video_url" class="field-label">YouTube Video URL</label>
                    <input id="f-video_url" type="url" name="video_url" value="{{ old('video_url', $school->video_url) }}" placeholder="https://youtube.com/..." class="mt-1 w-full field">
                </div>
                <div>
                    <label for="f-zoom_url" class="field-label">Zoom / Meeting URL</label>
                    <input id="f-zoom_url" type="url" name="zoom_url" value="{{ old('zoom_url', $school->zoom_url) }}" class="mt-1 w-full field">
                </div>
            </div>
        </div>

        <button type="submit" class="btn btn-primary">
            Save Changes
        </button>
    </form>

    <div>
        <div class="sticky top-24 card p-6">
            <h2 class="card-title"><x-icon name="external" /> Live Preview</h2>
            <div class="hall mx-auto mt-5 max-w-xs rounded-xl p-6">
                @include('partials.booth-preview')
            </div>
            <p class="mt-3 text-center text-sm text-gray-500">How your booth looks in the expo hall.</p>
        </div>
    </div>
</div>
