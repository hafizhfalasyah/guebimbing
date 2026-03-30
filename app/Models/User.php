<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    /**
     * RELASI: User punya banyak item cart
     * 1 user -> banyak cart item
     */
    public function carts()
    {
        return $this->hasMany(Cart::class);
    }

    /**
     * RELASI: User punya banyak order
     * 1 user -> banyak orders
     */
    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    /**
     * Helper cepat untuk cek role
     */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }
}
