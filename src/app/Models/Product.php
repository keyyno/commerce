<?php

namespace App\Models;

use App\Models\ProductSize;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'price',
        'stock',
        'category',
        'image',
    ];

    protected $casts = [
        'price' => 'integer',
        'stock' => 'integer',
    ];

    /*
    |--------------------------------------------------------------------------
    | RELATIONSHIPS
    |--------------------------------------------------------------------------
    */
    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function carts()
    {
        return $this->hasMany(Cart::class);
    }

    public function sizes()
    {
        return $this->hasMany(ProductSize::class);
    }

    /**
     * Check if this product has size variants configured.
     */
    public function hasSizes()
    {
        return $this->sizes()->count() > 0;
    }

    /**
     * Get total stock across all sizes.
     */
    public function getTotalSizeStockAttribute()
    {
        return $this->sizes()->sum('stock');
    }

    /*
    |--------------------------------------------------------------------------
    | ACCESSORS
    |--------------------------------------------------------------------------
    */
    public function getImageUrlAttribute()
    {
        if ($this->image) {
            return Storage::url($this->image);
        }
        return asset('img/no-image.png');
    }

    public function getFormattedPriceAttribute()
    {
        return 'Rp ' . number_format($this->price, 0, ',', '.');
    }

    public function isLowStock()
    {
        return $this->stock < 10;
    }
}