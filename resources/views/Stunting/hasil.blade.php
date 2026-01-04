@extends('layouts.app')

@section('title', 'Hasil Cek Stunting Anak')

@section('content')
<div class="max-w-xl mx-auto mt-24 bg-white shadow-lg p-8 rounded-xl">
  <h2 class="text-2xl font-bold text-sky-700 mb-6">Hasil Cek Stunting</h2>

  @if(session('error'))
    <p class="text-red-600 font-semibold">{{ session('error') }}</p>
  @else
    <div class="p-6 rounded-lg {{ $status=='Stunting' ? 'bg-red-100 text-red-700' : 'bg-green-100 text-green-700' }}">
      <p><span class="font-semibold">Usia:</span> {{ $usia }} bulan</p>
      <p><span class="font-semibold">Jenis Kelamin:</span> {{ $jenis_kelamin }}</p>
      <p><span class="font-semibold">Tinggi Badan:</span> {{ $tinggi }} cm</p>
      <p><span class="font-semibold">Berat Badan:</span> {{ $berat }} kg</p>
      <p class="font-bold mt-2">Status: {{ $status }}</p>
    </div>

    <div class="mt-4">
      <a href="{{ route('stunting.index') }}" class="px-5 py-2 bg-sky-500 text-white rounded-lg hover:bg-sky-600 transition">
        Cek Lagi
      </a>
    </div>
  @endif
</div>
@endsection
