<x-admin-layout title="Schools">
    <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
        <form method="GET" class="flex min-w-0 flex-1 basis-full flex-wrap gap-3 sm:basis-0">
            <input type="search" name="search" value="{{ $search }}" placeholder="Search by name" aria-label="Search by name" class="field h-11 w-full sm:w-64">
            <select name="status" aria-label="Status" class="field h-11 min-w-0 flex-1 sm:w-44 sm:flex-none">
                <option value="">All statuses</option>
                <option value="published" @selected($status === 'published')>Published</option>
                <option value="unpublished" @selected($status === 'unpublished')>Unpublished</option>
                <option value="suspended" @selected($status === 'suspended')>Suspended</option>
            </select>
            <button class="btn btn-navy">Filter</button>
            @if ($search || $status)
                <a href="{{ route('admin.schools.index') }}" class="btn btn-secondary">Clear</a>
            @endif
        </form>
        <a href="{{ route('admin.schools.create') }}" class="btn btn-primary"><x-icon name="plus" class="h-4 w-4" /> Add School</a>
    </div>

    <div class="card overflow-x-auto">
        <table class="data-table">
            <thead>
                <tr>
                    <th>School</th>
                    <th>Type</th>
                                        <th>Status</th>
                    <th>Registered</th>
                    <th><span class="sr-only">Actions</span></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($schools as $school)
                    <tr>
                        <td>
                            <a href="{{ route('admin.schools.show', $school) }}" class="flex min-w-[14rem] items-center gap-3">
                                <x-school-avatar :school="$school" />
                                <span class="min-w-0">
                                    <span class="block font-semibold text-navy-900">{{ $school->name }}</span>
                                    <span class="block text-gray-500">{{ $school->user->email ?? '—' }}</span>
                                </span>
                            </a>
                        </td>
                        <td>{{ $school->schoolTypeLabel() }}</td>
                        <td><x-school-status :school="$school" /></td>
                        <td class="whitespace-nowrap">{{ \App\Support\LocalTime::current()->local($school->created_at)->format('M j, Y') }}</td>
                        <td>
                            <div class="flex items-center justify-end gap-4 whitespace-nowrap">
                                <a href="{{ route('admin.schools.edit', $school) }}" class="link">Edit</a>

                                @if ($school->is_published)
                                    <form method="POST" action="{{ route('admin.schools.unpublish', $school) }}">
                                        @csrf
                                        <button class="min-h-[2.25rem] font-semibold underline-offset-4 text-amber-700 hover:underline">Unpublish</button>
                                    </form>
                                @else
                                    <form method="POST" action="{{ route('admin.schools.publish', $school) }}">
                                        @csrf
                                        <button class="min-h-[2.25rem] font-semibold underline-offset-4 text-emerald-700 hover:underline">Publish</button>
                                    </form>
                                @endif

                                @if ($school->status === 'suspended')
                                    <form method="POST" action="{{ route('admin.schools.reactivate', $school) }}">
                                        @csrf
                                        <button class="min-h-[2.25rem] font-semibold underline-offset-4 text-brand-700 hover:underline">Reactivate</button>
                                    </form>
                                @else
                                    <form method="POST" action="{{ route('admin.schools.suspend', $school) }}" onsubmit="return confirm('Suspend this school? They will not be able to sign in.')">
                                        @csrf
                                        <button class="min-h-[2.25rem] font-semibold underline-offset-4 text-red-700 hover:underline">Suspend</button>
                                    </form>
                                @endif

                                <form method="POST" action="{{ route('admin.schools.destroy', $school) }}" onsubmit="return confirm('Permanently delete this school and all its data?')">
                                    @csrf @method('DELETE')
                                    <button class="min-h-[2.25rem] font-semibold underline-offset-4 text-red-700 hover:underline">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="empty">No schools found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">{{ $schools->links() }}</div>
</x-admin-layout>
