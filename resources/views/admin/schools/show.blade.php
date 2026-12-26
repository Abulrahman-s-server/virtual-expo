<x-admin-layout title="School Details">
    <x-back-link :href="route('admin.schools.index')">Schools</x-back-link>

    <div class="mb-8 flex flex-wrap items-center gap-4">
        <x-school-avatar :school="$school" class="!h-16 !w-16 !text-lg" />
        <div class="min-w-0 flex-1 basis-60">
            <h2 class="break-words text-2xl font-semibold text-navy-900">{{ $school->name }}</h2>
            <p class="break-words text-sm text-gray-600">{{ $school->user->email ?? '' }}</p>
        </div>
        <x-school-status :school="$school" />
        @if ($school->is_published)
            <form method="POST" action="{{ route('admin.schools.unpublish', $school) }}">
                @csrf
                <button class="btn btn-secondary">Unpublish</button>
            </form>
        @else
            <form method="POST" action="{{ route('admin.schools.publish', $school) }}">
                @csrf
                <button class="btn btn-secondary">Publish</button>
            </form>
        @endif
        <a href="{{ route('admin.schools.edit', $school) }}" class="btn btn-primary">Edit school</a>
    </div>

    <div class="grid gap-6 lg:grid-cols-3">
        <div class="lg:col-span-2 space-y-6">
            <div class="card p-6">
                <h3 class="card-title">Profile</h3>
                <dl class="mt-4 grid gap-5 text-sm sm:grid-cols-2">
                    <div><dt class="text-gray-600">School Type</dt><dd class="mt-0.5 break-words font-medium text-navy-900">{{ $school->schoolTypeLabel() }}</dd></div>
                    <div><dt class="text-gray-600">Contact Person</dt><dd class="mt-0.5 break-words font-medium text-navy-900">{{ $school->contact_person ?: '—' }}</dd></div>
                    <div><dt class="text-gray-600">Contact Email</dt><dd class="mt-0.5 break-words font-medium text-navy-900">{{ $school->contact_email ?: '—' }}</dd></div>
                    <div><dt class="text-gray-600">Phone</dt><dd class="mt-0.5 break-words font-medium text-navy-900">{{ $school->contact_phone ?: '—' }}</dd></div>
                    <div><dt class="text-gray-600">Website</dt><dd class="mt-0.5 break-words font-medium text-navy-900">{{ $school->website ?: '—' }}</dd></div>
                    <div class="sm:col-span-2"><dt class="text-gray-600">Address</dt><dd class="mt-0.5 break-words font-medium text-navy-900">{{ $school->address ?: '—' }}</dd></div>
                    <div class="sm:col-span-2"><dt class="text-gray-600">Short Description</dt><dd class="mt-0.5 break-words font-medium text-navy-900">{{ $school->short_description ?: '—' }}</dd></div>
                </dl>
            </div>

            <div class="card divide-y divide-gray-100">
                @foreach ([
                    ['Programs', $school->programs->count(), route('admin.schools.programs.index', $school), 'list'],
                    ['Gallery photos', $school->galleryImages->count(), route('admin.schools.gallery.index', $school), 'image'],
                    ['Applications', $school->applications->count(), route('admin.applications.index', ['school' => $school->id]), 'file'],
                ] as [$label, $total, $url, $icon])
                    <a href="{{ $url }}" class="flex min-h-[3.75rem] items-center gap-3 px-6 text-sm font-semibold text-navy-900 transition-colors hover:bg-gray-50">
                        <x-icon :name="$icon" class="h-5 w-5 text-brand-600" />
                        <span class="flex-1">{{ $label }}</span>
                        <span class="tabular-nums text-gray-600">{{ number_format($total) }}</span>
                        <span aria-hidden="true" class="text-gray-400">&rarr;</span>
                    </a>
                @endforeach
            </div>
        </div>

        <div class="hall self-start rounded-xl p-8">
            <div class="booth-frame mx-auto max-w-xs">
                @if (! empty($boothSettings['booth_template_path']))
                    <img src="{{ \App\Support\WebImage::url($boothSettings['booth_template_path']) }}" class="booth-template-img" alt="">
                @else
                    <x-booth-placeholder-svg class="booth-template-svg" />
                @endif
                @if ($school->logo_path)
                    <img src="{{ $school->logoUrl() }}" alt="" class="booth-logo"
                        style="top:{{ $boothSettings['booth_logo_y'] ?? 71.5 }}%; left:{{ $boothSettings['booth_logo_x'] ?? 50 }}%; width:{{ $boothSettings['booth_logo_width'] ?? 48 }}%; max-height:{{ $boothSettings['booth_logo_max_height'] ?? 13 }}%;">
                @endif
                <x-booth-name-svg :name="$school->name" path-id="admin-show-name-path" :curve="$boothSettings['booth_name_curve'] ?? 120"
                    :x="$boothSettings['booth_name_x'] ?? 50" :y="$boothSettings['booth_name_y'] ?? 7.3" />
            </div>
        </div>
    </div>
</x-admin-layout>
