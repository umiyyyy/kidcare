@extends('layouts.admin.main')

@section('title', 'Jadwal Posyandu')

@section('content')
<div class="container mx-auto p-6">
  <h1 class="text-2xl font-bold text-sky-700 mb-4">Jadwal Posyandu</h1>

  @if(session('success'))
    <div class="bg-green-100 text-green-800 p-3 rounded mb-4">
      {{ session('success') }}
    </div>
  @endif

  <a href="{{ route('jadwal.create') }}" class="bg-sky-600 text-white px-4 py-2 rounded hover:bg-sky-700 mb-3 inline-block">Tambah Jadwal</a>

  <table class="min-w-full bg-white border border-gray-300 shadow rounded">
    <thead class="bg-sky-500 text-white">
      <tr>
        <th class="px-4 py-2 border">Tanggal</th>
        <th class="px-4 py-2 border">Kegiatan</th>
        <th class="px-4 py-2 border">Lokasi</th>
        <th class="px-4 py-2 border">Petugas</th>
      </tr>
    </thead>
    <tbody>
      @foreach($jadwal as $data)
      <tr class="hover:bg-sky-50 border-b">
        <td class="px-4 py-2 border">{{ \Carbon\Carbon::parse($data->tanggal)->translatedFormat('d F Y') }}</td>
        <td class="px-4 py-2 border">{{ $data->kegiatan }}</td>
        <td class="px-4 py-2 border">{{ $data->lokasi }}</td>
        <td class="px-4 py-2 border">{{ $data->petugas }}</td>
      </tr>
      @endforeach
    </tbody>
  </table>
</div>
@endsection
