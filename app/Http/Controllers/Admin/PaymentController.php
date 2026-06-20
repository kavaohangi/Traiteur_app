<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Support\OrderNotifier;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index(Request $request)
    {
        $query = Payment::with('order.client')->latest();

        if ($status = $request->get('status')) {
            $query->where('status', $status);
        }

        $payments = $query->paginate(15)->withQueryString();

        return view('admin.payments.index', [
            'payments' => $payments,
            'currentStatus' => $request->get('status'),
        ]);
    }

    public function approve(Request $request, Payment $payment)
    {
        $payment->update([
            'status' => 'approved',
            'paid_at' => now(),
            'admin_note' => $request->input('admin_note'),
        ]);

        OrderNotifier::paymentReviewed($payment->order->load('client'), 'approved', $payment->tranche);

        // Complétion automatique : si la commande est déjà livrée et que la 2ème
        // tranche vient d'être validée, la commande passe en "terminée".
        $order = $payment->order->load('payments');
        if ($order->maybeComplete()) {
            OrderNotifier::receptionConfirmed($order->fresh('client'));

            return back()->with('success', 'Paiement approuvé. La commande étant livrée, elle est désormais terminée.');
        }

        return back()->with('success', 'Paiement approuvé.');
    }

    public function reject(Request $request, Payment $payment)
    {
        $payment->update([
            'status' => 'rejected',
            'admin_note' => $request->input('admin_note'),
        ]);

        OrderNotifier::paymentReviewed($payment->order->load('client'), 'rejected', $payment->tranche);

        return back()->with('success', 'Paiement rejeté.');
    }
}
