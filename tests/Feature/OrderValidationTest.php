<?php

use App\Models\EventType;
use App\Models\Service;
use App\Models\User;

function validationClient(): User
{
    return User::create([
        'name' => 'Client',
        'email' => 'client_' . uniqid() . '@valid.dev',
        'phone' => '0990000000',
        'password' => 'password',
        'role' => User::ROLE_CLIENT,
        'is_active' => true,
    ]);
}

it('exige un téléphone de contact à la création de commande', function () {
    $client = validationClient();
    $service = Service::create(['name' => 'Buffet', 'price' => 10000, 'is_available' => true]);

    $this->actingAs($client)->post(route('client.orders.store'), [
        'type' => 'menu',
        'contact_phone' => '',
        'items' => [$service->id => 2],
    ])->assertSessionHasErrors('contact_phone');
});

it('exige le nombre d\'allergiques quand des allergies sont renseignées', function () {
    $client = validationClient();
    $service = Service::create(['name' => 'Buffet', 'price' => 10000, 'is_available' => true]);
    $eventType = EventType::create(['name' => 'Mariage', 'is_active' => true]);

    $this->actingAs($client)->post(route('client.orders.store'), [
        'type' => 'event',
        'contact_phone' => '0991234567',
        'billing_mode' => 'auto',
        'event_type_id' => $eventType->id,
        'guests_count' => 30,
        'allergens' => 'Arachides',
        'allergic_count' => '',
        'items' => [$service->id => 2],
    ])->assertSessionHasErrors('allergic_count');
});

it('accepte une commande événement avec allergies et nombre d\'allergiques', function () {
    $client = validationClient();
    $service = Service::create(['name' => 'Buffet', 'price' => 10000, 'is_available' => true]);
    $eventType = EventType::create(['name' => 'Mariage', 'is_active' => true]);

    $this->actingAs($client)->post(route('client.orders.store'), [
        'type' => 'event',
        'contact_phone' => '0991234567',
        'billing_mode' => 'auto',
        'event_type_id' => $eventType->id,
        'guests_count' => 30,
        'allergens' => 'Arachides',
        'allergic_count' => 3,
        'items' => [$service->id => 2],
    ])->assertRedirect();

    $order = \App\Models\Order::first();
    expect($order->contact_phone)->toBe('0991234567')
        ->and($order->allergic_count)->toBe(3);
});
