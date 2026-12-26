{{-- $applications: one easy card per teacher, instead of a wide table. --}}
@forelse ($applications as $application)
    @if ($loop->first) <ul class="space-y-4"> @endif
    <li class="card p-5 sm:p-6">
        <div class="flex items-start gap-4">
            <span class="flex h-14 w-14 shrink-0 items-center justify-center rounded-full bg-navy-50 font-display text-xl font-medium text-navy-900" aria-hidden="true">{{ mb_strtoupper(mb_substr($application->applicant_name, 0, 1)) }}</span>
            <div class="min-w-0 flex-1">
                <p class="flex flex-wrap items-center gap-x-3 gap-y-1">
                    <span dir="auto" class="break-words text-xl font-semibold text-navy-900">{{ $application->applicant_name }}</span>
                    @unless ($application->viewed_at)
                        <span class="rounded-full bg-brand-600 px-2.5 py-0.5 text-sm font-semibold text-white">New</span>
                    @endunless
                </p>
                <p class="mt-0.5 break-words text-gray-700">{{ $application->applicant_email }}</p>
                <p class="text-gray-600">Sent {{ \App\Support\LocalTime::current()->local($application->created_at)->format('j F Y') }}</p>
                @if ($application->message)
                    <p dir="auto" class="mt-3 whitespace-pre-line break-words rounded-xl bg-gray-50 px-4 py-3 text-gray-800">{{ $application->message }}</p>
                @endif
            </div>
        </div>
        <div class="mt-5 grid grid-cols-2 gap-2 sm:flex sm:flex-wrap sm:ps-[4.5rem]">
            <a href="{{ route('school.applications.cv', $application) }}" class="btn btn-primary col-span-2 !text-base"><x-icon name="file" />Open CV</a>
            <a href="mailto:{{ $application->applicant_email }}" class="btn btn-secondary !text-base" title="{{ $application->applicant_email }}"><x-icon name="mail" />Email</a>
            @if ($application->applicant_phone)
                <a href="tel:{{ preg_replace('/[^\d+]/', '', $application->applicant_phone) }}" class="btn btn-secondary !text-base" title="{{ $application->applicant_phone }}"><x-icon name="phone" /><span class="sm:hidden">Call</span><span class="hidden sm:inline">{{ $application->applicant_phone }}</span></a>
            @endif
        </div>
    </li>
    @if ($loop->last) </ul> @endif
@empty
    <div class="card px-6 py-14 text-center">
        <span class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-navy-50 text-navy-900"><x-icon name="file" class="h-7 w-7" /></span>
        <p class="mt-4 text-xl font-semibold text-navy-900">No CVs yet</p>
        <p class="mt-1 text-gray-600">When a teacher sends you their CV, it appears here.</p>
    </div>
@endforelse
