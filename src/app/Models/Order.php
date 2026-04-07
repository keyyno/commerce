<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'order_code',
        'user_id',
        'product_id',
        'product_name',
        'product_size',
        'product_price',
        'quantity',
        'total_amount',
        'shipping_cost',
        'customer_name',
        'customer_phone',
        'shipping_address',
        'payment_method',
        'payment_proof',
        'delivery_proof',
        'status',
        'courier',
        'tracking_number',
        'admin_notes',
        'paid_at',
        'confirmed_at',
        'shipped_at',
        'delivered_at',
    ];

    protected $casts = [
        'quantity'      => 'integer',
        'product_price' => 'integer',
        'total_amount'  => 'integer',
        'shipping_cost' => 'integer',
        'paid_at'       => 'datetime',
        'confirmed_at'  => 'datetime',
        'shipped_at'    => 'datetime',
        'delivered_at'  => 'datetime',
    ];

    /*
    |--------------------------------------------------------------------------
    | RELATIONSHIPS
    |--------------------------------------------------------------------------
    */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function revenue()
    {
        return $this->hasOne(Revenue::class);
    }

    /*
    |--------------------------------------------------------------------------
    | ACCESSORS
    |--------------------------------------------------------------------------
    */
    public function getFormattedTotalAttribute()
    {
        return 'Rp ' . number_format($this->total_amount, 0, ',', '.');
    }

    public function getFormattedPriceAttribute()
    {
        return 'Rp ' . number_format($this->product_price, 0, ',', '.');
    }

    public function getFormattedShippingCostAttribute()
    {
        return 'Rp ' . number_format($this->shipping_cost, 0, ',', '.');
    }

    public function getGrandTotalAttribute()
    {
        return $this->total_amount + $this->shipping_cost;
    }

    public function getFormattedGrandTotalAttribute()
    {
        return 'Rp ' . number_format($this->grand_total, 0, ',', '.');
    }

    public function getStatusBadgeAttribute()
    {
        return match ($this->status) {
            'pending'    => 'bg-yellow-100 text-yellow-800',
            'confirmed'  => 'bg-blue-100 text-blue-800',
            'processing' => 'bg-indigo-100 text-indigo-800',
            'packed'     => 'bg-purple-100 text-purple-800',
            'shipped'    => 'bg-cyan-100 text-cyan-800',
            'delivered'  => 'bg-green-100 text-green-800',
            'cancelled'  => 'bg-red-100 text-red-800',
            default      => 'bg-gray-100 text-gray-800',
        };
    }

    public function getStatusLabelAttribute()
    {
        return match ($this->status) {
            'delivered' => 'Success',
            default     => ucfirst($this->status),
        };
    }

    /*
    |--------------------------------------------------------------------------
    | HELPERS
    |--------------------------------------------------------------------------
    */
    public static function generateOrderCode()
    {
        $date  = now()->format('Ymd');
        $count = self::whereDate('created_at', today())->count() + 1;
        return 'TRT-' . $date . str_pad($count, 4, '0', STR_PAD_LEFT);
    }
}