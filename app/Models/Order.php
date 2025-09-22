<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Helpers\CurrencyHelper;

class Order extends Model
{
    protected $fillable = [
        'client_id',
        'invoice_id',
        'status',
        'payment_method',
        'subtotal',
        'commission_fee_per_box',
        'total_boxes',
        'total_commission_fee',
        'bank_charge',
        'discount',
        'total_cost',
        'notes',
        'completed_at',
    ];

    protected $casts = [
        'subtotal' => 'decimal:2',
        'commission_fee_per_box' => 'decimal:2',
        'total_commission_fee' => 'decimal:2',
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
     * Get the order items for the order.
     */
    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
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
