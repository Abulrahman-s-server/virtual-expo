{{-- $applications, $cvRouteName, $showSchool --}}
@php
    $showSchool = $showSchool ?? false;
@endphp

<div class="card overflow-x-auto">
    <table class="data-table">
        <thead>
            <tr>
                <th>Applicant</th>
                @if ($showSchool) <th>School</th> @endif
                <th>Phone</th>
                <th>Message</th>
                <th>Submitted</th>
                <th><span class="sr-only">CV</span></th>
            </tr>
        </thead>
        <tbody>
            @forelse ($applications as $application)
                <tr>
                    <td>
                        <span class="flex items-center gap-2">
                            <span class="whitespace-nowrap font-semibold text-navy-900">{{ $application->applicant_name }}</span>
                            @if (! $application->viewed_at)
                                <span class="rounded-md bg-brand-50 px-1.5 py-0.5 text-xs font-semibold text-brand-700">{{ $showSchool ? 'Not opened yet' : 'New' }}</span>
                            @endif
                        </span>
                        <a href="mailto:{{ $application->applicant_email }}" class="text-gray-600 underline-offset-4 hover:underline">{{ $application->applicant_email }}</a>
                    </td>
                    @if ($showSchool) <td>{{ $application->school->name ?? '—' }}</td> @endif
                    <td class="whitespace-nowrap">{{ $application->applicant_phone ?: '—' }}</td>
                    <td class="min-w-[14rem] max-w-xs">
                        @if ($application->message)
                            <span class="line-clamp-2" title="{{ $application->message }}">{{ $application->message }}</span>
                        @else
                            —
                        @endif
                    </td>
                    <td class="whitespace-nowrap">{{ \App\Support\LocalTime::current()->local($application->created_at)->format('M j, Y') }}</td>
                    <td class="text-end">
                        <a href="{{ route($cvRouteName, $application) }}" class="btn btn-sm btn-secondary whitespace-nowrap">Download CV</a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="{{ $showSchool ? 6 : 5 }}" class="empty">No applications yet.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
