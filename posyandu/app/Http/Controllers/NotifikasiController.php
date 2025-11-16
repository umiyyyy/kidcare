<?php

namespace App\Http\Controllers;

use App\Models\Notifikasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotifikasiController extends Controller
{
    // Menampilkan semua notifikasi user
    public function index()
    {
        $notifikasis = Notifikasi::where('user_id', Auth::id())
                        ->orderBy('created_at','desc')
                        ->get();

        return view('notifikasi.index', compact('notifikasis'));
    }

    // Tandai semua notifikasi sebagai sudah dibaca
    public function markAllRead()
    {
        Notifikasi::where('user_id', Auth::id())->update(['is_read' => true]);
        return redirect()->back()->with('success', 'Semua notifikasi telah dibaca');
    }

    // Tandai satu notifikasi sebagai sudah dibaca
    public function markRead($id)
    {
        $notif = Notifikasi::where('user_id', Auth::id())->findOrFail($id);
        $notif->update(['is_read' => true]);

        return redirect()->back();
    }

    // Bisa dipanggil dari KonsultasiController ketika ada tanggapan
    public static function createNotification($user_id, $judul, $pesan)
    {
        Notifikasi::create([
            'user_id' => $user_id,
            'judul' => $judul,
            'pesan' => $pesan,
        ]);
    }
}
