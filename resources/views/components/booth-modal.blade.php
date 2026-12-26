@props(['school', 'boothSettings' => [], 'allowApplications' => true, 'appliedAt' => null, 'lastCv' => null])

@php
    $embedUrl = \App\Support\VideoUrl::embedUrl($school->video_url);
    $initials = \Illuminate\Support\Str::of($school->name)->explode(' ')->map(fn ($w) => mb_substr($w, 0, 1))->take(2)->implode('');
    $canApply = $allowApplications && auth()->user()?->isTeacher();
    $mustRegister = $allowApplications && ! auth()->check();
    $hasDetails = $school->full_description || $embedUrl || $school->programs->isNotEmpty() || $school->galleryImages->isNotEmpty();
@endphp

<div id="school-modal-{{ $school->id }}" class="booth-modal fixed inset-0 z-50 hidden" role="dialog" aria-modal="true" aria-labelledby="school-title-{{ $school->id }}" data-booth-slug="{{ $school->slug }}">
    <div class="modal-backdrop absolute inset-0 bg-navy-950/80"></div>

    <div class="relative z-10 flex h-full items-center justify-center sm:p-6 lg:p-0">
        <div class="modal-panel relative flex h-full w-full overflow-hidden bg-white shadow-lift sm:max-h-[52rem] sm:max-w-6xl sm:rounded-3xl lg:max-h-none lg:max-w-none lg:rounded-none lg:bg-navy-950" tabindex="-1">

            {{-- The booth itself, so opening it feels like walking up to it. --}}
            <div class="booth-room hidden min-w-0 flex-1 lg:flex" aria-hidden="true">
                <span class="show-beam show-beam-a"></span>
                <span class="show-beam show-beam-b"></span>
                <x-booth-figure :school="$school" :booth-settings="$boothSettings" :path-id="'booth-visit-name-'.$school->id" />
            </div>

            <div class="booth-details flex min-w-0 flex-1 flex-col bg-white lg:w-[52%] lg:max-w-[50rem] lg:flex-none">
                <div class="flex shrink-0 items-center gap-4 bg-navy-900 p-4 sm:p-6 lg:bg-white lg:px-10 lg:pb-5 lg:pt-8">
                    <div class="flex h-14 w-14 shrink-0 items-center justify-center overflow-hidden rounded-xl bg-white sm:h-16 sm:w-16 lg:hidden">
                        @if ($school->logo_path)
                            <img src="{{ $school->logoUrl() }}" alt="" loading="lazy" class="h-full w-full object-contain p-1">
                        @else
                            <span class="font-display text-xl font-medium text-navy-900" aria-hidden="true">{{ $initials }}</span>
                        @endif
                    </div>
                    <div class="min-w-0 flex-1">
                        <h3 id="school-title-{{ $school->id }}" class="text-balance break-words font-display text-2xl font-medium leading-tight text-white sm:text-3xl lg:text-4xl lg:text-navy-900">{{ $school->name }}</h3>
                        @if ($school->school_type)
                            <p class="mt-1 font-medium text-gold-300 lg:text-gray-600">{{ __($school->schoolTypeLabel()) }}</p>
                        @endif
                    </div>
                    <button type="button" class="modal-close flex h-12 w-12 shrink-0 items-center justify-center self-start rounded-full text-white transition-colors hover:bg-white/10 lg:bg-gray-100 lg:text-navy-900 lg:hover:bg-gray-200" aria-label="{{ __('Close') }}">
                        <x-icon name="close" class="h-6 w-6" />
                    </button>
                </div>

                {{-- 1. Look around the booth --}}
                <div class="flex min-h-0 flex-1 flex-col" data-view="info">
                    <div class="booth-scroll relative min-h-0 flex-1 space-y-10 overflow-y-auto overscroll-contain px-5 py-6 scrollbar-thin sm:px-8 lg:px-10 lg:pt-2">
                        @if ($school->zoom_url)
                            <div class="flex flex-wrap items-center gap-4 rounded-2xl bg-brand-50 p-4 sm:p-5">
                                <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-brand-600 text-white"><x-icon name="video" class="h-6 w-6" /></span>
                                <p class="min-w-0 flex-1 basis-40 text-lg font-semibold leading-snug text-navy-900">{{ __('Talk to the school face to face') }}</p>
                                <a href="{{ $school->zoom_url }}" target="_blank" rel="noopener" class="btn btn-secondary btn-lg w-full sm:w-auto">{{ __('Join video call') }}</a>
                            </div>
                        @endif

                        @unless ($hasDetails)
                            <p class="text-lg text-gray-600">{{ __('This school has not added more details yet.') }}</p>
                        @endunless

                        @if ($school->full_description)
                            <section>
                                <h4 class="font-display text-2xl font-medium text-navy-900">{{ __('About') }}</h4>
                                <p dir="auto" class="mt-3 max-w-prose whitespace-pre-line break-words text-lg leading-relaxed text-gray-700 rtl:text-right">{{ $school->full_description }}</p>
                            </section>
                        @endif

                        @if ($embedUrl)
                            <div class="aspect-video overflow-hidden rounded-2xl bg-navy-950">
                                <iframe src="{{ $embedUrl }}" class="h-full w-full" loading="lazy" allowfullscreen title="{{ $school->name }} video"></iframe>
                            </div>
                        @endif

                        @if ($school->programs->isNotEmpty())
                            <section>
                                <h4 class="font-display text-2xl font-medium text-navy-900">{{ __('Programs') }}</h4>
                                <ul class="mt-3 divide-y divide-gray-200 border-y border-gray-200">
                                    @foreach ($school->programs as $program)
                                        <li class="break-words py-4">
                                            <p dir="auto" class="text-lg font-semibold text-navy-900 rtl:text-right">{{ $program->title }}</p>
                                            @if ($program->description)
                                                <p dir="auto" class="mt-0.5 text-gray-700 rtl:text-right">{{ $program->description }}</p>
                                            @endif
                                        </li>
                                    @endforeach
                                </ul>
                            </section>
                        @endif

                        @if ($school->galleryImages->isNotEmpty())
                            <section>
                                <h4 class="font-display text-2xl font-medium text-navy-900">{{ __('Photos') }}</h4>
                                <div class="mt-4 grid grid-cols-2 gap-2 sm:grid-cols-3 sm:gap-3">
                                    @foreach ($school->galleryImages as $image)
                                        <a href="{{ $image->url() }}" target="_blank" rel="noopener" class="group block aspect-[4/3] overflow-hidden rounded-xl bg-gray-100">
                                            <img src="{{ $image->thumbUrl() }}" alt="{{ __(':school photo :number', ['school' => $school->name, 'number' => $loop->iteration]) }}" loading="lazy" class="h-full w-full object-cover transition-transform duration-300 group-hover:scale-105">
                                        </a>
                                    @endforeach
                                </div>
                            </section>
                        @endif
                    </div>

                    <div class="flex shrink-0 items-center gap-3 border-t border-gray-200 bg-white p-3 sm:px-8 sm:py-4 lg:px-10">
                        <button type="button" class="booth-step order-1 flex h-14 w-14 shrink-0 items-center justify-center rounded-full border border-gray-300 text-navy-900 transition-colors hover:bg-gray-50" data-step="-1" aria-label="{{ __('Previous booth') }}" title="{{ __('Previous booth') }}">
                            <x-icon name="arrow" class="h-6 w-6 rotate-180 rtl:rotate-0" />
                        </button>
                        <div class="order-2 min-w-0 flex-1 text-center">
                            @if ($canApply)
                                <button type="button" class="apply-trigger btn btn-primary btn-lg w-full !px-3 sm:w-auto sm:min-w-[16rem]">
                                    <x-icon name="file" class="h-6 w-6" /><span>{{ __('Send my CV') }}</span>
                                </button>
                                <p class="cv-sent mt-1.5 flex items-center justify-center gap-1.5 text-sm font-semibold text-emerald-800 {{ $appliedAt ? '' : 'hidden' }}">
                                    <x-icon name="check" class="h-4 w-4" />{{ __('CV sent') }}
                                </p>
                            @elseif ($mustRegister)
                                <a href="{{ route('teacher.register') }}" class="btn btn-primary btn-lg w-full sm:w-auto sm:min-w-[16rem]">{{ __('Register to send your CV') }}</a>
                            @endif
                        </div>
                        <button type="button" class="booth-step order-3 flex h-14 w-14 shrink-0 items-center justify-center rounded-full border border-gray-300 text-navy-900 transition-colors hover:bg-gray-50" data-step="1" aria-label="{{ __('Next booth') }}" title="{{ __('Next booth') }}">
                            <x-icon name="arrow" class="h-6 w-6 rtl:rotate-180" />
                        </button>
                    </div>
                </div>

                @if ($canApply)
                    {{-- 2. Send a CV --}}
                    <div class="hidden min-h-0 flex-1 flex-col" data-view="apply">
                        <form class="apply-form flex min-h-0 flex-1 flex-col" data-apply-url="{{ route('apply.store', $school) }}"
                            data-text-upload-default="{{ __('Choose your CV file') }}"
                            data-hint-upload-default="{{ __('PDF or Word, up to 5 MB') }}"
                            data-hint-upload-ready="{{ __('Ready to send') }}"
                            data-text-sending="{{ __('Sending...') }}"
                            data-msg-choose-file="{{ __('Please choose your CV file first.') }}"
                            data-msg-fix-errors="{{ __('Please correct the errors above.') }}"
                            data-msg-too-large="{{ __('This file is too large to upload. The maximum size is 5MB.') }}"
                            data-msg-generic-error="{{ __('Something went wrong. Please try again.') }}"
                            data-msg-network-error="{{ __('Network error. Please try again.') }}">
                            @csrf
                            <input type="hidden" name="use_last_cv" value="{{ $lastCv ? 1 : 0 }}">

                            <div class="booth-scroll relative min-h-0 flex-1 overflow-y-auto overscroll-contain px-5 py-6 scrollbar-thin sm:px-8 lg:px-10 lg:pt-2">
                                <div class="max-w-xl space-y-7">
                                    <h4 class="font-display text-2xl font-medium text-navy-900" tabindex="-1" data-view-title>{{ __('Send your CV') }}</h4>

                                    <div>
                                        <p class="field-label text-base">{{ __('Your CV') }}</p>

                                        <div class="cv-last mt-2 {{ $lastCv ? '' : 'hidden' }}">
                                            <div class="flex items-center gap-4 rounded-2xl border-2 border-emerald-600 bg-emerald-50 p-4">
                                                <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-emerald-700 text-white"><x-icon name="check" class="h-6 w-6" /></span>
                                                <span class="min-w-0 flex-1">
                                                    <bdi class="cv-last-name block truncate text-lg font-semibold text-navy-900">{{ $lastCv }}</bdi>
                                                    <span class="block text-gray-700">{{ __('The CV you sent last time') }}</span>
                                                </span>
                                            </div>
                                            <button type="button" class="cv-use-other link mt-2 min-h-[2.75rem]">{{ __('Use a different file') }}</button>
                                        </div>

                                        <label for="cv-input-{{ $school->id }}"
                                            class="cv-dropzone mt-2 flex cursor-pointer items-center gap-4 rounded-2xl border-2 border-dashed border-brand-300 bg-brand-50/60 p-5 transition-colors hover:border-brand-600 {{ $lastCv ? 'hidden' : '' }}">
                                            <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-brand-600 text-white"><x-icon name="upload" class="h-6 w-6" /></span>
                                            <span class="min-w-0 flex-1">
                                                <span class="cv-dropzone-text block truncate text-lg font-semibold text-navy-900">{{ __('Choose your CV file') }}</span>
                                                <span class="cv-dropzone-hint block text-gray-700">{{ __('PDF or Word, up to 5 MB') }}</span>
                                            </span>
                                            <input id="cv-input-{{ $school->id }}" type="file" name="cv" accept=".pdf,.doc,.docx" class="sr-only">
                                        </label>
                                        <p class="field-error mt-2 font-medium text-red-700" data-field="cv" role="alert"></p>
                                    </div>

                                    <div>
                                        <label for="message-{{ $school->id }}" class="field-label text-base">{{ __('Say hello') }} <span class="font-normal text-gray-600">({{ __('optional') }})</span></label>
                                        <textarea id="message-{{ $school->id }}" name="message" rows="4" maxlength="2000" placeholder="{{ __('Tell them a bit about yourself...') }}" class="field mt-2 w-full !text-base"></textarea>
                                        <p class="field-error mt-2 font-medium text-red-700" data-field="message"></p>
                                    </div>

                                    <p class="break-words text-gray-600">{{ __('The school will also see your name, email and phone number.') }}</p>
                                    <p class="apply-feedback font-medium text-red-700" role="alert"></p>
                                </div>
                            </div>

                            <div class="flex shrink-0 items-center gap-3 border-t border-gray-200 bg-white p-3 sm:px-8 sm:py-4 lg:px-10">
                                <button type="button" class="apply-back btn btn-secondary btn-lg">{{ __('Back') }}</button>
                                <button type="submit" class="apply-submit btn btn-primary btn-lg flex-1 sm:min-w-[16rem] sm:flex-none"><span>{{ __('Send now') }}</span></button>
                            </div>
                        </form>
                    </div>

                    {{-- 3. Done --}}
                    <div class="hidden min-h-0 flex-1 flex-col items-center justify-center overflow-y-auto px-6 py-10 text-center" data-view="done">
                        <span class="sent-mark flex h-24 w-24 items-center justify-center rounded-full bg-emerald-700 text-white"><x-icon name="check" class="!h-12 !w-12" stroke-width="2.4" /></span>
                        <h4 class="mt-7 text-balance font-display text-3xl font-medium text-navy-900 sm:text-4xl" tabindex="-1" data-view-title>{{ __('Your CV was sent') }}</h4>
                        <p class="mt-3 max-w-md text-balance text-lg text-gray-700">{{ __(':school can now read it and contact you.', ['school' => $school->name]) }}</p>
                        <div class="mt-9 flex w-full max-w-md flex-col gap-3 sm:flex-row sm:justify-center">
                            <button type="button" class="booth-step btn btn-primary btn-lg" data-step="1">{{ __('Visit the next booth') }}</button>
                            <button type="button" class="modal-close btn btn-secondary btn-lg">{{ __('Back to all schools') }}</button>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
