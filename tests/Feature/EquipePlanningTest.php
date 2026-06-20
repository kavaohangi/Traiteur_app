<?php

use App\Models\Order;
use App\Models\User;

function planningUser(string $role): User
{
    return User::create([
        'name' => ucfirst($role),
        'email' => $role . '_' . uniqid() . '@plan.dev',
        'password' => 'password',
        'role' => $role,
        'is_active' => true,
    ]);
}

it('rattache les commandes non datées à aujourd\'hui et masque les jours vides', function () {
    $equipe = planningUser(User::ROLE_EQUIPE);
    $client = planningUser(User::ROLE_CLIENT);

    // Commande sans date d'événement -> doit apparaître sur "Aujourd'hui".
    $undated = Order::create([
        'client_id' => $client->id,
        'team_id' => $equipe->id,
        'status' => Order::STATUS_PREPARING,
        'total' => 10000,
        'event_date' => null,
    ]);

    // Commande datée à demain.
    $tomorrow = Order::create([
        'client_id' => $client->id,
        'team_id' => $equipe->id,
        'status' => Order::STATUS_PREPARING,
        'total' => 10000,
        'event_date' => today()->addDay()->setHour(12),
    ]);

    $response = $this->actingAs($equipe)->get(route('equipe.orders.index'))->assertOk();

    $columns = $response->viewData('columns');

    // Deux jours seulement (aujourd'hui + demain), pas de jours vides.
    expect($columns)->toHaveCount(2);

    $todayKey = today()->toDateString();
    expect($columns->has($todayKey))->toBeTrue()
        ->and($columns[$todayKey]['orders']->pluck('id'))->toContain($undated->id)
        ->and($columns[$todayKey]['label'])->toBe("Aujourd'hui");
});

it('n\'affiche pas les commandes terminées ou annulées dans le planning', function () {
    $equipe = planningUser(User::ROLE_EQUIPE);
    $client = planningUser(User::ROLE_CLIENT);

    Order::create([
        'client_id' => $client->id,
        'team_id' => $equipe->id,
        'status' => Order::STATUS_COMPLETED,
        'total' => 10000,
    ]);

    $response = $this->actingAs($equipe)->get(route('equipe.orders.index'))->assertOk();

    expect($response->viewData('columns'))->toBeEmpty();
});
