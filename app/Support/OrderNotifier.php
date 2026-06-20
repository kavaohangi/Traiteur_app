<?php

namespace App\Support;

use App\Models\Order;
use App\Models\User;
use App\Notifications\OrderUpdate;

class OrderNotifier
{
    protected static function admins()
    {
        return User::where('role', User::ROLE_ADMIN)->get();
    }

    protected static function adminUrl(Order $order): string
    {
        return route('admin.orders.show', $order);
    }

    /** Client passe une commande -> admins. */
    public static function placed(Order $order): void
    {
        foreach (static::admins() as $admin) {
            $admin->notify(new OrderUpdate(
                'Nouvelle commande',
                "Commande {$order->reference} passée par {$order->client->name}.",
                static::adminUrl($order),
                $order->id,
            ));
        }
    }

    /** Admin valide -> client. */
    public static function validated(Order $order): void
    {
        $order->client?->notify(new OrderUpdate(
            'Commande validée',
            "Votre commande {$order->reference} a été validée.",
            route('client.orders.show', $order),
            $order->id,
        ));
    }

    /** Admin attribue à l'équipe -> membre d'équipe. */
    public static function assignedTeam(Order $order): void
    {
        $order->team?->notify(new OrderUpdate(
            'Commande attribuée',
            "La commande {$order->reference} vous a été attribuée.",
            route('equipe.orders.show', $order),
            $order->id,
        ));
    }

    /** Équipe met à jour l'état -> admins + client. */
    public static function statusUpdatedByTeam(Order $order): void
    {
        foreach (static::admins() as $admin) {
            $admin->notify(new OrderUpdate(
                'État mis à jour',
                "Commande {$order->reference} : {$order->statusLabel()}.",
                static::adminUrl($order),
                $order->id,
            ));
        }

        $order->client?->notify(new OrderUpdate(
            'Suivi de commande',
            "Votre commande {$order->reference} : {$order->statusLabel()}.",
            route('client.orders.show', $order),
            $order->id,
        ));
    }

    /** Admin délègue un livreur -> livreur + client. */
    public static function delegatedLivreur(Order $order): void
    {
        $order->livreur?->notify(new OrderUpdate(
            'Nouvelle livraison',
            "La livraison {$order->reference} vous a été déléguée.",
            route('livreur.deliveries.show', $order),
            $order->id,
        ));

        $order->client?->notify(new OrderUpdate(
            'Commande en livraison',
            "Votre commande {$order->reference} est en cours de livraison.",
            route('client.orders.show', $order),
            $order->id,
        ));
    }

    /** Livreur confirme la livraison -> client + admins. */
    public static function delivered(Order $order): void
    {
        $order->client?->notify(new OrderUpdate(
            'Commande livrée',
            "Votre commande {$order->reference} a été livrée. Veuillez accuser réception.",
            route('client.orders.show', $order),
            $order->id,
        ));

        foreach (static::admins() as $admin) {
            $admin->notify(new OrderUpdate(
                'Commande livrée',
                "La commande {$order->reference} a été livrée.",
                static::adminUrl($order),
                $order->id,
            ));
        }
    }

    /** Client accuse réception -> admins. */
    public static function receptionConfirmed(Order $order): void
    {
        foreach (static::admins() as $admin) {
            $admin->notify(new OrderUpdate(
                'Réception confirmée',
                "{$order->client->name} a confirmé la réception de {$order->reference}.",
                static::adminUrl($order),
                $order->id,
            ));
        }
    }

    /** Admin soumet un devis -> client. */
    public static function quoteSubmitted(Order $order): void
    {
        $order->client?->notify(new OrderUpdate(
            'Devis disponible',
            "Le devis de votre commande {$order->reference} est prêt. Réglez la 1ère tranche pour lancer la préparation.",
            route('client.orders.show', $order),
            $order->id,
        ));
    }

    /** Client soumet un paiement -> admins. */
    public static function paymentSubmitted(Order $order, int $tranche): void
    {
        foreach (static::admins() as $admin) {
            $admin->notify(new OrderUpdate(
                'Nouveau paiement',
                "Paiement (tranche {$tranche}) soumis pour {$order->reference}.",
                static::adminUrl($order),
                $order->id,
            ));
        }
    }

    /** Admin approuve/rejette un paiement -> client. */
    public static function paymentReviewed(Order $order, string $status, int $tranche): void
    {
        $label = $status === 'approved' ? 'approuvé' : 'rejeté';

        $order->client?->notify(new OrderUpdate(
            'Paiement ' . $label,
            "Votre paiement (tranche {$tranche}) pour {$order->reference} a été {$label}.",
            route('client.orders.show', $order),
            $order->id,
        ));
    }
}
