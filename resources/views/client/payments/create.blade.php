@extends('layouts.app')

@section('title', 'Paiement')

@section('content')
<div class="max-w-xl mx-auto">
    <a href="{{ route('client.orders.show', $order) }}" class="text-sm text-slate-500 hover:underline">&larr; Retour à la commande</a>
    <h1 class="text-2xl font-bold mt-1 mb-6">Paiement  Tranche {{ $tranche }} ({{ $tranche === 1 ? '50% avant validation' : '50% à la livraison' }})</h1>

    <div class="bg-white rounded-xl border border-slate-200 p-6">
        <div class="mb-4 rounded-lg bg-amber-50 px-4 py-3 text-sm text-amber-800">
            Montant à payer : <span class="font-bold">{{ money($order->trancheAmount()) }}</span>
        </div>

        <form method="POST" action="{{ route('client.payments.store', [$order, $tranche]) }}" enctype="multipart/form-data" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium mb-2">Mode de paiement</label>
                <div class="grid grid-cols-2 gap-3">
                    <label class="flex items-center gap-2 border border-slate-300 rounded-lg px-3 py-2 cursor-pointer">
                        <input type="radio" name="method" value="mobile" {{ old('method') === 'mobile' ? 'checked' : '' }} onclick="toggleMethod(true)">
                        Mobile money
                    </label>
                    <label class="flex items-center gap-2 border border-slate-300 rounded-lg px-3 py-2 cursor-pointer">
                        <input type="radio" name="method" value="cash" {{ old('method') === 'cash' ? 'checked' : '' }} onclick="toggleMethod(false)">
                        Liquide
                    </label>
                </div>
            </div>

            {{-- Numéros Mobile Money de l'admin (affichage statique) --}}
            <div id="mobile-box" class="{{ old('method') === 'mobile' ? '' : 'hidden' }} rounded-lg border border-amber-200 bg-amber-50 p-4">
                <p class="text-sm font-semibold text-amber-800 mb-2">Effectuez le transfert vers l'un de ces numéros :</p>
                @forelse ($paymentNumbers as $pn)
                    <div class="flex items-center justify-between border-b border-amber-100 last:border-0 py-2 text-sm">
                        <div>
                            <span class="font-medium">{{ $pn->provider }}</span>
                            @if ($pn->holder_name)<span class="text-slate-500"> · {{ $pn->holder_name }}</span>@endif
                            @if ($pn->instructions)<div class="text-xs text-slate-500">{{ $pn->instructions }}</div>@endif
                        </div>
                        <span class="font-mono font-bold text-amber-900">{{ $pn->number }}</span>
                    </div>
                @empty
                    <p class="text-sm text-slate-500">Aucun numéro configuré. Contactez l'administrateur.</p>
                @endforelse
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Référence de transaction (optionnel)</label>
                <input type="text" name="transaction_ref" value="{{ old('transaction_ref') }}"
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 focus:ring-2 focus:ring-amber-500 outline-none">
            </div>

            <div id="proof-box" class="{{ old('method') === 'mobile' ? '' : 'hidden' }}">
                <label class="block text-sm font-medium mb-1">Preuve de paiement (obligatoire pour mobile money)</label>
                <input type="file" name="proof" accept="image/*"
                       class="w-full text-sm file:mr-3 file:rounded-lg file:border-0 file:bg-amber-50 file:px-3 file:py-2 file:text-amber-700">
                <p class="text-xs text-slate-400 mt-1">Capture d'écran / reçu du transfert mobile.</p>
            </div>

            <button class="w-full rounded-lg bg-amber-500 py-2.5 font-semibold text-white hover:bg-amber-600">Envoyer le paiement</button>
        </form>
    </div>
</div>

<script>
    function toggleMethod(isMobile) {
        document.getElementById('mobile-box').classList.toggle('hidden', !isMobile);
        document.getElementById('proof-box').classList.toggle('hidden', !isMobile);
    }
</script>
@endsection
