<?php

use App\Models\Order;
use App\Models\Service;
use App\Models\User;

function makeUser(string $role): User
{
    return User::create([
        'name' => ucfirst($role),
        'email' => $role . '_' . uniqid() . '@test.dev',
        'password' => 'password',
        'role' => $role,
        'is_active' => true,
    ]);
}

it('déroule tout le cycle de vie d\'une commande', function () {
    $admin = makeUser(User::ROLE_ADMIN);
    $client = makeUser(User::ROLE_CLIENT);
    $equipe = makeUser(User::ROLE_EQUIPE);
    $livreur = makeUser(User::ROLE_LIVREUR);
    $service = Service::create(['name' => 'Buffet', 'price' => 10000, 'is_available' => true]);

    // 1. Le client passe une commande (menus seuls, facturation auto)
    $this->actingAs($client)->post(route('client.orders.store'), [
        'type' => 'menu',
        'contact_phone' => '0991234567',
        'items' => [$service->id => 2],
        'delivery_address' => 'Test',
    ])->assertRedirect();

    $order = Order::first();
    expect($order->status)->toBe(Order::STATUS_PENDING);
    expect((float) $order->total)->toBe(20000.0);
    // L'admin est notifié
    expect($admin->fresh()->unreadNotifications()->count())->toBe(1);

    // 2. Le client paie la 1ère tranche (liquide)
    $this->actingAs($client)->post(route('client.payments.store', [$order, 1]), [
        'method' => 'cash',
    ])->assertRedirect();
    $payment = $order->payments()->where('tranche', 1)->first();
    expect($payment->status)->toBe('pending');

    // 3. L'admin approuve le paiement
    $this->actingAs($admin)->post(route('admin.payments.approve', $payment))->assertRedirect();
    expect($payment->fresh()->status)->toBe('approved');

    // 4. L'admin valide la commande
    $this->actingAs($admin)->post(route('admin.orders.validate', $order))->assertRedirect();
    expect($order->fresh()->status)->toBe(Order::STATUS_CONFIRMED);

    // 5. L'admin attribue à l'équipe
    $this->actingAs($admin)->post(route('admin.orders.assignTeam', $order), [
        'team_id' => $equipe->id,
    ])->assertRedirect();
    expect($order->fresh()->status)->toBe(Order::STATUS_PREPARING);
    expect($equipe->fresh()->unreadNotifications()->count())->toBe(1);

    // 6. L'équipe marque la commande prête
    $this->actingAs($equipe)->post(route('equipe.orders.updateStatus', $order), [
        'status' => 'ready',
    ])->assertRedirect();
    expect($order->fresh()->status)->toBe(Order::STATUS_READY);

    // 7. L'admin délègue un livreur
    $this->actingAs($admin)->post(route('admin.orders.delegateLivreur', $order), [
        'livreur_id' => $livreur->id,
    ])->assertRedirect();
    expect($order->fresh()->status)->toBe(Order::STATUS_DELIVERING);
    expect($livreur->fresh()->unreadNotifications()->count())->toBe(1);

    // 8. Le client paie la 2ème tranche (disponible en livraison) et l'admin l'approuve
    $this->actingAs($client)->post(route('client.payments.store', [$order, 2]), [
        'method' => 'cash',
    ])->assertRedirect();
    $payment2 = $order->payments()->where('tranche', 2)->first();
    $this->actingAs($admin)->post(route('admin.payments.approve', $payment2))->assertRedirect();
    expect($payment2->fresh()->status)->toBe('approved');

    // 9. Le livreur confirme la livraison : la 2ème tranche étant déjà validée,
    // la commande passe automatiquement en "terminée".
    $this->actingAs($livreur)->post(route('livreur.deliveries.confirm', $order))->assertRedirect();
    expect($order->fresh()->status)->toBe(Order::STATUS_COMPLETED);
});

it('empêche l\'acquittement sans 2ème tranche approuvée', function () {
    $client = makeUser(User::ROLE_CLIENT);
    $order = Order::create([
        'client_id' => $client->id,
        'status' => Order::STATUS_DELIVERED,
        'total' => 10000,
    ]);

    $this->actingAs($client)->post(route('client.orders.reception', $order));
    expect($order->fresh()->status)->toBe(Order::STATUS_DELIVERED);
});

it('met une commande événement en mode devis sans total payable', function () {
    $admin = makeUser(User::ROLE_ADMIN);
    $client = makeUser(User::ROLE_CLIENT);
    $service = Service::create(['name' => 'Buffet', 'price' => 10000, 'is_available' => true]);
    $eventType = \App\Models\EventType::create(['name' => 'Mariage', 'is_active' => true]);

    // Le client demande un devis
    $this->actingAs($client)->post(route('client.orders.store'), [
        'type' => 'event',
        'contact_phone' => '0991234567',
        'billing_mode' => 'quote',
        'event_type_id' => $eventType->id,
        'guests_count' => 50,
        'items' => [$service->id => 3],
    ])->assertRedirect();

    $order = Order::first();
    expect($order->isAwaitingQuote())->toBeTrue();
    expect((float) $order->total)->toBe(0.0);

    // Paiement impossible tant que le devis n'est pas soumis
    $this->actingAs($client)->get(route('client.payments.create', [$order, 1]))->assertForbidden();

    // L'admin soumet le devis -> devient la facture payable
    $this->actingAs($admin)->post(route('admin.orders.submitQuote', $order), [
        'quote_amount' => 250000,
    ])->assertRedirect();

    $order->refresh();
    expect($order->quote_status)->toBe(Order::QUOTE_SUBMITTED);
    expect((float) $order->total)->toBe(250000.0);
    expect($order->isPayable())->toBeTrue();
});

it('empêche la validation sans 1ère tranche approuvée', function () {
    $admin = makeUser(User::ROLE_ADMIN);
    $client = makeUser(User::ROLE_CLIENT);
    $service = Service::create(['name' => 'Buffet', 'price' => 10000, 'is_available' => true]);

    $order = Order::create([
        'client_id' => $client->id,
        'status' => Order::STATUS_PENDING,
        'total' => 10000,
    ]);
    Service::create(['name' => 'X', 'price' => 1, 'is_available' => true]);

    $this->actingAs($admin)->post(route('admin.orders.validate', $order));
    expect($order->fresh()->status)->toBe(Order::STATUS_PENDING);
});
