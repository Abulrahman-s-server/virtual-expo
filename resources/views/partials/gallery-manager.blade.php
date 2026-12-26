{{-- $images, $storeUrl, $destroyUrl(image) --}}
<form method="POST" action="{{ $storeUrl }}" enctype="multipart/form-data" class="card p-6">
    @csrf
    <h2 class="card-title"><x-icon name="upload" /> Add a photo</h2>
    <label for="gallery-image" class="hint mt-1 block">JPG or PNG, up to 4 MB. Photos appear in the public booth.</label>
    <div class="mt-4 flex flex-wrap items-center gap-3">
        <input id="gallery-image" type="file" name="image" accept="image/*" required class="field-file min-w-0 flex-1 basis-64">
        <button class="btn btn-primary">Upload</button>
    </div>
</form>

@if ($images->isEmpty())
    <p class="card empty mt-6">No photos yet.</p>
@else
    <div class="mt-6 grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-4">
        @foreach ($images as $image)
            <figure class="card overflow-hidden">
                <img src="{{ $image->thumbUrl() }}" alt="Photo {{ $loop->iteration }}" loading="lazy" class="aspect-[4/3] w-full object-cover">
                <figcaption class="flex items-center justify-between gap-2 p-2.5">
                    <a href="{{ $image->url() }}" target="_blank" rel="noopener" class="link px-1.5 text-sm">View</a>
                    <form method="POST" action="{{ $destroyUrl($image) }}" onsubmit="return confirm('Remove this image?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-danger-quiet" aria-label="Remove photo {{ $loop->iteration }}">Remove</button>
                    </form>
                </figcaption>
            </figure>
        @endforeach
    </div>
@endif
