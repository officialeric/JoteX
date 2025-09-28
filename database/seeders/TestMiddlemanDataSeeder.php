<?php

namespace Database\Seeders;

use App\Models\Client;
use App\Models\Supplier;
use App\Models\Order;
use Illuminate\Database\Seeder;

class TestMiddlemanDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create test client
        $client = Client::create([
            'name' => 'Test Client Ltd',
            'phone_number' => '+255123456789',
            'address' => 'Dar es Salaam, Tanzania',
            'email' => 'test@client.com',
            'notes' => 'Test client for middleman business'
        ]);

        // Create test supplier
        $supplier = Supplier::create([
            'name' => 'ABC Supplier Co.',
            'phone_number' => '+255987654321',
            'address' => 'Arusha, Tanzania',
            'email' => 'supplier@abc.com',
            'notes' => 'Test supplier for items'
        ]);

        // Create test order with new structure
        $order = Order::create([
            'client_id' => $client->id,
            'supplier_id' => $supplier->id,
            'item_name' => 'Premium Rice 25kg',
            'item_price' => 45000, // 45,000 TSh per box
            'amount_of_boxes' => 10,
            'quantity_per_box' => 24, // 24 items per box
            'total_quantity' => 240, // 10 boxes * 24 items
            'commission_per_box' => 2000, // 2,000 TSh commission per box
            'total_commission' => 20000, // 10 boxes * 2,000
            'subtotal' => 450000, // 10 boxes * 45,000 (what we pay supplier)
            'discount' => 5000, // Discount given to client
            'bank_charge' => 8000, // Bank charges
            'total_cost' => 473000, // subtotal + total_commission + bank_charge - discount
            'status' => 'pending',
            'payment_method' => 'bank_transfer',
            'notes' => 'Test order for rice supply'
        ]);

        echo "Created test data:\n";
        echo "- Client: {$client->name}\n";
        echo "- Supplier: {$supplier->name}\n";
        echo "- Order ID: {$order->id}\n";
        echo "- Item: {$order->item_name}\n";
        echo "- Commission: {$order->total_commission} TSh\n";
        echo "- Total Cost: {$order->total_cost} TSh\n";
    }
}
