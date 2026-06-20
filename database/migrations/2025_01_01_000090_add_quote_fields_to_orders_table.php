<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            // Type de commande : menus seuls ou service pour un événement
            $table->enum('type', ['menu', 'event'])->default('menu')->after('status');
            // Mode de facturation : automatique (chiffrée direct) ou via devis admin
            $table->enum('billing_mode', ['auto', 'quote'])->default('auto')->after('type');
            // Détails événement
            $table->foreignId('event_type_id')->nullable()->after('billing_mode')
                ->constrained('event_types')->nullOnDelete();
            $table->unsignedInteger('guests_count')->nullable()->after('event_type_id');
            // Cycle de vie du devis
            $table->enum('quote_status', ['none', 'requested', 'submitted'])->default('none')->after('guests_count');
            $table->decimal('quote_amount', 12, 2)->nullable()->after('quote_status');
            $table->text('quote_note')->nullable()->after('quote_amount');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropConstrainedForeignId('event_type_id');
            $table->dropColumn(['type', 'billing_mode', 'guests_count', 'quote_status', 'quote_amount', 'quote_note']);
        });
    }
};
