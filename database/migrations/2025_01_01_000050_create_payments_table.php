<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained('orders')->cascadeOnDelete();
            $table->unsignedTinyInteger('tranche'); // 1 = 50% avant validation, 2 = 50% à la livraison
            $table->decimal('amount', 12, 2)->default(0);
            $table->enum('method', ['mobile', 'cash']);
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->string('proof')->nullable(); // preuve de paiement (mobile money)
            $table->string('transaction_ref')->nullable();
            $table->text('admin_note')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
