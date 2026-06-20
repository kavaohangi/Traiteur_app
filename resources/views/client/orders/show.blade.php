@extends('layouts.app')

@section('title', 'Commande ' . $order->reference)

@section('content')
@php
    $steps = [
        'pending' => 'Commande passée',
        'confirmed' => 'Validée',
        'preparing' => 'En préparation',
        'ready' => 'Prête',
        'delivering' => 'En livraison',
        'delivered' => 'Livrée',
        'completed' => 'Réception confirmée',
    ];
    $order_index = array_search($order->status, array_keys($steps));
    $tranche1 = $order->payments->firstWhere('tranche', 1);
    $tranche2 = $order->payments->firstWhere('tranche', 2);
    $canPay1 = $order->isPayable() && ! $tranche1 && $order->status === 'pending';
    $canPay2 = $order->isPayable() && (! $tranche2 || $tranche2->status === 'rejected')
        && in_array($order->status, ['delivering', 'delivered']);
    $canConfirm = $order->canConfirmReception();
@endphp

<div class="flex items-center justify-between mb-6">
    <div>
        <a href="{{ route('client.orders.index') }}" class="text-sm text-slate-500 hover:underline">&larr; Mes commandes</a>
        <h1 class="text-2xl font-bold">{{ $order->reference }}</h1>
    </div>
    <x-status-badge :status="$order->status" class="text-sm px-3 py-1" />
</div>

