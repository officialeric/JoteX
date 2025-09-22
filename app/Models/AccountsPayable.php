<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Helpers\CurrencyHelper;

class AccountsPayable extends Model
{
    protected $fillable = [
        'supplier_id',
        'order_id',
        'inventory_purchase_id',
        'description',
        'amount',
        'due_date',
        'status',
        'paid_amount',
        'outstanding_amount',
        'allocation_status',
        'notes',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'paid_amount' => 'decimal:2',
        'outstanding_amount' => 'decimal:2',
        'due_date' => 'date',
    ];

    /**
     * Get the supplier that owns the accounts payable.
     */
    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    /**
     * Get the order that owns the accounts payable.
     */
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    /**
     * Get the inventory purchase that owns the accounts payable.
     */
    public function inventoryPurchase()
    {
        return $this->belongsTo(InventoryPurchase::class);
    }

    /**
     * Get the payments for the accounts payable.
     */
    public function payments()
    {
        return $this->morphMany(Payment::class, 'payable');
    }

    /**
     * Get formatted amount.
     */
    public function getFormattedAmountAttribute()
    {
        return CurrencyHelper::formatTSH($this->amount);
    }

    /**
     * Get formatted outstanding amount.
     */
    public function getFormattedOutstandingAmountAttribute()
    {
        return CurrencyHelper::formatTSH($this->outstanding_amount);
    }

    /**
     * Get status badge color.
     */
    public function getStatusColorAttribute()
    {
        return match($this->status) {
            'pending' => 'bg-yellow-100 text-yellow-800',
            'partial' => 'bg-blue-100 text-blue-800',
            'paid' => 'bg-green-100 text-green-800',
            default => 'bg-gray-100 text-gray-800',
        };
    }
}
