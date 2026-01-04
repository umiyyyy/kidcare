@extends('layouts.app')

@section('content')
<div class="container mx-auto text-center py-32">
    <h1 class="text-4xl font-bold text-sky-700 mb-6">Pembayaran Berhasil!</h1>
    <p class="text-gray-700 text-lg mb-6">Terima kasih, pembayaran Anda telah kami terima.</p>
    <a href="{{ route('konsultasi.index') }}" class="px-6 py-3 bg-sky-600 text-white rounded-lg hover:bg-sky-700 font-bold">Kembali ke Konsultasi</a>
</div>
@endsection
