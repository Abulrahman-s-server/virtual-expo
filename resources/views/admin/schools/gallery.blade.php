<x-admin-layout title="Gallery">
    <x-back-link :href="route('admin.schools.show', $school)">{{ $school->name }}</x-back-link>

    @include('partials.gallery-manager', [
        'storeUrl' => route('admin.schools.gallery.store', $school),
        'destroyUrl' => fn ($image) => route('admin.schools.gallery.destroy', [$school, $image]),
    ])
</x-admin-layout>
