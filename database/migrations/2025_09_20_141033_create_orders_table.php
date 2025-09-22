<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('client_id')->constrained()->onDelete('cascade');
            $table->enum('status', ['pending', 'processing', 'complete'])->default('pending');
            $table->enum('payment_method', ['cash', 'bank_transfer', 'check'])->default('cash');
            $table->decimal('subtotal', 15, 2); // Product costs only
            $table->decimal('commission_fee_per_box', 8, 2)->default(0);
            $table->integer('total_boxes')->default(0);
            $table->decimal('total_commission_fee', 15, 2)->default(0);
            $table->decimal('bank_charge', 15, 2)->default(0);
            $table->decimal('discount', 15, 2)->default(0); // For internal profit tracking
            $table->decimal('total_cost', 15, 2); // Final total
            $table->text('notes')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
