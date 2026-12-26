@php
    $blocked = $school->is_published ? null : $school->publishBlockedReason();
    $steps = [
        ['Add your logo', 'It goes on the front of your booth.', 'Add logo', filled($school->logo_path), route('school.booth.edit').'#logo-input'],
        ['Tell teachers about your school', 'A few friendly sentences are enough.', 'Write about us', filled($school->full_description), route('school.booth.edit').'#booth-about'],
        ['Add your video call link', 'Teachers press it to talk to you live, on Zoom or any other app.', 'Add link', filled($school->zoom_url), route('school.booth.edit').'#f-zoom_url'],
        ['List your programs', 'For example IGCSE, American or IB.', 'Add programs', $school->programs()->exists(), route('school.programs.index')],
        ['Add some photos', 'Show your campus, classrooms and people.', 'Add photos', $school->galleryImages()->exists(), route('school.gallery.index')],
    ];
    $done = count(array_filter($steps, fn ($step) => $step[3]));
    $next = collect($steps)->first(fn ($step) => ! $step[3]);
    [$statusText, $statusClass] = match (true) {
        $school->is_published => ['Your booth is open', 'bg-emerald-100 text-emerald-900'],
        $school->isPendingApproval() => ['Waiting for approval', 'bg-amber-100 text-amber-900'],
        default => ['Your booth is hidden', 'bg-amber-100 text-amber-900'],
    };
@endphp

