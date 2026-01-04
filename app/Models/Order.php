<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class Order extends Model
{
    public function items() {
        return $this->hasMany(OrderItem::class);
    }

    public function user() {
        return $this->belongsTo(User::class);
    }

    protected $fillable = [
        'user_id',
        'total',
        'status',
        'midtrans_order_id',
        'payment_type',
        'payment_response',
    ];

    protected static function booted()
    {
        static::creating(function ($order) {
            // Cari user berdasarkan user_id yang diinput saat pesanan dibuat
            $user = User::find($order->user_id);

            if ($user) {
                // Isi kolom nama secara otomatis dari tabel user
                $order->name = $user->name;
            }
        });
    }
}
