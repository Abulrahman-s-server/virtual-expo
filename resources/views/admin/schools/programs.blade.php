<x-admin-layout title="Programs">
    <x-back-link :href="route('admin.schools.show', $school)">{{ $school->name }}</x-back-link>

    @include('partials.programs-manager', [
        'storeUrl' => route('admin.schools.programs.store', $school),
        'updateUrl' => fn ($program) => route('admin.schools.programs.update', [$school, $program]),
        'destroyUrl' => fn ($program) => route('admin.schools.programs.destroy', [$school, $program]),
    ])
</x-admin-layout>
