{{-- Signs out and opens that login page. Only on the developer's own computer; see App\Support\DevSignIn. --}}
@if (\App\Support\DevSignIn::allowed())
    <form method="POST" action="{{ route('dev.sign-in', 'teacher') }}" class="dev-sign-in fixed bottom-3 start-3 z-40 rounded-full border border-dashed border-gray-400 bg-white p-1 text-xs font-semibold text-navy-900 shadow-lift print:hidden" lang="en">
        @csrf
        <div class="flex items-center gap-0.5" dir="ltr">
        <span class="hidden ps-2 pe-1 font-normal text-gray-600 sm:inline">Sign in as</span>
        @foreach (\App\Support\DevSignIn::ROLES as $role => $label)
            <button formaction="{{ route('dev.sign-in', $role) }}" @if (auth()->user()?->role === $role) aria-current="true" @endif
                    class="min-h-[2rem] rounded-full px-2.5 hover:bg-gray-100 aria-[current]:bg-navy-900 aria-[current]:text-white">{{ $label }}</button>
        @endforeach
        </div>
    </form>
@endif
