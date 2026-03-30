<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Cart extends Model
{
    use HasFactory;

    protected $table = 'carts';

    protected $fillable = [
        'user_id',
        'package_id',
        'quantity',
        'added_at',
    ];

    protected $casts = [
        'added_at' => 'datetime',
    ];

    /**
     * RELASI: Cart item dimiliki oleh 1 user
     * banyak cart rows -> 1 user
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * RELASI: Cart item mengacu ke satu package
     * banyak cart rows -> 1 package
     */
    public function package()
    {
        return $this->belongsTo(Package::class);
    }
}
