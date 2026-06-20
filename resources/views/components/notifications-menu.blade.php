@props(['tone' => 'light'])
@php
    $u = auth()->user();
    $unread = $u?->unreadNotifications()->count() ?? 0;
    $recent = $u?->notifications()->take(6)->get() ?? collect();
    $btn = $tone === 'dark'
        ? 'text-slate-200 hover:bg-white/10'
        : 'text-slate-600 hover:bg-slate-100';
@endphp
<details class="relative group">
    <summary class="list-none cursor-pointer relative inline-flex h-9 w-9 items-center justify-center rounded-full {{ $btn }}">
        <x-icon name="bell" class="h-5 w-5" />
        @if ($unread > 0)
            <span class="absolute -top-0.5 -right-0.5 inline-flex h-4 min-w-4 items-center justify-center rounded-full bg-rose-500 px-1 text-[10px] font-bold text-white">{{ $unread > 9 ? '9+' : $unread }}</span>
        @endif
    </summary>
    <div class="absolute right-0 mt-2 w-80 rounded-xl border border-slate-200 bg-white shadow-lg z-50">
        <div class="flex items-center justify-between px-4 py-2 border-b border-slate-100">
            <span class="text-sm font-semibold text-slate-800">Notifications</span>
            @if ($unread > 0)
                <form method="POST" action="{{ route('notifications.readAll') }}">
                    @csrf <button class="text-xs text-amber-600 hover:underline">Tout marquer lu</button>
                </form>
            @endif
        </div>
        <div class="max-h-80 overflow-y-auto divide-y divide-slate-100">
            @forelse ($recent as $n)
                <a href="{{ route('notifications.open', $n->id) }}" class="block px-4 py-3 hover:bg-slate-50 {{ $n->read_at ? '' : 'bg-amber-50/50' }}">
                    <div class="text-sm font-medium text-slate-800">{{ $n->data['title'] ?? 'Notification' }}</div>
                    <div class="text-xs text-slate-500">{{ $n->data['message'] ?? '' }}</div>
                    <div class="text-[10px] text-slate-400 mt-0.5">{{ $n->created_at->diffForHumans() }}</div>
                </a>
            @empty
                <div class="px-4 py-6 text-center text-sm text-slate-400">Aucune notification.</div>
            @endforelse
        </div>
        <a href="{{ route('notifications.index') }}" class="block px-4 py-2 text-center text-sm text-amber-600 hover:underline border-t border-slate-100">Voir tout</a>
    </div>
</details>
