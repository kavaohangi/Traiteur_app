<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\PaymentNumber;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class InvoiceController extends Controller
{
    /**
     * Facture / devis imprimable (export PDF via le navigateur).
     * Accessible au client propriétaire ou à un administrateur.
     */
    public function show(Order $order)
    {
        $user = Auth::user();
        abort_unless(
            $user->role === User::ROLE_ADMIN || $order->client_id === $user->id,
            403
        );

        $order->load(['client', 'items', 'payments', 'eventType']);

        // Devis tant que le montant n'est pas figé ; facture une fois payable.
        $isQuote = $order->isQuoteMode() && $order->isAwaitingQuote();
        $paymentNumbers = PaymentNumber::where('is_active', true)->get();

        return view('invoices.show', compact('order', 'isQuote', 'paymentNumbers'));
    }
}
