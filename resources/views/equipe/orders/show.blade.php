@extends('layouts.app')

@section('title', 'Commande ' . $order->reference)

@section('content')
<div class="flex items-center justify-between mb-6">
    <div>
        <a href="{{ route('equipe.orders.index') }}" class="text-sm text-slate-500 hover:underline">&larr; Retour</a>
        <h1 class="text-2xl font-bold">{{ $order->reference }}</h1>
    </div>
    <x-status-badge :status="$order->status" class="text-sm px-3 py-1" />
</div>

<div class="grid lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 bg-white rounded-xl border border-slate-200 p-6">
        <h2 class="font-semibold mb-4">Détails</h2>
        <dl class="grid sm:grid-cols-2 gap-4 text-sm mb-4">
            <div><dt class="text-slate-500">Client</dt><dd class="font-medium">{{ $order->client->name }}</dd></div>
            <div><dt class="text-slate-500">Téléphone de contact</dt><dd class="font-medium">{{ $order->contact_phone ?? $order->client->phone ?? '' }}</dd></div>
            <div><dt class="text-slate-500">Date événement</dt><dd class="font-medium">{{ $order->event_date?->format('d/m/Y H:i') ?? '' }}</dd></div>
            <div><dt class="text-slate-500">Invités</dt><dd class="font-medium">{{ $order->guests_count ?? '' }}{{ $order->vegetarian_count ? ' (dont ' . $order->vegetarian_count . ' végé.)' : '' }}</dd></div>
            <div><dt class="text-slate-500">Type</dt><dd class="font-medium">{{ $order->eventType->name ?? ucfirst($order->type) }}</dd></div>
            <div class="sm:col-span-2"><dt class="text-slate-500">Adresse</dt><dd class="font-medium">{{ $order->delivery_address ?? '' }}</dd></div>
            @if ($order->notes)<div class="sm:col-span-2"><dt class="text-slate-500">Notes</dt><dd>{{ $order->notes }}</dd></div>@endif
        </dl>

        @if ($order->vegetarian_count || $order->allergens)
            <div class="mb-4 rounded-xl bg-rose-50 border border-rose-200 px-4 py-3 text-sm text-rose-800">
                <div class="font-semibold flex items-center gap-2"><x-icon name="bell" class="h-4 w-4" /> Alertes cuisine</div>
                <ul class="mt-1 list-disc list-inside space-y-0.5">
                    @if ($order->vegetarian_count)<li>{{ $order->vegetarian_count }} repas végétarien(s)</li>@endif
                    @if ($order->allergens)<li>Allergies / intolérances : {{ $order->allergens }}{{ $order->allergic_count ? ' (' . $order->allergic_count . ' personne' . ($order->allergic_count > 1 ? 's' : '') . ')' : '' }}</li>@endif
                </ul>
            </div>
        @endif
        <table class="w-full text-sm border-t border-slate-200">
            <tbody class="divide-y divide-slate-100">
                @foreach ($order->items as $item)
                    <tr><td class="py-2">{{ $item->service_name }} <span class="text-slate-400">x{{ $item->quantity }}</span></td><td class="py-2 text-right">{{ money($item->subtotal) }}</td></tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 p-6">
        <h2 class="font-semibold mb-4">Mettre à jour l'état</h2>
        @if (in_array($order->status, ['confirmed', 'preparing', 'ready']))
            <form method="POST" action="{{ route('equipe.orders.updateStatus', $order) }}" class="space-y-3">
                @csrf
                <select name="status" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    <option value="preparing" {{ $order->status === 'preparing' ? 'selected' : '' }}>En préparation</option>
                    <option value="ready" {{ $order->status === 'ready' ? 'selected' : '' }}>Prête</option>
                </select>
                <button class="w-full rounded-lg bg-amber-500 py-2 text-sm font-semibold text-white hover:bg-amber-600">Enregistrer</button>
            </form>
        @else
            <p class="text-sm text-slate-400">L'état ne peut plus être modifié par l'équipe à ce stade.</p>
        @endif
    </div>
</div>
@endsection
