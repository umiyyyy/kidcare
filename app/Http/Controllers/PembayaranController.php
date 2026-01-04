<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Midtrans\Snap;
use Midtrans\Config;
use App\Models\Order;

class PembayaranController extends Controller
{
    public function createSnap(Request $request)
    {
        // Konfigurasi Midtrans
        Config::$serverKey = env('MIDTRANS_SERVER_KEY');
        Config::$isProduction = env('MIDTRANS_IS_PRODUCTION') === 'true';
        Config::$isSanitized = true;
        Config::$is3ds = true;

        $paketId = $request->paket_id;
        $metode = $request->metode;

        // Contoh harga, sebaiknya ambil dari database Paket
        $total = 100000;

        $params = [
            'transaction_details' => [
                'order_id' => 'ORDER-' . rand(),
                'gross_amount' => $total,
            ],
            'customer_details' => [
                'first_name' => auth()->user()->name,
                'email' => auth()->user()->email,
            ],
            'enabled_payments' => [$metode],
        ];

        try {
            $snapToken = Snap::getSnapToken($params);
            return response()->json([
                'snap_token' => $snapToken
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function success()
    {
        return view('konsultasi.success'); // buat file success.blade.php
    }
    public function notification(Request $request)
{
    \Midtrans\Config::$serverKey = config('midtrans.server_key');
    \Midtrans\Config::$isProduction = false;

    $notif = new \Midtrans\Notification();

    $orderId = $notif->order_id;
    $status  = $notif->transaction_status;

    $pembayaran = \App\Models\Pembayaran::where('order_id', $orderId)->first();
    if(!$pembayaran) return response()->json(['message'=>'Order not found'],404);

    if($status=='settlement' || $status=='capture'){
        $pembayaran->status='success';
    } elseif($status=='pending'){
        $pembayaran->status='pending';
    } else {
        $pembayaran->status='failed';
    }

    $pembayaran->save();

    return response()->json(['message'=>'OK']);
}

}
