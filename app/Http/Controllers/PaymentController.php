<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use Midtrans\Config;
use Midtrans\Notification;
use Midtrans\Snap;

class PaymentController extends Controller
{
    public function __construct()
    {
        // Set konfigurasi Midtrans dari config/midtrans.php
        Config::$serverKey    = config('midtrans.server_key');
        Config::$isProduction = config('midtrans.is_production');
        Config::$isSanitized  = config('midtrans.is_sanitized');
        Config::$is3ds        = config('midtrans.is_3ds');
    }

    // Form input checkout sederhana
    public function showCheckout()
    {
        return view('checkout');
    }

    // Proses checkout: simpan order & ambil Snap Token
    public function processCheckout(Request $request)
    {
        $request->validate([
            'customer_name'  => 'required|string',
            'customer_email' => 'required|email',
            'amount'         => 'required|integer|min:1000',
        ]);

        // 1. Simpan order di database
        $order = Order::create([
            'order_id'       => 'ORDER-' . time(), // contoh sederhana
            'customer_name'  => $request->customer_name,
            'customer_email' => $request->customer_email,
            'amount'         => $request->amount,
            'status'         => 'pending',
        ]);

        // 2. Bentuk parameter untuk Midtrans Snap
        $params = [
            'transaction_details' => [
                'order_id'      => $order->order_id,
                'gross_amount'  => $order->amount,
            ],
            'customer_details' => [
                'first_name' => $order->customer_name,
                'email'      => $order->customer_email,
            ],
        ];

        // 3. Ambil Snap Token dari Midtrans
      $snapToken = Snap::getSnapToken($params);

        // 4. Kirim ke view untuk ditampilkan
        return view('payment', [
            'order'     => $order,
            'snapToken' => $snapToken,
        ]);
    }

   
    public function notification(Request $request)
{
    $notif = new \Midtrans\Notification();

    $transactionStatus = $notif->transaction_status;
    $orderId = $notif->order_id;

    // Ambil order berdasarkan order_id
    $order = Order::where('order_id', $orderId)->first();

    if(!$order){
        return response()->json(['status' => 'order_not_found'], 404);
    }

    if($transactionStatus == 'capture' || $transactionStatus == 'settlement'){
        $order->status = 'paid';
    } else if($transactionStatus == 'pending'){
        $order->status = 'pending';
    } else {
        $order->status = 'failed';
    }

    $order->save();

    // Kirim response 200 ke Midtrans
    return response()->json(['status' => 'ok'], 200);
}
}