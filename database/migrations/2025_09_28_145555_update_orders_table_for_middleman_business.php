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
        Schema::table('orders', function (Blueprint $table) {
            // Check if supplier_id doesn't exist before adding
            if (!Schema::hasColumn('orders', 'supplier_id')) {
                $table->foreignId('supplier_id')->nullable()->after('client_id')->constrained()->onDelete('cascade');
            }
            
            // Add product/item fields to replace product_id dependency
            if (!Schema::hasColumn('orders', 'item_name')) {
                $table->string('item_name')->nullable()->after('supplier_id');
            }
            if (!Schema::hasColumn('orders', 'item_price')) {
                $table->decimal('item_price', 15, 2)->nullable()->after('item_name');
            }
            if (!Schema::hasColumn('orders', 'amount_of_boxes')) {
                $table->integer('amount_of_boxes')->default(0)->after('item_price');
            }
            if (!Schema::hasColumn('orders', 'quantity_per_box')) {
                $table->integer('quantity_per_box')->default(0)->after('amount_of_boxes');
            }
            if (!Schema::hasColumn('orders', 'total_quantity')) {
                $table->integer('total_quantity')->default(0)->after('quantity_per_box');
            }
            
            // Modify commission structure
            if (!Schema::hasColumn('orders', 'commission_per_box')) {
                $table->decimal('commission_per_box', 8, 2)->default(0)->after('total_quantity');
            }
            if (!Schema::hasColumn('orders', 'total_commission')) {
                $table->decimal('total_commission', 15, 2)->default(0)->after('commission_per_box');
            }
            
            // Remove old commission fields if they exist
            if (Schema::hasColumn('orders', 'commission_fee_per_box')) {
                $table->dropColumn('commission_fee_per_box');
            }
            if (Schema::hasColumn('orders', 'total_boxes')) {
                $table->dropColumn('total_boxes');
            }
            if (Schema::hasColumn('orders', 'total_commission_fee')) {
                $table->dropColumn('total_commission_fee');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            // Remove new fields
            $table->dropForeign(['supplier_id']);
            $table->dropColumn([
                'supplier_id',
                'item_name',
                'item_price',
                'amount_of_boxes',
                'quantity_per_box',
                'total_quantity',
                'commission_per_box',
                'total_commission'
            ]);
            
            // Restore old commission fields
            $table->decimal('commission_fee_per_box', 8, 2)->default(0);
            $table->integer('total_boxes')->default(0);
            $table->decimal('total_commission_fee', 15, 2)->default(0);
        });
    }
};
