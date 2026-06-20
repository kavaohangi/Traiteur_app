<?php

namespace App\Http\Controllers\Equipe;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Support\OrderNotifier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function index()
    {
        // Planning cuisine : commandes actives attribuées à cette équipe.
        $orders = Order::where('team_id', Auth::id())
            ->whereNotIn('status', [Order::STATUS_COMPLETED, Order::STATUS_CANCELLED])
            ->with(['client', 'eventType'])
            ->withCount('items')
            ->get();

        $today = today();

        // Les commandes non datées sont rattachées par défaut à aujourd'hui.
        $columns = $orders
            ->groupBy(fn ($order) => optional($order->event_date)->startOfDay()?->toDateString() ?? $today->toDateString())
            // Masque les jours vides : groupBy ne crée des entrées que pour les jours porteurs de commandes.
            ->sortKeys() // tri chronologique
            ->map(function ($group, $dateString) use ($today) {
                $date = \Illuminate\Support\Carbon::parse($dateString);

                return [
                    'date' => $date,
                    'label' => match (true) {
                        $date->isSameDay($today) => "Aujourd'hui",
                        $date->isSameDay($today->copy()->addDay()) => 'Demain',
                        $date->isSameDay($today->copy()->addDays(2)) => 'Après-demain',
                        default => $date->translatedFormat('D j M'),
                    },
                    // Tri chronologique intra-journée (les heures précises d'abord).
                    'orders' => $group->sortBy(fn ($o) => $o->event_date?->timestamp ?? PHP_INT_MAX)->values(),
                ];
            });

        return view('equipe.orders.calendar', compact('columns'));
    }

    /**
     * Liste des courses : agrège les quantités de menus à préparer
     * pour toutes les commandes actives attribuées à cette équipe.
     */
    public function shopping()
    {
        $orders = Order::where('team_id', Auth::id())
            ->whereNotIn('status', [Order::STATUS_COMPLETED, Order::STATUS_CANCELLED])
            ->with('items')
            ->get();

        $items = $orders->flatMap->items
            ->groupBy('service_name')
            ->map(fn ($group) => [
                'name' => $group->first()->service_name,
                'quantity' => $group->sum('quantity'),
                'orders' => $group->count(),
            ])
            ->sortByDesc('quantity')
            ->values();

        return view('equipe.shopping', [
            'items' => $items,
            'ordersCount' => $orders->count(),
        ]);
    }

    /** Fiches cuisine : liste des commandes attribuées (accès aux fiches détaillées). */
    public function fiches()
    {
        $orders = Order::where('team_id', Auth::id())
            ->whereNotIn('status', [Order::STATUS_COMPLETED, Order::STATUS_CANCELLED])
            ->with('client')
            ->orderByRaw('event_date IS NULL')
            ->orderBy('event_date')
            ->paginate(12);

        return view('equipe.orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        $this->authorizeAssigned($order);
        $order->load(['client', 'items', 'livreur', 'eventType']);

        return view('equipe.orders.show', compact('order'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $this->authorizeAssigned($order);

        $data = $request->validate([
            'status' => ['required', 'in:preparing,ready'],
        ]);

        // L'équipe gère seulement la préparation jusqu'à "prête".
        abort_unless(
            in_array($order->status, [Order::STATUS_CONFIRMED, Order::STATUS_PREPARING, Order::STATUS_READY], true),
            403,
            'Le statut de cette commande ne peut plus être modifié par l\'équipe.'
        );

        $order->update(['status' => $data['status']]);

        OrderNotifier::statusUpdatedByTeam($order->fresh('client'));

        return back()->with('success', 'Statut mis à jour.');
    }

    protected function authorizeAssigned(Order $order): void
    {
        abort_unless($order->team_id === Auth::id(), 403);
    }
}
