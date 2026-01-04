<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    public function product() {
        return $this->belongsTo(Product::class);
    }

    protected $fillable = [
        'product_id',
        'price',
        'quantity',
    ];

    protected static function booted()
    {
        static::creating(function ($order_items) {
            // Cari product berdasarkan product_id yang diinput saat pesanan dibuat
            $product = Product::find($order_items->product_id);

            if ($product) {
                // Isi kolom nama secara otomatis dari tabel product
                $order_items->name = $product->name;
            }
        });
    }
}
