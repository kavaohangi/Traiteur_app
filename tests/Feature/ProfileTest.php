<?php

use App\Models\User;
use Illuminate\Support\Facades\Hash;

function profileUser(string $role = User::ROLE_CLIENT): User
{
    return User::create([
        'name' => 'Avant',
        'email' => $role . '@profil.dev',
        'phone' => '0990000000',
        'password' => Hash::make('secret123'),
        'role' => $role,
        'is_active' => true,
    ]);
}

it('permet à tout rôle de voir sa page profil', function () {
    foreach ([User::ROLE_ADMIN, User::ROLE_CLIENT, User::ROLE_EQUIPE, User::ROLE_LIVREUR] as $role) {
        $this->actingAs(profileUser($role))
            ->get(route('profile.edit'))
            ->assertOk();
    }
});

it('met à jour les informations du profil', function () {
    $user = profileUser();

    $this->actingAs($user)
        ->put(route('profile.update'), [
            'name' => 'Après',
            'email' => 'apres@profil.dev',
            'phone' => '0991234567',
        ])
        ->assertRedirect();

    expect($user->fresh()->name)->toBe('Après')
        ->and($user->fresh()->email)->toBe('apres@profil.dev')
        ->and($user->fresh()->phone)->toBe('0991234567');
});

it('exige un téléphone valide à la mise à jour du profil', function () {
    $user = profileUser();

    $this->actingAs($user)
        ->put(route('profile.update'), [
            'name' => 'Après',
            'email' => 'apres@profil.dev',
            'phone' => '',
        ])
        ->assertSessionHasErrors('phone');
});

it('change le mot de passe avec le bon mot de passe actuel', function () {
    $user = profileUser();

    $this->actingAs($user)
        ->put(route('profile.password'), [
            'current_password' => 'secret123',
            'password' => 'nouveau123',
            'password_confirmation' => 'nouveau123',
        ])
        ->assertRedirect();

    expect(Hash::check('nouveau123', $user->fresh()->password))->toBeTrue();
});

it('refuse le changement de mot de passe si le mot de passe actuel est faux', function () {
    $user = profileUser();

    $this->actingAs($user)
        ->put(route('profile.password'), [
            'current_password' => 'mauvais',
            'password' => 'nouveau123',
            'password_confirmation' => 'nouveau123',
        ])
        ->assertSessionHasErrors('current_password');
});

it('exige un téléphone à l\'inscription', function () {
    $this->post(route('register'), [
        'name' => 'Nouveau Client',
        'email' => 'nouveau@profil.dev',
        'phone' => '',
        'password' => 'secret123',
        'password_confirmation' => 'secret123',
    ])->assertSessionHasErrors('phone');
});
