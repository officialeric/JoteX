<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Helpers\CurrencyHelper;

class Order extends Model
{
    protected $fillable = [
        'client_id',
        'supplier_id',
        'invoice_id',
        'item_name',
        'item_price',
        'amount_of_boxes',
        'quantity_per_box',
        'total_quantity',
        'commission_per_box',
        'total_commission',
        'status',
        'payment_method',
        'subtotal',
        'bank_charge',
        'discount',
        'total_cost',
        'notes',
        'completed_at',
    ];

    protected $casts = [
        'item_price' => 'decimal:2',
        'commission_per_box' => 'decimal:2',
        'total_commission' => 'decimal:2',
        'subtotal' => 'decimal:2',
        'bank_charge' => 'decimal:2',
        'discount' => 'decimal:2',
        'total_cost' => 'decimal:2',
        'completed_at' => 'datetime',
    ];

    /**
     * Get the client that owns the order.
     */
    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    /**
     * Get the supplier that owns the order.
     */
    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    /**
     * Get the invoice for the order.
     */
    public function invoice()
    {
        return $this->belongsTo(Invoice::class);
    }

    /**
     * Get the accounts payable for the order.
     */
    public function accountsPayable()
    {
        return $this->hasOne(AccountsPayable::class);
    }

    /**
     * Get the payments related to this order through its invoice.
     */
    public function payments()
    {
        return $this->hasManyThrough(Payment::class, Invoice::class, 'order_id', 'payable_id')
                    ->where('payable_type', Invoice::class);
    }

    /**
     * Boot method to handle order creation events.
     */
    protected static function boot()
    {
        parent::boot();

        static::created(function ($order) {
            // Automatically create accounts payable for supplier when order is created
            $order->accountsPayable()->create([
                'supplier_id' => $order->supplier_id,
                'description' => "Order #{$order->id} - {$order->item_name}",
                'amount' => $order->subtotal, // Amount owed to supplier (excluding commission)
                'due_date' => now()->addDays(30), // Default 30 days payment terms
                'status' => 'pending',
                'outstanding_amount' => $order->subtotal,
                'allocation_status' => 'unallocated',
            ]);

            // Create invoice for client
            $invoice = Invoice::create([
                'invoice_number' => 'INV-' . str_pad($order->id, 6, '0', STR_PAD_LEFT),
                'order_id' => $order->id,
                'invoice_date' => now(),
                'due_date' => now()->addDays(15), // Client payment terms
                'subtotal' => $order->subtotal,
                'commission_fee' => $order->total_commission,
                'bank_charges' => $order->bank_charge,
                'total_amount' => $order->total_cost,
                'payment_status' => 'unpaid',
                'outstanding_amount' => $order->total_cost,
            ]);

            // Update order with invoice_id
            $order->update(['invoice_id' => $invoice->id]);
        });
    }

    /**
     * Calculate bank charge based on total cost.
     */
    public static function calculateBankCharge($totalCost)
    {
        if ($totalCost >= 500000 && $totalCost <= 599999) {
            return 8000;
        } elseif ($totalCost >= 600000 && $totalCost <= 2999999) {
            return 12000;
        } elseif ($totalCost >= 3000000 && $totalCost <= 4999999) {
            return 14000;
        } elseif ($totalCost >= 5000000 && $totalCost <= 9999999) {
            return 17000;
        } elseif ($totalCost >= 10000000 && $totalCost <= 25000000) {
            return 19000;
        }
        return 0;
    }

    /**
     * Get formatted total cost.
     */
    public function getFormattedTotalCostAttribute()
    {
        return CurrencyHelper::formatForJS($this->total_cost);
    }

    /**
     * Get status badge color.
     */
    public function getStatusColorAttribute()
    {
        return match($this->status) {
            'pending' => 'bg-yellow-100 text-yellow-800',
            'processing' => 'bg-blue-100 text-blue-800',
            'complete' => 'bg-green-100 text-green-800',
            default => 'bg-gray-100 text-gray-800',
        };
    }
}
