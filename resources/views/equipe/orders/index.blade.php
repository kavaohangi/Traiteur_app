@extends('layouts.app')

@section('title', 'Fiches Cuisine')

@section('content')
<x-page-header eyebrow="Espace Équipe Cuisine" title="Fiches Cuisine"
    subtitle="Accédez aux fiches détaillées de vos commandes attribuées.">
    <a href="{{ route('equipe.orders.index') }}" class="inline-flex items-center gap-2 rounded-xl bg-white/10 px-4 py-2.5 text-sm font-semibold hover:bg-white/20">
        <x-icon name="calendar" class="h-4 w-4" /> Voir le planning
    </a>
</x-page-header>

<div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-5">
    @forelse ($orders as $order)
        <a href="{{ route('equipe.orders.show', $order) }}" class="bg-white rounded-2xl border border-slate-200 p-5 hover:shadow-md transition">
            <div class="flex items-center justify-between">
                <span class="font-semibold">{{ $order->reference }}</span>
                <x-status-badge :status="$order->status" />
            </div>
            <div class="text-sm text-slate-500 mt-2">Client : {{ $order->client->name }}</div>
            @if ($order->event_date)<div class="text-sm text-slate-500">Événement : {{ $order->event_date->format('d/m/Y H:i') }}</div>@endif
            <div class="mt-2 font-bold">{{ money($order->total) }}</div>
        </a>
    @empty
        <p class="text-slate-400">Aucune commande attribuée.</p>
    @endforelse
</div>

<div class="mt-4">{{ $orders->links() }}</div>
@endsection
