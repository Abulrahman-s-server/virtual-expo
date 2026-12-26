<x-admin-layout title="Dashboard">
    <div class="card grid gap-px overflow-hidden bg-gray-200 grid-cols-2 lg:grid-cols-4">
        <x-stat label="Schools" :value="number_format($totalSchools)" :href="route('admin.schools.index')">
            {{ number_format($publishedSchools) }} published
        </x-stat>
        <x-stat label="Waiting to be published" :value="number_format($unpublishedSchools)" :href="route('admin.schools.index', ['status' => 'unpublished'])">
            {{ $suspendedSchools ? number_format($suspendedSchools).' suspended' : 'None suspended' }}
        </x-stat>
        <x-stat label="Teachers" :value="number_format($totalTeachers)" :href="route('admin.teachers.index')">
            Registered accounts
        </x-stat>
        <x-stat label="Applications" :value="number_format($totalApplications)" :href="route('admin.applications.index')">
            CVs sent to schools
        </x-stat>
    </div>

    <div class="mt-8 grid items-start gap-6 lg:grid-cols-5">
        <section class="card min-w-0 lg:col-span-3">
            <div class="flex items-center justify-between border-b border-gray-100 px-6 py-4">
                <h2 class="card-title"><x-icon name="school" /> Newest schools</h2>
                <a href="{{ route('admin.schools.index') }}" class="link text-sm">View all</a>
            </div>
            <div class="divide-y divide-gray-100">
                @forelse ($recentSchools as $school)
                    <a href="{{ route('admin.schools.show', $school) }}" class="flex items-center gap-4 px-6 py-3.5 transition-colors hover:bg-gray-50">
                        <x-school-avatar :school="$school" />
                        <span class="min-w-0 flex-1">
                            <span class="block truncate text-sm font-semibold text-navy-900">{{ $school->name }}</span>
                            <span class="block text-sm text-gray-500">Joined {{ $school->created_at->diffForHumans() }}</span>
                        </span>
                        <x-school-status :school="$school" />
                    </a>
                @empty
                    <p class="empty">No schools yet. They appear here as soon as one registers.</p>
                @endforelse
            </div>
        </section>

        <section class="card min-w-0 lg:col-span-2">
            <div class="flex items-center justify-between border-b border-gray-100 px-6 py-4">
                <h2 class="card-title"><x-icon name="clock" /> Recent activity</h2>
                <a href="{{ route('admin.activity.index') }}" class="link text-sm">View all</a>
            </div>
            <ul class="divide-y divide-gray-100">
                @forelse ($recentActivity as $log)
                    <li class="px-6 py-3">
                        <p class="break-words text-sm text-navy-900">{{ $log->description }}</p>
                        <p class="mt-0.5 text-sm text-gray-500">{{ $log->created_at->diffForHumans() }}</p>
                    </li>
                @empty
                    <li class="empty">No activity yet.</li>
                @endforelse
            </ul>
        </section>
    </div>
</x-admin-layout>