<div class="grid lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 space-y-6">
        {{-- Devis / événement --}}
        @if ($order->type === \App\Models\Order::TYPE_EVENT)
        <div class="bg-white rounded-xl border border-slate-200 p-6">
            <h2 class="font-semibold mb-3">Détails de l'événement</h2>
            <dl class="grid sm:grid-cols-2 gap-3 text-sm">
                <div><dt class="text-slate-500">Type</dt><dd class="font-medium">{{ $order->eventType->name ?? '-' }}</dd></div>
                <div><dt class="text-slate-500">Invités</dt><dd class="font-medium">{{ $order->guests_count ?? '-' }}</dd></div>
            </dl>
            @if ($order->isQuoteMode())
                <div class="mt-4 rounded-lg border p-4 {{ $order->isAwaitingQuote() ? 'border-amber-200 bg-amber-50' : 'border-green-200 bg-green-50' }}">
                    @if ($order->isAwaitingQuote())
                        <p class="text-sm font-medium text-amber-800">Devis demandé — en attente du chiffrage de l'administrateur.</p>
                        <p class="text-xs text-amber-700 mt-1">Le paiement sera disponible dès que le devis sera établi.</p>
                    @else
                        <p class="text-sm font-medium text-green-800">Devis reçu : {{ money($order->quote_amount) }}</p>
                        @if ($order->quote_note)<p class="text-xs text-green-700 mt-1">{{ $order->quote_note }}</p>@endif
                    @endif
                </div>
            @endif
        </div>
        @endif

        {{-- Suivi --}}
        @if ($order->status !== 'cancelled')
        <div class="bg-white rounded-xl border border-slate-200 p-6">
            <h2 class="font-semibold mb-4">Suivi de la commande</h2>
            <ol class="space-y-3">
                @foreach ($steps as $key => $label)
                    @php $done = $order_index !== false && array_search($key, array_keys($steps)) <= $order_index; @endphp
                    <li class="flex items-center gap-3">
                        <span class="h-6 w-6 rounded-full flex items-center justify-center text-xs {{ $done ? 'bg-amber-500 text-white' : 'bg-slate-200 text-slate-400' }}">{{ $loop->iteration }}</span>
                        <span class="{{ $done ? 'font-medium text-slate-800' : 'text-slate-400' }}">{{ $label }}</span>
                    </li>
                @endforeach
            </ol>
        </div>
        @endif

        {{-- Articles --}}
        <div class="bg-white rounded-xl border border-slate-200 p-6">
            <h2 class="font-semibold mb-4">Récapitulatif</h2>
            <table class="w-full text-sm">
                <tbody class="divide-y divide-slate-100">
                    @foreach ($order->items as $item)
                        <tr>
                            <td class="py-2">{{ $item->service_name }} <span class="text-slate-400">x{{ $item->quantity }}</span></td>
                            <td class="py-2 text-right">{{ money($item->subtotal) }}</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr class="border-t border-slate-200 font-bold"><td class="py-2">Total</td><td class="py-2 text-right">{{ money($order->total) }}</td></tr>
                </tfoot>
            </table>
            @if ($order->delivery_address)<p class="text-sm text-slate-500 mt-3">Livraison : {{ $order->delivery_address }}</p>@endif
            @if ($order->event_date)<p class="text-sm text-slate-500">Date : {{ $order->event_date->format('d/m/Y H:i') }}</p>@endif
        </div>
    </div>

    {{-- Paiement & actions --}}
    <div class="space-y-6">
        <div class="bg-white rounded-xl border border-slate-200 p-6 space-y-3">
            <h2 class="font-semibold">Paiement (2 x 50%)</h2>
            <div class="text-sm text-slate-500">Montant par tranche : <span class="font-semibold text-slate-700">{{ money($order->trancheAmount()) }}</span></div>

            <div class="border border-slate-100 rounded-lg p-3">
                <div class="flex items-center justify-between">
                    <span class="text-sm font-medium">1ère tranche (avant validation)</span>
                    @if ($tranche1)<x-status-badge :status="$tranche1->status" />@endif
                </div>
                @if ($canPay1)
                    <a href="{{ route('client.payments.create', [$order, 1]) }}" class="mt-2 block text-center rounded-lg bg-amber-500 py-2 text-sm font-semibold text-white hover:bg-amber-600">Payer 50%</a>
                @elseif (! $tranche1 && $order->isAwaitingQuote())
                    <p class="text-xs text-amber-600 mt-1">En attente du devis de l'administrateur.</p>
                @elseif (! $tranche1)
                    <p class="text-xs text-slate-400 mt-1">Indisponible.</p>
                @endif
            </div>

            <div class="border border-slate-100 rounded-lg p-3">
                <div class="flex items-center justify-between">
                    <span class="text-sm font-medium">2ème tranche (à la livraison)</span>
                    @if ($tranche2)<x-status-badge :status="$tranche2->status" />@endif
                </div>
                @if ($canPay2)
                    <a href="{{ route('client.payments.create', [$order, 2]) }}" class="mt-2 block text-center rounded-lg bg-amber-500 py-2 text-sm font-semibold text-white hover:bg-amber-600">Payer le solde</a>
                @else
                    <p class="text-xs text-slate-400 mt-1">Disponible à la livraison.</p>
                @endif
            </div>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 p-6 space-y-3">
            <h2 class="font-semibold">Actions</h2>

            <a href="{{ route('orders.invoice', $order) }}" target="_blank" class="block text-center rounded-lg border border-slate-300 py-2 text-sm font-semibold hover:bg-slate-50">
                {{ $order->isQuoteMode() && $order->isAwaitingQuote() ? 'Voir le devis' : 'Facture / Devis (PDF)' }}
            </a>

            @if (in_array($order->status, ['delivering', 'delivered']))
                @if ($canConfirm)
                    <form method="POST" action="{{ route('client.orders.reception', $order) }}">
                        @csrf
                        <button class="w-full rounded-lg bg-green-600 py-2 text-sm font-semibold text-white hover:bg-green-700">Accuser réception</button>
                    </form>
                @else
                    <button type="button" disabled class="w-full rounded-lg bg-slate-200 py-2 text-sm font-semibold text-slate-400 cursor-not-allowed">Accuser réception</button>
                    <p class="text-xs text-slate-400">Disponible une fois la livraison confirmée <strong>et</strong> la 2ème tranche réglée/validée.</p>
                @endif
            @endif

            @if ($order->isEditableByClient())
                <a href="{{ route('client.orders.edit', $order) }}" class="block text-center rounded-lg border border-slate-300 py-2 text-sm font-semibold hover:bg-slate-50">Modifier la commande</a>
                <form method="POST" action="{{ route('client.orders.destroy', $order) }}" onsubmit="return confirm('Annuler cette commande ?')">
                    @csrf @method('DELETE')
                    <button class="w-full rounded-lg border border-red-300 text-red-600 py-2 text-sm font-semibold hover:bg-red-50">Annuler la commande</button>
                </form>
            @endif
        </div>
    </div>
</div>
@endsection
