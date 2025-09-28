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
        // Drop the order_items table since we're simplifying to one item per order
        Schema::dropIfExists('order_items');
        
        // Update invoices table to remove supplier_id (as per requirement)
        Schema::table('invoices', function (Blueprint $table) {
            $table->dropForeign(['supplier_id']);
            $table->dropColumn('supplier_id');
        });
        
        // Update accounts_payable to remove inventory_purchase_id since we're not using products
        Schema::table('accounts_payables', function (Blueprint $table) {
            $table->dropForeign(['inventory_purchase_id']);
            $table->dropColumn('inventory_purchase_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Recreate order_items table
        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->onDelete('cascade');
            $table->foreignId('product_id')->constrained()->onDelete('cascade');
            $table->integer('quantity');
            $table->decimal('unit_price', 15, 2);
            $table->decimal('total_price', 15, 2);
            $table->timestamps();
        });
        
        // Restore supplier_id to invoices
        Schema::table('invoices', function (Blueprint $table) {
            $table->foreignId('supplier_id')->after('order_id')->constrained()->onDelete('cascade');
        });
        
        // Restore inventory_purchase_id to accounts_payables
        Schema::table('accounts_payables', function (Blueprint $table) {
            $table->foreignId('inventory_purchase_id')->nullable()->after('order_id')->constrained()->onDelete('cascade');
        });
    }
};
