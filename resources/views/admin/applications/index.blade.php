<x-admin-layout title="Applications">
    <form method="GET" class="mb-6 flex flex-wrap gap-3">
        <select name="school" aria-label="School" class="field h-11 w-full sm:w-72">
            <option value="">All schools</option>
            @foreach ($schools as $school)
                <option value="{{ $school->id }}" @selected($selectedSchool == $school->id)>{{ $school->name }}</option>
            @endforeach
        </select>
        <button class="btn btn-navy">Filter</button>
        @if ($selectedSchool)
            <a href="{{ route('admin.applications.index') }}" class="btn btn-secondary">Clear</a>
        @endif
    </form>

    @include('partials.applications-table', ['cvRouteName' => 'admin.applications.cv', 'showSchool' => true])

    <div class="mt-6">{{ $applications->links() }}</div>
</x-admin-layout>
