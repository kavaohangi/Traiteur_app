@extends('layouts.app')

@section('title', 'Tableau de bord')

@section('content')
@php
    $u = auth()->user();
    $totalUrgent = $urgent['quotes'] + $urgent['payments'] + $urgent['toValidate'];
    \Carbon\Carbon::setLocale('fr');
@endphp

<x-page-header :eyebrow="now()->translatedFormat('l d F Y')"
    :title="'Bonjour, ' . \Illuminate\Support\Str::of($u->name)->before(' ') . ' 👋'"
    subtitle="Voici l'activité de votre traiteur aujourd'hui.">
    <div class="grid grid-cols-2 sm:grid-cols-2 gap-3 max-w-md">
        <div class="rounded-xl bg-white/10 px-4 py-3">
            <div class="text-xs text-slate-300">Recettes du jour</div>
            <div class="text-lg font-bold">{{ money($revenue['today']) }}</div>
        </div>
        <div class="rounded-xl bg-white/10 px-4 py-3">
            <div class="text-xs text-slate-300">Recettes du mois</div>
            <div class="text-lg font-bold">{{ money($revenue['month']) }}</div>
        </div>
    </div>
</x-page-header>

{{-- Actions urgentes --}}
<section class="mb-8">
    <div class="flex items-center justify-between mb-3">
        <h2 class="font-semibold text-slate-800">Actions urgentes</h2>
        @if ($totalUrgent > 0)
            <span class="rounded-full bg-rose-100 text-rose-700 px-2.5 py-0.5 text-xs font-bold">{{ $totalUrgent }} à traiter</span>
        @endif
    </div>
    @if ($totalUrgent === 0)
        <div class="rounded-2xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-sm text-emerald-800">Tout est à jour, rien à traiter pour le moment.</div>
    @else
        <div class="grid sm:grid-cols-3 gap-4">
            <a href="{{ route('admin.orders.index', ['status' => 'pending']) }}" class="rounded-2xl border border-slate-200 bg-white p-5 hover:shadow-md transition flex items-center gap-4">
                <span class="h-11 w-11 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center"><x-icon name="bag" /></span>
                <div><div class="text-2xl font-bold">{{ $urgent['toValidate'] }}</div><div class="text-sm text-slate-500">Commandes à valider</div></div>
            </a>
            <a href="{{ route('admin.payments.index', ['status' => 'pending']) }}" class="rounded-2xl border border-slate-200 bg-white p-5 hover:shadow-md transition flex items-center gap-4">
                <span class="h-11 w-11 rounded-xl bg-blue-100 text-blue-700 flex items-center justify-center"><x-icon name="card" /></span>
                <div><div class="text-2xl font-bold">{{ $urgent['payments'] }}</div><div class="text-sm text-slate-500">Paiements à vérifier</div></div>
            </a>
            <a href="{{ route('admin.orders.index') }}" class="rounded-2xl border border-slate-200 bg-white p-5 hover:shadow-md transition flex items-center gap-4">
                <span class="h-11 w-11 rounded-xl bg-purple-100 text-purple-700 flex items-center justify-center"><x-icon name="list" /></span>
                <div><div class="text-2xl font-bold">{{ $urgent['quotes'] }}</div><div class="text-sm text-slate-500">Devis à établir</div></div>
            </a>
        </div>
    @endif
</section>

<div class="grid grid-cols-2 lg:grid-cols-3 gap-4 mb-8">
    @php
        $cards = [
            ['Commandes', $stats['orders'], 'bag', 'text-amber-600 bg-amber-100', route('admin.orders.index')],
            ['En attente', $stats['pending'], 'list', 'text-orange-600 bg-orange-100', route('admin.orders.index', ['status' => 'pending'])],
            ['Services', $stats['services'], 'grid', 'text-emerald-600 bg-emerald-100', route('admin.services.index')],
            ['Clients', $stats['clients'], 'users', 'text-blue-600 bg-blue-100', null],
            ['Équipe', $stats['equipe'], 'chef', 'text-indigo-600 bg-indigo-100', route('admin.equipe.index')],
            ['Livreurs', $stats['livreurs'], 'truck', 'text-purple-600 bg-purple-100', route('admin.livreurs.index')],
        ];
    @endphp
    @foreach ($cards as [$label, $value, $icon, $color, $url])
        <a @if($url) href="{{ $url }}" @endif class="bg-white rounded-2xl border border-slate-200 p-5 hover:shadow-md transition">
            <span class="h-10 w-10 rounded-xl flex items-center justify-center {{ $color }}"><x-icon :name="$icon" /></span>
            <div class="mt-3 text-3xl font-bold">{{ $value }}</div>
            <div class="text-sm text-slate-500">{{ $label }}</div>
        </a>
    @endforeach
</div>

{{-- Taux de change --}}
<section class="mb-8">
    <div class="bg-white rounded-2xl border border-slate-200 p-5">
        <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4">
            <div>
                <h2 class="font-semibold text-slate-800">Taux de change</h2>
                <p class="text-sm text-slate-500 mt-1">Les prix sont saisis en USD et affichés en FC sur tout le site.</p>
                <p class="text-sm text-slate-600 mt-1">Actuel : <span class="font-semibold">1 USD = {{ number_format($exchangeRate, 0, ',', ' ') }} FC</span></p>
            </div>
            <form method="POST" action="{{ route('admin.settings.update') }}" class="flex items-end gap-2">
                @csrf @method('PUT')
                <div>
                    <label class="block text-xs font-medium text-slate-500 mb-1">1 USD =</label>
                    <div class="flex items-center gap-2">
                        <input type="number" step="1" min="1" name="exchange_rate" value="{{ old('exchange_rate', $exchangeRate) }}"
                            class="w-36 rounded-lg border border-slate-300 px-3 py-2 text-sm @error('exchange_rate') border-rose-500 @enderror" required>
                        <span class="text-sm text-slate-500">FC</span>
                    </div>
                    @error('exchange_rate')<p class="text-xs text-rose-600 mt-1">{{ $message }}</p>@enderror
                </div>
                <button class="rounded-lg bg-amber-500 px-4 py-2 text-sm font-semibold text-white hover:bg-amber-600">Mettre à jour</button>
            </form>
        </div>
    </div>
</section>

<div class="bg-white rounded-xl border border-slate-200">
    <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between">
        <h2 class="font-semibold">Commandes récentes</h2>
        <a href="{{ route('admin.orders.index') }}" class="text-sm text-amber-600 hover:underline">Voir tout</a>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 text-slate-500 text-left">
                <tr>
                    <th class="px-5 py-3 font-medium">Référence</th>
                    <th class="px-5 py-3 font-medium">Client</th>
                    <th class="px-5 py-3 font-medium">Total</th>
                    <th class="px-5 py-3 font-medium">Statut</th>
                    <th class="px-5 py-3 font-medium"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($recentOrders as $order)
                    <tr class="hover:bg-slate-50">
                        <td class="px-5 py-3 font-medium">{{ $order->reference }}</td>
                        <td class="px-5 py-3">{{ $order->client->name ?? '' }}</td>
                        <td class="px-5 py-3"><x-money :amount="$order->total" /></td>
                        <td class="px-5 py-3"><x-status-badge :status="$order->status" /></td>
                        <td class="px-5 py-3 text-right">
                            <a href="{{ route('admin.orders.show', $order) }}" class="text-amber-600 hover:underline">Détails</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-5 py-8 text-center text-slate-400">Aucune commande pour le moment.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
