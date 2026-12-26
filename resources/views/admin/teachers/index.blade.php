<x-admin-layout title="Teachers">
    <form method="GET" class="mb-6 flex flex-wrap gap-3">
        <input type="search" name="search" value="{{ $search }}" placeholder="Search by name or email" aria-label="Search by name or email" class="field h-11 w-full sm:w-72">
        <select name="status" aria-label="Status" class="field h-11 min-w-0 flex-1 sm:w-44 sm:flex-none">
            <option value="">All statuses</option>
            <option value="active" @selected($status === 'active')>Active</option>
            <option value="suspended" @selected($status === 'suspended')>Suspended</option>
        </select>
        <button class="btn btn-navy">Filter</button>
        @if ($search || $status)
            <a href="{{ route('admin.teachers.index') }}" class="btn btn-secondary">Clear</a>
        @endif
    </form>

    <div class="card overflow-x-auto">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Status</th>
                    <th>Registered</th>
                    <th><span class="sr-only">Actions</span></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($teachers as $teacher)
                    <tr>
                        <td class="font-semibold !text-navy-900">{{ $teacher->user->name ?? '—' }}</td>
                        <td>{{ $teacher->user->email ?? '—' }}</td>
                        <td>{{ $teacher->phone }}</td>
                        <td>
                            @if ($teacher->status === 'suspended')
                                <span class="badge badge-bad">Suspended</span>
                            @else
                                <span class="badge badge-good">Active</span>
                            @endif
                        </td>
                        <td class="whitespace-nowrap">{{ \App\Support\LocalTime::current()->local($teacher->created_at)->format('M j, Y') }}</td>
                        <td>
                            <div class="flex items-center justify-end gap-4 whitespace-nowrap">
                                <a href="{{ route('admin.teachers.edit', $teacher) }}" class="link">Reset Password</a>

                                @if ($teacher->status === 'suspended')
                                    <form method="POST" action="{{ route('admin.teachers.reactivate', $teacher) }}">
                                        @csrf
                                        <button class="min-h-[2.25rem] font-semibold underline-offset-4 text-brand-700 hover:underline">Reactivate</button>
                                    </form>
                                @else
                                    <form method="POST" action="{{ route('admin.teachers.suspend', $teacher) }}" onsubmit="return confirm('Suspend this teacher? They will not be able to sign in.')">
                                        @csrf
                                        <button class="min-h-[2.25rem] font-semibold underline-offset-4 text-red-700 hover:underline">Suspend</button>
                                    </form>
                                @endif

                                <form method="POST" action="{{ route('admin.teachers.destroy', $teacher) }}" onsubmit="return confirm('Permanently delete this teacher account?')">
                                    @csrf @method('DELETE')
                                    <button class="min-h-[2.25rem] font-semibold underline-offset-4 text-red-700 hover:underline">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="empty">No teachers found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">{{ $teachers->links() }}</div>
</x-admin-layout>
