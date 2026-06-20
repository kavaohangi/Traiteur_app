@extends('layouts.app')

@section('title', 'Calendrier Cuisine')

@section('content')
@php $u = auth()->user(); @endphp
<x-page-header eyebrow="Espace Équipe Cuisine" title="Calendrier Cuisine"
    subtitle="Vos commandes à préparer, organisées par jour.">
    <a href="{{ route('equipe.shopping') }}" class="inline-flex items-center gap-2 rounded-xl bg-white/10 px-4 py-2.5 text-sm font-semibold hover:bg-white/20">
        <x-icon name="list" class="h-4 w-4" /> Liste des courses
    </a>
</x-page-header>

@if ($columns->isEmpty())
    <div class="rounded-2xl border border-dashed border-slate-300 bg-white p-10 text-center text-slate-500">
        Aucune commande à préparer pour le moment.
    </div>
@else
<div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3 items-start">
    @foreach ($columns as $key => $col)
        <section class="flex flex-col">
            <div class="flex items-center justify-between mb-3">
                <div>
                    <h2 class="font-bold text-slate-800">{{ $col['label'] }}</h2>
                    @if ($col['date'])
                        <p class="text-xs text-slate-400">{{ $col['date']->translatedFormat('D d M') }}</p>
                    @endif
                </div>
                <span class="rounded-full bg-slate-900 text-white px-2 py-0.5 text-xs font-bold">{{ $col['orders']->count() }}</span>
            </div>

            <div class="space-y-3 flex-1 rounded-2xl bg-slate-100/60 p-3 min-h-24">
                @forelse ($col['orders'] as $order)
                    @php
                        $alerts = [];
                        if ($order->vegetarian_count) { $alerts[] = $order->vegetarian_count . ' végétarien' . ($order->vegetarian_count > 1 ? 's' : ''); }
                        if ($order->allergens) { $alerts[] = $order->allergens . ($order->allergic_count ? ' (' . $order->allergic_count . ' pers.)' : ''); }
                    @endphp
                    <a href="{{ route('equipe.orders.show', $order) }}" class="block bg-white rounded-xl border border-slate-200 p-4 hover:shadow-md transition">
                        <div class="flex items-center justify-between gap-2">
                            <span class="font-semibold text-sm">{{ $order->reference }}</span>
                            <x-status-badge :status="$order->status" />
                        </div>
                        <div class="mt-1 text-sm text-slate-600">{{ $order->client->name ?? '' }}</div>
                        <div class="mt-1 flex flex-wrap items-center gap-2 text-xs text-slate-500">
                            @if ($order->event_date)
                                <span class="inline-flex items-center gap-1"><x-icon name="calendar" class="h-3.5 w-3.5" /> {{ $order->event_date->format('H:i') }}</span>
                            @endif
                            @if ($order->guests_count)
                                <span class="inline-flex items-center gap-1"><x-icon name="users" class="h-3.5 w-3.5" /> {{ $order->guests_count }} pers.</span>
                            @endif
                            <span class="inline-flex items-center gap-1"><x-icon name="grid" class="h-3.5 w-3.5" /> {{ $order->items_count }} menu(s)</span>
                        </div>
                        @if ($alerts)
                            <div class="mt-2 rounded-lg bg-rose-50 border border-rose-200 px-2.5 py-1.5 text-xs text-rose-700 flex items-start gap-1.5">
                                <x-icon name="bell" class="h-3.5 w-3.5 mt-0.5 shrink-0" />
                                <span>{{ implode(' · ', $alerts) }}</span>
                            </div>
                        @endif
                    </a>
                @empty
                    <p class="text-center text-xs text-slate-400 py-6">Aucune commande.</p>
                @endforelse
            </div>
        </section>
    @endforeach
</div>
@endif
@endsection
