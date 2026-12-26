<x-school-layout title="CVs">
    <x-page-heading title="CVs from teachers" subtitle="Newest first. Open a CV, then email or call the teacher." />

    <div class="max-w-4xl">
        @include('school.applications.list')

        <div class="mt-6">{{ $applications->links() }}</div>
    </div>
</x-school-layout>
