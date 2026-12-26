{{-- $programs, $storeUrl, $updateUrl(program), $destroyUrl(program) --}}
<div class="grid items-start gap-6 lg:grid-cols-3">
    <form method="POST" action="{{ $storeUrl }}" class="card space-y-4 p-6">
        @csrf
        <h2 class="card-title"><x-icon name="plus" /> Add a program</h2>
        <div>
            <label for="program-title" class="field-label">Title</label>
            <input id="program-title" type="text" name="title" required maxlength="255" placeholder="e.g. IGCSE" class="field mt-1.5 w-full">
        </div>
        <div>
            <label for="program-description" class="field-label">Short description <span class="font-normal text-gray-500">(optional)</span></label>
            <textarea id="program-description" name="description" rows="3" maxlength="500" class="field mt-1.5 w-full"></textarea>
        </div>
        <button class="btn btn-primary">Add Program</button>
    </form>

    <div class="card divide-y divide-gray-100 lg:col-span-2">
        @forelse ($programs as $program)
            <div class="p-5 sm:px-6" x-data="{ editing: false }">
                <div x-show="!editing" class="flex flex-wrap items-start justify-between gap-x-6 gap-y-2">
                    <div class="min-w-0 flex-1 basis-60 break-words">
                        <p class="font-semibold text-navy-900">{{ $program->title }}</p>
                        @if ($program->description)
                            <p class="mt-1 text-sm text-gray-600">{{ $program->description }}</p>
                        @endif
                    </div>
                    <div class="flex shrink-0 gap-2">
                        <button type="button" @click="editing = true" class="btn btn-sm btn-secondary" aria-label="Edit {{ $program->title }}">Edit</button>
                        <form method="POST" action="{{ $destroyUrl($program) }}" onsubmit="return confirm('Delete this program?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-danger-quiet" aria-label="Delete {{ $program->title }}">Delete</button>
                        </form>
                    </div>
                </div>

                <form x-show="editing" x-cloak method="POST" action="{{ $updateUrl($program) }}" class="space-y-3">
                    @csrf @method('PUT')
                    <input type="text" name="title" value="{{ $program->title }}" required maxlength="255" aria-label="Title" class="field w-full">
                    <textarea name="description" rows="2" maxlength="500" aria-label="Short description" class="field w-full">{{ $program->description }}</textarea>
                    <div class="flex gap-2">
                        <button class="btn btn-sm btn-primary">Save</button>
                        <button type="button" @click="editing = false" class="btn btn-sm btn-secondary">Cancel</button>
                    </div>
                </form>
            </div>
        @empty
            <p class="empty">No programs yet. Programs you add appear in the public booth.</p>
        @endforelse
    </div>
</div>
