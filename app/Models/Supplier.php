<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Helpers\CurrencyHelper;

class Supplier extends Model
{
    protected $fillable = [
        'name',
        'contact_person',
        'phone_number',
        'email',
        'address',
        'notes',
    ];

    /**
     * Get the invoices for the supplier.
     */
    public function invoices()
    {
        return $this->hasMany(Invoice::class);
    }

    /**
     * Get the accounts payable for the supplier.
     */
    public function accountsPayables()
    {
        return $this->hasMany(AccountsPayable::class);
    }

    /**
     * Get the inventory purchases for the supplier.
     */
    public function inventoryPurchases()
    {
        return $this->hasMany(InventoryPurchase::class);
    }

    /**
     * Get total outstanding amount for this supplier.
     */
    public function getTotalOutstandingAttribute()
    {
        return $this->accountsPayables()->sum('outstanding_amount') +
               $this->invoices()->sum('outstanding_amount');
    }

    /**
     * Get formatted total outstanding amount.
     */
    public function getFormattedTotalOutstandingAttribute()
    {
        return CurrencyHelper::formatTSH($this->total_outstanding);
    }
}
