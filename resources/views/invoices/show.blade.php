<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $isQuote ? 'Devis' : 'Facture' }} {{ $order->reference }}</title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: 'Segoe UI', Arial, sans-serif; color: #1e293b; margin: 0; padding: 0; background: #f1f5f9; }
        .sheet { max-width: 800px; margin: 24px auto; background: #fff; padding: 40px; box-shadow: 0 1px 4px rgba(0,0,0,.1); }
        .toolbar { max-width: 800px; margin: 16px auto 0; display: flex; gap: 8px; justify-content: flex-end; }
        .btn { display: inline-block; padding: 8px 16px; border-radius: 8px; font-size: 14px; font-weight: 600; text-decoration: none; cursor: pointer; border: 0; }
        .btn-primary { background: #f59e0b; color: #fff; }
        .btn-secondary { background: #fff; color: #475569; border: 1px solid #cbd5e1; }
        header { display: flex; justify-content: space-between; align-items: flex-start; border-bottom: 2px solid #f59e0b; padding-bottom: 20px; margin-bottom: 24px; }
        .brand { font-size: 24px; font-weight: 700; color: #f59e0b; }
        .brand small { display: block; font-size: 12px; color: #64748b; font-weight: 400; }
        .doc-type { text-align: right; }
        .doc-type h1 { margin: 0; font-size: 22px; text-transform: uppercase; letter-spacing: 1px; }
        .doc-type .ref { color: #64748b; font-size: 13px; }
        .meta { display: flex; justify-content: space-between; gap: 24px; margin-bottom: 24px; font-size: 14px; }
        .meta h3 { font-size: 12px; text-transform: uppercase; color: #94a3b8; margin: 0 0 6px; }
        table { width: 100%; border-collapse: collapse; font-size: 14px; margin-bottom: 8px; }
        th { text-align: left; background: #f8fafc; padding: 10px; border-bottom: 2px solid #e2e8f0; font-size: 12px; text-transform: uppercase; color: #64748b; }
        td { padding: 10px; border-bottom: 1px solid #f1f5f9; }
        .text-right { text-align: right; }
        .totals { margin-left: auto; width: 280px; margin-top: 8px; font-size: 14px; }
        .totals .row { display: flex; justify-content: space-between; padding: 6px 0; }
        .totals .grand { border-top: 2px solid #e2e8f0; font-weight: 700; font-size: 16px; margin-top: 6px; padding-top: 10px; }
        .badge { display: inline-block; padding: 2px 8px; border-radius: 999px; font-size: 11px; font-weight: 600; }
        .badge-paid { background: #dcfce7; color: #166534; }
        .badge-pending { background: #fef3c7; color: #92400e; }
        .badge-due { background: #fee2e2; color: #991b1b; }
        .note { margin-top: 24px; padding: 14px; background: #fffbeb; border: 1px solid #fde68a; border-radius: 8px; font-size: 13px; color: #92400e; }
        footer { margin-top: 32px; text-align: center; font-size: 12px; color: #94a3b8; border-top: 1px solid #f1f5f9; padding-top: 16px; }
        @media print {
            body { background: #fff; }
            .toolbar { display: none; }
            .sheet { box-shadow: none; margin: 0; max-width: none; padding: 0; }
        }
    </style>
</head>
<body>
    <div class="toolbar">
        <a href="{{ url()->previous() }}" class="btn btn-secondary">Retour</a>
        <button onclick="window.print()" class="btn btn-primary">Imprimer / Enregistrer en PDF</button>
    </div>

    <div class="sheet">
        <header>
            <div>
                <div class="brand">Traiteur<small>Service traiteur événementiel</small></div>
            </div>
            <div class="doc-type">
                <h1>{{ $isQuote ? 'Devis' : 'Facture' }}</h1>
                <div class="ref">N° {{ $order->reference }}</div>
                <div class="ref">{{ $order->created_at->format('d/m/Y') }}</div>
            </div>
        </header>

        <div class="meta">
            <div>
                <h3>Client</h3>
                <div><strong>{{ $order->client->name }}</strong></div>
                @if ($order->client->email)<div>{{ $order->client->email }}</div>@endif
                @if ($order->client->phone)<div>{{ $order->client->phone }}</div>@endif
            </div>
            <div>
                <h3>Détails</h3>
                <div>Type : {{ $order->type === \App\Models\Order::TYPE_EVENT ? 'Événement' : 'Menus' }}</div>
                @if ($order->type === \App\Models\Order::TYPE_EVENT)
                    <div>Événement : {{ $order->eventType->name ?? '-' }}</div>
                    <div>Invités : {{ $order->guests_count ?? '-' }}</div>
                @endif
                @if ($order->event_date)<div>Date : {{ $order->event_date->format('d/m/Y H:i') }}</div>@endif
                @if ($order->delivery_address)<div>Livraison : {{ $order->delivery_address }}</div>@endif
            </div>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Désignation</th>
                    <th class="text-right">PU</th>
                    <th class="text-right">Qté</th>
                    <th class="text-right">Sous-total</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($order->items as $item)
                    <tr>
                        <td>{{ $item->service_name }}</td>
                        <td class="text-right">{{ money($item->unit_price) }}</td>
                        <td class="text-right">{{ $item->quantity }}</td>
                        <td class="text-right">{{ money($item->subtotal) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="totals">
            @if ($isQuote)
                <div class="row"><span>Montant à chiffrer</span><span>En attente du devis</span></div>
            @else
                @php
                    $tranche1 = $order->payments->firstWhere('tranche', 1);
                    $tranche2 = $order->payments->firstWhere('tranche', 2);
                    $statusBadge = function ($p) {
                        if ($p && $p->status === 'approved') return '<span class="badge badge-paid">Payé</span>';
                        if ($p && $p->status === 'pending') return '<span class="badge badge-pending">En vérification</span>';
                        return '<span class="badge badge-due">À régler</span>';
                    };
                @endphp
                <div class="row grand"><span>Total</span><span>{{ money($order->total) }}</span></div>
                <div class="row"><span>1ère tranche (50%) {!! $statusBadge($tranche1) !!}</span><span>{{ money($order->trancheAmount()) }}</span></div>
                <div class="row"><span>2ème tranche (50%) {!! $statusBadge($tranche2) !!}</span><span>{{ money($order->trancheAmount()) }}</span></div>
            @endif
        </div>

        @if ($isQuote && $order->quote_note)
            <div class="note">{{ $order->quote_note }}</div>
        @endif

        @if (! $isQuote && $paymentNumbers->isNotEmpty())
            <div class="note">
                <strong>Paiement Mobile Money :</strong>
                @foreach ($paymentNumbers as $pn)
                    {{ $pn->provider }} — {{ $pn->number }}@if (! $loop->last) ; @endif
                @endforeach
            </div>
        @endif

        <footer>
            Document généré le {{ now()->format('d/m/Y à H:i') }} · Traiteur · Paiement en 2 tranches de 50%.
        </footer>
    </div>
</body>
</html>
