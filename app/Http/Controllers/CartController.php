<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class CartController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);

        return view('cart.index', compact('cart'));
    }

    public function add(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity'   => 'required|integer|min:1',
        ]);

        $productId = $request->product_id;
        $qty       = $request->quantity;

        // Ambil cart dari session
        $cart = session()->get('cart', []);

        if (isset($cart[$productId])) {
            // Jika produk sudah ada → tambah qty
            $cart[$productId]['quantity'] += $qty;
        } else {
            // Jika belum ada → tambah baru
            $product = Product::findOrFail($productId);

            $cart[$productId] = [
                'name'     => $product->name,
                'price'    => $product->price,
                'p_img'    => $product->p_img,
                'quantity' => $qty,
            ];
        }

        // Simpan kembali ke session
        session()->put('cart', $cart);

        return redirect()->back()->with('success', 'Produk ditambahkan ke keranjang');
    }

    public function remove($id)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            unset($cart[$id]);
            session()->put('cart', $cart);
        }

    return back()->with('success', 'Produk dihapus dari keranjang');
    }

    public function update(Request $request)
    {
        $request->validate([
            'product_id' => 'required',
            'action' => 'required|in:increment,decrement',
        ]);

        $cart = session()->get('cart', []);
        $id = $request->product_id;

        if (!isset($cart[$id])) {
            return back();
        }

        if ($request->action === 'increment') {
            $cart[$id]['quantity'] += 1;
        } else {
            $cart[$id]['quantity'] -= 1;

            if ($cart[$id]['quantity'] <= 0) {
                unset($cart[$id]);
            }
        }

        session()->put('cart', $cart);

        return back();
    }

    public function updateQty(Request $request)
    {
        $request->validate([
            'product_id' => 'required',
            'quantity' => 'required|integer|min:1',
        ]);

        $cart = session()->get('cart', []);
        $id = $request->product_id;

        if (isset($cart[$id])) {
            $cart[$id]['quantity'] = $request->quantity;
            session()->put('cart', $cart);

            $subtotal = $cart[$id]['price'] * $cart[$id]['quantity'];
            $total = collect($cart)->sum(fn($i) => $i['price'] * $i['quantity']);

            return response()->json([
                'subtotal' => number_format($subtotal),
                'total' => number_format($total),
            ]);
        }

        return response()->json(['error' => true], 400);
    }
}