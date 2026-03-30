<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Package extends Model
{
    use HasFactory;

    protected $table = 'packages';

    protected $fillable = [
        'image',
        'name',
        'slug',
        'short_description',
        'long_description',
        'duration',
        'intensity_level',
        'price',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'price'     => 'decimal:2',
    ];

    /**
     * RELASI: Satu paket bisa muncul di banyak cart user
     * 1 package -> banyak carts
     */
    public function carts()
    {
        return $this->hasMany(Cart::class);
    }

    /**
     * RELASI: Satu paket bisa muncul di banyak order_items
     * 1 package -> banyak order_items
     */
    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }
}
