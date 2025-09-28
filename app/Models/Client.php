<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    protected $fillable = [
        'name',
        'phone_number',
        'address',
        'email',
        'notes',
    ];

    /**
     * Get the orders for the client.
     */
    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    /**
     * Get the orders with their payment status.
     */
    public function ordersWithPaymentStatus()
    {
        return $this->orders()->with(['invoice.payments'])
                    ->select('orders.*')
                    ->selectRaw('
                        CASE 
                            WHEN invoices.payment_status = "paid" THEN "Paid"
                            WHEN invoices.payment_status = "partial" THEN "Partial"
                            ELSE "Unpaid"
                        END as payment_status
                    ')
                    ->leftJoin('invoices', 'orders.invoice_id', '=', 'invoices.id');
    }

    /**
     * Get unpaid orders for quick payment recording.
     */
    public function unpaidOrders()
    {
        return $this->orders()->whereHas('invoice', function($query) {
            $query->whereIn('payment_status', ['unpaid', 'partial']);
        })->with('invoice');
    }

    /**
     * Get the total number of orders for this client.
     */
    public function getTotalOrdersAttribute()
    {
        return $this->orders()->count();
    }

    /**
     * Get the total amount spent by this client.
     */
    public function getTotalSpentAttribute()
    {
        return $this->orders()->where('status', 'complete')->sum('total_cost');
    }

    /**
     * Get outstanding amount from this client.
     */
    public function getOutstandingAmountAttribute()
    {
        return $this->orders()->whereHas('invoice', function($query) {
            $query->whereIn('payment_status', ['unpaid', 'partial']);
        })->sum('total_cost');
    }
}
