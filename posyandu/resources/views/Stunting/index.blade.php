@extends('layouts.app')

@section('title', 'Cek Stunting')

@section('content')
<div class="max-w-5xl mx-auto mt-24 px-4">
    <h2 class="text-3xl font-bold text-sky-700 mb-6">Hasil Cek Stunting</h2>

    <div class="mb-6 text-right">
        <a href="{{ route('stunting.create') }}" 
           class="px-5 py-2 bg-sky-500 text-white rounded-lg hover:bg-sky-600 transition">
           + Cek Stunting Baru
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 p-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white shadow rounded-lg overflow-hidden">
        <table class="w-full table-auto border-collapse">
            <thead class="bg-sky-100">
                <tr>
                    <th class="px-4 py-2">Nama Anak</th>
                    <th class="px-4 py-2">Usia (bln)</th>
                    <th class="px-4 py-2">Tinggi (cm)</th>
                    <th class="px-4 py-2">Berat (kg)</th>
                    <th class="px-4 py-2">Status</th>
                    <th class="px-4 py-2">Tanggal</th>
                </tr>
            </thead>
            <tbody>
                @forelse($data as $item)
                <tr class="border-t hover:bg-gray-50">
                    <td class="px-4 py-2">{{ $item->nama_anak }}</td>
                    <td class="px-4 py-2">{{ $item->usia_bulan }}</td>
                    <td class="px-4 py-2">{{ $item->tinggi_badan }}</td>
                    <td class="px-4 py-2">{{ $item->berat_badan }}</td>
                    <td class="px-4 py-2 font-semibold 
                        {{ $item->status == 'Normal' ? 'text-green-600' : ($item->status == 'Berisiko Stunting' ? 'text-yellow-600' : 'text-red-600') }}">
                        {{ $item->status }}
                    </td>
                    <td class="px-4 py-2 text-gray-500 text-sm">{{ $item->created_at->format('d M Y') }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-4 text-gray-500">Belum ada data cek stunting</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
