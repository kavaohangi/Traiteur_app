<?php

namespace Database\Seeders;

use App\Models\EventType;
use App\Models\Order;
use App\Models\PaymentNumber;
use App\Models\Service;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $admin = User::updateOrCreate(['email' => 'admin@traiteur.test'], [
            'name' => 'Administrateur',
            'password' => 'password',
            'role' => User::ROLE_ADMIN,
            'phone' => '0600000000',
            'is_active' => true,
        ]);

        $client = User::updateOrCreate(['email' => 'client@traiteur.test'], [
            'name' => 'Client Démo',
            'password' => 'password',
            'role' => User::ROLE_CLIENT,
            'phone' => '0611111111',
            'is_active' => true,
        ]);

        $equipe = User::updateOrCreate(['email' => 'equipe@traiteur.test'], [
            'name' => 'Équipe Cuisine',
            'password' => 'password',
            'role' => User::ROLE_EQUIPE,
            'phone' => '0622222222',
            'is_active' => true,
        ]);

        $livreur = User::updateOrCreate(['email' => 'livreur@traiteur.test'], [
            'name' => 'Livreur Démo',
            'password' => 'password',
            'role' => User::ROLE_LIVREUR,
            'phone' => '0633333333',
            'is_active' => true,
        ]);

        $services = [
            ['name' => 'Buffet Royal', 'category' => 'Buffet', 'price' => 25000, 'description' => 'Buffet complet pour 10 personnes.'],
            ['name' => 'Plateau Apéritif', 'category' => 'Apéritif', 'price' => 8000, 'description' => 'Assortiment de canapés et amuse-bouches.'],
            ['name' => 'Méchoui Agneau', 'category' => 'Plat', 'price' => 45000, 'description' => 'Agneau rôti accompagné de garnitures.'],
            ['name' => 'Pièce Montée', 'category' => 'Dessert', 'price' => 18000, 'description' => 'Gâteau de cérémonie sur mesure.'],
            ['name' => 'Service Boissons', 'category' => 'Boisson', 'price' => 12000, 'description' => 'Boissons fraîches et jus pour l\'événement.'],
        ];

        foreach ($services as $service) {
            Service::updateOrCreate(['name' => $service['name']], $service + ['is_available' => true]);
        }

        $eventTypes = [
            ['name' => 'Mariage', 'description' => 'Prestation complète pour cérémonies de mariage.'],
            ['name' => 'Anniversaire', 'description' => 'Buffets et menus festifs pour anniversaires.'],
            ['name' => 'Séminaire d\'entreprise', 'description' => 'Pauses café, déjeuners et cocktails professionnels.'],
            ['name' => 'Baptême', 'description' => 'Menus conviviaux pour baptêmes et fêtes familiales.'],
        ];
        foreach ($eventTypes as $type) {
            EventType::updateOrCreate(['name' => $type['name']], $type + ['is_active' => true]);
        }

        $numbers = [
            ['provider' => 'MTN Money', 'number' => '+229 90 00 00 00', 'holder_name' => 'Traiteur SARL', 'instructions' => 'Indiquez la référence de la commande.'],
            ['provider' => 'Moov Money', 'number' => '+229 96 11 22 33', 'holder_name' => 'Traiteur SARL', 'instructions' => 'Conservez le reçu pour la preuve.'],
        ];
        foreach ($numbers as $number) {
            PaymentNumber::updateOrCreate(['number' => $number['number']], $number + ['is_active' => true]);
        }

        // Commande de démo (état initial : en attente de paiement/validation)
        // pour pouvoir dérouler tout le flux : payer -> valider -> attribuer -> préparer
        // -> déléguer livreur -> livrer -> accuser réception.
        if (! Order::where('client_id', $client->id)->exists()) {
            $buffet = Service::where('name', 'Buffet Royal')->first();
            $dessert = Service::where('name', 'Pièce Montée')->first();

            $order = Order::create([
                'client_id' => $client->id,
                'status' => Order::STATUS_PENDING,
                'event_date' => now()->addDays(7),
                'delivery_address' => '12 Avenue des Fêtes, Cotonou',
                'notes' => 'Anniversaire  prévoir présentation soignée.',
                'total' => 0,
            ]);

            $total = 0;
            foreach ([[$buffet, 1], [$dessert, 1]] as [$service, $qty]) {
                if (! $service) {
                    continue;
                }
                $subtotal = $service->price * $qty;
                $total += $subtotal;
                $order->items()->create([
                    'service_id' => $service->id,
                    'service_name' => $service->name,
                    'unit_price' => $service->price,
                    'quantity' => $qty,
                    'subtotal' => $subtotal,
                ]);
            }
            $order->update(['total' => $total]);
        }
    }
}
