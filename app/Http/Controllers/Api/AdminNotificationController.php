<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\FcmToken;
use Illuminate\Support\Facades\Http;

class AdminNotificationController extends Controller
{
    public function send(Request $request)
    {
        $request->validate([
            'title' => 'required|string',
            'body'  => 'required|string',
            'user_ids' => 'nullable|array', // jika hanya ke beberapa user
            'tokens' => 'nullable|array', // opsional override
        ]);

        // kumpulkan tokens: jika tokens diberikan gunakan itu, jika user_ids diberikan ambil token user, jika kosong ambil semua
        if (!empty($request->tokens)) {
            $tokens = $request->tokens;
        } elseif (!empty($request->user_ids)) {
            $tokens = FcmToken::whereIn('user_id', $request->user_ids)->pluck('token')->toArray();
        } else {
            $tokens = FcmToken::pluck('token')->toArray();
        }

        if (empty($tokens)) {
            return response()->json(['success'=>false, 'message'=>'No tokens found'], 422);
        }

        // panggil Supabase Edge Function
        $supabaseUrl = env('SUPABASE_FUNCTION_URL');
        $supabaseKey = env('SUPABASE_SERVICE_ROLE');

        $payload = [
            'title' => $request->title,
            'body'  => $request->body,
            'tokens'=> array_values($tokens),
            'data'  => $request->input('data', []) // extra data payload optional
        ];

        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $supabaseKey,
            'Content-Type' => 'application/json',
        ])->post($supabaseUrl, $payload);

        if ($response->successful()) {
            return response()->json(['success'=>true, 'result' => $response->json()]);
        } else {
            return response()->json(['success'=>false, 'status'=>$response->status(), 'body'=>$response->body()], 500);
        }
    }
}
