<?php

use App\Models\User;

function roleUser(string $role): User
{
    return User::create([
        'name' => $role, 'email' => $role . '@acc.dev', 'password' => 'password',
        'role' => $role, 'is_active' => true,
    ]);
}

it('redirige les invités vers la connexion', function () {
    $this->get(route('dashboard'))->assertRedirect(route('login'));
});

it('interdit au client l\'accès aux pages admin', function () {
    $this->actingAs(roleUser(User::ROLE_CLIENT))
        ->get(route('admin.orders.index'))
        ->assertForbidden();
});

it('autorise l\'admin à accéder à la gestion', function () {
    $this->actingAs(roleUser(User::ROLE_ADMIN))
        ->get(route('admin.services.index'))
        ->assertOk();
});

it('interdit au livreur l\'espace équipe', function () {
    $this->actingAs(roleUser(User::ROLE_LIVREUR))
        ->get(route('equipe.orders.index'))
        ->assertForbidden();
});

it('redirige le client connecté vers ses commandes depuis le dashboard', function () {
    $this->actingAs(roleUser(User::ROLE_CLIENT))
        ->get(route('dashboard'))
        ->assertRedirect(route('client.orders.index'));
});
