@extends('layouts.app')

@section('title', 'Commandes')

@section('content')
<div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-bold">Commandes</h1>
</div>

<div class="flex flex-wrap gap-2 mb-5">
    <a href="{{ route('admin.orders.index') }}"
       class="rounded-full px-3 py-1.5 text-sm {{ ! $currentStatus ? 'bg-amber-500 text-white' : 'bg-white border border-slate-200 text-slate-600' }}">Toutes</a>
    @foreach ($statuses as $key => $label)
        <a href="{{ route('admin.orders.index', ['status' => $key]) }}"
           class="rounded-full px-3 py-1.5 text-sm {{ $currentStatus === $key ? 'bg-amber-500 text-white' : 'bg-white border border-slate-200 text-slate-600' }}">{{ $label }}</a>
    @endforeach
</div>

<div class="bg-white rounded-xl border border-slate-200 overflow-x-auto">
    <table class="w-full text-sm">
        <thead class="bg-slate-50 text-slate-500 text-left">
            <tr>
                <th class="px-5 py-3 font-medium">Référence</th>
                <th class="px-5 py-3 font-medium">Client</th>
                <th class="px-5 py-3 font-medium">Total</th>
                <th class="px-5 py-3 font-medium">Équipe</th>
                <th class="px-5 py-3 font-medium">Livreur</th>
                <th class="px-5 py-3 font-medium">Statut</th>
                <th class="px-5 py-3 font-medium text-right">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse ($orders as $order)
                <tr class="hover:bg-slate-50">
                    <td class="px-5 py-3 font-medium">{{ $order->reference }}</td>
                    <td class="px-5 py-3">{{ $order->client->name ?? '' }}</td>
                    <td class="px-5 py-3"><x-money :amount="$order->total" /></td>
                    <td class="px-5 py-3">{{ $order->team->name ?? '' }}</td>
                    <td class="px-5 py-3">{{ $order->livreur->name ?? '' }}</td>
                    <td class="px-5 py-3"><x-status-badge :status="$order->status" /></td>
                    <td class="px-5 py-3 text-right">
                        <div class="flex items-center justify-end gap-3">
                            <a href="{{ route('admin.orders.show', $order) }}" class="text-amber-600 hover:underline">Gérer</a>
                            <form method="POST" action="{{ route('admin.orders.destroy', $order) }}" onsubmit="return confirm('Supprimer cette commande ?')">
                                @csrf @method('DELETE')
                                <button class="text-red-600 hover:underline">Suppr.</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="px-5 py-8 text-center text-slate-400">Aucune commande.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">{{ $orders->links() }}</div>
@endsection
