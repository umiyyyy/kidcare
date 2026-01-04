<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $supabaseUrl = env('SUPABASE_URL');
        $supabaseKey = env('SUPABASE_ANON_KEY');

        $headers = [
            'apikey' => $supabaseKey,
            'Authorization' => 'Bearer ' . $supabaseKey,
        ];

        // ===============================
        // Ambil total pengguna
        // ===============================
        $response_pengguna = Http::withHeaders($headers)
            ->get($supabaseUrl . '/rest/v1/users'); 
        $total_pengguna = $response_pengguna->successful() ? count($response_pengguna->json()) : 0;

        // ===============================
        // Ambil total konsultasi/pembayaran
        // ===============================
        $response_konsultasi = Http::withHeaders($headers)
            ->get($supabaseUrl . '/rest/v1/pembayarans'); 
        $total_konsultasi = $response_konsultasi->successful() ? count($response_konsultasi->json()) : 0;

        // ===============================
        // Ambil total balita
        // ===============================
        $response_anaks = Http::withHeaders($headers)
            ->get($supabaseUrl . '/rest/v1/anaks'); 
        $total_anaks = $response_anaks->successful() ? count($response_anaks->json()) : 0;

        // ===============================
        // Ambil aktivitas terbaru (5 notifikasi terakhir)
        // ===============================
        $response_notifikasi = Http::withHeaders($headers)
            ->get($supabaseUrl . '/rest/v1/notifications?order=created_at.desc&limit=5'); 
        $notifikasi_terbaru = $response_notifikasi->successful() ? collect($response_notifikasi->json()) : collect([]);

        // ===============================
        // Pendapatan 7 hari terakhir
        // ===============================
        $pendapatan_hari = [];
        $jumlah_pendapatan_hari = [];

        $today = Carbon::today();

        // Supabase timestamp format
        $startDate = $today->copy()->subDays(6)->startOfDay()->format('Y-m-d\TH:i:s\Z');
        $endDate   = $today->copy()->endOfDay()->format('Y-m-d\TH:i:s\Z');

        try {
            $response_pembayaran = Http::withHeaders($headers)
                ->get($supabaseUrl . "/rest/v1/pembayarans?created_at=gte.$startDate&created_at=lte.$endDate");

            Log::info('Raw response pembayaran 7 hari terakhir: ' . $response_pembayaran->body());

            $all_pembayaran = $response_pembayaran->successful() ? $response_pembayaran->json() : [];

        } catch (\Exception $e) {
            Log::error('Error fetch pembayaran: ' . $e->getMessage());
            $all_pembayaran = [];
        }

        // Hitung per hari, hanya status success
        for ($i = 6; $i >= 0; $i--) {
            $tanggal = $today->copy()->subDays($i);
            $jumlah = 0;

            foreach ($all_pembayaran as $item) {
                if (($item['status'] ?? '') !== 'success') continue; // skip yang bukan sukses

                $created = isset($item['created_at']) ? Carbon::parse($item['created_at']) : null;
                if ($created && $created->isSameDay($tanggal)) {
                    $jumlah += floatval($item['harga'] ?? 0); // pakai kolom harga
                }
            }

            $pendapatan_hari[] = $tanggal->format('D'); // Sen, Sel, Rabu ...
            $jumlah_pendapatan_hari[] = $jumlah;

            Log::info('Tanggal ' . $tanggal->toDateString() . ' jumlah pendapatan: ' . $jumlah);
        }

        return view('admin.dashboard', compact(
            'total_pengguna',
            'total_konsultasi',
            'total_anaks',
            'notifikasi_terbaru',
            'pendapatan_hari',
            'jumlah_pendapatan_hari'
        ));
    }
}
