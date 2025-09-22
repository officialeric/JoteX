<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Helpers\CurrencyHelper;

class Expense extends Model
{
    protected $fillable = [
        'date',
        'name',
        'description',
        'amount',
        'category',
        'notes',
    ];

    protected $casts = [
        'date' => 'date',
        'amount' => 'decimal:2',
    ];

    /**
     * Get formatted amount.
     */
    public function getFormattedAmountAttribute()
    {
        return CurrencyHelper::formatTSH($this->amount);
    }
}
