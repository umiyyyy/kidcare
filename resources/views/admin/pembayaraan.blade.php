@extends('admin.layout')

@section('content')
<div class="container mx-auto p-6">
    <h1 class="text-3xl font-bold mb-6">Daftar Pembayaran Konsultasi</h1>

    @if(session('success'))
        <div class="bg-green-200 text-green-800 p-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    @if(isset($pembayaraan) && $pembayaraan->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($pembayaraan as $item)
            <div class="bg-white shadow rounded p-4 border-l-4
                        @if($item->status === 'belum') border-red-500 @else border-green-500 @endif">
                <h2 class="text-xl font-semibold mb-2">{{ $item->user_name }}</h2>
                <p class="text-gray-600 mb-1"><strong>Konsultasi:</strong> {{ $item->jenis_konsultasi }}</p>
                <p class="text-gray-600 mb-1"><strong>Tanggal:</strong> {{ $item->tanggal }}</p>
                <p class="text-gray-600 mb-2"><strong>Total:</strong> Rp{{ number_format($item->total_biaya,0,',','.') }}</p>
                <p class="mb-2">
                    <span class="font-bold 
                        @if($item->status === 'belum') text-red-600 @else text-green-600 @endif">
                        @if($item->status === 'belum') Belum Dibayar @else Sudah Dibayar @endif
                    </span>
                </p>
                @if($item->status === 'belum')
                <form action="{{ route('admin.pembayaraan.terima', $item->id) }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
                        Terima Pembayaran
                    </button>
                </form>
                @endif
            </div>
            @endforeach
        </div>
    @else
        <div class="text-center py-20">
            <img src="https://cdn-icons-png.flaticon.com/512/4076/4076549.png" class="mx-auto w-24 h-24 mb-4" alt="Empty">
            <h2 class="text-xl font-semibold text-gray-600">Belum ada pembayaran</h2>
            <p class="text-gray-400">Semua pembayaran akan muncul di sini ketika ada transaksi.</p>
        </div>
    @endif
</div>
@endsection
