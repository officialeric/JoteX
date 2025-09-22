<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Invoice;
use App\Models\Order;
use App\Models\Product;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\InvoiceController;

class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $orders = Order::with(['client', 'orderItems.product'])
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('orders.index', compact('orders'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $clients = Client::orderBy('name')->get();
        $products = Product::where('stock_quantity', '>', 0)->orderBy('name')->get();

        return view('orders.create', compact('clients', 'products'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'client_id' => 'required|exists:clients,id',
            'payment_method' => 'required|in:cash,bank_transfer,check',
            'commission_fee_per_box' => 'required|numeric|min:0|max:5000',
            'discount' => 'nullable|numeric|min:0',
            'products' => 'required|array|min:1',
            'products.*.product_id' => 'required|exists:products,id',
            'products.*.quantity' => 'required|integer|min:1',
        ]);

        DB::transaction(function () use ($request) {
            // Calculate totals
            $productsCost = 0;
            $totalBoxes = 0;

            foreach ($request->products as $productData) {
                $product = Product::find($productData['product_id']);
                $quantity = $productData['quantity'];
                $productsCost += $product->purchasing_price * $quantity;

                // Count boxes (assuming each product unit represents a box for commission calculation)
                $totalBoxes += $quantity;
            }

            // Calculate commission fee (max 5000 per box)
            $totalCommissionFee = min($request->commission_fee_per_box * $totalBoxes, 5000 * $totalBoxes);

            // Calculate subtotal (products cost only)
            $subtotal = $productsCost;

            // Calculate bank charges based on subtotal + commission
            $bankCharge = Order::calculateBankCharge($subtotal + $totalCommissionFee);

            // Calculate total cost
            $totalCost = $subtotal + $totalCommissionFee + $bankCharge;

            // Create order
            $order = Order::create([
                'client_id' => $request->client_id,
                'status' => 'pending',
                'payment_method' => $request->payment_method,
                'subtotal' => $subtotal,
                'commission_fee_per_box' => $request->commission_fee_per_box,
                'total_boxes' => $totalBoxes,
                'total_commission_fee' => $totalCommissionFee,
                'bank_charge' => $bankCharge,
                'discount' => $request->discount ?? 0,
                'total_cost' => $totalCost,
            ]);

            // Create order items
            foreach ($request->products as $productData) {
                $product = Product::find($productData['product_id']);
                $quantity = $productData['quantity'];
                $unitPrice = $product->purchasing_price;
                $totalPrice = $unitPrice * $quantity;

                $order->orderItems()->create([
                    'product_id' => $product->id,
                    'quantity' => $quantity,
                    'unit_price' => $unitPrice,
                    'total_price' => $totalPrice,
                ]);

                // Update product stock
                $product->decrement('stock_quantity', $quantity);
            }
        });

        return redirect()->route('orders.index')
            ->with('success', 'Purchase request created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Order $order)
    {
        $order->load(['client', 'orderItems.product']);
        return view('orders.show', compact('order'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Order $order)
    {
        if ($order->status !== 'pending') {
            return redirect()->route('orders.index')
                ->with('error', 'Only pending orders can be edited.');
        }

        $clients = Client::orderBy('name')->get();
        $products = Product::orderBy('name')->get();

        return view('orders.edit', compact('order', 'clients', 'products'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Order $order)
    {
        if (!in_array($order->status, ['pending', 'processing'])) {
            return redirect()->route('orders.index')
                ->with('error', 'Only pending and processing orders can be updated.');
        }

        // If it's just a status update
        if ($request->has('status') && !$request->has('client_id')) {
            $request->validate([
                'status' => 'required|in:pending,processing,complete',
            ]);

            $oldStatus = $order->status;
            $newStatus = $request->status;

            $order->update([
                'status' => $newStatus,
                'completed_at' => $newStatus === 'complete' ? now() : null,
            ]);

            // Auto-generate invoice when order is marked as complete
            if ($oldStatus == 'pending' && $newStatus === 'processing') {
                $this->generateInvoiceForOrder($order);
            }

            return redirect()->route('orders.index')
                ->with('success', 'Order status updated successfully!' .
                    ($newStatus === 'complete' ? ' Invoice has been generated automatically.' : ''));
        }

        // Full order update
        $request->validate([
            'client_id' => 'required|exists:clients,id',
            'payment_method' => 'required|in:cash,bank_transfer,check',
            'commission_fee_per_box' => 'required|numeric|min:0|max:5000',
            'discount' => 'nullable|numeric|min:0',
            'products' => 'required|array|min:1',
            'products.*.product_id' => 'required|exists:products,id',
            'products.*.quantity' => 'required|integer|min:1',
        ]);

        DB::transaction(function () use ($request, $order) {
            // Restore stock for existing order items
            foreach ($order->orderItems as $orderItem) {
                $orderItem->product->increment('stock_quantity', $orderItem->quantity);
            }

            // Delete existing order items
            $order->orderItems()->delete();

            // Calculate new totals
            $productsCost = 0;
            $totalBoxes = 0;

            foreach ($request->products as $productData) {
                $product = Product::find($productData['product_id']);
                $quantity = $productData['quantity'];
                $productsCost += $product->purchasing_price * $quantity;
                $totalBoxes += $quantity;
            }

            // Calculate commission fee (max 5000 per box)
            $totalCommissionFee = min($request->commission_fee_per_box * $totalBoxes, 5000 * $totalBoxes);

            // Calculate subtotal (products cost only)
            $subtotal = $productsCost;

            // Calculate bank charges based on subtotal + commission
            $bankCharge = Order::calculateBankCharge($subtotal + $totalCommissionFee);

            // Calculate total cost
            $totalCost = $subtotal + $totalCommissionFee + $bankCharge;

            // Update order
            $order->update([
                'client_id' => $request->client_id,
                'payment_method' => $request->payment_method,
                'subtotal' => $subtotal,
                'commission_fee_per_box' => $request->commission_fee_per_box,
                'total_boxes' => $totalBoxes,
                'total_commission_fee' => $totalCommissionFee,
                'bank_charge' => $bankCharge,
                'discount' => $request->discount ?? 0,
                'total_cost' => $totalCost,
            ]);

            // Create new order items
            foreach ($request->products as $productData) {
                $product = Product::find($productData['product_id']);
                $quantity = $productData['quantity'];
                $unitPrice = $product->purchasing_price;
                $totalPrice = $unitPrice * $quantity;

                $order->orderItems()->create([
                    'product_id' => $product->id,
                    'quantity' => $quantity,
                    'unit_price' => $unitPrice,
                    'total_price' => $totalPrice,
                ]);

                // Update product stock
                $product->decrement('stock_quantity', $quantity);
            }
        });

        return redirect()->route('orders.show', $order)
            ->with('success', 'Order updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Order $order)
    {
        if ($order->status !== 'pending') {
            return redirect()->route('orders.index')
                ->with('error', 'Only pending orders can be deleted.');
        }

        DB::transaction(function () use ($order) {
            // Restore product stock
            foreach ($order->orderItems as $orderItem) {
                $orderItem->product->increment('stock_quantity', $orderItem->quantity);
            }

            $order->delete();
        });

        return redirect()->route('orders.index')
            ->with('success', 'Order deleted successfully!');
    }

    /**
     * Generate invoice automatically for completed order
     */
    private function generateInvoiceForOrder(Order $order)
    {
        // Check if invoice already exists
        if ($order->invoice) {
            return;
        }

        // Get the first supplier (you might want to make this configurable)
        $supplier = Supplier::first();

        if (!$supplier) {
            // Create a default supplier if none exists
            $supplier = Supplier::create([
                'name' => 'Default Supplier',
                'contact_person' => 'Admin',
                'phone_number' => '+255 000 000 000',
                'email' => 'supplier@company.com',
                'address' => 'Default Address',
                'notes' => 'Auto-created default supplier for invoice generation',
            ]);
        }

        // Generate unique invoice number
        $invoiceNumber = 'INV-' . date('Y') . '-' . str_pad($order->id, 6, '0', STR_PAD_LEFT);

        // Ensure uniqueness
        $counter = 1;
        $originalInvoiceNumber = $invoiceNumber;
        while (Invoice::where('invoice_number', $invoiceNumber)->exists()) {
            $invoiceNumber = $originalInvoiceNumber . '-' . $counter;
            $counter++;
        }

        // Create the invoice
        $invoice = Invoice::create([
            'invoice_number' => $invoiceNumber,
            'order_id' => $order->id,
            'supplier_id' => $supplier->id,
            'invoice_date' => now()->toDateString(),
            'due_date' => now()->addDays(30)->toDateString(), // 30 days payment terms
            'subtotal' => $order->subtotal,
            'commission_fee' => $order->total_commission_fee,
            'bank_charges' => $order->bank_charge,
            'total_amount' => $order->total_cost,
            'payment_status' => 'unpaid',
            'paid_amount' => 0,
            'outstanding_amount' => $order->total_cost,
            'notes' => 'Auto-generated invoice for completed order #' . $order->id,
        ]);

        // Link the invoice to the order
        $order->update(['invoice_id' => $invoice->id]);

        // Send invoice via WhatsApp
        $this->sendInvoiceViaWhatsApp($invoice);
    }

    /**
     * Send invoice PDF via WhatsApp using Twilio
     */
    private function sendInvoiceViaWhatsApp(Invoice $invoice)
    {
        // Create an instance of InvoiceController to send WhatsApp message
        $invoiceController = new InvoiceController();
        return $invoiceController->sendInvoiceViaWhatsApp($invoice);
    }


}
