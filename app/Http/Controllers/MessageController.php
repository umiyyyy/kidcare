<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Message;

class MessageController extends Controller
{
    // Ambil semua pesan (untuk Android)
    public function index() {
        return response()->json(Message::all());
    }

    // Tambah pesan (untuk admin)
    public function store(Request $request) {
        $request->validate([
            'title' => 'required|string',
            'content' => 'required|string',
        ]);

        $message = Message::create($request->all());
        return response()->json($message, 201);
    }
}
