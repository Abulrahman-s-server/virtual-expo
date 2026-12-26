@php
    $maxAction = max(1, (int) (collect($breakdown)->max('total') ?? 1));
@endphp

<x-admin-layout title="Activity Log">
    <div class="mb-6">
        <p class="text-gray-600">
            Everything happening across schools and admin actions.
            Times shown in {{ $clock->timezone }} ({{ $clock->label() }}).
        </p>
    </div>

    {{-- All recorded activity, first: what the log is made of --}}
    <div class="mb-8 card p-6">
        <h2 class="card-title">All recorded activity</h2>
        <p class="text-sm text-gray-500">Every action type ever recorded, most frequent first.</p>

        @if (empty($breakdown))
            <p class="mt-8 mb-4 text-center text-sm text-gray-500">Nothing recorded yet.</p>
        @else
            <ul class="mt-5 space-y-3">
                @foreach ($breakdown as $item)
                    <li>
                        <div class="flex items-center justify-between gap-4 text-sm">
                            <span class="truncate text-gray-700">{{ $item['label'] }}</span>
                            <span class="flex shrink-0 items-baseline gap-3">
                                <span class="text-sm text-gray-500">{{ $item['lastAt']->diffForHumans() }}</span>
                                <span class="text-sm text-gray-500" style="font-variant-numeric: tabular-nums;">{{ $item['share'] }}%</span>
                                <span class="w-10 text-right font-semibold text-navy-900" style="font-variant-numeric: tabular-nums;">{{ number_format($item['total']) }}</span>
                            </span>
                        </div>
                        <div class="mt-1.5 h-2 w-full overflow-hidden rounded-full bg-gray-100">
                            <div class="h-full rounded-full bg-brand-500" style="width: {{ max(1.5, $item['total'] / $maxAction * 100) }}%;"></div>
                        </div>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>

    <div class="card">
        <h2 class="card-title border-b border-gray-100 px-6 py-4">Full log</h2>
        <ul class="divide-y divide-gray-100">
            @forelse ($logs as $log)
                <li class="flex flex-wrap items-baseline justify-between gap-x-6 gap-y-1 px-6 py-3.5 text-sm">
                    <span class="min-w-0 flex-1 basis-72 break-words text-navy-900">{{ $log->description }}</span>
                    <span class="shrink-0 text-gray-500" title="{{ $clock->local($log->created_at)?->format('D j M Y, g:i A') }}">{{ $log->created_at->diffForHumans() }}</span>
                </li>
            @empty
                <li class="empty">No activity recorded yet.</li>
            @endforelse
        </ul>
    </div>

    <div class="mt-6">{{ $logs->links() }}</div>
</x-admin-layout>
