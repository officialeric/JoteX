<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Helpers\CurrencyHelper;

class Invoice extends Model
{
    protected $fillable = [
        'invoice_number',
        'order_id',
        'invoice_date',
        'due_date',
        'subtotal',
        'commission_fee',
        'bank_charges',
        'total_amount',
        'payment_status',
        'paid_amount',
        'outstanding_amount',
        'notes',
    ];

    protected $casts = [
        'invoice_date' => 'date',
        'due_date' => 'date',
        'subtotal' => 'decimal:2',
        'commission_fee' => 'decimal:2',
        'bank_charges' => 'decimal:2',
        'total_amount' => 'decimal:2',
        'paid_amount' => 'decimal:2',
        'outstanding_amount' => 'decimal:2',
    ];

    /**
     * Get the order that owns the invoice.
     */
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    /**
     * Get the client through the order.
     */
    public function client()
    {
        return $this->hasOneThrough(Client::class, Order::class, 'id', 'id', 'order_id', 'client_id');
    }

    /**
     * Get the supplier through the order.
     */
    public function supplier()
    {
        return $this->hasOneThrough(Supplier::class, Order::class, 'id', 'id', 'order_id', 'supplier_id');
    }

    /**
     * Get the payments for the invoice.
     */
    public function payments()
    {
        return $this->morphMany(Payment::class, 'payable');
    }

    /**
     * Get formatted total amount.
     */
    public function getFormattedTotalAmountAttribute()
    {
        return CurrencyHelper::formatTSH($this->total_amount);
    }

    /**
     * Get formatted outstanding amount.
     */
    public function getFormattedOutstandingAmountAttribute()
    {
        return CurrencyHelper::formatTSH($this->outstanding_amount);
    }

    /**
     * Get payment status badge color.
     */
    public function getPaymentStatusColorAttribute()
    {
        return match($this->payment_status) {
            'unpaid' => 'bg-red-100 text-red-800',
            'partial' => 'bg-yellow-100 text-yellow-800',
            'paid' => 'bg-green-100 text-green-800',
            default => 'bg-gray-100 text-gray-800',
        };
    }
}
