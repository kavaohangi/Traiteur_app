<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\User;
use App\Support\OrderNotifier;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::with(['client', 'team', 'livreur'])->latest();

        if ($status = $request->get('status')) {
            $query->where('status', $status);
        }

        $orders = $query->paginate(15)->withQueryString();

        return view('admin.orders.index', [
            'orders' => $orders,
            'statuses' => Order::$statusLabels,
            'currentStatus' => $request->get('status'),
        ]);
    }

    public function show(Order $order)
    {
        $order->load(['client', 'team', 'livreur', 'items', 'payments', 'eventType']);

        $teamMembers = User::where('role', User::ROLE_EQUIPE)->where('is_active', true)->get();
        $livreurs = User::where('role', User::ROLE_LIVREUR)->where('is_active', true)->get();

        return view('admin.orders.show', compact('order', 'teamMembers', 'livreurs'));
    }

    /**
     * (E) L'admin établit le devis : le montant saisi devient la facture
     * à régler en 2 tranches (50/50). Réutilise le système de paiement existant.
     */
    public function submitQuote(Request $request, Order $order)
    {
        abort_unless($order->isQuoteMode(), 403, 'Cette commande n\'est pas en mode devis.');
        abort_if($order->isFinalized(), 403, 'Cette commande est terminée : le devis ne peut plus être modifié.');

        $data = $request->validate([
            'quote_amount' => ['required', 'numeric', 'min:1'],
            'quote_note' => ['nullable', 'string'],
        ]);

        $order->update([
            'quote_amount' => $data['quote_amount'],
            'quote_note' => $data['quote_note'] ?? null,
            'quote_status' => Order::QUOTE_SUBMITTED,
            // Le devis devient la facture : total payable.
            'total' => $data['quote_amount'],
        ]);

        OrderNotifier::quoteSubmitted($order->load('client'));

        return back()->with('success', 'Devis soumis au client. Il peut désormais régler la 1ère tranche.');
    }

    public function validateOrder(Order $order)
    {
        if (! $order->hasApprovedTranche(1)) {
            return back()->with('error', "Impossible de valider : la 1ère tranche (50%) n'est pas encore confirmée.");
        }

        if ($order->status !== Order::STATUS_PENDING) {
            return back()->with('error', 'Cette commande ne peut plus être validée.');
        }

        $order->update(['status' => Order::STATUS_CONFIRMED]);

        OrderNotifier::validated($order->load('client'));

        return back()->with('success', 'Commande validée.');
    }

    public function assignTeam(Request $request, Order $order)
    {
        $data = $request->validate([
            'team_id' => ['required', 'exists:users,id'],
        ]);

        $member = User::findOrFail($data['team_id']);
        abort_unless($member->role === User::ROLE_EQUIPE, 422);

        if ($order->isFinalized()) {
            return back()->with('error', 'Cette commande est terminée : aucune attribution possible.');
        }

        // (Règle) Une fois l'équipe attribuée, plus de réattribution sauf annulation.
        if ($order->isAssignedToTeam()) {
            return back()->with('error', "Une équipe est déjà attribuée. Annulez la commande pour réattribuer.");
        }

        $order->team_id = $member->id;
        if ($order->status === Order::STATUS_CONFIRMED) {
            $order->status = Order::STATUS_PREPARING;
        }
        $order->save();

        OrderNotifier::assignedTeam($order->fresh(['team', 'client']));

        return back()->with('success', "Commande attribuée à {$member->name}.");
    }

    public function delegateLivreur(Request $request, Order $order)
    {
        $data = $request->validate([
            'livreur_id' => ['required', 'exists:users,id'],
        ]);

        $livreur = User::findOrFail($data['livreur_id']);
        abort_unless($livreur->role === User::ROLE_LIVREUR, 422);

        if ($order->isFinalized()) {
            return back()->with('error', 'Cette commande est terminée : aucune délégation possible.');
        }

        // (Règle) Une fois le livreur délégué, plus de redélégation sauf annulation.
        if ($order->isDelegatedToLivreur()) {
            return back()->with('error', "Un livreur est déjà délégué. Annulez la commande pour redéléguer.");
        }

        if (! in_array($order->status, [Order::STATUS_READY, Order::STATUS_PREPARING], true)) {
            return back()->with('error', "La commande doit être prête avant d'être déléguée à un livreur.");
        }

        $order->livreur_id = $livreur->id;
        $order->status = Order::STATUS_DELIVERING;
        $order->save();

        OrderNotifier::delegatedLivreur($order->fresh(['livreur', 'client']));

        return back()->with('success', "Livraison déléguée à {$livreur->name}.");
    }

    public function destroy(Order $order)
    {
        // Une commande terminée est conservée pour l'historique : pas de suppression.
        if ($order->status === Order::STATUS_COMPLETED) {
            return back()->with('error', 'Une commande terminée est conservée pour l\'historique et ne peut pas être supprimée.');
        }

        $order->delete();

        return redirect()->route('admin.orders.index')->with('success', 'Commande supprimée.');
    }
}
