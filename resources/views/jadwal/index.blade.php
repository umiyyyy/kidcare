@extends('layouts.app') <!-- jika pakai layout utama -->

@section('content')
<div class="max-w-6xl mx-auto px-6 md:px-16 py-16">
    <h1 class="text-3xl font-bold text-sky-700 mb-8">Jadwal Posyandu</h1>

    <table class="w-full bg-white shadow-md rounded-lg overflow-hidden">
        <thead class="bg-sky-100 text-gray-700">
            <tr>
                <th class="px-4 py-2 text-left">Kegiatan</th>
                <th class="px-4 py-2 text-left">Tanggal</th>
                <th class="px-4 py-2 text-left">Waktu</th>
                <th class="px-4 py-2 text-left">Lokasi</th>
                <th class="px-4 py-2 text-left">Petugas</th>
            </tr>
        </thead>
        <tbody>
            @foreach($jadwals as $jadwal)
            <tr class="border-b hover:bg-sky-50">
                <td class="px-4 py-2">{{ $jadwal->nama_kegiatan }}</td>
                <td class="px-4 py-2">{{ \Carbon\Carbon::parse($jadwal->tanggal)->format('d M Y') }}</td>
                <td class="px-4 py-2">{{ \Carbon\Carbon::parse($jadwal->waktu)->format('H:i') }}</td>
                <td class="px-4 py-2">{{ $jadwal->lokasi }}</td>
                <td class="px-4 py-2">{{ $jadwal->petugas }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
