<x-admin-layout title="Notifications">
    <div class="card divide-y divide-gray-100 overflow-hidden">
        @forelse ($notifications as $notification)
            <a href="{{ route('admin.notifications.read', $notification->id) }}" class="flex gap-3 px-6 py-4 text-sm transition-colors hover:bg-gray-50">
                <span class="mt-1.5 h-2 w-2 shrink-0 rounded-full {{ $notification->read_at ? 'bg-gray-200' : 'bg-brand-500' }}"></span>
                <span class="min-w-0">
                    <span class="block break-words {{ $notification->read_at ? 'text-gray-600' : 'font-semibold text-navy-900' }}">{{ $notification->data['description'] ?? '' }}</span>
                    <span class="mt-0.5 block text-gray-500">{{ $notification->created_at->diffForHumans() }}</span>
                </span>
            </a>
        @empty
            <p class="empty">No notifications yet.</p>
        @endforelse
    </div>

    <div class="mt-6">{{ $notifications->links() }}</div>
</x-admin-layout>
