<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Midtrans\Snap;
use Midtrans\Config;
use App\Models\Order;

class PaymentController extends Controller
{
    public function pay(Order $order)
    {
        // security
        if ($order->user_id !== auth()->id()) {
            abort(403);
        }

        Config::$serverKey = config('midtrans.server_key');
        Config::$isProduction = config('midtrans.is_production');
        Config::$isSanitized = true;
        Config::$is3ds = true;

        $params = [
            'transaction_details' => [
                'order_id' => 'ORDER-' . $order->id . '-' . time(),
                'gross_amount' => $order->total,
            ],
            'customer_details' => [
                'first_name' => auth()->user()->name,
                'email' => auth()->user()->email,
            ],
        ];

        $snapToken = Snap::getSnapToken($params);

        return view('payment.pay', compact('snapToken', 'order'));
    }
    
    public function token(Order $order)
    {
        if ($order->user_id !== auth()->id()) {
            abort(403);
        }
        
        Config::$serverKey = config('midtrans.server_key');
        Config::$isProduction = false;
        Config::$isSanitized = true;
        Config::$is3ds = true;
    
        $params = [
            'transaction_details' => [
                'order_id' => $order->midtrans_order_id,
                'gross_amount' => $order->total,
            ],
            'customer_details' => [
                'first_name' => auth()->user()->name,
                'email' => auth()->user()->email,
            ]
        ];
    
        $snapToken = Snap::getSnapToken($params);
    
        return response()->json([
            'snap_token' => $snapToken
        ]);
    }
    
    public function finish(Request $request)
    {
        $orderId = $request->query('id');

        $order = Order::where('id', $orderId)->first();

        if (!$order) {
            return redirect()->route('payment.failed');
        }

        return match ($order->status) {
            'settlement', 'capture' => redirect()->route('payment.success'),
            'pending' => redirect()->route('payment.pending'),
            default => redirect()->route('payment.failed'),
        };
    }

    public function success()
    {
        $order = Order::where('user_id', auth()->id())
            ->where('status', 'paid')
            ->latest()
            ->first();

        if ($order) {
            session()->forget('cart');
        }

        return view('payment.success', compact('order'));
    }
}

