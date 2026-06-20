<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            // Téléphone de contact obligatoire pour le suivi de la commande/livraison.
            $table->string('contact_phone', 30)->nullable()->after('client_id');
            // Nombre de convives concernés par une allergie (obligatoire si allergènes renseignés).
            $table->unsignedInteger('allergic_count')->nullable()->after('allergens');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['contact_phone', 'allergic_count']);
        });
    }
};
