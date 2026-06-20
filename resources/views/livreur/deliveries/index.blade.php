@extends('layouts.app')

@section('title', 'Mes livraisons')

@section('content')
<x-page-header eyebrow="Espace Livreur" title="Ma Tournée"
    subtitle="Vos livraisons du moment, par priorité.">
    <div class="grid grid-cols-3 gap-3 max-w-md">
        <div class="rounded-xl bg-white/10 px-3 py-2.5 text-center">
            <div class="text-2xl font-bold">{{ $stats['pending'] }}</div>
            <div class="text-[11px] text-slate-300">À livrer</div>
        </div>
        <div class="rounded-xl bg-white/10 px-3 py-2.5 text-center">
            <div class="text-2xl font-bold">{{ $stats['done'] }}</div>
            <div class="text-[11px] text-slate-300">Livrées</div>
        </div>
        <div class="rounded-xl bg-white/10 px-3 py-2.5 text-center">
            <div class="text-2xl font-bold">{{ $stats['zones'] }}</div>
            <div class="text-[11px] text-slate-300">Zones</div>
        </div>
    </div>
</x-page-header>

<div class="space-y-3">
    @forelse ($orders as $order)
        @php
            $phone = $order->client->phone ?? null;
            $address = $order->delivery_address;
            $gps = $address ? 'https://www.google.com/maps/dir/?api=1&destination=' . urlencode($address) : null;
        @endphp
        <div class="bg-white rounded-2xl border border-slate-200 p-5 hover:shadow-md transition">
            <div class="flex items-start justify-between gap-3">
                <a href="{{ route('livreur.deliveries.show', $order) }}" class="min-w-0">
                    <div class="font-semibold">{{ $order->reference }}</div>
                    <div class="text-sm text-slate-700 mt-0.5">{{ $order->client->name }}</div>
                    <div class="text-sm text-slate-500 flex items-start gap-1.5 mt-1">
                        <x-icon name="truck" class="h-4 w-4 mt-0.5 shrink-0 text-slate-400" />
                        <span>{{ $address ?? 'Adresse non précisée' }}</span>
                    </div>
                </a>
                <x-status-badge :status="$order->status" />
            </div>
            <div class="mt-4 flex flex-wrap gap-2">
                @if ($phone)
                    <a href="tel:{{ $phone }}" class="inline-flex items-center gap-2 rounded-lg border border-slate-300 px-4 py-2 text-sm font-semibold hover:bg-slate-50">
                        <x-icon name="phone" class="h-4 w-4" /> Appeler
                    </a>
                @endif
                @if ($gps)
                    <a href="{{ $gps }}" target="_blank" rel="noopener" class="inline-flex items-center gap-2 rounded-lg bg-slate-900 text-white px-4 py-2 text-sm font-semibold hover:bg-slate-800">
                        <x-icon name="truck" class="h-4 w-4" /> Démarrer GPS
                    </a>
                @endif
                @if ($order->status === \App\Models\Order::STATUS_DELIVERING)
                    <form method="POST" action="{{ route('livreur.deliveries.confirm', $order) }}" class="ml-auto">
                        @csrf
                        <button class="inline-flex items-center gap-2 rounded-lg bg-amber-500 text-white px-4 py-2 text-sm font-semibold hover:bg-amber-600">
                            Confirmer la livraison
                        </button>
                    </form>
                @endif
            </div>
        </div>
    @empty
        <div class="bg-white rounded-2xl border border-slate-200 p-10 text-center text-slate-400">Aucune livraison assignée pour le moment.</div>
    @endforelse
</div>
@endsection
