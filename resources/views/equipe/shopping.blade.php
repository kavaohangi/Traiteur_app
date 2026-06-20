@extends('layouts.app')

@section('title', 'Liste des courses')

@section('content')
<x-page-header eyebrow="Espace Équipe Cuisine" title="Liste des Courses"
    :subtitle="'Menus à préparer pour ' . $ordersCount . ' commande' . ($ordersCount > 1 ? 's' : '') . ' active' . ($ordersCount > 1 ? 's' : '')">
    <a href="{{ route('equipe.orders.index') }}" class="inline-flex items-center gap-2 rounded-xl bg-white/10 px-4 py-2.5 text-sm font-semibold hover:bg-white/20">
        <x-icon name="calendar" class="h-4 w-4" /> Retour au planning
    </a>
</x-page-header>

<div class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
    <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between">
        <h2 class="font-semibold text-slate-800">Quantités totales à préparer</h2>
        <span class="text-sm text-slate-500">{{ $items->count() }} référence(s)</span>
    </div>
    <ul class="divide-y divide-slate-100">
        @forelse ($items as $item)
            <li class="flex items-center justify-between gap-4 px-5 py-4">
                <div class="flex items-center gap-3">
                    <span class="h-9 w-9 rounded-lg bg-amber-100 text-amber-700 flex items-center justify-center"><x-icon name="grid" class="h-5 w-5" /></span>
                    <div>
                        <div class="font-medium text-slate-800">{{ $item['name'] }}</div>
                        <div class="text-xs text-slate-400">présent dans {{ $item['orders'] }} commande(s)</div>
                    </div>
                </div>
                <span class="rounded-full bg-slate-900 text-white px-3 py-1 text-sm font-bold">x{{ $item['quantity'] }}</span>
            </li>
        @empty
            <li class="px-5 py-10 text-center text-slate-400">Aucune commande active à préparer.</li>
        @endforelse
    </ul>
</div>
@endsection
