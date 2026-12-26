<x-school-layout title="Programs">
    <x-page-heading title="Your programs" subtitle="What does your school teach? Teachers see this list in your booth." />

    <div class="max-w-3xl space-y-8">
        <form method="POST" action="{{ route('school.programs.store') }}" class="card space-y-5 p-5 sm:p-8">
            @csrf
            <h2 class="text-xl font-semibold text-navy-900">Add a program</h2>
            <div>
                <label for="program-title" class="field-label !text-base">Name</label>
                <input id="program-title" type="text" name="title" required maxlength="255" placeholder="For example: IGCSE" class="field mt-2 h-12 w-full !text-base">
            </div>
            <div>
                <label for="program-description" class="field-label !text-base">A few words about it <span class="font-normal text-gray-600">(optional)</span></label>
                <textarea id="program-description" name="description" rows="2" maxlength="500" class="field mt-2 w-full !text-base"></textarea>
            </div>
            <button class="btn btn-primary btn-lg w-full sm:w-auto"><x-icon name="plus" />Add program</button>
        </form>

        @if ($programs->isNotEmpty())
            <section>
                <h2 class="text-xl font-semibold text-navy-900">In your booth now</h2>
                <ul class="card mt-4 divide-y divide-gray-100">
                    @foreach ($programs as $program)
                        <li class="p-5 sm:px-8" x-data="{ editing: false }">
                            <div x-show="! editing" class="flex flex-wrap items-center justify-between gap-x-6 gap-y-3">
                                <div class="min-w-0 flex-1 basis-60 break-words">
                                    <p dir="auto" class="text-lg font-semibold text-navy-900">{{ $program->title }}</p>
                                    @if ($program->description)
                                        <p dir="auto" class="mt-0.5 text-gray-700">{{ $program->description }}</p>
                                    @endif
                                </div>
                                <div class="flex shrink-0 gap-2">
                                    <button type="button" @click="editing = true" class="btn btn-secondary" aria-label="Change {{ $program->title }}">Change</button>
                                    <form method="POST" action="{{ route('school.programs.destroy', $program) }}" onsubmit="return confirm('Remove this program from your booth?')">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-danger-quiet" aria-label="Remove {{ $program->title }}">Remove</button>
                                    </form>
                                </div>
                            </div>

                            <form x-show="editing" x-cloak method="POST" action="{{ route('school.programs.update', $program) }}" class="space-y-3">
                                @csrf @method('PUT')
                                <input type="text" name="title" value="{{ $program->title }}" required maxlength="255" aria-label="Name" class="field h-12 w-full !text-base">
                                <textarea name="description" rows="2" maxlength="500" aria-label="A few words about it" class="field w-full !text-base">{{ $program->description }}</textarea>
                                <div class="flex gap-2">
                                    <button class="btn btn-primary">Save</button>
                                    <button type="button" @click="editing = false" class="btn btn-secondary">Cancel</button>
                                </div>
                            </form>
                        </li>
                    @endforeach
                </ul>
            </section>
        @endif
    </div>
</x-school-layout>
