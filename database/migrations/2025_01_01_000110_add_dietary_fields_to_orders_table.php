<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            // Informations cuisine : régime et allergènes pour le calendrier cuisine.
            $table->unsignedInteger('vegetarian_count')->nullable()->after('guests_count');
            $table->string('allergens')->nullable()->after('vegetarian_count');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['vegetarian_count', 'allergens']);
        });
    }
};
