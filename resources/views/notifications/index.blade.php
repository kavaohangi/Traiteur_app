@extends('layouts.app')

@section('title', 'Notifications')

@section('content')
<div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-bold">Notifications</h1>
    @if (auth()->user()->unreadNotifications()->count() > 0)
        <form method="POST" action="{{ route('notifications.readAll') }}">
            @csrf
            <button class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-semibold hover:bg-slate-50">Tout marquer comme lu</button>
        </form>
    @endif
</div>

<div class="bg-white rounded-xl border border-slate-200 divide-y divide-slate-100">
    @forelse ($notifications as $n)
        <a href="{{ route('notifications.open', $n->id) }}" class="flex items-start gap-3 px-5 py-4 hover:bg-slate-50 {{ $n->read_at ? '' : 'bg-amber-50/50' }}">
            <span class="mt-1 h-2 w-2 rounded-full {{ $n->read_at ? 'bg-slate-200' : 'bg-amber-500' }}"></span>
            <div class="flex-1">
                <div class="font-medium">{{ $n->data['title'] ?? 'Notification' }}</div>
                <div class="text-sm text-slate-500">{{ $n->data['message'] ?? '' }}</div>
            </div>
            <span class="text-xs text-slate-400 whitespace-nowrap">{{ $n->created_at->diffForHumans() }}</span>
        </a>
    @empty
        <div class="px-5 py-12 text-center text-slate-400">Aucune notification.</div>
    @endforelse
</div>

<div class="mt-4">{{ $notifications->links() }}</div>
@endsection
