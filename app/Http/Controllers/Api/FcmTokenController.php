<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\FcmToken;

class FcmTokenController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'token' => 'required|string',
            'platform' => 'nullable|string',
        ]);

        $userId = $request->user()?->id ?? $request->input('user_id'); // jika memakai auth

        // upsert token
        $token = FcmToken::updateOrCreate(
            ['token' => $request->token],
            ['user_id' => $userId, 'platform' => $request->platform]
        );

        return response()->json(['success' => true, 'data' => $token], 201);
    }

    public function destroy(Request $request)
    {
        $request->validate(['token'=>'required|string']);
        FcmToken::where('token', $request->token)->delete();
        return response()->json(['success'=>true]);
    }
}
