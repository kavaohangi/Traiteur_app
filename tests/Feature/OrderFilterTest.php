<?php

use App\Models\Order;
use App\Models\Payment;
use App\Models\User;

function filterClient(): User
{
    return User::create([
        'name' => 'Client', 'email' => 'filter_' . uniqid() . '@test.dev',
        'password' => 'password', 'role' => User::ROLE_CLIENT, 'is_active' => true,
    ]);
}

function makeOrder(User $client, array $attrs = []): Order
{
    return Order::create(array_merge([
        'client_id' => $client->id,
        'status' => Order::STATUS_PENDING,
        'total' => 10000,
    ], $attrs));
}

it('filtre les commandes par statut', function () {
    $client = filterClient();
    $pending = makeOrder($client, ['status' => Order::STATUS_PENDING]);
    $delivered = makeOrder($client, ['status' => Order::STATUS_DELIVERED]);

    $this->actingAs($client)
        ->get(route('client.orders.index', ['status' => Order::STATUS_DELIVERED]))
        ->assertOk()
        ->assertSee($delivered->reference)
        ->assertDontSee($pending->reference);
});

it('filtre les commandes par période', function () {
    $client = filterClient();
    $old = makeOrder($client);
    $old->forceFill(['created_at' => now()->subDays(30)])->save();
    $recent = makeOrder($client);

    $this->actingAs($client)
        ->get(route('client.orders.index', ['from' => now()->subDays(2)->toDateString()]))
        ->assertOk()
        ->assertSee($recent->reference)
        ->assertDontSee($old->reference);
});

it('filtre les commandes par état de paiement', function () {
    $client = filterClient();

    // Commande totalement payée (2 tranches approuvées)
    $paid = makeOrder($client);
    Payment::create(['order_id' => $paid->id, 'tranche' => 1, 'amount' => 5000, 'method' => 'cash', 'status' => 'approved']);
    Payment::create(['order_id' => $paid->id, 'tranche' => 2, 'amount' => 5000, 'method' => 'cash', 'status' => 'approved']);

    // Commande non payée
    $unpaid = makeOrder($client);

    $this->actingAs($client)
        ->get(route('client.orders.index', ['payment' => 'paid']))
        ->assertOk()
        ->assertSee($paid->reference)
        ->assertDontSee($unpaid->reference);

    $this->actingAs($client)
        ->get(route('client.orders.index', ['payment' => 'unpaid']))
        ->assertOk()
        ->assertSee($unpaid->reference)
        ->assertDontSee($paid->reference);
});
