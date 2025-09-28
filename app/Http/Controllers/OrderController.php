<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Invoice;
use App\Models\Order;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $orders = Order::with(['client', 'supplier', 'invoice'])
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
        $suppliers = Supplier::orderBy('name')->get();

        return view('orders.create', compact('clients', 'suppliers'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'client_id' => 'required|exists:clients,id',
            'supplier_id' => 'required|exists:suppliers,id',
            'item_name' => 'required|string|max:255',
            'item_price' => 'required|numeric|min:0',
            'amount_of_boxes' => 'required|integer|min:1',
            'quantity_per_box' => 'required|integer|min:1|max:1000',
            'commission_per_box' => 'required|numeric|min:0',
            'payment_method' => 'required|in:cash,bank_transfer,check',
            'discount' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string',
        ]);

        DB::transaction(function () use ($request) {
            $subtotal = $request->amount_of_boxes * $request->item_price;
            $totalCommission = $request->amount_of_boxes * $request->commission_per_box;
            $totalQuantity = $request->amount_of_boxes * $request->quantity_per_box;
            $bankCharge = Order::calculateBankCharge($subtotal + $totalCommission);
            $discount = $request->discount ?? 0;
            $totalCost = $subtotal + $totalCommission + $bankCharge - $discount;

            Order::create([
                'client_id' => $request->client_id,
                'supplier_id' => $request->supplier_id,
                'item_name' => $request->item_name,
                'item_price' => $request->item_price,
                'amount_of_boxes' => $request->amount_of_boxes,
                'quantity_per_box' => $request->quantity_per_box,
                'total_quantity' => $totalQuantity,
                'commission_per_box' => $request->commission_per_box,
                'total_commission' => $totalCommission,
                'subtotal' => $subtotal,
                'bank_charge' => $bankCharge,
                'discount' => $discount,
                'total_cost' => $totalCost,
                'payment_method' => $request->payment_method,
                'notes' => $request->notes,
                'status' => 'pending',
            ]);
        });

        return redirect()->route('orders.index')
            ->with('success', 'Order created successfully. Invoice and accounts payable have been automatically generated.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Order $order)
    {
        $order->load(['client', 'supplier', 'invoice', 'accountsPayable']);

        return view('orders.show', compact('order'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Order $order)
    {
        $clients = Client::orderBy('name')->get();
        $suppliers = Supplier::orderBy('name')->get();

        return view('orders.edit', compact('order', 'clients', 'suppliers'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Order $order)
    {
        $request->validate([
            'client_id' => 'required|exists:clients,id',
            'supplier_id' => 'required|exists:suppliers,id',
            'item_name' => 'required|string|max:255',
            'item_price' => 'required|numeric|min:0',
            'amount_of_boxes' => 'required|integer|min:1',
            'quantity_per_box' => 'required|integer|min:1|max:1000',
            'commission_per_box' => 'required|numeric|min:0',
            'payment_method' => 'required|in:cash,bank_transfer,check',
            'discount' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string',
            'status' => 'required|in:pending,processing,complete',
        ]);

        DB::transaction(function () use ($request, $order) {
            $subtotal = $request->amount_of_boxes * $request->item_price;
            $totalCommission = $request->amount_of_boxes * $request->commission_per_box;
            $totalQuantity = $request->amount_of_boxes * $request->quantity_per_box;
            $bankCharge = Order::calculateBankCharge($subtotal + $totalCommission);
            $discount = $request->discount ?? 0;
            $totalCost = $subtotal + $totalCommission + $bankCharge - $discount;

            $order->update([
                'client_id' => $request->client_id,
                'supplier_id' => $request->supplier_id,
                'item_name' => $request->item_name,
                'item_price' => $request->item_price,
                'amount_of_boxes' => $request->amount_of_boxes,
                'quantity_per_box' => $request->quantity_per_box,
                'total_quantity' => $totalQuantity,
                'commission_per_box' => $request->commission_per_box,
                'total_commission' => $totalCommission,
                'subtotal' => $subtotal,
                'bank_charge' => $bankCharge,
                'discount' => $discount,
                'total_cost' => $totalCost,
                'payment_method' => $request->payment_method,
                'notes' => $request->notes,
                'status' => $request->status,
            ]);

            // Update related invoice and accounts payable
            if ($order->invoice) {
                $order->invoice->update([
                    'subtotal' => $subtotal,
                    'commission_fee' => $totalCommission,
                    'bank_charges' => $bankCharge,
                    'total_amount' => $totalCost,
                    'outstanding_amount' => $totalCost - $order->invoice->paid_amount,
                ]);
            }

            if ($order->accountsPayable) {
                $order->accountsPayable->update([
                    'amount' => $subtotal,
                    'outstanding_amount' => $subtotal - $order->accountsPayable->paid_amount,
                ]);
            }

            // Mark as completed if status is complete and not already completed
            if ($request->status === 'complete' && !$order->completed_at) {
                $order->update(['completed_at' => now()]);
            }
        });

        return redirect()->route('orders.show', $order)
            ->with('success', 'Order updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Order $order)
    {
        DB::transaction(function () use ($order) {
            // Delete related records
            if ($order->invoice) {
                $order->invoice->payments()->delete();
                $order->invoice->delete();
            }
            
            if ($order->accountsPayable) {
                $order->accountsPayable->payments()->delete();
                $order->accountsPayable->delete();
            }
            
            $order->delete();
        });

        return redirect()->route('orders.index')
            ->with('success', 'Order and related records deleted successfully.');
    }
}
