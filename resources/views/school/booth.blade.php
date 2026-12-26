<x-school-layout title="My booth">
    <x-page-heading title="My booth" subtitle="This is what teachers see when they visit you. Press Save when you finish." />

    <div class="grid items-start gap-10 lg:grid-cols-[minmax(0,1fr)_20rem]">
        <form method="POST" action="{{ route('school.booth.update') }}" enctype="multipart/form-data" class="min-w-0 space-y-6">
            @csrf
            @method('PUT')

            <section class="card space-y-6 p-5 sm:p-8">
                <h2 class="text-xl font-semibold text-navy-900">Your school</h2>
                <div>
                    <label for="preview-name" class="field-label !text-base">School name</label>
                    <input type="text" name="name" id="preview-name" value="{{ old('name', $school->name) }}" required class="field mt-2 h-12 w-full !text-base">
                </div>

                <fieldset>
                    <legend class="field-label !text-base">School type</legend>
                    <div class="mt-2 grid gap-2 sm:grid-cols-3">
                        @foreach (['national' => 'National', 'international' => 'International', 'online' => 'Online'] as $type => $label)
                            <label class="relative cursor-pointer">
                                <input type="radio" name="school_type" value="{{ $type }}" required @checked(old('school_type', $school->school_type) === $type) class="peer sr-only">
                                <span class="flex h-12 items-center justify-center rounded-xl border-2 border-gray-300 px-2 font-semibold text-navy-900 transition-colors hover:border-gray-400 peer-checked:border-brand-600 peer-checked:bg-brand-50 peer-checked:text-brand-800 peer-focus-visible:outline peer-focus-visible:outline-2 peer-focus-visible:outline-offset-2 peer-focus-visible:outline-brand-500">{{ $label }}</span>
                            </label>
                        @endforeach
                    </div>
                </fieldset>

                <div>
                    <label for="logo-input" class="field-label !text-base">Logo</label>
                    <p class="mt-0.5 text-gray-600">It goes on the front of your booth. A picture up to 2 MB.</p>
                    <div class="mt-3 flex items-center gap-4">
                        @if ($school->logo_path)
                            <img src="{{ $school->logoUrl() }}" alt="Your current logo" class="h-16 w-16 shrink-0 rounded-xl object-contain ring-1 ring-gray-200">
                        @endif
                        <input type="file" name="logo" id="logo-input" accept="image/*" class="field-file w-full min-w-0 !text-base">
                    </div>
                </div>
            </section>

            <section class="card p-5 sm:p-8">
                <h2 class="text-xl font-semibold text-navy-900"><label for="booth-about">About your school</label></h2>
                <p class="mt-0.5 text-gray-600">What makes it a good place to teach? A few sentences are enough.</p>
                <textarea id="booth-about" name="full_description" rows="7" class="field mt-3 w-full !text-base">{{ old('full_description', $school->full_description) }}</textarea>
            </section>

            <section class="card space-y-6 p-5 sm:p-8">
                <h2 class="text-xl font-semibold text-navy-900">Meet teachers live</h2>
                <div>
                    <label for="f-zoom_url" class="field-label !text-base">Video call link <span class="font-normal text-gray-600">(optional)</span></label>
                    <p class="mt-0.5 text-gray-600">Paste your Zoom, Teams or Google Meet link here.</p>
                    <input id="f-zoom_url" type="url" name="zoom_url" value="{{ old('zoom_url', $school->zoom_url) }}" placeholder="https://" class="field mt-2 h-12 w-full !text-base">
                </div>
                <div>
                    <label for="f-video_url" class="field-label !text-base">YouTube video <span class="font-normal text-gray-600">(optional)</span></label>
                    <p class="mt-0.5 text-gray-600">Paste the link of a video about your school.</p>
                    <input id="f-video_url" type="url" name="video_url" value="{{ old('video_url', $school->video_url) }}" placeholder="https://youtube.com/..." class="field mt-2 h-12 w-full !text-base">
                </div>
            </section>

            <div class="save-bar sticky z-10 rounded-2xl border border-gray-200 bg-white p-3 shadow-lift">
                <button type="submit" class="btn btn-primary btn-lg w-full">Save my booth</button>
            </div>
        </form>

        <div class="hall sticky top-24 hidden rounded-3xl px-9 pb-9 pt-7 text-center lg:block">
            <p class="mb-6 text-lg font-semibold text-white">Your booth in the hall</p>
            @include('partials.booth-preview', ['previewNamePathId' => 'school-preview-name-path'])
        </div>
    </div>
</x-school-layout>
