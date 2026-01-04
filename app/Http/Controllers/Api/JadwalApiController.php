<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class JadwalApiController extends Controller
{
    // AMBIL semua jadwal
    public function index()
    {
        $res = Http::withHeaders([
            'apikey' => env('SUPABASE_SERVICE_ROLE_KEY'),
            'Authorization' => 'Bearer ' . env('SUPABASE_SERVICE_ROLE_KEY')
        ])->get(env('SUPABASE_URL').'/rest/v1/jadwal_posyandu?select=*');

        return $res->json();
    }

    // AMBIL jadwal berdasarkan tanggal
    public function getByTanggal($tanggal)
    {
        $res = Http::withHeaders([
            'apikey' => env('SUPABASE_SERVICE_ROLE_KEY'),
            'Authorization' => 'Bearer ' . env('SUPABASE_SERVICE_ROLE_KEY')
        ])->get(env('SUPABASE_URL')."/rest/v1/jadwal_posyandu?tanggal_kegiatan=eq.$tanggal");

        return $res->json();
    }

    // SIMPAN DATA dari Android
    public function store(Request $request)
    {
        $res = Http::withHeaders([
            'apikey'        => env('SUPABASE_SERVICE_ROLE_KEY'),
            'Authorization' => 'Bearer ' . env('SUPABASE_SERVICE_ROLE_KEY'),
            'Content-Type'  => 'application/json',
            'Prefer'        => 'return=representation',
        ])->post(env('SUPABASE_URL') . '/rest/v1/jadwal_posyandu', $request->all());

        return $res->json();
    }

    // UPDATE dari Android
    public function update(Request $request, $id)
    {
        $res = Http::withHeaders([
            'apikey'        => env('SUPABASE_SERVICE_ROLE_KEY'),
            'Authorization' => 'Bearer ' . env('SUPABASE_SERVICE_ROLE_KEY'),
            'Content-Type'  => 'application/json',
            'Prefer'        => 'return=representation',
        ])->patch(env('SUPABASE_URL') . "/rest/v1/jadwal_posyandu?id=eq.$id", $request->all());

        return $res->json();
    }
}
