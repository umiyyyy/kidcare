<?php

namespace App\Services;

use GuzzleHttp\Client;

class SupabaseService
{
    protected $client;
    protected $baseUrl;
    protected $anonKey;

    public function __construct()
    {
        $this->baseUrl = rtrim(env('SUPABASE_URL'), '/') . '/rest/v1/';
        $this->anonKey = env('SUPABASE_ANON_KEY');

        $this->client = new Client([
            'base_uri' => $this->baseUrl,
            'headers' => [
                'apikey' => $this->anonKey,
                'Authorization' => 'Bearer ' . $this->anonKey,
                'Content-Type' => 'application/json',
                'Accept' => 'application/json',
            ]
        ]);
    }

    // Ambil semua paket konsultasi
    public function getPaketKonsultasi()
    {
        $response = $this->client->get('paket_konsultasis', [
            'query' => ['select' => '*']
        ]);

        return json_decode($response->getBody(), true);
    }

    // Ambil paket berdasarkan ID
    public function getPaketById($id)
    {
        $response = $this->client->get('paket_konsultasis', [
            'query' => [
                'select' => '*',
                'id' => 'eq.' . $id  // Supabase filter
            ]
        ]);

        $data = json_decode($response->getBody(), true);
        return $data[0] ?? null;
    }
}
