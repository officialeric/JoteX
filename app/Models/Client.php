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
}
