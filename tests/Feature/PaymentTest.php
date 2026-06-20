<?php

use App\Models\Order;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

it('exige une preuve pour un paiement mobile money', function () {
    $client = User::create([
        'name' => 'Client', 'email' => 'c@test.dev', 'password' => 'password',
        'role' => User::ROLE_CLIENT, 'is_active' => true,
    ]);
    $order = Order::create([
        'client_id' => $client->id, 'status' => Order::STATUS_PENDING, 'total' => 10000,
    ]);

    $this->actingAs($client)
        ->post(route('client.payments.store', [$order, 1]), ['method' => 'mobile'])
        ->assertSessionHasErrors('proof');

    expect($order->payments()->count())->toBe(0);
});

it('accepte un paiement mobile avec preuve', function () {
    Storage::fake('public');

    $client = User::create([
        'name' => 'Client', 'email' => 'c2@test.dev', 'password' => 'password',
        'role' => User::ROLE_CLIENT, 'is_active' => true,
    ]);
    $order = Order::create([
        'client_id' => $client->id, 'status' => Order::STATUS_PENDING, 'total' => 10000,
    ]);

    $this->actingAs($client)
        ->post(route('client.payments.store', [$order, 1]), [
            'method' => 'mobile',
            // create() évite la dépendance à l'extension GD (image() en a besoin)
            'proof' => UploadedFile::fake()->create('recu.jpg', 200, 'image/jpeg'),
        ])
        ->assertRedirect();

    $payment = $order->payments()->first();
    expect($payment->method)->toBe('mobile');
    expect($payment->proof)->not->toBeNull();
    Storage::disk('public')->assertExists($payment->proof);
});
