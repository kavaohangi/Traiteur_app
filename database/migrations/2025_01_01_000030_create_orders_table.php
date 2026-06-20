<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('reference')->unique();
            $table->foreignId('client_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('team_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('livreur_id')->nullable()->constrained('users')->nullOnDelete();
            $table->enum('status', [
                'pending',      // passée par le client, en attente de validation
                'confirmed',    // validée par l'admin (1ère tranche payée)
                'preparing',    // l'équipe prépare
                'ready',        // prête à être livrée
                'delivering',   // livreur en route
                'delivered',    // livreur a confirmé la livraison
                'completed',    // client a accusé réception
                'cancelled',
            ])->default('pending');
            $table->dateTime('event_date')->nullable();
            $table->string('delivery_address')->nullable();
            $table->text('notes')->nullable();
            $table->decimal('total', 12, 2)->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
