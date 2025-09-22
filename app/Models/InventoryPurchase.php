<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Helpers\CurrencyHelper;

class InventoryPurchase extends Model
{
    protected $fillable = [
        'supplier_id',
        'product_id',
        'quantity',
        'unit_cost',
        'total_cost',
        'purchase_date',
        'allocated_quantity',
        'remaining_quantity',
        'status',
        'notes',
    ];

    protected $casts = [
        'unit_cost' => 'decimal:2',
        'total_cost' => 'decimal:2',
        'purchase_date' => 'date',
    ];

    /**
     * Get the supplier that owns the inventory purchase.
     */
    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    /**
     * Get the product that owns the inventory purchase.
     */
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Get the accounts payable for the inventory purchase.
     */
    public function accountsPayable()
    {
        return $this->hasOne(AccountsPayable::class);
    }

    /**
     * Get formatted total cost.
     */
    public function getFormattedTotalCostAttribute()
    {
        return CurrencyHelper::formatTSH($this->total_cost);
    }

    /**
     * Get formatted unit cost.
     */
    public function getFormattedUnitCostAttribute()
    {
        return CurrencyHelper::formatTSH($this->unit_cost);
    }

    /**
     * Get status badge color.
     */
    public function getStatusColorAttribute()
    {
        return match($this->status) {
            'unallocated' => 'bg-red-100 text-red-800',
            'partial' => 'bg-yellow-100 text-yellow-800',
            'allocated' => 'bg-green-100 text-green-800',
            default => 'bg-gray-100 text-gray-800',
        };
    }
}
