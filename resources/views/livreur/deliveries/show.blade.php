@extends('layouts.app')

@section('title', 'Livraison ' . $order->reference)

@section('content')
<div class="flex items-center justify-between mb-6">
    <div>
        <a href="{{ route('livreur.deliveries.index') }}" class="text-sm text-slate-500 hover:underline">&larr; Retour</a>
        <h1 class="text-2xl font-bold">{{ $order->reference }}</h1>
    </div>
    <x-status-badge :status="$order->status" class="text-sm px-3 py-1" />
</div>

<div class="grid lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 bg-white rounded-xl border border-slate-200 p-6">
        <h2 class="font-semibold mb-4">Détails de la livraison</h2>
        <dl class="grid sm:grid-cols-2 gap-4 text-sm mb-4">
            <div><dt class="text-slate-500">Client</dt><dd class="font-medium">{{ $order->client->name }}</dd></div>
            <div><dt class="text-slate-500">Téléphone</dt><dd class="font-medium">{{ $order->contact_phone ?? $order->client->phone ?? '' }}</dd></div>
            <div class="sm:col-span-2"><dt class="text-slate-500">Adresse de livraison</dt><dd class="font-medium">{{ $order->delivery_address ?? '' }}</dd></div>
            <div><dt class="text-slate-500">Date événement</dt><dd class="font-medium">{{ $order->event_date?->format('d/m/Y H:i') ?? '' }}</dd></div>
        </dl>
        <table class="w-full text-sm border-t border-slate-200">
            <tbody class="divide-y divide-slate-100">
                @foreach ($order->items as $item)
                    <tr><td class="py-2">{{ $item->service_name }} <span class="text-slate-400">x{{ $item->quantity }}</span></td></tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 p-6">
        <h2 class="font-semibold mb-4">Action</h2>
        @if ($order->status === 'delivering')
            <form method="POST" action="{{ route('livreur.deliveries.confirm', $order) }}" onsubmit="return confirm('Confirmer la livraison ?')">
                @csrf
                <button class="w-full rounded-lg bg-green-600 py-2.5 text-sm font-semibold text-white hover:bg-green-700">Confirmer la livraison</button>
            </form>
        @elseif ($order->status === 'delivered')
            <p class="text-sm text-teal-600">Livrée  en attente d'accusé de réception du client.</p>
        @elseif ($order->status === 'completed')
            <p class="text-sm text-green-600">Réception confirmée par le client.</p>
        @else
            <p class="text-sm text-slate-400">Cette commande n'est pas encore prête pour la livraison.</p>
        @endif
    </div>
</div>
@endsection
