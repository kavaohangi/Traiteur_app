<?php

namespace App\Http\Controllers\Livreur;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Support\OrderNotifier;
use Illuminate\Support\Facades\Auth;

class DeliveryController extends Controller
{
    public function index()
    {
        // En cours d'abord, puis livrées, puis terminées.
        $priority = [Order::STATUS_DELIVERING => 0, Order::STATUS_DELIVERED => 1, Order::STATUS_COMPLETED => 2];

        $orders = Order::where('livreur_id', Auth::id())
            ->with('client')
            ->latest()
            ->get()
            ->sortBy(fn ($o) => $priority[$o->status] ?? 9)
            ->values();

        $stats = [
            'total' => $orders->count(),
            'pending' => $orders->where('status', Order::STATUS_DELIVERING)->count(),
            'done' => $orders->whereIn('status', [Order::STATUS_DELIVERED, Order::STATUS_COMPLETED])->count(),
            'zones' => $orders->pluck('delivery_address')
                ->filter()
                ->map(fn ($a) => trim(\Illuminate\Support\Str::of($a)->afterLast(',')))
                ->unique()->count(),
        ];

        return view('livreur.deliveries.index', compact('orders', 'stats'));
    }

    public function show(Order $order)
    {
        $this->authorizeAssigned($order);
        $order->load(['client', 'items']);

        return view('livreur.deliveries.show', compact('order'));
    }

    public function confirm(Order $order)
    {
        $this->authorizeAssigned($order);

        if ($order->status !== Order::STATUS_DELIVERING) {
            return back()->with('error', 'Cette commande n\'est pas en cours de livraison.');
        }

        $order->update(['status' => Order::STATUS_DELIVERED]);

        OrderNotifier::delivered($order->fresh('client'));

        // Complétion automatique si la 2ème tranche est déjà réglée et validée.
        if ($order->load('payments')->maybeComplete()) {
            OrderNotifier::receptionConfirmed($order->fresh('client'));

            return back()->with('success', 'Livraison confirmée. La 2ème tranche étant réglée, la commande est terminée.');
        }

        return back()->with('success', 'Livraison confirmée. Le client doit accuser réception.');
    }

    protected function authorizeAssigned(Order $order): void
    {
        abort_unless($order->livreur_id === Auth::id(), 403);
    }
}
