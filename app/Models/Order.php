<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Order extends Model
{
    use HasFactory;

    protected $table = 'orders';

    protected $fillable = [
        'user_id',
        'invoice_code',
        'total_price',
        'payment_status',
        'payment_method',
        'paid_at',
    ];

    protected $casts = [
        'total_price'    => 'decimal:2',
        'paid_at'        => 'datetime',
    ];

    /**
     * RELASI: Order dimiliki oleh satu user
     * banyak order -> 1 user
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * RELASI: Order punya banyak item (order_items)
     * 1 order -> banyak order_items
     */
    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * Helper: apakah order sudah dibayar?
     */
    public function isPaid(): bool
    {
        return $this->payment_status === 'paid';
    }
}