{{-- Everything on one screen: the booth and its next step, then the CVs beside it. --}}
<x-school-layout title="Home" fit>
    <div class="flex min-h-0 flex-1 flex-col gap-4 lg:grid lg:grid-cols-[minmax(0,1.6fr)_minmax(0,1fr)] lg:grid-rows-[minmax(0,1fr)_auto] lg:gap-5">
    <section class="school-stage hall flex flex-1 shrink-0 md:min-h-0 md:shrink md:overflow-y-auto rounded-3xl text-white shadow-lift">
        <div class="m-auto flex h-full w-full items-center gap-8 p-6 sm:p-8 lg:px-10 short:!py-5">
            <div class="min-w-0 flex-1">
                <span class="inline-flex items-center rounded-full px-4 py-1.5 font-semibold {{ $statusClass }}">{{ $statusText }}</span>
                <h1 class="mt-4 text-balance break-words font-display text-3xl font-medium leading-tight xl:text-4xl short:!mt-2.5 short:!text-2xl">Hello, {{ $school->name }}</h1>

                @if ($blocked && ! $errors->has('publish'))
                    <p class="mt-4 max-w-lg text-lg text-navy-100">{{ $blocked }}</p>
                @endif

                @if ($next)
                    <div class="mt-5 border-t border-white/20 pt-5 short:!mt-3 short:!pt-3">
                        <p class="font-semibold text-gold-300">Next step</p>
                        <h2 class="mt-0.5 text-2xl font-semibold short:!text-xl">{{ $next[0] }}</h2>
                        <p class="mt-1 text-lg text-navy-100">{{ $next[1] }}</p>
                    </div>
                @elseif ($school->is_published)
                    <p class="mt-4 max-w-lg text-lg text-navy-100">Everything is ready. Teachers can visit your booth and send you their CVs.</p>
                @elseif (! $blocked)
                    <p class="mt-4 max-w-lg text-lg text-navy-100">Everything is ready. Open your booth so teachers can visit it.</p>
                @endif

                <div class="mt-6 grid grid-cols-2 gap-3 sm:flex sm:flex-row sm:flex-wrap short:!mt-4 short:!gap-2">
                    @if ($next)
                        <a href="{{ $next[4] }}" class="btn btn-lg !px-3 sm:!px-7 bg-gold-300 text-navy-950 hover:bg-gold-200">{{ $next[2] }}</a>
                    @endif
                    @if ($school->is_published)
                        <a href="{{ route('home') }}#booth-{{ $school->slug }}" class="btn btn-lg !px-3 sm:!px-7 {{ $next ? 'border border-white/50 text-white hover:bg-white/10' : 'bg-gold-300 text-navy-950 hover:bg-gold-200' }}">See my booth</a>
                    @elseif (! $blocked)
                        <form method="POST" action="{{ route('school.booth.publish') }}" class="col-span-2">
                            @csrf
                            <button class="btn btn-lg !px-3 sm:!px-7 w-full {{ $next ? 'border border-white/50 text-white hover:bg-white/10' : 'bg-gold-300 text-navy-950 hover:bg-gold-200' }}">Open my booth to visitors</button>
                        </form>
                    @endif
                </div>
            </div>

            <x-booth-figure :school="$school" :booth-settings="$boothSettings" path-id="my-booth-name" class="school-booth hidden shrink-0 md:block" aria-hidden="true" />
        </div>
    </section>

    <section class="card hidden min-h-0 flex-col overflow-hidden lg:row-span-2 lg:flex">
        <div class="flex shrink-0 items-center justify-between gap-4 border-b border-gray-200 px-5 py-3.5">
            <h2 class="text-xl font-semibold tracking-tight text-navy-900">Latest CVs</h2>
            @if ($applicationsCount)
                <a href="{{ route('school.applications.index') }}" class="link inline-flex min-h-[2.5rem] items-center">See all {{ number_format($applicationsCount) }}</a>
            @endif
        </div>
        <ul class="min-h-0 flex-1 divide-y divide-gray-100 overflow-y-auto scrollbar-thin">
            @forelse ($applications as $application)
                <li class="flex items-center gap-3 px-5 py-3.5">
                    <div class="min-w-0 flex-1">
                        <p class="flex items-center gap-2">
                            <span dir="auto" class="truncate text-lg font-semibold text-navy-900">{{ $application->applicant_name }}</span>
                            @unless ($application->viewed_at)
                                <span class="rounded-full bg-brand-600 px-2 text-sm font-semibold text-white">New</span>
                            @endunless
                        </p>
                        <p class="truncate text-gray-600">Sent {{ \App\Support\LocalTime::current()->local($application->created_at)->format('j F') }}</p>
                    </div>
                    <a href="{{ route('school.applications.cv', $application) }}" class="btn btn-secondary shrink-0" aria-label="Open the CV of {{ $application->applicant_name }}">Open CV</a>
                </li>
            @empty
                <li class="flex h-full flex-col items-center justify-center px-6 py-10 text-center">
                    <span class="flex h-14 w-14 items-center justify-center rounded-full bg-navy-50 text-navy-900"><x-icon name="file" class="h-6 w-6" /></span>
                    <p class="mt-3 text-lg font-semibold text-navy-900">No CVs yet</p>
                    <p class="mt-1 text-gray-600">When a teacher sends you their CV, it appears here.</p>
                </li>
            @endforelse
        </ul>
    </section>

    <div class="min-w-0 shrink-0">
        <ol class="card hidden grid-cols-5 overflow-hidden lg:grid">
            @foreach ($steps as [$label, $hint, $action, $isDone, $url])
                <li class="border-s border-gray-100 first:border-s-0">
                    <a href="{{ $url }}" title="{{ $label }}" class="flex h-full flex-col items-center gap-2 px-2 py-4 text-center text-sm leading-tight transition-colors hover:bg-gray-50 short:!gap-1 short:!py-2.5 {{ $isDone ? 'text-gray-600' : 'font-semibold text-navy-900' }}">
                        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full font-semibold {{ $isDone ? 'bg-emerald-700 text-white' : 'border-2 border-gray-300 text-gray-600' }}">
                            @if ($isDone) <x-icon name="check" class="h-4 w-4" stroke-width="3" /> @else {{ $loop->iteration }} @endif
                        </span>
                        {{ ['Logo', 'About us', 'Video link', 'Programs', 'Photos'][$loop->index] }}
                        <span class="sr-only">{{ $isDone ? '(done)' : '(to do)' }}</span>
                    </a>
                </li>
            @endforeach
        </ol>

        <div class="grid grid-cols-2 gap-3 pe-16 sm:pe-0 lg:hidden">
            <a href="{{ route('school.applications.index') }}" class="card block p-4">
                <span class="block text-3xl font-semibold tabular-nums text-navy-900">{{ number_format($applicationsCount) }}</span>
                <span class="text-gray-700">{{ $applicationsCount === 1 ? 'CV received' : 'CVs received' }}</span>
            </a>
            <a href="{{ $next[4] ?? route('school.booth.edit') }}" class="card block p-4">
                <span class="block text-3xl font-semibold tabular-nums text-navy-900">{{ $done }}/{{ count($steps) }}</span>
                <span class="text-gray-700">booth steps done</span>
            </a>
        </div>

        @if ($school->is_published)
            <form method="POST" action="{{ route('school.booth.unpublish') }}" class="text-center lg:-mb-10" onsubmit="return confirm('Hide your booth? Teachers will not be able to visit it until you open it again.')">
                @csrf
                <button class="min-h-[2.5rem] px-2 text-sm font-medium text-gray-600 underline underline-offset-4 hover:text-navy-900">Hide my booth for now</button>
            </form>
        @endif
    </div>
    </div>
</x-school-layout>
