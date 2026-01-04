<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Midtrans\Snap;

class CheckoutController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);

        if (count($cart) === 0) {
            return redirect()->route('products.index')
                ->with('error', 'Keranjang masih kosong');
        }

        return view('checkout.index', compact('cart'));
    }

    public function process(Request $request)
    {
        $cart = session()->get('cart', []);
    
        if (empty($cart)) {
            return redirect()->route('cart.index')
                ->with('error', 'Keranjang masih kosong');
        }
    
        // Hitung total
        $total = collect($cart)->sum(fn ($item) =>
            $item['price'] * $item['quantity']
        );
    
        // Generate order ID Midtrans
        $orderId = 'ORDER-' . auth()->id() . '-' . time();
    
        // Simpan order (PENDING)
        $order = Order::create([
            'user_id'            => auth()->id(),
            'midtrans_order_id'  => $orderId,
            'total'              => $total,
            'status'             => 'pending',
        ]);
    
        // Simpan item order
        foreach ($cart as $productId => $item) {
            $order->items()->create([
                'product_id' => $productId,
                'price'      => $item['price'],
                'quantity'   => $item['quantity'],
            ]);
        }
    
        // ❌ JANGAN hapus cart dulu
    
        return redirect()->route('orders.show', $order->id)
            ->with('success', 'Order dibuat, lanjutkan pembayaran');
    }

    public function store()
    {
        $cart = session('cart', []);

        if (empty($cart)) {
            return redirect('/cart');
        }

        $total = collect($cart)->sum(fn($i) => $i['price'] * $i['quantity']);

        $order = Order::create([
            'user_id' => auth()->id(),
            'total' => $total,
            'status' => 'pending',
        ]);

        foreach ($cart as $id => $item) {
            $order->items()->create([
                'product_id' => $id,
                'price' => $item['price'],
                'quantity' => $item['quantity'],
            ]);
        }

        session()->forget('cart');

        return redirect()->route('orders.show', $order->id);
    }
}

