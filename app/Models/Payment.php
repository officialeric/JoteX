<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Helpers\CurrencyHelper;

class Payment extends Model
{
    protected $fillable = [
        'payable_type',
        'payable_id',
        'amount',
        'payment_date',
        'payment_method',
        'reference_number',
        'notes',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'payment_date' => 'date',
    ];

    /**
     * Get the owning payable model.
     */
    public function payable()
    {
        return $this->morphTo();
    }

    /**
     * Get formatted amount.
     */
    public function getFormattedAmountAttribute()
    {
        return CurrencyHelper::formatTSH($this->amount);
    }
}
