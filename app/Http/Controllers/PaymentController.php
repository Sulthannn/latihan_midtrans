<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Midtrans\Config;
use Midtrans\Snap;

class PaymentController extends Controller
{
    public function __construct()
    {
        Config::$serverKey    = config('midtrans.server_key');
        Config::$isProduction = config('midtrans.is_production');
        Config::$isSanitized  = config('midtrans.is_sanitized');
        Config::$is3ds        = config('midtrans.is_3ds');
    }

    public function pay(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'name'       => 'nullable|string|max:100',
            'email'      => 'nullable|email',
            'phone'      => 'nullable|string|max:20',
        ]);

        $product = Product::findOrFail($request->product_id);

        // ----- 1. Buat order di database -----
        $order = Order::create([
            'order_code'      => 'ORD-' . time(),
            'customer_name'   => $request->name ?: 'Demo Customer',
            'customer_email'  => $request->email ?: 'demo@example.com',
            'customer_phone'  => $request->phone ?: '08123456789',
            'total_amount'    => $product->price,
            'payment_status'  => 'pending',
            'midtrans_order_id' => null,
        ]);

        OrderItem::create([
            'order_id'   => $order->id,
            'product_id' => $product->id,
            'quantity'   => 1,
            'price'      => $product->price,
        ]);

        // ----- 2. Tentukan amount (dummy Rp 1 di non-production) -----
        $amount = app()->environment('production')
            ? $order->total_amount
            : 1; // SANDBOX: bayar 1 rupiah aja

        // ----- 3. Set parameter ke Midtrans Snap -----
        $params = [
            'transaction_details' => [
                'order_id'     => $order->order_code,
                'gross_amount' => $amount,
            ],
            'customer_details' => [
                'first_name' => $order->customer_name,
                'email'      => $order->customer_email,
                'phone'      => $order->customer_phone,
            ],
        ];

        $snapToken = Snap::getSnapToken($params);

        // simpan sedikit info
        $order->update([
            'midtrans_order_id' => $order->order_code,
        ]);

        return view('payments.pay', [
            'snapToken' => $snapToken,
            'order'     => $order,
            'amount'    => $amount,
        ]);
    }

    // Webhook / callback dari Midtrans
    public function callback(Request $request)
    {
        // Di real production, cek signature_key di sini

        $orderId  = $request->order_id ?? $request->input('order_id');
        $status   = $request->transaction_status ?? $request->input('transaction_status');
        $transId  = $request->transaction_id ?? $request->input('transaction_id');

        if (!$orderId) {
            return response()->json(['message' => 'Order ID not found'], 400);
        }

        $order = Order::where('order_code', $orderId)->first();

        if (!$order) {
            return response()->json(['message' => 'Order not found'], 404);
        }

        $order->midtrans_transaction_id = $transId;
        $order->midtrans_payload        = $request->all();

        if (in_array($status, ['capture', 'settlement'])) {
            $order->payment_status = 'paid';
        } elseif (in_array($status, ['deny', 'expire', 'cancel'])) {
            $order->payment_status = 'failed';
        } else {
            $order->payment_status = 'pending';
        }

        $order->save();

        return response()->json(['message' => 'OK']);
    }

    public function success(Order $order)
    {
        return view('payments.success', compact('order'));
    }
}