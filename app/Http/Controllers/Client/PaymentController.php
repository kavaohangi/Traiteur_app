<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Payment;
use App\Models\PaymentNumber;
use App\Support\OrderNotifier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PaymentController extends Controller
{
    public function create(Order $order, int $tranche)
    {
        $this->authorizeOwner($order);
        abort_unless(in_array($tranche, [1, 2], true), 404);

        $this->ensureTrancheAllowed($order, $tranche);

        $paymentNumbers = PaymentNumber::where('is_active', true)->get();

        return view('client.payments.create', compact('order', 'tranche', 'paymentNumbers'));
    }

    public function store(Request $request, Order $order, int $tranche)
    {
        $this->authorizeOwner($order);
        abort_unless(in_array($tranche, [1, 2], true), 404);
        $this->ensureTrancheAllowed($order, $tranche);

        $data = $request->validate([
            'method' => ['required', 'in:mobile,cash'],
            'transaction_ref' => ['nullable', 'string', 'max:255'],
            // La preuve est exigée pour le mobile money.
            'proof' => ['required_if:method,mobile', 'nullable', 'image', 'max:4096'],
        ], [
            'proof.required_if' => 'Une preuve de paiement est obligatoire pour le paiement par mobile money.',
        ]);

        $proofPath = null;
        if ($request->hasFile('proof')) {
            $proofPath = $request->file('proof')->store('payments', 'public');
        }

        Payment::create([
            'order_id' => $order->id,
            'tranche' => $tranche,
            'amount' => $order->trancheAmount(),
            'method' => $data['method'],
            'status' => 'pending',
            'proof' => $proofPath,
            'transaction_ref' => $data['transaction_ref'] ?? null,
        ]);

        OrderNotifier::paymentSubmitted($order, $tranche);

        return redirect()
            ->route('client.orders.show', $order)
            ->with('success', 'Paiement enregistré. Il sera vérifié par l\'administrateur.');
    }

    protected function ensureTrancheAllowed(Order $order, int $tranche): void
    {
        // En mode devis, aucun paiement tant que l'admin n'a pas soumis le devis (montant défini).
        abort_if(
            $order->isAwaitingQuote() || ! $order->isPayable(),
            403,
            'Le paiement sera disponible une fois le devis établi par l\'administrateur.'
        );

        // Empêche un 2e envoi si une tranche est déjà payée ou en attente de vérification.
        $existing = $order->payments()
            ->where('tranche', $tranche)
            ->whereIn('status', ['pending', 'approved'])
            ->exists();

        abort_if($existing, 403, 'Cette tranche a déjà été réglée ou est en cours de vérification.');

        if ($tranche === 2) {
            // 50% à la livraison : disponible une fois la commande en livraison/livrée.
            abort_unless(
                in_array($order->status, [Order::STATUS_DELIVERING, Order::STATUS_DELIVERED], true),
                403,
                'La 2ème tranche est payable au moment de la livraison.'
            );
        }
    }

    protected function authorizeOwner(Order $order): void
    {
        abort_unless($order->client_id === Auth::id(), 403);
    }
}
