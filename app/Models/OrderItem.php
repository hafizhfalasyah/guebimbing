<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class OrderItem extends Model
{
    use HasFactory;

    protected $table = 'order_items';

    protected $fillable = [
        'order_id',
        'package_id',
        'package_name_snapshot',
        'price_snapshot',
        'quantity',
        'subtotal',
    ];

    protected $casts = [
        'price_snapshot' => 'decimal:2',
        'subtotal'       => 'decimal:2',
    ];

    /**
     * RELASI: Item ini bagian dari satu order
     * banyak order_items -> 1 order
     */
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    /**
     * RELASI: Item ini refer ke 1 package original
     * banyak order_items -> 1 package
     *
     * Catatan:
     * Walau kita simpan snapshot nama & harga,
     * relasi ini tetap berguna untuk admin cross-check paket aslinya.
     */
    public function package()
    {
        return $this->belongsTo(Package::class);
    }
}
