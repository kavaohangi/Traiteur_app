@extends('layouts.app')

@section('title', 'Commande ' . $order->reference)

@section('content')
<div class="flex items-center justify-between mb-6">
    <div>
        <a href="{{ route('admin.orders.index') }}" class="text-sm text-slate-500 hover:underline">&larr; Retour aux commandes</a>
        <h1 class="text-2xl font-bold">{{ $order->reference }}</h1>
    </div>
    <div class="flex items-center gap-3">
        <a href="{{ route('orders.invoice', $order) }}" target="_blank" class="rounded-lg border border-slate-300 px-4 py-1.5 text-sm font-semibold hover:bg-slate-50">Facture / Devis (PDF)</a>
        <x-status-badge :status="$order->status" class="text-sm px-3 py-1" />
    </div>
</div>

<div class="grid lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 space-y-6">
        {{-- Détails --}}
        <div class="bg-white rounded-xl border border-slate-200 p-6">
            <h2 class="font-semibold mb-4">Détails de la commande</h2>
            <dl class="grid sm:grid-cols-2 gap-4 text-sm">
                <div><dt class="text-slate-500">Client</dt><dd class="font-medium">{{ $order->client->name }} ({{ $order->client->phone ?? 'n/a' }})</dd></div>
                <div><dt class="text-slate-500">Téléphone de contact</dt><dd class="font-medium">{{ $order->contact_phone ?? $order->client->phone ?? 'n/a' }}</dd></div>
                <div><dt class="text-slate-500">Date événement</dt><dd class="font-medium">{{ $order->event_date?->format('d/m/Y H:i') ?? '' }}</dd></div>
                <div>
                    <dt class="text-slate-500">Type</dt>
                    <dd class="font-medium">
                        {{ $order->type === \App\Models\Order::TYPE_EVENT ? 'Événement' : 'Menus seuls' }}
                        @if ($order->type === \App\Models\Order::TYPE_EVENT)
                            <span class="text-slate-500">· {{ $order->isQuoteMode() ? 'Devis' : 'Facturation auto' }}</span>
                        @endif
                    </dd>
                </div>
                @if ($order->type === \App\Models\Order::TYPE_EVENT)
                    <div><dt class="text-slate-500">Événement</dt><dd class="font-medium">{{ $order->eventType->name ?? '-' }} · {{ $order->guests_count }} invité(s)</dd></div>
                @endif
                <div class="sm:col-span-2"><dt class="text-slate-500">Adresse de livraison</dt><dd class="font-medium">{{ $order->delivery_address ?? '' }}</dd></div>
                @if ($order->notes)<div class="sm:col-span-2"><dt class="text-slate-500">Notes</dt><dd>{{ $order->notes }}</dd></div>@endif
            </dl>

            <table class="w-full text-sm mt-5">
                <thead class="text-slate-500 text-left border-b border-slate-200">
                    <tr><th class="py-2 font-medium">Service</th><th class="py-2 font-medium">PU</th><th class="py-2 font-medium">Qté</th><th class="py-2 font-medium text-right">Sous-total</th></tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($order->items as $item)
                        <tr>
                            <td class="py-2">{{ $item->service_name }}</td>
                            <td class="py-2">{{ money($item->unit_price) }}</td>
                            <td class="py-2">{{ $item->quantity }}</td>
                            <td class="py-2 text-right">{{ money($item->subtotal) }}</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr class="border-t border-slate-200 font-bold"><td colspan="3" class="py-2">Total</td><td class="py-2 text-right"><x-money :amount="$order->total" usd /></td></tr>
                </tfoot>
            </table>
        </div>

        {{-- Devis (mode devis uniquement) --}}
        @if ($order->isQuoteMode())
        <div class="bg-white rounded-xl border border-slate-200 p-6">
            <h2 class="font-semibold mb-1">Devis</h2>
            <p class="text-sm text-slate-500 mb-4">Le montant saisi devient la facture, réglée en 2 tranches de 50%.</p>

            @if ($order->quote_status === \App\Models\Order::QUOTE_SUBMITTED)
                <div class="rounded-lg border border-green-200 bg-green-50 p-4 mb-4 text-sm">
                    <div class="font-semibold text-green-800">Devis soumis : {{ money($order->quote_amount) }}</div>
                    @if ($order->quote_note)<div class="text-green-700 mt-1">{{ $order->quote_note }}</div>@endif
                </div>
            @else
                <div class="rounded-lg border border-amber-200 bg-amber-50 p-3 mb-4 text-sm text-amber-800">Devis demandé par le client — à établir.</div>
            @endif

            <form method="POST" action="{{ route('admin.orders.submitQuote', $order) }}" class="space-y-3">
                @csrf
                <div>
                    <label class="block text-sm font-medium mb-1">Montant total estimé (USD)</label>
                    <input type="number" step="0.01" min="1" name="quote_amount" value="{{ old('quote_amount', $order->quote_amount) }}" required
                           class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:ring-2 focus:ring-amber-500 outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Note / détails du devis</label>
                    <textarea name="quote_note" rows="3" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:ring-2 focus:ring-amber-500 outline-none">{{ old('quote_note', $order->quote_note) }}</textarea>
                </div>
                <button class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700">
                    {{ $order->quote_status === \App\Models\Order::QUOTE_SUBMITTED ? 'Mettre à jour le devis' : 'Soumettre le devis' }}
                </button>
            </form>
        </div>
        @endif

        {{-- Paiements --}}
        <div class="bg-white rounded-xl border border-slate-200 p-6">
            <h2 class="font-semibold mb-4">Paiements (2 tranches de 50%)</h2>
            @forelse ($order->payments as $payment)
                <div class="flex flex-wrap items-center justify-between gap-3 border border-slate-100 rounded-lg p-3 mb-2">
                    <div>
                        <div class="font-medium">Tranche {{ $payment->tranche }}  {{ money($payment->amount) }}</div>
                        <div class="text-xs text-slate-500">
                            {{ $payment->method === 'mobile' ? 'Mobile money' : 'Liquide' }}
                            @if ($payment->transaction_ref)  Réf: {{ $payment->transaction_ref }}@endif
                        </div>
                    </div>
                    <div class="flex items-center gap-3">
                        @if ($payment->proof)
                            <a href="{{ asset('storage/' . $payment->proof) }}" target="_blank" class="text-amber-600 text-sm hover:underline">Voir preuve</a>
                        @endif
                        <x-status-badge :status="$payment->status" />
                        @if ($payment->status === 'pending')
                            <form method="POST" action="{{ route('admin.payments.approve', $payment) }}">
                                @csrf <button class="text-green-600 text-sm hover:underline">Approuver</button>
                            </form>
                            <form method="POST" action="{{ route('admin.payments.reject', $payment) }}">
                                @csrf <button class="text-red-600 text-sm hover:underline">Rejeter</button>
                            </form>
                        @endif
                    </div>
                </div>
            @empty
                <p class="text-slate-400 text-sm">Aucun paiement enregistré.</p>
            @endforelse
        </div>
    </div>

    {{-- Actions admin --}}
    <div class="space-y-6">
        <div class="bg-white rounded-xl border border-slate-200 p-6 space-y-4">
            <h2 class="font-semibold">Actions</h2>

            @if ($order->isFinalized())
                {{-- Commande terminée / annulée : lecture seule (historique). --}}
                <div class="rounded-lg border p-4 text-sm
                    {{ $order->status === 'completed' ? 'border-green-200 bg-green-50 text-green-800' : 'border-slate-200 bg-slate-50 text-slate-600' }}">
                    @if ($order->status === 'completed')
                        Commande <strong>terminée</strong>. Elle est conservée pour l'historique : aucune autre opération n'est possible.
                    @else
                        Commande <strong>annulée</strong>. Aucune opération possible.
                    @endif
                </div>
            @else
                {{-- Validation --}}
                @if ($order->status === 'pending')
                    <form method="POST" action="{{ route('admin.orders.validate', $order) }}">
                        @csrf
                        <button class="w-full rounded-lg bg-blue-600 py-2 text-sm font-semibold text-white hover:bg-blue-700">Valider la commande</button>
                        @unless ($order->hasApprovedTranche(1))
                            <p class="text-xs text-amber-600 mt-1">La 1ère tranche (50%) doit être approuvée avant validation.</p>
                        @endunless
                    </form>
                @endif

                {{-- Attribuer équipe (verrouillé une fois attribué) --}}
                @if ($order->isAssignedToTeam())
                    <div class="rounded-lg border border-slate-200 bg-slate-50 px-3 py-2 text-sm">
                        <div class="font-medium text-slate-700">Équipe attribuée</div>
                        <div class="text-slate-500">{{ $order->team->name ?? '—' }}</div>
                        <p class="text-xs text-slate-400 mt-1">Réattribution impossible (annulez la commande pour changer).</p>
                    </div>
                @else
                    <form method="POST" action="{{ route('admin.orders.assignTeam', $order) }}" class="space-y-2">
                        @csrf
                        <label class="block text-sm font-medium">Attribuer à l'équipe</label>
                        <select name="team_id" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                            <option value="">-- Choisir --</option>
                            @foreach ($teamMembers as $m)
                                <option value="{{ $m->id }}">{{ $m->name }}</option>
                            @endforeach
                        </select>
                        <button class="w-full rounded-lg bg-indigo-600 py-2 text-sm font-semibold text-white hover:bg-indigo-700">Attribuer</button>
                    </form>
                @endif

                {{-- Déléguer livreur (verrouillé une fois délégué) --}}
                @if ($order->isDelegatedToLivreur())
                    <div class="rounded-lg border border-slate-200 bg-slate-50 px-3 py-2 text-sm">
                        <div class="font-medium text-slate-700">Livreur délégué</div>
                        <div class="text-slate-500">{{ $order->livreur->name ?? '—' }}</div>
                        <p class="text-xs text-slate-400 mt-1">Redélégation impossible (annulez la commande pour changer).</p>
                    </div>
                @else
                    <form method="POST" action="{{ route('admin.orders.delegateLivreur', $order) }}" class="space-y-2">
                        @csrf
                        <label class="block text-sm font-medium">Déléguer un livreur</label>
                        <select name="livreur_id" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                            <option value="">-- Choisir --</option>
                            @foreach ($livreurs as $l)
                                <option value="{{ $l->id }}">{{ $l->name }}</option>
                            @endforeach
                        </select>
                        <button class="w-full rounded-lg bg-purple-600 py-2 text-sm font-semibold text-white hover:bg-purple-700">Déléguer</button>
                        <p class="text-xs text-slate-400">Disponible quand la commande est prête.</p>
                    </form>
                @endif
            @endif
        </div>
    </div>
</div>
@endsection
