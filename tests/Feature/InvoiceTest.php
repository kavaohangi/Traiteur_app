<?php

use App\Models\Order;
use App\Models\User;

function invUser(string $role): User
{
    return User::create([
        'name' => ucfirst($role), 'email' => $role . '_inv_' . uniqid() . '@test.dev',
        'password' => 'password', 'role' => $role, 'is_active' => true,
    ]);
}

it('permet au client propriétaire de voir sa facture', function () {
    $client = invUser(User::ROLE_CLIENT);
    $order = Order::create(['client_id' => $client->id, 'status' => Order::STATUS_PENDING, 'total' => 10000]);

    $this->actingAs($client)
        ->get(route('orders.invoice', $order))
        ->assertOk()
        ->assertSee($order->reference);
});

it('permet à l\'admin de voir n\'importe quelle facture', function () {
    $client = invUser(User::ROLE_CLIENT);
    $admin = invUser(User::ROLE_ADMIN);
    $order = Order::create(['client_id' => $client->id, 'status' => Order::STATUS_PENDING, 'total' => 10000]);

    $this->actingAs($admin)
        ->get(route('orders.invoice', $order))
        ->assertOk();
});

it('interdit à un autre client de voir une facture', function () {
    $client = invUser(User::ROLE_CLIENT);
    $other = invUser(User::ROLE_CLIENT);
    $order = Order::create(['client_id' => $client->id, 'status' => Order::STATUS_PENDING, 'total' => 10000]);

    $this->actingAs($other)
        ->get(route('orders.invoice', $order))
        ->assertForbidden();
});
