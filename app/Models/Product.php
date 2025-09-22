<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use App\Helpers\CurrencyHelper;

class Product extends Model
{
    protected $fillable = [
        'name',
        'brand',
        'unit',
        'purchasing_price',
        'photo',
        'description',
        'stock_quantity',
    ];

    protected $casts = [
        'purchasing_price' => 'decimal:2',
    ];

    /**
     * Get the order items for the product.
     */
    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * Get the photo URL.
     */
    public function getPhotoUrlAttribute()
    {
        if ($this->photo) {
            return Storage::url($this->photo);
        }
        return asset('images/no-image.png');
    }

    /**
     * Get formatted purchasing price.
     */
    public function getFormattedPurchasingPriceAttribute()
    {
        return CurrencyHelper::formatForJS($this->purchasing_price);
    }
}
