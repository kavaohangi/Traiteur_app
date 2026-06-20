<?php

use App\Models\Order;
use App\Models\Payment;
use App\Models\User;

function ruleUser(string $role): User
{
    return User::create([
        'name' => ucfirst($role), 'email' => $role . '_rule_' . uniqid() . '@test.dev',
        'password' => 'password', 'role' => $role, 'is_active' => true,
    ]);
}

it('verrouille la réattribution d\'une équipe', function () {
    $admin = ruleUser(User::ROLE_ADMIN);
    $client = ruleUser(User::ROLE_CLIENT);
    $team1 = ruleUser(User::ROLE_EQUIPE);
    $team2 = ruleUser(User::ROLE_EQUIPE);

    $order = Order::create([
        'client_id' => $client->id, 'status' => Order::STATUS_CONFIRMED, 'total' => 10000,
        'team_id' => $team1->id,
    ]);

    $this->actingAs($admin)->post(route('admin.orders.assignTeam', $order), ['team_id' => $team2->id]);

    expect($order->fresh()->team_id)->toBe($team1->id);
});

it('verrouille la redélégation d\'un livreur', function () {
    $admin = ruleUser(User::ROLE_ADMIN);
    $client = ruleUser(User::ROLE_CLIENT);
    $liv1 = ruleUser(User::ROLE_LIVREUR);
    $liv2 = ruleUser(User::ROLE_LIVREUR);

    $order = Order::create([
        'client_id' => $client->id, 'status' => Order::STATUS_DELIVERING, 'total' => 10000,
        'livreur_id' => $liv1->id,
    ]);

    $this->actingAs($admin)->post(route('admin.orders.delegateLivreur', $order), ['livreur_id' => $liv2->id]);

    expect($order->fresh()->livreur_id)->toBe($liv1->id);
});

it('termine automatiquement la commande quand la livraison est confirmée et la tranche 2 déjà payée', function () {
    $client = ruleUser(User::ROLE_CLIENT);
    $livreur = ruleUser(User::ROLE_LIVREUR);

    $order = Order::create([
        'client_id' => $client->id, 'status' => Order::STATUS_DELIVERING, 'total' => 10000,
        'livreur_id' => $livreur->id,
    ]);
    Payment::create(['order_id' => $order->id, 'tranche' => 1, 'amount' => 5000, 'method' => 'cash', 'status' => 'approved']);
    Payment::create(['order_id' => $order->id, 'tranche' => 2, 'amount' => 5000, 'method' => 'cash', 'status' => 'approved']);

    $this->actingAs($livreur)->post(route('livreur.deliveries.confirm', $order));

    expect($order->fresh()->status)->toBe(Order::STATUS_COMPLETED);
});

it('termine automatiquement la commande quand la tranche 2 est approuvée après livraison', function () {
    $admin = ruleUser(User::ROLE_ADMIN);
    $client = ruleUser(User::ROLE_CLIENT);

    $order = Order::create([
        'client_id' => $client->id, 'status' => Order::STATUS_DELIVERED, 'total' => 10000,
    ]);
    Payment::create(['order_id' => $order->id, 'tranche' => 1, 'amount' => 5000, 'method' => 'cash', 'status' => 'approved']);
    $tranche2 = Payment::create(['order_id' => $order->id, 'tranche' => 2, 'amount' => 5000, 'method' => 'cash', 'status' => 'pending']);

    $this->actingAs($admin)->post(route('admin.payments.approve', $tranche2));

    expect($order->fresh()->status)->toBe(Order::STATUS_COMPLETED);
});

it('empêche toute opération sur une commande terminée', function () {
    $admin = ruleUser(User::ROLE_ADMIN);
    $client = ruleUser(User::ROLE_CLIENT);
    $team = ruleUser(User::ROLE_EQUIPE);

    $order = Order::create([
        'client_id' => $client->id, 'status' => Order::STATUS_COMPLETED, 'total' => 10000,
    ]);

    // Pas d'attribution possible
    $this->actingAs($admin)->post(route('admin.orders.assignTeam', $order), ['team_id' => $team->id]);
    expect($order->fresh()->team_id)->toBeNull();

    // Pas de suppression (conservée pour historique)
    $this->actingAs($admin)->delete(route('admin.orders.destroy', $order));
    expect(Order::find($order->id))->not->toBeNull();
});
