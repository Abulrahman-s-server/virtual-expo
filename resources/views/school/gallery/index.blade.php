<x-school-layout title="Photos">
    <x-page-heading title="Your photos" subtitle="Show teachers your campus, classrooms and people." />

    {{-- Choosing a photo sends it straight away: one step instead of two. --}}
    <form method="POST" action="{{ route('school.gallery.store') }}" enctype="multipart/form-data" x-data="{ sending: false }">
        @csrf
        <label for="gallery-image" class="cv-dropzone flex cursor-pointer flex-col items-center gap-3 rounded-3xl border-2 border-dashed border-brand-300 bg-brand-50/60 px-6 py-10 text-center transition-colors hover:border-brand-600">
            <span class="flex h-16 w-16 items-center justify-center rounded-full bg-brand-600 text-white"><x-icon name="image" class="h-8 w-8" /></span>
            <span class="text-xl font-semibold text-navy-900" x-text="sending ? 'Adding your photo...' : 'Add a photo'" role="status">Add a photo</span>
            <span class="text-gray-700">JPG or PNG, up to 4 MB</span>
            <input id="gallery-image" type="file" name="image" accept="image/*" required class="sr-only" @change="if ($el.files.length) { sending = true; $el.form.submit() }">
        </label>
        <noscript><button class="btn btn-primary mt-3">Upload</button></noscript>
    </form>

    @if ($images->isNotEmpty())
        <ul class="mt-8 grid grid-cols-2 gap-4 sm:grid-cols-3">
            @foreach ($images as $image)
                <li class="card overflow-hidden">
                    <a href="{{ $image->url() }}" target="_blank" rel="noopener"><img src="{{ $image->thumbUrl() }}" alt="Photo {{ $loop->iteration }}" loading="lazy" class="aspect-[4/3] w-full object-cover"></a>
                    <form method="POST" action="{{ route('school.gallery.destroy', $image) }}" onsubmit="return confirm('Remove this photo?')" class="p-2">
                        @csrf @method('DELETE')
                        <button class="btn btn-danger-quiet w-full" aria-label="Remove photo {{ $loop->iteration }}">Remove</button>
                    </form>
                </li>
            @endforeach
        </ul>
    @endif
</x-school-layout>
