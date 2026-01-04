<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use App\Mail\PaymentSuccessMail;

class MidtransWebhookController extends Controller
{
    public function handle(Request $request)
    {
        $serverKey = config('midtrans.server_key');

        $signature = hash(
            'sha512',
            $request->order_id .
            $request->status_code .
            $request->gross_amount .
            $serverKey
        );

        if ($signature !== $request->signature_key) {
            return response()->json(['message' => 'Invalid signature'], 403);
        }

        DB::transaction(function () use ($request) {

            $order = Order::where('midtrans_order_id', $request->order_id)
                ->lockForUpdate()
                ->first();

            if (! $order) {
                return;
            }

            /**
             * IDENTITY GUARD
             * Kalau sudah final, STOP.
             */
            if (in_array($order->status, ['paid', 'expired', 'failed'])) {
                return;
            }


            /**
             * STATUS MAPPING
             */
            $newStatus = match ($request->transaction_status) {
                'settlement', 'capture' => 'paid',
                'pending'               => 'pending',
                'expire'                => 'expired',
                'cancel', 'deny'        => 'failed',
                default                 => $order->status,
            };
            
            if ($newStatus === $order->status) {
                return;
            }

            $order->update([
                'status' => $newStatus,
                'payment_type' => $request->payment_type ?? $order->payment_type,
                'payment_response' => json_encode($request->all()),
            ]);

            if ($newStatus === 'paid') {
                if ($order->user && $order->user->email) {
                    Mail::to($order->user->email)
                        ->queue(new PaymentSuccessMail($order));
                }
            } 
        });

        return response()->json(['success' => true]);
    }
}