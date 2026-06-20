@extends('layouts.app')

@section('title', 'Paiements')

@section('content')
<h1 class="text-2xl font-bold mb-6">Paiements</h1>

<div class="flex flex-wrap gap-2 mb-5">
    @php $tabs = ['' => 'Tous', 'pending' => 'En attente', 'approved' => 'Approuvés', 'rejected' => 'Rejetés']; @endphp
    @foreach ($tabs as $key => $label)
        <a href="{{ route('admin.payments.index', $key ? ['status' => $key] : []) }}"
           class="rounded-full px-3 py-1.5 text-sm {{ $currentStatus === ($key ?: null) ? 'bg-amber-500 text-white' : 'bg-white border border-slate-200 text-slate-600' }}">{{ $label }}</a>
    @endforeach
</div>

<div class="bg-white rounded-xl border border-slate-200 overflow-x-auto">
    <table class="w-full text-sm">
        <thead class="bg-slate-50 text-slate-500 text-left">
            <tr>
                <th class="px-5 py-3 font-medium">Commande</th>
                <th class="px-5 py-3 font-medium">Client</th>
                <th class="px-5 py-3 font-medium">Tranche</th>
                <th class="px-5 py-3 font-medium">Montant</th>
                <th class="px-5 py-3 font-medium">Méthode</th>
                <th class="px-5 py-3 font-medium">Preuve</th>
                <th class="px-5 py-3 font-medium">Statut</th>
                <th class="px-5 py-3 font-medium text-right">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse ($payments as $payment)
                <tr class="hover:bg-slate-50">
                    <td class="px-5 py-3 font-medium">
                        <a href="{{ route('admin.orders.show', $payment->order) }}" class="text-amber-600 hover:underline">{{ $payment->order->reference }}</a>
                    </td>
                    <td class="px-5 py-3">{{ $payment->order->client->name ?? '' }}</td>
                    <td class="px-5 py-3">{{ $payment->tranche }}</td>
                    <td class="px-5 py-3">{{ money($payment->amount) }}</td>
                    <td class="px-5 py-3">{{ $payment->method === 'mobile' ? 'Mobile' : 'Liquide' }}</td>
                    <td class="px-5 py-3">
                        @if ($payment->proof)
                            <a href="{{ asset('storage/' . $payment->proof) }}" target="_blank" class="text-amber-600 hover:underline">Voir</a>
                        @else
                            <span class="text-slate-400"></span>
                        @endif
                    </td>
                    <td class="px-5 py-3"><x-status-badge :status="$payment->status" /></td>
                    <td class="px-5 py-3 text-right">
                        @if ($payment->status === 'pending')
                            <div class="flex items-center justify-end gap-3">
                                <form method="POST" action="{{ route('admin.payments.approve', $payment) }}">
                                    @csrf <button class="text-green-600 hover:underline">Approuver</button>
                                </form>
                                <form method="POST" action="{{ route('admin.payments.reject', $payment) }}">
                                    @csrf <button class="text-red-600 hover:underline">Rejeter</button>
                                </form>
                            </div>
                        @else
                            <span class="text-slate-400"></span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="8" class="px-5 py-8 text-center text-slate-400">Aucun paiement.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">{{ $payments->links() }}</div>
@endsection
