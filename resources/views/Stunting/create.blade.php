@extends('layouts.app')

@section('title', 'Cek Stunting Anak')

@section('content')
<div class="max-w-xl mx-auto mt-24 bg-white shadow-lg p-8 rounded-xl">
  <h2 class="text-2xl font-bold text-sky-700 mb-6">Form Cek Stunting</h2>

  <form action="{{ route('stunting.store') }}" method="POST">
    @csrf

    <div class="mb-4">
      <label class="block text-gray-700 font-medium mb-2">Nama Anak</label>
      <input type="text" name="nama_anak" class="w-full border rounded-lg p-2 focus:ring-2 focus:ring-sky-400" required>
    </div>

    <div class="mb-4">
      <label class="block text-gray-700 font-medium mb-2">Usia Anak (bulan)</label>
      <input type="number" name="usia_bulan" class="w-full border rounded-lg p-2 focus:ring-2 focus:ring-sky-400" required>
    </div>

    <div class="mb-4">
      <label class="block text-gray-700 font-medium mb-2">Jenis Kelamin</label>
      <select name="jenis_kelamin" class="w-full border rounded-lg p-2 focus:ring-2 focus:ring-sky-400" required>
        <option value="">-- Pilih --</option>
        <option value="Laki-laki">Laki-laki</option>
        <option value="Perempuan">Perempuan</option>
      </select>
    </div>

    <div class="mb-4 grid grid-cols-2 gap-4">
      <div>
        <label class="block text-gray-700 font-medium mb-2">Tinggi Badan (cm)</label>
        <input type="number" step="0.1" name="tinggi_badan" class="w-full border rounded-lg p-2 focus:ring-2 focus:ring-sky-400" required>
      </div>
      <div>
        <label class="block text-gray-700 font-medium mb-2">Berat Badan (kg)</label>
        <input type="number" step="0.1" name="berat_badan" class="w-full border rounded-lg p-2 focus:ring-2 focus:ring-sky-400" required>
      </div>
    </div>

    <div class="text-right">
      <button type="submit" class="px-5 py-2 bg-sky-500 text-white rounded-lg hover:bg-sky-600 transition">
        Cek Sekarang
      </button>
    </div>
  </form>
</div>
@endsection
