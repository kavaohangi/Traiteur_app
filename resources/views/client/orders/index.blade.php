@extends('layouts.app')

@section('title', 'Mes commandes')

@section('content')
@php $total = method_exists($orders, 'total') ? $orders->total() : $orders->count(); @endphp
<x-page-header eyebrow="Mon espace" title="Mes commandes"
    :subtitle="$total . ' commande' . ($total > 1 ? 's' : '') . ' au total'">
    <a href="{{ route('client.orders.create') }}" class="inline-flex items-center gap-2 rounded-xl bg-amber-500 px-5 py-2.5 text-sm font-semibold text-white hover:bg-amber-600">
        <x-icon name="plus" class="h-4 w-4" /> Nouvelle commande
    </a>
</x-page-header>

{{-- Filtres --}}
<form method="GET" action="{{ route('client.orders.index') }}" class="bg-white rounded-xl border border-slate-200 p-4 mb-6 grid sm:grid-cols-2 lg:grid-cols-5 gap-3 items-end">
    <div>
        <label class="block text-xs font-medium text-slate-500 mb-1">Statut</label>
        <select name="status" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <option value="">Tous</option>
            @foreach ($statuses as $key => $label)
                <option value="{{ $key }}" {{ ($filters['status'] ?? '') === $key ? 'selected' : '' }}>{{ $label }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="block text-xs font-medium text-slate-500 mb-1">Du</label>
        <input type="date" name="from" value="{{ $filters['from'] ?? '' }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
    </div>
    <div>
        <label class="block text-xs font-medium text-slate-500 mb-1">Au</label>
        <input type="date" name="to" value="{{ $filters['to'] ?? '' }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
    </div>
    <div>
        <label class="block text-xs font-medium text-slate-500 mb-1">Paiement</label>
        <select name="payment" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <option value="">Tous</option>
            <option value="unpaid" {{ ($filters['payment'] ?? '') === 'unpaid' ? 'selected' : '' }}>Non payé</option>
            <option value="partial" {{ ($filters['payment'] ?? '') === 'partial' ? 'selected' : '' }}>Partiel (1 tranche)</option>
            <option value="paid" {{ ($filters['payment'] ?? '') === 'paid' ? 'selected' : '' }}>Payé (2 tranches)</option>
        </select>
    </div>
    <div class="flex gap-2">
        <button class="flex-1 rounded-lg bg-amber-500 px-4 py-2 text-sm font-semibold text-white hover:bg-amber-600">Filtrer</button>
        <a href="{{ route('client.orders.index') }}" class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-semibold hover:bg-slate-50">Réinitialiser</a>
    </div>
</form>

<div class="space-y-3">
    @forelse ($orders as $order)
        <a href="{{ route('client.orders.show', $order) }}" class="block bg-white rounded-xl border border-slate-200 p-5 hover:shadow-md transition">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <div class="font-semibold">{{ $order->reference }}</div>
                    <div class="text-sm text-slate-500">{{ $order->items_count }} service(s)  {{ $order->created_at->format('d/m/Y') }}</div>
                </div>
                <div class="flex items-center gap-4">
                    <span class="font-bold">{{ money($order->total) }}</span>
                    <x-status-badge :status="$order->status" />
                </div>
            </div>
        </a>
    @empty
        <div class="bg-white rounded-xl border border-slate-200 p-10 text-center text-slate-400">
            Aucune commande. <a href="{{ route('client.orders.create') }}" class="text-amber-600 hover:underline">Passez votre première commande</a>.
        </div>
    @endforelse
</div>

<div class="mt-4">{{ $orders->links() }}</div>
@endsection
